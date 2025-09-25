<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    // Step 1: Send OTP
    public function sendOtp(Request $request)
    {
        $request->validate(['phone' => 'required|digits:10']);

        $otp = rand(1000, 9999);

        // Store OTP temporarily (DB or Cache)
        $user = User::where('phone', $request->phone)->first();
        if ($user) {
            $user->otp = $otp;
            $user->save();
        } else {
            // Create temp record
            $user = User::create([
                'phone' => $request->phone,
                'otp' => $otp,
            ]);
        }

        // TODO: Integrate SMS Gateway (Twilio, Msg91, etc.)
        return response()->json(['message' => 'OTP sent', 'otp' => $otp]); // show OTP for testing
    }

    // Step 2: Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'otp' => 'required|digits:4',
        ]);

        $user = User::where('phone', $request->phone)
            ->where('otp', $request->otp)
            ->first();

        if (!$user) {
            return response()->json(['error' => 'Invalid OTP'], 401);
        }

        // Clear OTP after verification
        $user->otp = null;
        $user->save();

        // If user has no name/email → new user → ask onboarding
        if (!$user->name || !$user->email) {
            return response()->json(['onboarding_required' => true, 'phone' => $user->phone]);
        }

        // Generate JWT token
        $token = JWTAuth::fromUser($user);

        return response()->json(['token' => $token, 'user' => $user]);
    }

    // Step 3: Complete Onboarding (Signup)
    public function completeSignup(Request $request)
    {
        $request->validate([
            'phone' => 'required|digits:10',
            'name'  => 'required|string',
            'email' => 'required|email',
            'password' => 'required|min:6', 
            'role'     => 'required|in:customer,trader',
            'business_name' => 'nullable|string|max:255', // optional field
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        // If this user already has name & email, block signup
        if (!empty($user->name) && !empty($user->email)) {
            return response()->json(['message' => 'User already exists'], 409);
        }

        // Check if email already belongs to another user
        $emailExists = User::where('email', $request->email)
            ->where('id', '!=', $user->id)
            ->exists();

        if ($emailExists) {
            return response()->json(['message' => 'Email already in use'], 409);
        }

        // Otherwise, complete signup
        $user->name  = $request->name;
        $user->email = $request->email;
        $user->role     = $request->role;
        $user->password = Hash::make($request->password);
         $user->business_name = $request->business_name;
        $user->save();

        $token = JWTAuth::fromUser($user);

        return response()->json([
            'token' => $token,
            'user'  => $user
        ]);
    }




    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());

            return response()->json([
                'message' => 'Successfully logged out'
            ]);
        } catch (JWTException $e) {
            return response()->json([
                'error' => 'Failed to logout, please try again',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
