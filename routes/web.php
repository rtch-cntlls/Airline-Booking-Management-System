<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminfleetController;
use App\Http\Controllers\Admin\AdminStationController;
use App\Http\Controllers\Admin\AdminReservationController;
use App\Http\Controllers\Admin\AdminPricingController;
use App\Http\Controllers\Admin\AdminPromoController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('fleet', AdminfleetController::class)->except(['create', 'show', 'edit']);
    Route::resource('station', AdminStationController::class)->except(['create', 'show', 'edit']);

    Route::get('/booking', [AdminReservationController::class, 'index'])->name('booking.index');
    Route::get('/booking/{booking}', [AdminReservationController::class, 'show'])->name('booking.show');
    Route::post('/booking/{booking}/override', [AdminReservationController::class, 'override'])->name('booking.override');
    Route::get('/flights/{flight}/manifest', [AdminReservationController::class, 'downloadManifest'])->name('flights.manifest');

    Route::resource('pricing', AdminPricingController::class)->except(['create', 'show', 'edit']);
    Route::resource('promos', AdminPromoController::class)->except(['create', 'show', 'edit']);
});