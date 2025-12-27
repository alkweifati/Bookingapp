<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Apartment;

class AdminApartmentController extends Controller
{
    public function pending()
{
    return response()->json(
        Apartment::withoutGlobalScopes()
            ->where('status', 'pending')
            ->get()
    );
}

public function approve($id)
{
    $apartment = Apartment::withoutGlobalScopes()->findOrFail($id);


    $apartment->update([
        'status' => 'approved',
    ]);

    return response()->json([
        'message' => 'Apartment approved successfully',
    ]);
}

public function reject($id)
{
    $apartment = Apartment::withoutGlobalScopes()->findOrFail($id);


    $apartment->update([
        'status' => 'rejected',
    ]);

    return response()->json([
        'message' => 'Apartment rejected',
    ]);
}

}
