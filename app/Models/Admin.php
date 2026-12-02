<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $connection = 'landlord';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'company',
        'phone',
        'password',
        'db_name',
        'status',
        'address',
        'city',
        'state',
        'pincode',
        'otp',
        'otp_expiry',
        'verification_status',
        'is_profile_completed',
        'gstin',
        'state_code',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_profile_completed' => 'boolean',
        ];
    }

    /**
     * Check whether the admin has completed required first-login profile details.
     */
    public function hasCompletedProfile(): bool
    {
        return (bool) $this->is_profile_completed
            && !empty(trim((string) $this->city))
            && !empty(trim((string) $this->state));
    }

    /**
     * Official Indian State / UT to GST 2-digit state code mapping.
     *
     * @return array<string, string>
     */
    public static function indianStateCodes(): array
    {
        return [
            'Jammu and Kashmir' => '01',
            'Himachal Pradesh' => '02',
            'Punjab' => '03',
            'Chandigarh' => '04',
            'Uttarakhand' => '05',
            'Haryana' => '06',
            'Delhi' => '07',
            'Rajasthan' => '08',
            'Uttar Pradesh' => '09',
            'Bihar' => '10',
            'Sikkim' => '11',
            'Arunachal Pradesh' => '12',
            'Nagaland' => '13',
            'Manipur' => '14',
            'Mizoram' => '15',
            'Tripura' => '16',
            'Meghalaya' => '17',
            'Assam' => '18',
            'West Bengal' => '19',
            'Jharkhand' => '20',
            'Odisha' => '21',
            'Chhattisgarh' => '22',
            'Madhya Pradesh' => '23',
            'Gujarat' => '24',
            'Dadra and Nagar Haveli and Daman and Diu' => '26',
            'Maharashtra' => '27',
            'Karnataka' => '29',
            'Goa' => '30',
            'Lakshadweep' => '31',
            'Kerala' => '32',
            'Tamil Nadu' => '33',
            'Puducherry' => '34',
            'Andaman and Nicobar Islands' => '35',
            'Telangana' => '36',
            'Andhra Pradesh' => '37',
            'Ladakh' => '38',
        ];
    }

    /**
     * Resolve the 2-digit GST state code for an Indian state/UT name.
     */
    public static function resolveStateCode(?string $state): ?string
    {
        $normalized = strtolower(trim((string) $state));
        if ($normalized === '') {
            return null;
        }

        foreach (self::indianStateCodes() as $name => $code) {
            if (strtolower($name) === $normalized) {
                return $code;
            }
        }

        return null;
    }


    public function subscriptions()
    {
        return $this->hasMany(AdminSubscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(AdminSubscription::class)
            ->where('status', 'active')
            ->latestOfMany('id');
    }

    public function latestActiveSubscription(): ?AdminSubscription
    {
        return $this->subscriptions()
            ->where('status', 'active')
            ->latest('id')
            ->first();
    }

    public function firmLimit(): ?int
    {
        return AdminSubscription::firmLimitFor($this->latestActiveSubscription());
    }

    /**
     * Build the admin's current plan and firm-creation limit summary.
     *
     * @return array<string, mixed>
     */
    public function firmPlanSummary(int $currentFirmCount): array
    {
        $subscription = $this->latestActiveSubscription();
        $planKey = $subscription?->resolvePlanKey();
        $limit = AdminSubscription::firmLimitFor($subscription);
        $isUnlimited = $limit === null;
        $canAddFirm = $isUnlimited || $currentFirmCount < $limit;

        $planLabel = match ($planKey) {
            'basic' => 'Basic',
            'pro' => 'Pro',
            'premium' => 'Premium',
            'enterprise' => 'Enterprise (Custom)',
            default => $subscription ? ($subscription->plan_name ?: 'Active Plan') : 'No Active Plan',
        };

        $limitReachedMessage = null;
        if (!$canAddFirm) {
            $firmWord = $limit === 1 ? 'firm' : 'firms';
            $limitReachedMessage = $subscription
                ? "Your {$planLabel} plan allows up to {$limit} {$firmWord}. Please upgrade your plan to add more firms."
                : "Your account without an active subscription allows up to {$limit} {$firmWord}. Please choose a plan to add more firms.";
        }

        return [
            'subscription' => $subscription,
            'plan_key' => $planKey,
            'plan_label' => $planLabel,
            'has_active_plan' => $subscription !== null,
            'limit' => $limit,
            'current_count' => $currentFirmCount,
            'is_unlimited' => $isUnlimited,
            'can_add_firm' => $canAddFirm,
            'limit_reached_message' => $limitReachedMessage,
        ];
    }
}
