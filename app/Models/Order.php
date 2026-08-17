<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email', 
        'customer_phone', 
        'delivery_address',
        'cart_items',
        'subtotal', 
        'status'
    ];

    protected $casts =[
        'cart_items'=>'array'
    ];
}
