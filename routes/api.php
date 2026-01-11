<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ApiStaffController;
use App\Http\Controllers\ApiServiceController;
use App\Http\Controllers\ApiCustomerController;
use App\Http\Controllers\ApiReservationController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

//-------------------------------- AUTH ----------------------------------------------------
Route::prefix('auth')->group(function () {
    Route::post('/', [ApiAuthController::class, 'authenticate']);
    Route::post('/register', [ApiAuthController::class, 'store']);
    Route::get('/token', [ApiAuthController::class, 'token'])->middleware('auth:sanctum');
    Route::post('/logout', [ApiAuthController::class, 'logout'])->middleware('auth:sanctum');
});

//-------------------------------- CUSTOMERS -------------------------------------------------
Route::prefix('customers')->middleware('auth:sanctum')->group(function () {
    Route::get('/{id}', [ApiCustomerController::class, 'getData']);
});

//-------------------------------- SERVICES -------------------------------------------------
Route::prefix('services')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [ApiServiceController::class, 'getData']);
    Route::get('/{id}', [ApiServiceController::class, 'getDataById']);
});

//-------------------------------- STAFF -------------------------------------------------
Route::prefix('staff')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [ApiStaffController::class, 'getData']);
    Route::get('/transactions', [ApiStaffController::class, 'countStaffTransactions']);
    Route::get('/{id}', [ApiStaffController::class, 'getDataById']);
});

//-------------------------------- RESERVATIONS -------------------------------------------------
Route::prefix('reservations')->middleware('auth:sanctum')->group(function () {
    Route::get('/available', [ApiReservationController::class, 'getAvailableSlots']);
    Route::get('/{user_id}', [ApiReservationController::class, 'getData']);
    Route::get('/ticket/{id}', [ApiReservationController::class, 'getDataId']);
    Route::get('/history/{user_id}', [ApiReservationController::class, 'getDataHistory']);
    Route::post('/store', [ApiReservationController::class, 'store']);
    Route::get('/verification/{id}', [ApiReservationController::class, 'getDataVerification']);
    Route::post('/verification/{id}', [ApiReservationController::class, 'storeVerification']);
    Route::put('/cancel/{id}', [ApiReservationController::class, 'cancel']);
});

//-------------------------------- BOOKING (All-in-One Flow) -------------------------------------------------
Route::prefix('booking')->group(function () {
    // Public routes (no auth required for browsing)
    Route::get('/services', [\App\Http\Controllers\Api\BookingController::class, 'getServicesWithOptions']);
    Route::post('/calculate', [\App\Http\Controllers\Api\BookingController::class, 'calculateEstimate']);
    
    // Authenticated routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/photos', [\App\Http\Controllers\Api\BookingController::class, 'uploadServicePhotos']);
        Route::post('/create', [\App\Http\Controllers\Api\BookingController::class, 'createBooking']);
        Route::get('/{bookingNumber}', [\App\Http\Controllers\Api\BookingController::class, 'getBooking']);
        Route::put('/{bookingNumber}/cancel', [\App\Http\Controllers\Api\BookingController::class, 'cancelBooking']);
        Route::put('/{bookingNumber}/reschedule', [\App\Http\Controllers\Api\BookingController::class, 'rescheduleBooking']);
    });
});

