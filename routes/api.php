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

Route::middleware(['auth:sanctum', 'verified', 'customer'])->group(function () {


    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/myprofile', [AuthController::class, 'myprofile']);
//center done
    Route::prefix('centers')->controller(CenterController::class)->group(function () {
        Route::get('/', 'activeCenters');
        Route::get('/{center}/details', 'show');
    });

    Route::prefix('spaces')->controller(SpaceController::class)->group(function () {
        Route::get('/{center}/center', 'centerSpaces');
        Route::get('/{space}', 'show');
    });

    Route::prefix('bookings')->controller(BookingController::class)->group(function () {
        Route::post('/', 'store');
        Route::get('/mine', 'customerBookings');
        Route::get('/{booking}/show', 'show');
        Route::put('/{booking}/cancel', 'cancel');
    });
});
