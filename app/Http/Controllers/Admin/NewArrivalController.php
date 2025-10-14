<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewArrival;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewArrivalController extends Controller
{
    public function index()
    {
        $newArrivals = NewArrival::with('product')->latest()->paginate(10);
        return view('admin.new_arrivals.index', compact('newArrivals'));
    }

    public function create()
    {
        $products = Product::select('id', 'name')->get();
        return view('admin.new_arrivals.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id'  => 'required|exists:products,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link'        => 'nullable|url',
        ]);

        $data = $request->only(['product_id', 'title', 'description', 'link']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('new_arrivals', 'public');
        }

        NewArrival::create($data);

        return redirect()->route('admin.new-arrivals.index')
            ->with('success', 'New arrival added successfully.');
    }

    public function edit($id)
    {
        $newArrival = NewArrival::findOrFail($id);
        $products = Product::select('id', 'name')->get();
        return view('admin.new_arrivals.edit', compact('newArrival', 'products'));
    }

    public function update(Request $request, $id)
    {
        $newArrival = NewArrival::findOrFail($id);

        $request->validate([
            'product_id'  => 'required|exists:products,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'link'        => 'nullable|url',
        ]);

        $data = $request->only(['product_id', 'title', 'description', 'link']);

        if ($request->hasFile('image')) {
            if ($newArrival->image && Storage::disk('public')->exists($newArrival->image)) {
                Storage::disk('public')->delete($newArrival->image);
            }

            $data['image'] = $request->file('image')->store('new_arrivals', 'public');
        }

        $newArrival->update($data);

        return redirect()->route('admin.new-arrivals.index')
            ->with('success', 'New arrival updated successfully.');
    }

    public function destroy($id)
    {
        $newArrival = NewArrival::findOrFail($id);

        if ($newArrival->image && Storage::disk('public')->exists($newArrival->image)) {
            Storage::disk('public')->delete($newArrival->image);
        }

        $newArrival->delete();

        return redirect()->route('admin.new-arrivals.index')
            ->with('success', 'New arrival deleted successfully.');
    }
}
