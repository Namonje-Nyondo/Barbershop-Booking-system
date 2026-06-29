<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookingsController;
use App\Http\Controllers\Api\UsersController;
use App\Http\Controllers\Api\ServicesController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Authentication routes
Route::post('/register', [UsersController::class, 'register']);
Route::post('/login', [UsersController::class, 'login']);
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Service routes
Route::get('/services', [ServicesController::class, 'index']);
Route::post('/services', [ServicesController::class, 'store']);
Route::put('/services/{id}', [ServicesController::class, 'update']);
Route::delete('/services/{id}', [ServicesController::class, 'destroy']);

// Booking routes
Route::get('/bookings/create', [BookingsController::class, 'create'])->name('api.bookings.create');
Route::get('/bookings', [BookingsController::class, 'index']);
Route::post('/bookings', [BookingsController::class, 'store']);
Route::put('/bookings/{id}', [BookingsController::class, 'update']);
Route::delete('/bookings/{id}', [BookingsController::class, 'destroy']);
use App\Http\Controllers\Api\PaymentController;

// Payment routes
Route::post('/payments/initiate', [PaymentController::class, 'initiate']);
Route::match(['get', 'post'], '/payments/callback', [PaymentController::class, 'callback']);
Route::post('/payments/status', [PaymentController::class, 'checkStatus']);