<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductApiController extends Controller
{
    // GET /api/products
    public function index()
    {
        $products = Product::with('images')->latest()->get()->map(function ($product) {
            if ($product->images) {
                $product->images->transform(function ($image) {
                    // Use correct column 'image_path'
                    $image->url = $image->image_path ? url('storage/app/public/' . $image->image_path) : null;
                    return $image;
                });
            }
            return $product;
        });

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    // GET /api/products/{id}
    public function show($id)
    {
        $product = Product::with('images')->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        if ($product->images) {
            $product->images->transform(function ($image) {
                $image->url = $image->image_path ? url('storage/app/public/' . $image->image_path) : null;
                return $image;
            });
        }

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }
}
