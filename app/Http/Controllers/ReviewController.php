<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request, $apartmentId)
{
    $request->validate([
        'rating'  => 'required|integer|min:1|max:5',
        'comment' => 'nullable|string',
    ]);

    $hasBooking = Booking::where('user_id', auth()->id())
        ->where('apartment_id', $apartmentId)
        ->where('status', 'approved')
        ->exists();

    if (!$hasBooking) {
        return response()->json([
            'message' => 'You can only review apartments you stayed in'
        ], 403);
    }

    $review = Review::create([
        'user_id'      => auth()->id(),
        'apartment_id' => $apartmentId,
        'rating'       => $request->rating,
        'comment'      => $request->comment,
    ]);

    return response()->json([
        'message' => 'Review submitted successfully',
        'review'  => $review,
    ], 201);
}

}
