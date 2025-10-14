<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TraderDocument; // Assuming your trader table
use Illuminate\Http\Request;

class TraderController extends Controller
{
    // Show all new traders (status = pending)
    public function newTraders()
    {

        $traders = TraderDocument::where('status', 'pending')
            ->with('user')
            ->get();

        return view('admin.traders.new', compact('traders'));
    }

    // Show all verified traders (status = approved)
    public function verifiedTraders()
    {

        $traders = TraderDocument::where('status', 'approved')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();


        return view('admin.traders.verified', compact('traders'));
    }


    // Verify a trader
    public function verifyTrader($id)
    {
        $trader = TraderDocument::findOrFail($id);
        $trader->status = 'approved';
        $trader->save();

        return redirect()->back()->with('success', 'Trader verified successfully.');
    }
}
