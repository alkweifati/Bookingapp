<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',

            'first_name' => 'required|string',
            'last_name'  => 'required|string',
            'birth_date' => 'required|date',

            'avatar'   => 'required|image',
            'identity' => 'required|image',
        ]);

        $avatarPath = $request->file('avatar')->store('avatars', 'public');
        $identityPath = $request->file('identity')->store('identities', 'public');

        $profile = Profile::create([
            'user_id' => $data['user_id'],
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'birth_date' => $data['birth_date'],
            'avatar_path' => $avatarPath,
            'identity_path' => $identityPath,
        ]);

        return response()->json([
            'message' => 'Profile created successfully',
            'profile' => $profile,
        ], 201);
    }
}

