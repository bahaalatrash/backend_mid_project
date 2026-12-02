<?php

use App\Http\Controllers\Web\EmployeeController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\web\BookingController;
use App\Http\Controllers\web\CenterController;
use App\Http\Controllers\web\CustomerController as WebCustomerController;
use App\Http\Controllers\Web\DashboardController as WebDashboardController;
use App\Http\Controllers\Web\SpaceController;
use App\Http\Controllers\Web\UserController;
use App\Http\Web\Controllers\CustomerController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

Route::middleware('admin')->group(function () {


    Route::prefix('users')->controller(UserController::class)->group(function () {
        Route::get('/', 'index')->name('users.index');
        Route::get('/{user}/edit', 'edit')->name('users.edit');
        Route::delete('/{user}', 'destroy')->name('users.destroy');
        Route::get('/{user}/filter', 'filterByType')->name('users.filter');
    });


    Route::prefix('customers')->controller(WebCustomerController::class)->group(function () {
        Route::get('/', 'index')->name('customers.index');
        Route::get('/{customer}/edit', 'edit')->name('customers.edit');
        Route::put('/{customer}', 'update')->name('customers.update');
        Route::delete('/{customer}', 'destroy')->name('customers.destroy');
    });

    Route::prefix('employees')->controller(EmployeeController::class)->group(function () {
        Route::get('/', 'index')->name('employees.index');
        Route::get('/create', 'create')->name('employees.create');
        Route::post('/', 'store')->name('employees.store');
        Route::get('/{employee}/edit', 'edit')->name('employees.edit');
        Route::put('/{employee}', 'update')->name('employees.update');
        Route::delete('/{employee}', 'destroy')->name('employees.destroy');
    });
});




Route::prefix('centers')->controller(CenterController::class)->group(function () {
    Route::get('/', 'index')->name('centers.index');
    Route::get('/create', 'create')->name('centers.create');
    Route::post('/', 'store')->name('centers.store');
    Route::get('/{center}', 'show')->name('centers.show');
    Route::get('/{center}/edit', 'edit')->name('centers.edit');
    Route::put('/{center}', 'update')->name('centers.update');
    Route::delete('/{center}', 'destroy')->name('centers.destroy');
});





Route::prefix('spaces')->controller(SpaceController::class)->group(function () {
    Route::get('/', 'index')->name('spaces.index');
    Route::get('/create', 'create')->name('spaces.create');
    Route::post('/', 'store')->name('spaces.store');
    Route::get('/{center}/center', 'filter')->name('spaces.filter');
    Route::get('/{space}', 'show')->name('spaces.show');
    Route::get('/{space}/edit', 'edit')->name('spaces.edit');
    Route::put('/{space}', 'update')->name('spaces.update');
    Route::delete('/{space}', 'destroy')->name('spaces.destroy');
});





Route::prefix('bookings')->controller(BookingController::class)->group(function () {
    Route::get('/', 'index')->name('bookings.index');
    Route::put('/{booking}/status', 'updateStatus')->name('bookings.updateStatus');
    Route::get('/{status}/filters', 'filter')->name('bookings.filters');
    Route::get('/{booking}', 'show')->name('bookings.show');
});
