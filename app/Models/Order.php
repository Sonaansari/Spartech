<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['product', 'subtotal', 'tax', 'shipping_charge', 'total_amount', 'shipping_address', 'payment_proof', 'utr', 'status'];
}
