<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function index()
    {
        $quotes = Quote::with(['user', 'product'])->latest()->paginate(20);
        return view('admin.quotes.index', compact('quotes'));
    }

    public function show($id)
    {
        $quote = Quote::with(['user', 'product'])->findOrFail($id);
        return view('admin.quotes.show', compact('quote'));
    }
}
