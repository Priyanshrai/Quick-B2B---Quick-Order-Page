<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderCancellation extends Model
{
    protected $fillable = [
        'order_id',
        'order_name',
        'date',
        'customer_email',
        'products',
        'price',
        'refund_status',
        'order_status',
        'reason',
    ];

    protected $casts = [
        'products' => 'array',
        'date' => 'datetime',
    ];
}
