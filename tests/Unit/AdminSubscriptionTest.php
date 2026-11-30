<?php

namespace Tests\Unit;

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
}
