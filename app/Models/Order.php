<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'recipient_name',
        'phone',
        'shipping_address',
        'payment_method',
        'total_amount',
        'status',
        'note',
    ];

    public function items()
{
    return $this->hasMany(OrderItem::class);
}

public function payment()
{
    return $this->hasOne(Payment::class);
}
}

