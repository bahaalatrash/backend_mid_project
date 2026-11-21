<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CenterController;
use App\Http\Controllers\Api\SpaceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'verified', ''])->group(function () {


    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/myprofile', [AuthController::class, 'myprofile']);

    Route::prefix('centers')->controller(CenterController::class)->group(function () {
        Route::get('/', 'index');
        Route::get('/{center}', 'show');
    });

    Route::prefix('spaces')->controller(SpaceController::class)->group(function () {
        Route::get('/{center}/center', 'index');
        Route::get('/{space}', 'show');
    });

    Route::prefix('bookings')->controller(BookingController::class)->group(function () {
        Route::post('/', 'store');
        Route::get('/{customer}/customer', 'customerBookings');
        Route::get('/{booking}/show', 'show');
        Route::put('/{booking}/cancel', 'cancel');
    });
});
