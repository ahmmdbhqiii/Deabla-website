<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_id',
        'name',
        'phone',
        'product',
        'price',
        'size',
        'address',
        'payment_method',
        'status',
    ];

    protected $casts = [
        'price' => 'integer',
    ];
}
