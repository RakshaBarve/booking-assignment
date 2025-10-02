<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

// Home
Route::get('/', function () { return view('welcome'); });

// Auth
Route::get('register', [AuthController::class,'showRegisterForm'])->name('register');
Route::post('register', [AuthController::class,'register']);

Route::get('login', [AuthController::class,'showLoginForm'])->name('login');
Route::post('login', [AuthController::class,'login']);

Route::post('logout', [AuthController::class,'logout'])->name('logout');

// Email verification
Route::get('/verify-email/{id}/{hash}', [AuthController::class,'verifyEmail'])
    ->middleware(['auth','signed'])
    ->name('verify.email');

// Booking routes
Route::middleware(['auth','verified'])->group(function() {
    Route::get('booking', [BookingController::class,'showForm'])->name('booking.form');
    Route::post('booking', [BookingController::class,'submitBooking'])->name('booking.submit');
});
