<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    public function pending()
    {
        return response()->json(
            User::where('status', 'pending')->get()
        );
    }

    public function approve($id)
{
    $user = User::findOrFail($id);

    $user->update([
        'status' => 'approved',
    ]);

    return response()->json([
        'message' => 'User approved successfully',
    ]);
}

public function reject($id)
{
    $user = User::findOrFail($id);

    $user->update([
        'status' => 'rejected',
    ]);

    return response()->json([
        'message' => 'User rejected',
    ]);
}


}
