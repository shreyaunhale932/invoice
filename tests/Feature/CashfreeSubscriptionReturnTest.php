<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\AdminSubscription;
use App\Models\Firm;
use App\Services\CashfreeSubscriptionService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class CashfreeSubscriptionReturnTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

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
            $table->string('phone')->nullable();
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
            $table->string('cashfree_subscription_id')->nullable();
            $table->string('cf_subscription_id')->nullable();
            $table->string('subscription_session_id')->nullable();
            $table->string('cashfree_status')->nullable();
            $table->string('authorization_status')->nullable();
            $table->timestamp('next_schedule_date')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
        });

        Schema::connection('mysql')->create('firms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status')->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    private function createAdminAndFirm(): array
    {
        $admin = Admin::create([
            'name' => 'Test Admin',
            'username' => 'admin_' . uniqid(),
            'email' => 'admin_' . uniqid() . '@example.com',
            'phone' => '9999999999',
            'password' => bcrypt('password'),
            'db_name' => null,
            'status' => 'active',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'is_profile_completed' => true,
        ]);

        $firm = Firm::create(['name' => 'Default Firm']);

        return [$admin, $firm];
    }

    public function test_cashfree_post_return_does_not_set_session_cookies_and_bounces_to_complete_route(): void
    {
        $response = $this->post('/admin/subscription/return', [
            'cf_subscription_id' => 'sub_123',
        ]);

        $response->assertStatus(200);
        $response->assertSee('/plan-subscription/return-complete', false);
        $this->assertEmpty($response->headers->getCookies(), 'Cashfree return endpoint must not set cookies that could overwrite an active session.');
    }

    public function test_cashfree_get_return_forwards_query_params_without_setting_cookies(): void
    {
        $response = $this->get('/admin/subscription/return?cf_status=ACTIVE');

        $response->assertStatus(200);
        $response->assertSee('/plan-subscription/return-complete?cf_status=ACTIVE', false);
        $this->assertEmpty($response->headers->getCookies());
    }

    public function test_authenticated_admin_stays_logged_in_and_syncs_pending_subscription_on_return_complete(): void
    {
        [$admin, $firm] = $this->createAdminAndFirm();

        $subscription = AdminSubscription::create([
            'admin_id' => $admin->id,
            'plan_name' => 'Pro Monthly',
            'billing_cycle' => 'monthly',
            'amount' => 4956,
            'currency' => 'INR',
            'cashfree_plan_id' => 'PLAN_PRO_M',
            'cashfree_subscription_id' => 'JELERP_' . $admin->id . '_TEST123',
            'status' => 'pending',
        ]);

        $cashfreeMock = Mockery::mock(CashfreeSubscriptionService::class);
        $cashfreeMock->shouldReceive('getSubscription')
            ->once()
            ->with($subscription->cashfree_subscription_id)
            ->andReturn([
                'subscription_status' => 'ACTIVE',
                'authorization_details' => [
                    'authorization_status' => 'AUTHORIZED',
                ],
                'next_schedule_date' => now()->addMonth()->toIso8601String(),
            ]);
        $this->app->instance(CashfreeSubscriptionService::class, $cashfreeMock);

        $response = $this->actingAs($admin, 'admin')
            ->withSession([
                'selected_firm_id' => $firm->id,
                'pending_subscription_id' => $subscription->id,
            ])
            ->get(route('admin.subscription.return.complete'));

        $response->assertRedirect(route('admin.subscription.index'));
        $response->assertSessionHas('success');
        $this->assertAuthenticatedAs($admin, 'admin');

        $subscription->refresh();
        $this->assertSame('active', $subscription->status);
        $this->assertSame('ACTIVE', $subscription->cashfree_status);
        $this->assertSame('AUTHORIZED', $subscription->authorization_status);
        $this->assertNotNull($subscription->started_at);
        $this->assertNotNull($subscription->ends_at);
    }

    public function test_return_complete_keeps_admin_logged_in_even_if_cashfree_sync_fails(): void
    {
        [$admin, $firm] = $this->createAdminAndFirm();

        $subscription = AdminSubscription::create([
            'admin_id' => $admin->id,
            'plan_name' => 'Basic Monthly',
            'billing_cycle' => 'monthly',
            'amount' => 2973.60,
            'currency' => 'INR',
            'cashfree_plan_id' => 'PLAN_BASIC_M',
            'cashfree_subscription_id' => 'JELERP_' . $admin->id . '_FAILTEST',
            'status' => 'pending',
        ]);

        $cashfreeMock = Mockery::mock(CashfreeSubscriptionService::class);
        $cashfreeMock->shouldReceive('getSubscription')
            ->once()
            ->andThrow(new \RuntimeException('Temporary Cashfree timeout'));
        $this->app->instance(CashfreeSubscriptionService::class, $cashfreeMock);

        $response = $this->actingAs($admin, 'admin')
            ->withSession([
                'selected_firm_id' => $firm->id,
                'pending_subscription_id' => $subscription->id,
            ])
            ->get(route('admin.subscription.return.complete'));

        $response->assertRedirect(route('admin.subscription.index'));
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertSame('pending', $subscription->fresh()->status);
    }
}
