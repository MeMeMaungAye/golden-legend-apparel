<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'payment_method',
        'bank_name',
        'account_name',
        'account_number',
        'amount',
        'deposit_date',
        'slip_image',
        'note',
        'status',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}