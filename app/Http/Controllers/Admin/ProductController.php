<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\Attribute;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsBulkImport;
use App\Exports\ProductsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /** Show all products */
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }


    public function bulkImportForm()
    {
        return view('admin.products.bulk-import');
    }

    // Handle import
    public function bulkImport(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx',
        ]);

        Excel::import(new ProductsBulkImport, $request->file('file'));

        return redirect()->route('admin.products.index')
            ->with('success', '✅ Products imported successfully!');
    }


    public function bulkExport()
    {
        return Excel::download(new ProductsExport, 'products_export.xlsx');
    }

    /** Show create form */
    public function create()
    {
        $categories = Category::all();
        $attributes = Attribute::all();
        return view('admin.products.create', compact('categories', 'attributes'));
    }

    /** Store new product */
    public function store(Request $request)
    {
        
        // dd($request->all());
        
        // Validate request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'customer_price' => 'required|numeric',
            'trader_price' => 'required|numeric',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Format attributes (keep array structure)
        $formattedAttributes = [];
        if ($request->filled('attributes')) {
            foreach ($request->input('attributes') as $attributeId => $valueIds) {
                $formattedAttributes[$attributeId] = $valueIds;
            }
        }

        // Create product
        $product = Product::create([
            'name' => $request->name,
            'model' => $request->model,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'customer_price' => $request->customer_price,
            'trader_price' => $request->trader_price,

            'is_featured' => $request->boolean('is_featured'),
            'is_most_buy' => $request->boolean('is_most_buy'),
            'is_best_deal' => $request->boolean('is_best_deal'),

            'engine_model' => $request->engine_model,
            'engine_power' => $request->engine_power,
            'fuel_tank' => $request->fuel_tank,
            'bucket_capacity' => $request->bucket_capacity,
            'lifting_capacity' => $request->lifting_capacity,
            'digging_depth' => $request->digging_depth,
            'operating_weight' => $request->operating_weight,
            'dimensions' => $request->dimensions,

            // 🆕 New Fields
            'min_order_qty' => $request->input('min_order_qty', 1),
            'allow_quote_request' => $request->has('allow_quote_request'),

            'attributes' => $formattedAttributes, // cast to JSON automatically
        ]);

        // Save multiple images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', '✅ Product added successfully!');
    }

    /** Edit product */
   public function edit($id)
{
    $product = Product::findOrFail($id);
    $categories = Category::all();
    
    

    // Cast attribute values as array
  $attributes = Attribute::all()->map(function($attr) {
      
     
    return [
        'id' => $attr->id,
        'name' => $attr->name,
        'values' => $attr->values ?? [], // DO NOT json_decode
    ];
    
    //  dd($attributes);
    //   exit;
});


    $productAttributes = is_array($product->attributes)
    ? $product->attributes
    : json_decode($product->attributes ?? '{}', true);


    return view('admin.products.edit', compact('product', 'categories', 'attributes', 'productAttributes'));
}


    /** Update product */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'           => 'required|string|max:255',
            'category_id'    => 'required|exists:categories,id',
            'customer_price' => 'required|numeric|min:0',
            'trader_price'   => 'required|numeric|min:0',
            'images.*'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $formattedAttributes = [];
        if ($request->filled('attributes')) {
            foreach ($request->input('attributes') as $attributeId => $valueIds) {
                $formattedAttributes[$attributeId] = $valueIds;
            }
        }

        $data = $request->only([
            'name',
            'model',
            'description',
            'category_id',
            'customer_price',
            'trader_price',
            'engine_model',
            'engine_power',
            'fuel_tank',
            'bucket_capacity',
            'lifting_capacity',
            'digging_depth',
            'operating_weight',
            'dimensions',
            'is_featured',
            'is_most_buy',
            'is_best_deal',
        ]);

        // 🆕 Add new fields
        $data['min_order_qty'] = $request->input('min_order_qty', 1);
        $data['allow_quote_request'] = $request->has('allow_quote_request');
        $data['attributes'] = $formattedAttributes;

        $product->update($data);


        // Save new images if uploaded
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                $product->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', '✅ Product updated successfully!');
    }

    /** Delete product */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // delete stored images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', '🗑️ Product deleted successfully!');
    }
  public function deleteImage($id)
{
    $image = ProductImage::find($id);
    if (!$image) {
        return response()->json(['status' => false, 'message' => 'Image not found'], 404);
    }

    // Delete physical file
    if (Storage::exists('public/' . $image->image_path)) {
        Storage::delete('public/' . $image->image_path);
    }

    // Delete record
    $image->delete();

    return response()->json(['status' => true, 'message' => 'Image deleted successfully']);
}
}
