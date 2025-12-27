<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate(
            [
                'phone_number' => 'required|string|unique:users,phone_number',
                'role' => 'required|in:owner,tenant',
            ],
            [
                'phone_number.unique' => 'Phone number already exist',
                'phone_number.required' => 'Phone number required',
            ]);

        $user = User::create([
            'phone_number' => $data['phone_number'],
            'role' => $data['role'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Account created successfully. Waiting for admin approval.',
            'user_id' => $user->id,
        ], 201);
    }

    public function login(Request $request)
{
    $data = $request->validate([
        'phone_number' => 'required|string|exists:users,phone_number',
    ]);

    $user = User::where('phone_number', $data['phone_number'])->first();

    if ($user->status !== 'approved') {
        return response()->json([
            'message' => 'Account is not approved yet'
        ], 403);
    }

    $token = $user->createToken('mobile')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user' => $user,
    ]);
}

public function logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();

    return response()->json([
        'message' => 'Logged out successfully'
    ]);
}

}
