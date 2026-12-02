<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CompleteProfileStateCodeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.connections.sqlite_landlord', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        Config::set('database.connections.landlord', Config::get('database.connections.sqlite_landlord'));
        Config::set('database.connections.mysql', Config::get('database.connections.sqlite_landlord'));
        Config::set('database.default', 'mysql');

        DB::purge('landlord');
        DB::purge('mysql');

        Schema::connection('landlord')->create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('company')->nullable();
            $table->string('phone')->nullable();
            $table->string('password');
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('state_code', 2)->nullable();
            $table->string('pincode')->nullable();
            $table->string('gstin')->nullable();
            $table->string('db_name')->nullable();
            $table->string('status')->default('active');
            $table->boolean('is_profile_completed')->default(false);
            $table->timestamps();
        });
    }

    public function test_complete_profile_page_displays_state_codes_for_every_state(): void
    {
        $admin = Admin::create([
            'name' => 'Tina',
            'username' => 'tina_' . uniqid(),
            'email' => 'tina_' . uniqid() . '@example.com',
            'company' => 'Sirsonite',
            'phone' => '08308543605',
            'password' => bcrypt('password'),
            'is_profile_completed' => false,
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->get(route('admin.complete-profile'));

        $response->assertStatus(200);
        $response->assertSee('name="state_code"', false);
        $response->assertSee('data-state-code="27"', false);
        $response->assertSee('data-state-code="24"', false);
        $response->assertSee('data-state-code="38"', false);
    }

    public function test_complete_profile_saves_state_code_for_every_indian_state(): void
    {
        $stateCodes = Admin::indianStateCodes();
        $this->assertCount(36, $stateCodes);

        foreach ($stateCodes as $stateName => $expectedCode) {
            $admin = Admin::create([
                'name' => 'Admin ' . $expectedCode,
                'username' => 'admin_' . $expectedCode . '_' . uniqid(),
                'email' => 'admin_' . $expectedCode . '_' . uniqid() . '@example.com',
                'company' => 'Jewel Store',
                'phone' => '9876543210',
                'password' => bcrypt('password'),
                'is_profile_completed' => false,
            ]);

            $response = $this->actingAs($admin, 'admin')
                ->post(route('admin.complete-profile.store'), [
                    'name' => $admin->name,
                    'company' => 'Jewel Store',
                    'phone' => '9876543210',
                    'address' => '123 Main Street',
                    'city' => 'Test City',
                    'state' => $stateName,
                    'pincode' => '400001',
                    'gstin' => '',
                ]);

            $response->assertRedirect(route('admin.dashboard'));

            $admin->refresh();
            $this->assertSame($stateName, $admin->state);
            $this->assertSame($expectedCode, $admin->state_code, "Failed asserting state code for {$stateName}");
            $this->assertTrue($admin->is_profile_completed);
        }
    }

    public function test_resolve_state_code_handles_casing_and_whitespace(): void
    {
        $this->assertSame('27', Admin::resolveStateCode('Maharashtra'));
        $this->assertSame('27', Admin::resolveStateCode('  maharashtra  '));
        $this->assertSame('07', Admin::resolveStateCode('DELHI'));
        $this->assertNull(Admin::resolveStateCode('Unknown State'));
        $this->assertNull(Admin::resolveStateCode(''));
    }
}
