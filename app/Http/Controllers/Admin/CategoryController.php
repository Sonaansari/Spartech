<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::latest()->get();
        return view('admin.category',compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,svg,gif|max:2048',
        ]);

        $iconPath = null;
            $iconName = null;
            if ($request->hasFile('icon')) {
                $iconPath = $request->file('icon')->store('categories', 'public');
                $iconName = basename($iconPath);
            }

        $category = Category::create([
            'name' => $request->name,
            'icon' => $iconName,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Category added successfully!',
            'category' => $category
        ]);
    }


    public function destroy($id)
    {
        try {
            $category = category::findOrFail($id);

            // Delete icon if exists
            if ($category->icon && Storage::disk('public')->exists('categories/'.$category->icon)) {
                Storage::disk('public')->delete('categories/'.$category->icon);
            }

            $category->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Category deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Deletion failed: ' . $e->getMessage()
            ], 500);
        }
    }


    public function update(Request $request, $id)
{
    try {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
        ]);

        $category = Category::findOrFail($id);

        // update name
        $category->name = $request->name;

        // if new icon uploaded
        if ($request->hasFile('icon')) {
            // delete old
            if ($category->icon && Storage::disk('public')->exists('categories/' . $category->icon)) {
                Storage::disk('public')->delete('categories/' . $category->icon);
            }

            // store new
            $path = $request->file('icon')->store('categories', 'public');
            $category->icon = basename($path);
        }

        $category->save();

        return response()->json([
            'status' => 'success',
            'message' => 'category updated successfully!',
            'data' => $category
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Update failed: ' . $e->getMessage()
        ], 500);
    }
}
}
