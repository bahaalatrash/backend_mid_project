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
// Route::get('/dash', [DashboardController::class, 'dash'])->middleware(['auth', 'verified','user.role'])->name('dash');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';



Route::prefix('users')->controller(UserController::class)->middleware('')->group(function () {
    Route::get('/', 'index')->name('users.index');
    Route::get('/create', 'create')->name('users.create');
    Route::post('/', 'store')->name('users.store');
    Route::get('/{user}/edit', 'edit')->name('users.edit');
    Route::put('/{id}', 'update')->name('users.update');
    Route::delete('/{id}', 'destroy')->name('users.destroy');

    Route::get('/{user}/filter', 'filterByType')->name('users.filter');
});
Route::prefix('employees')->controller(EmployeeController::class)->middleware('')->group(function () {
    Route::get('/', 'index')->name('employees.index');
    Route::get('/create', 'create')->name('employees.create');
    Route::post('/', 'store')->name('employees.store');
    Route::get('/{employee}/edit', 'edit')->name('employees.edit');
    Route::put('/{id}', 'update')->name('employees.update');
    Route::delete('/{id}', 'destroy')->name('employees.destroy');
});




Route::prefix('customers')->controller(WebCustomerController::class)->group(function () {
    Route::get('/', 'index')->name('customers.index');
    Route::get('/create', 'create')->name('customers.create');
    Route::post('/', 'store')->name('customers.store');
    Route::get('/{id}/edit', 'edit')->name('customers.edit');
    Route::put('/{id}', 'update')->name('customers.update');
    Route::delete('/{id}', 'destroy')->name('customers.destroy');
});


Route::prefix('centers')->controller(CenterController::class)->group(function () {
    Route::get('/', 'index')->name('centers.index');
    Route::get('/create', 'create')->name('centers.create');
    Route::post('/', 'store')->name('centers.store');
    Route::get('/{id}', 'show')->name('centers.show');
    Route::get('/{id}/edit', 'edit')->name('centers.edit');
    Route::put('/{id}', 'update')->name('centers.update');
    Route::delete('/{id}', 'destroy')->name('centers.destroy');
});





Route::prefix('spaces')->controller(SpaceController::class)->group(function () {
    Route::get('/', 'index')->name('spaces.index');
    Route::get('/create', 'create')->name('spaces.create');
    Route::post('/', 'store')->name('spaces.store');
    //new
    Route::get('/{center}/center','filter')->name('spaces.filter');
    Route::get('/center', 'getSpacesByCenter')->name('spaces.byCenter');
    Route::get('/{id}', 'show')->name('spaces.show');
    Route::get('/{id}/edit', 'edit')->name('spaces.edit');
    Route::put('/{id}', 'update')->name('spaces.update');
    Route::delete('/{id}', 'destroy')->name('spaces.destroy');
});





Route::prefix('bookings')->controller(BookingController::class)->group(function () {
    Route::get('/', 'index')->name('bookings.index');
    //Route::get('/filters', 'filter')->name('bookings.filters');
    Route::put('/{booking}/status', 'updateStatus')->name('bookings.updateStatus');
    //new
        Route::get('/{status}/filters', 'filter')->name('bookings.filters');

    // dont forget to add the route for editing a booking status
    Route::get('/{id}', 'show')->name('bookings.show');
});
