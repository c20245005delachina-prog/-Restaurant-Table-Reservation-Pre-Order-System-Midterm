<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RestaurantTableController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Reservations CRUD
    Route::resource('reservations', ReservationController::class);

    // Restaurant Tables CRUD
    Route::resource('restaurant-tables', RestaurantTableController::class);

    // Menu Items CRUD
    Route::resource('menu-items', MenuItemController::class);

    // Customers CRUD
    Route::resource('customers', CustomerController::class);

});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
