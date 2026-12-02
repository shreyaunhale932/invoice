<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AdminSubscription;
use App\Models\SubscriptionInvoice;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDeletionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.connections.sqlite_landlord', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);
        Config::set('database.connections.landlord', Config::get('database.connections.sqlite_landlord'));
        Config::set('database.connections.mysql', Config::get('database.connections.sqlite_landlord'));
        Config::set('database.default', 'mysql');

        DB::purge('landlord');
        DB::purge('mysql');
        DB::connection('landlord')->statement('PRAGMA foreign_keys = ON');

        Schema::connection('landlord')->create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('role')->default('superadmin');
            $table->string('password');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::connection('landlord')->create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('db_name')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::connection('landlord')->create('admin_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admins')->restrictOnDelete();
            $table->string('plan_name');
            $table->string('billing_cycle')->default('monthly');
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('currency', 3)->default('INR');
            $table->string('cashfree_plan_id')->nullable();
            $table->string('cashfree_subscription_id')->nullable()->unique();
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::connection('landlord')->create('subscription_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_subscription_id')->constrained('admin_subscriptions')->restrictOnDelete();
            $table->string('cashfree_payment_id')->nullable()->unique();
            $table->string('payment_type')->nullable();
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('currency', 3)->default('INR');
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::connection('landlord')->create('subscription_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_subscription_id')->constrained('admin_subscriptions')->restrictOnDelete();
            $table->foreignId('subscription_payment_id')->unique()->constrained('subscription_payments')->restrictOnDelete();
            $table->string('invoice_number')->unique();
            $table->string('customer_name');
            $table->string('customer_email');
            $table->decimal('taxable_amount', 10, 2);
            $table->decimal('total_amount', 10, 2);
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });
    }

    private function createSuperAdmin(): User
    {
        return User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin_' . uniqid(),
            'email' => 'superadmin_' . uniqid() . '@example.com',
            'role' => 'superadmin',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);
    }

    public function test_superadmin_can_delete_admin_with_subscriptions_payments_and_invoices(): void
    {
        Storage::fake('local');

        $superAdmin = $this->createSuperAdmin();

        $admin = Admin::create([
            'name' => 'Jeweller Admin',
            'username' => 'jeweller_' . uniqid(),
            'email' => 'jeweller_' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
            'db_name' => 'invoice_admin_7',
            'status' => 'active',
        ]);

        $subscription = AdminSubscription::create([
            'admin_id' => $admin->id,
            'plan_name' => 'Pro Monthly',
            'billing_cycle' => 'monthly',
            'amount' => 4956,
            'currency' => 'INR',
            'cashfree_subscription_id' => 'JELERP_' . $admin->id . '_SUB1',
            'status' => 'active',
        ]);

        $payment = SubscriptionPayment::create([
            'admin_subscription_id' => $subscription->id,
            'cashfree_payment_id' => 'CF_PAY_1',
            'payment_type' => 'CHARGE',
            'amount' => 4956,
            'currency' => 'INR',
            'status' => 'success',
        ]);

        $pdfPath = 'subscription-invoices/INV-001.pdf';
        Storage::disk('local')->put($pdfPath, 'dummy pdf');

        $invoice = SubscriptionInvoice::create([
            'admin_subscription_id' => $subscription->id,
            'subscription_payment_id' => $payment->id,
            'invoice_number' => 'INV-001',
            'customer_name' => $admin->name,
            'customer_email' => $admin->email,
            'taxable_amount' => 4200,
            'total_amount' => 4956,
            'pdf_path' => $pdfPath,
        ]);

        $response = $this->actingAs($superAdmin, 'web')
            ->from('/superadmin/customers')
            ->delete(route('admin.destroy', $admin->id));

        $response->assertRedirect('/superadmin/customers');
        $response->assertSessionHas('success');

        $this->assertNull(Admin::find($admin->id));
        $this->assertNull(AdminSubscription::find($subscription->id));
        $this->assertNull(SubscriptionPayment::find($payment->id));
        $this->assertNull(SubscriptionInvoice::find($invoice->id));
        Storage::disk('local')->assertMissing($pdfPath);
    }

    public function test_superadmin_can_delete_admin_without_subscriptions(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $admin = Admin::create([
            'name' => 'Simple Admin',
            'username' => 'simple_' . uniqid(),
            'email' => 'simple_' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
            'db_name' => null,
            'status' => 'active',
        ]);

        $response = $this->actingAs($superAdmin, 'web')
            ->from('/superadmin/customers')
            ->delete(route('admin.destroy', $admin->id));

        $response->assertRedirect('/superadmin/customers');
        $response->assertSessionHas('success');
        $this->assertNull(Admin::find($admin->id));
    }
}
