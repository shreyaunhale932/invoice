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


    public function subscriptions()
    {
        return $this->hasMany(AdminSubscription::class);
    }

    public function activeSubscription()
    {
        return $this->hasOne(AdminSubscription::class)
            ->where('status', 'active');
    }
}
