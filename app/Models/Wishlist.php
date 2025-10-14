<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $fillable = [
        'user_id',
        'product_id'
    ];

    // Relation: Each wishlist item belongs to a product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
