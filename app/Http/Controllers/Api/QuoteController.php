<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quote;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user(); // get authenticated user

        //  Only traders can request a quote
        if ($user->user_type !== 'trader') {
            return response()->json([
                'message' => 'Only traders are allowed to request a quote.'
            ], 403);
        }

        //  Validate input
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'requirements' => 'nullable|string|max:6000',
            'budget' => 'nullable|numeric|min:0',
            'quantity' => 'required|integer|min:2',
            'shipping_address' => 'nullable|string|max:255',
        ]);

        //  Create quote
        $quote = Quote::create([
            'product_id' => $request->product_id,
            'user_id' => $user->id,
            'requirements' => $request->requirements,
            'budget' => $request->budget,
            'quantity' => $request->quantity,
            'shipping_address' => $request->shipping_address,
        ]);

        return response()->json([
            'message' => 'Quote request submitted successfully.',
            'data' => $quote,
        ], 201);
    }
}
