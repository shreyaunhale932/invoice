<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AdminSubscription;
use App\Models\Firm;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FirmLimitTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Use isolated in-memory SQLite connections so real databases are untouched.
        Config::set('database.connections.sqlite_landlord', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        Config::set('database.connections.sqlite_tenant', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        Config::set('database.connections.landlord', Config::get('database.connections.sqlite_landlord'));
        Config::set('database.connections.mysql', Config::get('database.connections.sqlite_tenant'));
        Config::set('database.default', 'mysql');

        DB::purge('landlord');
        DB::purge('mysql');

        Schema::connection('landlord')->create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('db_name')->nullable();
            $table->string('status')->default('active');
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->boolean('is_profile_completed')->default(true);
            $table->timestamps();
        });

        Schema::connection('landlord')->create('admin_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id');
            $table->string('plan_name');
            $table->string('billing_cycle')->default('monthly');
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('currency', 3)->default('INR');
            $table->string('cashfree_plan_id')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::connection('mysql')->create('firms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('gstin')->nullable();
            $table->string('pan')->nullable();
            $table->text('address')->nullable();
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('postalcode')->nullable();
            $table->boolean('is_default')->default(false);
            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    private function createAuthenticatedAdmin(string $planName): Admin
    {
        $admin = Admin::create([
            'name' => 'Test Admin',
            'username' => 'testadmin_' . uniqid(),
            'email' => 'admin_' . uniqid() . '@example.com',
            'password' => bcrypt('password'),
            'db_name' => null,
            'status' => 'active',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'is_profile_completed' => true,
        ]);

        AdminSubscription::create([
            'admin_id' => $admin->id,
            'plan_name' => $planName,
            'billing_cycle' => 'monthly',
            'amount' => 1000,
            'status' => 'active',
        ]);

        $this->actingAs($admin, 'admin');

        return $admin;
    }

    private function seedFirms(int $count): void
    {
        for ($i = 1; $i <= $count; $i++) {
            Firm::create(['name' => "Firm {$i}"]);
        }
    }

    public function test_basic_plan_allows_only_one_firm(): void
    {
        $this->createAuthenticatedAdmin('Basic Monthly');
        $this->seedFirms(1);

        $createResponse = $this->get(route('firms.create'));
        $createResponse->assertRedirect(route('firms.index'));
        $createResponse->assertSessionHas('error');

        $indexResponse = $this->get(route('firms.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Firm Limit Reached');

        $selectResponse = $this->get(route('firms.select'));
        $selectResponse->assertStatus(200);
        $selectResponse->assertDontSee('Create a new firm');

        $storeResponse = $this->post(route('firms.store'), ['name' => 'Second Firm']);
        $storeResponse->assertRedirect(route('firms.index'));
        $storeResponse->assertSessionHas('error');

        $this->assertSame(1, Firm::count());
    }

    public function test_pro_plan_allows_five_firms_and_blocks_sixth(): void
    {
        $this->createAuthenticatedAdmin('Pro Yearly');
        $this->seedFirms(4);

        Artisan::shouldReceive('call')->once()->with('db:seed', ['--class' => 'AccountingSeeder'])->andReturn(0);

        $fifthResponse = $this->post(route('firms.store'), ['name' => 'Firm 5']);
        $fifthResponse->assertRedirect(route('firms.index'));
        $fifthResponse->assertSessionHas('success');
        $this->assertSame(5, Firm::count());

        $sixthResponse = $this->post(route('firms.store'), ['name' => 'Firm 6']);
        $sixthResponse->assertRedirect(route('firms.index'));
        $sixthResponse->assertSessionHas('error');
        $this->assertSame(5, Firm::count());
    }

    public function test_premium_plan_allows_twenty_firms_and_blocks_twenty_first(): void
    {
        $this->createAuthenticatedAdmin('Premium Monthly');
        $this->seedFirms(20);

        $jsonResponse = $this->postJson(route('firms.store'), ['name' => 'Firm 21']);
        $jsonResponse->assertStatus(403);
        $jsonResponse->assertJson(['success' => false]);
        $this->assertSame(20, Firm::count());
    }

    public function test_enterprise_custom_plan_allows_unlimited_firms(): void
    {
        $this->createAuthenticatedAdmin('Enterprise Custom');
        $this->seedFirms(25);

        Artisan::shouldReceive('call')->once()->with('db:seed', ['--class' => 'AccountingSeeder'])->andReturn(0);

        $createResponse = $this->get(route('firms.create'));
        $createResponse->assertStatus(200);

        $storeResponse = $this->post(route('firms.store'), ['name' => 'Firm 26']);
        $storeResponse->assertRedirect(route('firms.index'));
        $storeResponse->assertSessionHas('success');
        $this->assertSame(26, Firm::count());
    }
}
