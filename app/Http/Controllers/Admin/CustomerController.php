<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    public function index()
    {
        // Get all users with 'customer' role
        $customers = User::where('role', 'customer')->latest()->get();
        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        // Show form to create a new customer
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Create new customer
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'customer',
            'is_blocked' => false,
        ]);

        return redirect()->route('admin.customers.index')->with('success', 'Customer added successfully.');
    }

    public function block($id)
    {
        $customer = User::findOrFail($id);
        $customer->is_blocked = true;
        $customer->save();

        return redirect()->back()->with('success', 'Customer blocked successfully.');
    }

    public function unblock($id)
    {
        $customer = User::findOrFail($id);
        $customer->is_blocked = false;
        $customer->save();

        return redirect()->back()->with('success', 'Customer unblocked successfully.');
    }

    public function destroy($id)
    {
        $customer = User::findOrFail($id);
        $customer->delete();

        return redirect()->back()->with('success', 'Customer deleted successfully.');
    }
}
