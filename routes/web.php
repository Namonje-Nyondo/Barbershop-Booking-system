<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceWebController;
use App\Http\Controllers\BookingsWebController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserWebController;
use App\Http\Controllers\AuthController;

// 1. ROOT ENTRY
Route::get('/', function () {
    return view('welcome');
});

// 2. DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index']);

// 3. BOOKINGS MANAGEMENT
Route::get('/bookingManagement', [BookingsWebController::class, 'index']);
Route::get('/bookings/create', [BookingsWebController::class, 'create']);
Route::post('/bookings/create', [BookingsWebController::class, 'store']);
Route::put('/bookings/{id}/status', [BookingsWebController::class, 'updateStatus']);
Route::delete('/bookings/{id}', [BookingsWebController::class, 'destroy']);

// 4. SERVICES CATALOG
Route::get('/analytics', [ServiceWebController::class, 'index']);
Route::post('/services', [ServiceWebController::class, 'store']);
Route::put('/services/{id}', [ServiceWebController::class, 'update']);
Route::delete('/services/{id}', [ServiceWebController::class, 'destroy']);

// --- Guest Authentication Boundaries ---
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- Protected / Authenticated Boundaries ---
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/settings', [UserWebController::class, 'edit'])->name('profile.edit');
    Route::put('/settings/update', [UserWebController::class, 'update'])->name('profile.update');
});