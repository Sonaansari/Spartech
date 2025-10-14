<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Orders;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderStatus;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'product' => 'required|string',
            'subtotal' => 'required|numeric',
            'tax' => 'required|numeric',
            'shipping_charge' => 'required|numeric',
            'total_amount' => 'required|numeric',
            'shipping_address' => 'required|string',
        ]);

        // Order Creation
        $order = Order::create([
            'product' => $validated['product'],
            'subtotal' => $validated['subtotal'],
            'tax' => $validated['tax'],
            'shipping_charge' => $validated['shipping_charge'],
            'total_amount' => $validated['total_amount'],
            'shipping_address' => $validated['shipping_address'],
            'status' => 'pending',
        ]);
        OrderStatus::create([
            'order_id' => $order->id,
            'status' => 'Order Placed',
            'updated_at' => now()
        ]);

        return response()->json(['order_id' => $order->id, 'message' => 'Checkout successful.'], 201);
    }

    public function paymentConfirmation(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'utr' => 'required|string',
            'payment_proof' => 'nullable|file|mimes:jpg,png,pdf|max:2048'
        ]);

        $order = Order::find($validated['order_id']);
        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
            $order->payment_proof = $path;
        }
        $order->utr = $validated['utr'];
        $order->status = 'payment_confirmed';
        $order->save();

        OrderStatus::create([
            'order_id' => $order->id,
            'status' => 'Payment Confirmed',
            'updated_at' => now()
        ]);

        return response()->json(['message' => 'Payment confirmed.'], 200);
    }

    public function show($id)
    {
        $order = Order::findOrFail($id);
        return response()->json($order);
    }

    public function orderStatus($id)
    {
        $statuses = OrderStatus::where('order_id', $id)->orderBy('updated_at')->get();
        return response()->json($statuses);
    }
}
