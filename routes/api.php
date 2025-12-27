<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminApartmentController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ReviewController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/profile', [ProfileController::class, 'store']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])
->middleware('auth:sanctum');

Route::get('/apartments', [ApartmentController::class, 'index']);
Route::get('/apartments/{apartment}', [ApartmentController::class, 'show']);
Route::get('/apartments', [ApartmentController::class, 'indexFiltered']);

Route::middleware('auth:sanctum')
->post('/bookings', [BookingController::class, 'store']);

Route::middleware('auth:sanctum')
    ->delete('/bookings/{booking}', [BookingController::class, 'destroy']);

Route::middleware('auth:sanctum')
    ->put('/bookings/{booking}', [BookingController::class, 'update']);

Route::middleware('auth:sanctum')
    ->get('/my-bookings', [BookingController::class, 'myBookings']);

Route::middleware('auth:sanctum')
    ->get('/owner/booking-requests', [BookingController::class, 'ownerRequests']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/owner/bookings/{booking}/approve', [BookingController::class, 'approve']);

    Route::post('/owner/bookings/{booking}/reject', [BookingController::class, 'reject']);

});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/owner/createapartment', [ApartmentController::class, 'store']);
});

Route::middleware('auth:sanctum')->get(
    '/owner/apartments',
    [ApartmentController::class, 'ownerApartments']
);

Route::post('/admin/login', [AdminAuthController::class, 'login']);

Route::prefix('admin')
    ->middleware('admin')
    ->group(function () {

        Route::get('/users/pending', [AdminUserController::class, 'pending']);
        Route::post('/users/{id}/approve', [AdminUserController::class, 'approve']);
        Route::post('/users/{id}/reject', [AdminUserController::class, 'reject']);

        Route::get('/apartments/pending', [AdminApartmentController::class, 'pending']);
        Route::post('/apartments/{id}/approve', [AdminApartmentController::class, 'approve']);
        Route::post('/apartments/{id}/reject', [AdminApartmentController::class, 'reject']);
    });

    Route::middleware('auth:sanctum')->group(function () {
    Route::post('/apartments/{id}/reviews', [ReviewController::class, 'store']);
});
