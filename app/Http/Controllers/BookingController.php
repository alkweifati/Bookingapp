<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function store(Request $request)
{
    $data = $request->validate([
        'apartment_id' => 'required|exists:apartments,id',
        'start_date'   => 'required|date|after_or_equal:today',
        'end_date'     => 'required|date|after:start_date',
        'status' => 'pending',
    ]);

    $hasConflict = Booking::where('apartment_id', $data['apartment_id'])
        ->where('status', 'approved')
        ->where(function ($query) use ($data) {
            $query->where('start_date', '<=', $data['end_date'])
                  ->where('end_date', '>=', $data['start_date']);
        })
        ->exists();

    if ($hasConflict) {
        return response()->json([
            'message' => 'Apartment already booked for this period'
        ], 409);
    }

    $booking = Booking::create([
        'user_id'      => auth()->id(),
        'apartment_id' => $data['apartment_id'],
        'start_date'   => $data['start_date'],
        'end_date'     => $data['end_date'],
    ]);

    return response()->json([
        'message' => 'Booking created successfully',
        'booking' => $booking
    ], 201);
}

public function destroy(Booking $booking)
{
    if ($booking->user_id !== auth()->id()) {
        return response()->json([
            'message' => 'Unauthorized'
        ], 403);
    }

    $booking->update([
        'status' => 'cancelled'
    ]);

    return response()->json([
        'message' => 'Booking cancelled successfully'
    ]);
}

public function update(Booking $booking, Request $request)
{
    if ($booking->user_id !== auth()->id()) {
        return response()->json([
            'message' => 'Unauthorized'
        ], 403);
    }

    $data = $request->validate([
        'start_date' => 'required|date|after_or_equal:today',
        'end_date'   => 'required|date|after:start_date',
    ]);

    $hasConflict = Booking::where('apartment_id', $booking->apartment_id)
        ->where('id', '!=', $booking->id)
        ->where(function ($query) use ($data) {
            $query->where('start_date', '<', $data['end_date'])
                  ->where('end_date', '>', $data['start_date']);
        })
        ->exists();

    if ($hasConflict) {
        return response()->json([
            'message' => 'Apartment already booked for this period'
        ], 409);
    }

    $booking->update($data);

    return response()->json([
        'message' => 'Booking updated successfully',
        'booking' => $booking
    ]);
}

public function myBookings()
{
    $bookings = Booking::where('user_id', auth()->id())
        ->orderBy('start_date', 'desc')
        ->get();

    return response()->json([
        'bookings' => $bookings
    ]);
}

public function ownerRequests()
{
    $bookings = Booking::where('status', 'pending')
        ->whereHas('apartment', function ($query) {
            $query->where('owner_id', auth()->id());
        })
        ->with(['apartment', 'user'])
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'requests' => $bookings
    ]);
}

public function approve(Booking $booking)
{
    if ($booking->status !== 'pending') {
        return response()->json([
            'message' => 'Booking is not pending'
        ], 400);
    }

    if ($booking->apartment->owner_id !== auth()->id()) {
        return response()->json([
            'message' => 'Unauthorized'
        ], 403);
    }

    $hasConflict = Booking::where('apartment_id', $booking->apartment_id)
        ->where('status', 'approved')
        ->where('id', '!=', $booking->id)
        ->where(function ($query) use ($booking) {
            $query->where('start_date', '<', $booking->end_date)
                  ->where('end_date', '>', $booking->start_date);
        })
        ->exists();

    if ($hasConflict) {
        return response()->json([
            'message' => 'Booking conflicts with an approved booking'
        ], 409);
    }

    $booking->update([
        'status' => 'approved'
    ]);

    return response()->json([
        'message' => 'Booking approved successfully',
        'booking' => $booking
    ]);
}

public function reject(Booking $booking)
{
    if ($booking->status !== 'pending') {
        return response()->json([
            'message' => 'Booking is not pending'
        ], 400);
    }

    if ($booking->apartment->owner_id !== auth()->id()) {
        return response()->json([
            'message' => 'Unauthorized'
        ], 403);
    }

    $booking->update([
        'status' => 'rejected'
    ]);

    return response()->json([
        'message' => 'Booking rejected'
    ]);
}

}
