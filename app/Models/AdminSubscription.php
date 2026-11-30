<?php

namespace App\Models;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class AdminSubscription extends Model
{
    protected $connection = 'landlord';

    /**
     * Maximum number of firms/stores allowed per plan key.
     * A null value represents unlimited firms.
     *
     * @var array<string, int|null>
     */
    public const FIRM_LIMITS = [
        'basic' => 1,
        'pro' => 5,
        'premium' => 20,
        'enterprise' => null,
    ];

    protected $fillable = [
        'admin_id',
        'plan_name',
        'billing_cycle',
        'amount',
        'currency',
        'cashfree_plan_id',
        'cashfree_subscription_id',
        'cf_subscription_id',
        'subscription_session_id',
        'cashfree_status',
        'authorization_status',
        'next_schedule_date',
        'status',
        'started_at',
        'ends_at',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'started_at' => 'datetime',
            'ends_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'next_schedule_date' => 'datetime',
        ];
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
    public function payments()
    {
        return $this->hasMany(SubscriptionPayment::class);
    }
    public function invoices()
    {
        return $this->hasMany(
            SubscriptionInvoice::class,
            'admin_subscription_id'
        );
    }

    /**
     * Calculate the end date for one billing cycle starting from the given date.
     */
    public function calculatePeriodEnd(?CarbonInterface $from = null): Carbon
    {
        $start = $from
            ? Carbon::instance($from)->copy()
            : ($this->started_at?->copy() ?? $this->created_at?->copy() ?? Carbon::now());

        return strtolower((string) $this->billing_cycle) === 'yearly'
            ? $start->addYear()
            : $start->addMonth();
    }

    /**
     * Resolve the normalized plan key for this subscription.
     */
    public function resolvePlanKey(): ?string
    {
        $name = strtolower(trim((string) $this->plan_name));

        if ($name !== '') {
            if (str_contains($name, 'enterprise') || str_contains($name, 'custom')) {
                return 'enterprise';
            }

            foreach (['premium', 'pro', 'basic'] as $key) {
                if (str_contains($name, $key)) {
                    return $key;
                }
            }
        }

        if ($this->cashfree_plan_id && function_exists('app') && app() && app()->bound('config')) {
            $configuredPlans = config('cashfree.plans', []);
            foreach ($configuredPlans as $key => $cycles) {
                if (is_array($cycles) && in_array($this->cashfree_plan_id, $cycles, true)) {
                    return (string) $key;
                }
            }
        }

        return null;
    }

    /**
     * Get the maximum number of firms allowed for this subscription (null = unlimited).
     */
    public function firmLimit(): ?int
    {
        $planKey = $this->resolvePlanKey();

        if ($planKey !== null && array_key_exists($planKey, self::FIRM_LIMITS)) {
            return self::FIRM_LIMITS[$planKey];
        }

        return self::FIRM_LIMITS['basic'];
    }

    /**
     * Get the firm limit for an optional active subscription (null = unlimited).
     */
    public static function firmLimitFor(?self $subscription): ?int
    {
        if (!$subscription) {
            return self::FIRM_LIMITS['basic'];
        }

        return $subscription->firmLimit();
    }
}
