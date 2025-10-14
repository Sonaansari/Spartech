<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UpiAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Exception;

class UpiAccountController extends Controller
{
    public function index()
    {
        try {
            $accounts = UpiAccount::latest()->get();
            return view('admin.upi_accounts.index', compact('accounts'));
        } catch (Exception $e) {
            Log::error('Error fetching UPI accounts: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to load UPI accounts.');
        }
    }

    public function create()
    {
        try {
            return view('admin.upi_accounts.create');
        } catch (Exception $e) {
            Log::error('Error loading create UPI account form: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to load create form.');
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'upi_id' => 'nullable|string|max:255',
                'qr_code' => 'nullable|image|max:2048',
            ]);

            $data = $request->only('upi_id');

            if ($request->hasFile('qr_code')) {
                $data['qr_code'] = $request->file('qr_code')->store('qr_codes', 'public');
            }

            UpiAccount::create($data);

            return redirect()->route('admin.upi-accounts.index')
                ->with('success', 'UPI/QR account added successfully.');
        } catch (Exception $e) {
            Log::error('Error creating UPI account: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to create UPI account. Please try again.');
        }
    }

    public function edit(UpiAccount $upiAccount)
    {
        try {
            return view('admin.upi_accounts.edit', compact('upiAccount'));
        } catch (Exception $e) {
            Log::error('Error loading edit UPI account form: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to load edit form.');
        }
    }

    public function update(Request $request, UpiAccount $upiAccount)
    {
        try {
            $request->validate([
                'upi_id' => 'nullable|string|max:255',
                'qr_code' => 'nullable|image|max:2048',
            ]);

            $data = $request->except('_token', '_method');

            if ($request->hasFile('qr_code')) {
                if ($upiAccount->qr_code) {
                    Storage::disk('public')->delete($upiAccount->qr_code);
                }
                $data['qr_code'] = $request->file('qr_code')->store('qr_codes', 'public');
            }

            $upiAccount->update($data);

            return redirect()->route('admin.upi-accounts.index')
                ->with('success', 'UPI/QR account updated successfully.');
        } catch (Exception $e) {
            Log::error('Error updating UPI account (ID: ' . $upiAccount->id . '): ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update UPI account.');
        }
    }

    public function destroy(UpiAccount $upiAccount)
    {
        try {
            if ($upiAccount->qr_code) {
                Storage::disk('public')->delete($upiAccount->qr_code);
            }
            $upiAccount->delete();

            return redirect()->route('admin.upi-accounts.index')
                ->with('success', 'UPI/QR account deleted successfully.');
        } catch (Exception $e) {
            Log::error('Error deleting UPI account (ID: ' . $upiAccount->id . '): ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete UPI account.');
        }
    }

    public function toggleStatus(UpiAccount $upiAccount)
    {
        try {
            $upiAccount->is_active = !$upiAccount->is_active;
            $upiAccount->save();

            return redirect()->back()->with('success', 'UPI/QR account status updated.');
        } catch (Exception $e) {
            Log::error('Error toggling status for UPI account (ID: ' . $upiAccount->id . '): ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to update account status.');
        }
    }
}
