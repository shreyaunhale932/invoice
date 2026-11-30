<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoRequest extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'business_name',
        'source',
        'message',
        'status',
    ];
}
