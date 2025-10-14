<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'model',
        'description',
        'category_id',
        'customer_price',
        'trader_price',
        'is_featured',
        'is_most_buy',
        'is_best_deal',
        'engine_model',
        'engine_power',
        'fuel_tank',
        'bucket_capacity',
        'lifting_capacity',
        'digging_depth',
        'operating_weight',
        'dimensions',
        'attributes', // array, automatically cast
        'rating',
        'reviews_count',
    'min_order_qty', 'allow_quote_request'

    ];

    protected $casts = [
        'attributes' => 'array', // Laravel handles JSON encoding/decoding
    ];

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function getUrlAttribute()
{
    return $this->filename ? url('storage/app/public/products/' . $this->filename) : null;
}

}
