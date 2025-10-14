<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Database\QueryException;
use Exception;

class AuthController  extends Controller
{
    // Step 1: Send OTP
    public function sendOtp(Request $request)
    {
        try {
            $request->validate(['phone' => 'required|digits:10']);

            $otp = rand(1000, 9999);

            $user = User::where('phone', $request->phone)->first();

            if ($user) {
                $user->otp = $otp;
                $user->save();
            } else {
                $user = User::create([
                    'phone' => $request->phone,
                    'otp'   => $otp,
                ]);
            }

            //  Integrate SMS gateway
            return response()->json([
                'message' => 'OTP sent successfully',
                'otp'     => $otp
            ], 200);

        } catch (QueryException $e) {
            return response()->json([
                'error'   => 'Database error while sending OTP',
                'details' => $e->getMessage()
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error'   => 'Failed to send OTP',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    // Step 2: Verify OTP
    public function verifyOtp(Request $request)
    {
        try {
            $request->validate([
                'phone' => 'required|digits:10',
                'otp'   => 'required|digits:4',
            ]);

            $user = User::where('phone', $request->phone)
                        ->where('otp', $request->otp)
                        ->first();

            if (!$user) {
                return response()->json([
                    'error' => 'Invalid OTP or phone number'
                ], 401);
            }

            $user->otp = null;
            $user->save();

            if (!$user->name || !$user->email) {
                return response()->json([
                    'onboarding_required' => true,
                    'phone' => $user->phone
                ], 200);
            }

            $token = JWTAuth::fromUser($user);

            return response()->json([
                'token' => $token,
                'user'  => $user
            ], 200);

        } catch (QueryException $e) {
            return response()->json([
                'error'   => 'Database error while verifying OTP',
                'details' => $e->getMessage()
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error'   => 'Failed to verify OTP',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    // Step 3: Complete Signup
    public function completeSignup(Request $request)
    {
        try {
            $request->validate([
                'phone' => 'required|digits:10',
                'name'  => 'required|string',
                'email' => 'required|email',
                'password' => 'required|min:6',
                'role' => 'required|in:customer,trader',
                'business_name' => 'nullable|string|max:255',
            ]);

            $user = User::where('phone', $request->phone)->first();

            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }

            if (!empty($user->name) && !empty($user->email)) {
                return response()->json(['message' => 'User already exists'], 409);
            }

            $emailExists = User::where('email', $request->email)
                               ->where('id', '!=', $user->id)
                               ->exists();

            if ($emailExists) {
                return response()->json(['message' => 'Email already in use'], 409);
            }

            $user->name = $request->name;
            $user->email = $request->email;
            $user->role = $request->role;
            $user->password = Hash::make($request->password);
            $user->business_name = $request->business_name;
            $user->save();

            $token = JWTAuth::fromUser($user);

            return response()->json([
                'token' => $token,
                'user'  => $user
            ], 201);

        } catch (QueryException $e) {
            return response()->json([
                'error'   => 'Database error during signup',
                'details' => $e->getMessage()
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error'   => 'Signup failed',
                'details' => $e->getMessage()
            ], 500);
        }
    }


    //Login
    // Login
public function login(Request $request)
{
    try {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid phone number or password',
            ], 401);
        }

        // create JWT token
        $token = JWTAuth::fromUser($user);

        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => $user
        ], 200);

    } catch (QueryException $e) {
        return response()->json([
            'error' => 'Database error during login',
            'details' => $e->getMessage()
        ], 500);
    } catch (Exception $e) {
        return response()->json([
            'error' => 'Login failed',
            'details' => $e->getMessage()
        ], 500);
    }
}


    // Logout
    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());

            return response()->json([
                'message' => 'Successfully logged out'
            ], 200);

        } catch (JWTException $e) {
            return response()->json([
                'error' => 'Failed to logout, please try again',
                'details' => $e->getMessage()
            ], 500);
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Unexpected error during logout',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
