<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Apartment;

class ApartmentController extends Controller
{
    public function index()
    {
        $apartments = Apartment::with([
            'images',
            'reviews.user:id,name'
        ])
        ->withAvg('reviews', 'rating')
        ->withCount('reviews')
        ->where('status', 'approved')
        ->latest()
        ->get();

        return response()->json($apartments);
    }

    public function show(Apartment $apartment)
    {
        if ($apartment->status !== 'approved') {
        return response()->json([
            'message' => 'Apartment not available'
        ], 403);
    }

    return response()->json(
        $apartment->load([
            'images',
            'owner',
            'reviews.user:id,name'
        ])->loadAvg('reviews', 'rating')
    );

    }

    public function indexFiltered(Request $request)
{
    $query = Apartment::where('status', 'approved')
    ->withAvg('reviews', 'rating')
    ->withCount('reviews');

    if ($request->filled('city')) {
        $query->where('city', $request->city);
    }

    if ($request->filled('area')) {
        $query->where('area', $request->area);
    }

    if ($request->filled('min_price')) {
        $query->where('price_per_night', '>=', $request->min_price);
    }

    if ($request->filled('max_price')) {
        $query->where('price_per_night', '<=', $request->max_price);
    }

    if ($request->filled('rooms')) {
        $query->where('rooms', $request->rooms);
    }

    if ($request->filled('bathrooms')) {
        $query->where('bathrooms', $request->bathrooms);
    }

    if ($request->filled('min_rating')) {
        $query->having('reviews_avg_rating', '>=', $request->min_rating);
    }

    $apartments = $query->get();

    return response()->json([
        'count' => $apartments->count(),
        'data' => $apartments
    ]);
}

public function store(Request $request)
{
    $data = $request->validate([
        'title'           => 'required|string',
        'description'     => 'required|string',
        'price_per_night' => 'required|numeric',
        'city'            => 'required|string',
        'area'            => 'required|string',
        'rooms'           => 'required|integer|min:1',
        'bathrooms'       => 'required|integer|min:1',
        'images'          => 'required|array|min:1|max:5',
        'images.*'        => 'image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $apartment = Apartment::create([
        ...$data,
        'owner_id' => auth()->id(),
        'status'   => 'pending',
    ]);

    foreach ($request->file('images') as $image) {
        $path = $image->store('apartments', 'public');

        $apartment->images()->create([
            'image_path' => $path,
        ]);
    }

    return response()->json([
        'message'   => 'Apartment created and awaiting admin approval',
        'apartment' => $apartment,
    ], 201);
}

public function ownerApartments()
{
    $apartments = Apartment::withoutGlobalScope('approved')
        ->withAvg('reviews', 'rating')
        ->withCount('reviews')
        ->where('owner_id', auth()->id())
        ->get();

    return response()->json($apartments);
}

}
