<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class ProductsBulkImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            DB::transaction(function () use ($row) {
                // Decode attributes (expects JSON)
                $attributes = [];
                if (!empty($row['attributes'])) {
                    $attributes = json_decode($row['attributes'], true) ?: [];
                }

                // Create product
                $product = Product::create([
                    'name'               => $row['name'] ?? null,
                    'model'              => $row['model'] ?? null,
                    'description'        => $row['description'] ?? null,
                    'category_id'        => $row['category_id'] ?? null,
                    'customer_price'     => $row['customer_price'] ?? 0,
                    'trader_price'       => $row['trader_price'] ?? 0,
                    'engine_model'       => $row['engine_model'] ?? null,
                    'engine_power'       => $row['engine_power'] ?? null,
                    'fuel_tank'          => $row['fuel_tank'] ?? null,
                    'bucket_capacity'    => $row['bucket_capacity'] ?? null,
                    'lifting_capacity'   => $row['lifting_capacity'] ?? null,
                    'digging_depth'      => $row['digging_depth'] ?? null,
                    'operating_weight'   => $row['operating_weight'] ?? null,
                    'dimensions'         => $row['dimensions'] ?? null,
                    'is_featured'        => $row['is_featured'] ?? 0,
                    'is_most_buy'        => $row['is_most_buy'] ?? 0,
                    'is_best_deal'       => $row['is_best_deal'] ?? 0,
                    'min_order_qty'      => $row['min_order_qty'] ?? 1, // 
                    'allow_quote_request'=> $row['allow_quote_request'] ?? 0, // 
                    'attributes'         => $attributes,
                ]);

                // Handle images (if provided as comma-separated file paths or URLs)
                if (!empty($row['images'])) {
                    $imagePaths = explode(',', $row['images']);
                    foreach ($imagePaths as $path) {
                        $path = trim($path);
                        if (file_exists($path)) {
                            $storagePath = Storage::disk('public')->putFile('products', new \Illuminate\Http\File($path));
                            $product->images()->create(['image_path' => $storagePath]);
                        }
                    }
                }
            });
        }
    }
}
