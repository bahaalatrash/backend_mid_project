<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\CenterController;
use App\Http\Controllers\SpaceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('centers')->controller(CenterController::class)->group(function () {
Route::get('/','index');
Route::get('/{id}','show');
});

Route::prefix('spaces')->controller(SpaceController::class)->group(function () {
Route::get('/{center_id}','index');
Route::get('/{id}','show');
});

Route::prefix('bookings')->controller(BookingController::class)->group(function () {
Route::post('/','store');
Route::get('/{customer_id}','indexByCustomer');
Route::get('/{id}','show');
Route::delete('/{id}','destroy');

});
