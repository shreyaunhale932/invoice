<?php

namespace Tests\Unit;

use App\Models\Admin;
use App\Models\AdminSubscription;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class AdminSubscriptionTest extends TestCase
{
    public function test_calculate_period_end_adds_one_year_for_yearly_cycle(): void
    {
        $subscription = new AdminSubscription([
            'billing_cycle' => 'yearly',
        ]);
        $start = Carbon::parse('2026-11-30 15:13:00');

        $end = $subscription->calculatePeriodEnd($start);

        $this->assertSame('2027-11-30 15:13:00', $end->format('Y-m-d H:i:s'));
        $this->assertSame('2026-11-30 15:13:00', $start->format('Y-m-d H:i:s'));
    }

    public function test_calculate_period_end_adds_one_month_for_monthly_cycle(): void
    {
        $subscription = new AdminSubscription([
            'billing_cycle' => 'monthly',
        ]);
        $start = Carbon::parse('2026-11-30 15:13:00');

        $end = $subscription->calculatePeriodEnd($start);

        $this->assertSame('2026-12-30 15:13:00', $end->format('Y-m-d H:i:s'));
    }

    public function test_plan_keys_and_firm_limits_match_plan_tiers(): void
    {
        $cases = [
            'Basic Monthly' => ['basic', 1],
            'Basic Yearly' => ['basic', 1],
            'Pro Monthly' => ['pro', 5],
            'Pro Yearly' => ['pro', 5],
            'Premium Monthly' => ['premium', 20],
            'Premium Yearly' => ['premium', 20],
            'Enterprise' => ['enterprise', null],
            'Custom Quote' => ['enterprise', null],
            'Custom Plan' => ['enterprise', null],
        ];

        foreach ($cases as $planName => [$expectedKey, $expectedLimit]) {
            $subscription = new AdminSubscription(['plan_name' => $planName]);

            $this->assertSame($expectedKey, $subscription->resolvePlanKey(), "Failed key for {$planName}");
            $this->assertSame($expectedLimit, $subscription->firmLimit(), "Failed limit for {$planName}");
        }

        $this->assertSame(1, AdminSubscription::firmLimitFor(null));
    }

    public function test_admin_firm_plan_summary_enforces_limits(): void
    {
        $makeAdmin = function (?string $planName): Admin {
            $admin = new class extends Admin {
                public ?string $testPlanName = null;

                public function latestActiveSubscription(): ?AdminSubscription
                {
                    return $this->testPlanName === null
                        ? null
                        : new AdminSubscription(['plan_name' => $this->testPlanName, 'status' => 'active']);
                }
            };
            $admin->testPlanName = $planName;

            return $admin;
        };

        $basicAdmin = $makeAdmin('Basic Yearly');
        $this->assertTrue($basicAdmin->firmPlanSummary(0)['can_add_firm']);
        $this->assertFalse($basicAdmin->firmPlanSummary(1)['can_add_firm']);

        $proAdmin = $makeAdmin('Pro Monthly');
        $this->assertTrue($proAdmin->firmPlanSummary(4)['can_add_firm']);
        $this->assertFalse($proAdmin->firmPlanSummary(5)['can_add_firm']);

        $premiumAdmin = $makeAdmin('Premium Yearly');
        $this->assertTrue($premiumAdmin->firmPlanSummary(19)['can_add_firm']);
        $this->assertFalse($premiumAdmin->firmPlanSummary(20)['can_add_firm']);

        $enterpriseAdmin = $makeAdmin('Custom Quote');
        $enterpriseSummary = $enterpriseAdmin->firmPlanSummary(100);
        $this->assertTrue($enterpriseSummary['can_add_firm']);
        $this->assertTrue($enterpriseSummary['is_unlimited']);
        $this->assertNull($enterpriseSummary['limit']);

        $noPlanAdmin = $makeAdmin(null);
        $this->assertTrue($noPlanAdmin->firmPlanSummary(0)['can_add_firm']);
        $this->assertFalse($noPlanAdmin->firmPlanSummary(1)['can_add_firm']);
    }
}
