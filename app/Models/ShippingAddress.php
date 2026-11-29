<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingAddress extends Model
{
    protected $fillable = [
        'user_id',
        'recipient_name',
        'phone',
        'city',
        'township',
        'street_address',
        'postal_code',
        'is_default',
    ];
}