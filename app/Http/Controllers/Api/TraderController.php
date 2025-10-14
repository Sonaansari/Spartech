<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TraderDocument;

class TraderController extends Controller
{
//    public function uploadTraderDocs(Request $request)
// {
//     $request->validate([
//         'aadhar_no'   => 'required|string',
//         'pan_no'      => 'required|string',
//         'gst_no'      => 'nullable|string',
//         'aadhar_file' => 'required|file|mimes:jpg,png,pdf|max:2048',
//         'pan_file'    => 'required|file|mimes:jpg,png,pdf|max:2048',
//         'gst_file'    => 'nullable|file|mimes:jpg,png,pdf|max:2048',
//     ]);

//     $aadharPath = $request->file('aadhar_file')->store('traders/aadhar', 'public');
//     $panPath    = $request->file('pan_file')->store('traders/pan', 'public');
//     $gstPath    = $request->hasFile('gst_file') 
//                     ? $request->file('gst_file')->store('traders/gst', 'public') 
//                     : null;
                    

//                      // --- Aadhaar file ---
//     $aadharFile = $request->file('aadhar_file');
//     $aadharName = $aadharFile->getClientOriginalName(); // add timestamp to avoid conflicts
//     $aadharFile->storeAs('traders/aadhar', $aadharName, 'public');

//     // --- PAN file ---
//     $panFile = $request->file('pan_file');
//     $panName = $panFile->getClientOriginalName();
//     $panFile->storeAs('traders/pan', $panName, 'public');

//     // --- GST file (optional) ---
//     $gstName = null;
//     if ($request->hasFile('gst_file')) {
//         $gstFile = $request->file('gst_file');
//         $gstName = $gstFile->getClientOriginalName();
//         $gstFile->storeAs('traders/gst', $gstName, 'public');
//     }

//     $userId = auth()->id();

//     if (!$userId) {
//         return response()->json([
//             'status' => 'error',
//             'message' => 'Unauthorized. Please login again.'
//         ], 401);
//     }
//     $docs = TraderDocument::create([
//         'user_id'     => $userId,
//         'aadhar_no'   => $request->aadhar_no,
//         'pan_no'      => $request->pan_no,
//         'gst_no'      => $request->gst_no,
//         'aadhar_file' => $aadharName,
//         'pan_file'    => $panName,
//         'gst_file'    => $gstName,
//         'status'      => 'pending'
//     ]);

//     return response()->json([
//         'status'    => 'success',
//         'documents' => $docs
//     ]);
// }


public function uploadTraderDocs(Request $request)
{
    $request->validate([
        'aadhar_no'   => 'nullable|string',
        'pan_no'      => 'nullable|string',
        'gst_no'      => 'nullable|string',
        'aadhar_file' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
        'pan_file'    => 'nullable|file|mimes:jpg,png,pdf|max:2048',
        'gst_file'    => 'nullable|file|mimes:jpg,png,pdf|max:2048',
    ]);

    $userId = auth()->id();

    if (!$userId) {
        return response()->json([
            'status' => 'error',
            'message' => 'Unauthorized. Please login again.'
        ], 401);
    }

    // Find existing record or create new
    $docs = TraderDocument::firstOrNew(['user_id' => $userId]);

    // Always assign document numbers from request (even if files are missing)
    $docs->aadhar_no = $request->aadhar_no;
    $docs->pan_no    = $request->pan_no;
    $docs->gst_no    = $request->gst_no;

    // Handle files if uploaded
    if ($request->hasFile('aadhar_file')) {
        $aadharFile  = $request->file('aadhar_file');
        $aadharName  = time().'_'.$aadharFile->getClientOriginalName();
        $aadharFile->storeAs('traders/aadhar', $aadharName, 'public');
        $docs->aadhar_file = $aadharName;
    }

    if ($request->hasFile('pan_file')) {
        $panFile  = $request->file('pan_file');
        $panName  = time().'_'.$panFile->getClientOriginalName();
        $panFile->storeAs('traders/pan', $panName, 'public');
        $docs->pan_file = $panName;
    }

    if ($request->hasFile('gst_file')) {
        $gstFile  = $request->file('gst_file');
        $gstName  = time().'_'.$gstFile->getClientOriginalName();
        $gstFile->storeAs('traders/gst', $gstName, 'public');
        $docs->gst_file = $gstName;
    }

    // Always set status
    $docs->status = 'pending';

    // Save the record
    $docs->save();

    return response()->json([
        'status'    => 'success',
        'documents' => $docs
    ]);
}


}

