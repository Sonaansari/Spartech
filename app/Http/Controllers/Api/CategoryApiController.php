<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryApiController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get()->map(function ($category) {
            if ($category->icon) {
                // Generate full URL for icon
                $category->icon = url('storage/app/public/categories/' . $category->icon);
            }
            return $category;
        });

        return response()->json([
            'status' => 'success',
            'data' => $categories
        ]);
    }

    public function show($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'status' => 'error',
                'message' => 'Category not found'
            ], 404);
        }

        if ($category->icon) {
            $category->icon = url('storage/app/public/categories/' . $category->icon);
        }

        return response()->json([
            'status' => 'success',
            'data' => $category
        ]);
    }
}
