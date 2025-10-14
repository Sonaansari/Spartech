<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::with('images')->get()->map(function($product) {
            return [
                'name'                 => $product->name,
                'model'                => $product->model ?? '',
                'description'          => $product->description ?? '',
                'category_id'          => $product->category_id,
                'customer_price'       => $product->customer_price,
                'trader_price'         => $product->trader_price,
                'engine_model'         => $product->engine_model,
                'engine_power'         => $product->engine_power,
                'fuel_tank'            => $product->fuel_tank,
                'bucket_capacity'      => $product->bucket_capacity,
                'lifting_capacity'     => $product->lifting_capacity,
                'digging_depth'        => $product->digging_depth,
                'operating_weight'     => $product->operating_weight,
                'dimensions'           => $product->dimensions,
                'is_featured'          => $product->is_featured,
                'is_most_buy'          => $product->is_most_buy,
                'is_best_deal'         => $product->is_best_deal,
                'min_order_qty'        => $product->min_order_qty,          // 
                'allow_quote_request'  => $product->allow_quote_request,    // 
                'attributes'           => json_encode($product->attributes),
                'images'               => $product->images->pluck('image_path')->implode(','),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'name', 'model', 'description', 'category_id', 'customer_price', 'trader_price',
            'engine_model', 'engine_power', 'fuel_tank', 'bucket_capacity', 'lifting_capacity',
            'digging_depth', 'operating_weight', 'dimensions', 'is_featured', 'is_most_buy',
            'is_best_deal', 'min_order_qty', 'allow_quote_request', 'attributes', 'images' //  added
        ];
    }
}
