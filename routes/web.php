<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminfleetController;
use App\Http\Controllers\Admin\AdminStationController;
use App\Http\Controllers\Admin\AdminReservationController;
use App\Http\Controllers\Admin\AdminPricingController;
use App\Http\Controllers\Admin\AdminPromoController;
use App\Http\Controllers\Admin\AdminRouteController;
use App\Http\Controllers\Admin\AdminSeatController;
use App\Http\Controllers\Admin\AdminFlightController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    Route::get('/analytics/revenue', [AdminAnalyticsController::class, 'revenue'])->name('dashboard.analytics');
    Route::get('/analytics/performance', [AdminAnalyticsController::class, 'performance'])->name('dashboard.performance');

    Route::get('/flights/dispatch', [AdminFlightController::class, 'index'])->name('dispatch.index');
    Route::post('/flights/dispatch', [AdminFlightController::class, 'store'])->name('dispatch.store');
    Route::patch('/flights/dispatch/{flight}/status', [AdminFlightController::class, 'updateStatus'])->name('dispatch.status');
    Route::delete('/flights/dispatch/{flight}', [AdminFlightController::class, 'destroy'])->name('dispatch.destroy');

    Route::get('/routing', [AdminRouteController::class, 'routingEngineering'])->name('routing.index');
    Route::post('/routing', [AdminRouteController::class, 'storeRoute'])->name('routing.store');
    Route::post('/routing/{id}', [AdminRouteController::class, 'destroyRoute'])->name('routing.destroy');

    Route::resource('fleet', AdminfleetController::class)->except(['create', 'show', 'edit']);
    Route::resource('station', AdminStationController::class)->except(['create', 'show', 'edit']);

    Route::get('/booking', [AdminReservationController::class, 'index'])->name('booking.index');
    Route::post('/booking/generate', [AdminReservationController::class, 'storeBooking'])->name('booking.store');
    Route::get('/flights/{flight}/seats-json', [AdminReservationController::class, 'getAvailableSeats'])->name('booking.seats_ajax');
    Route::get('/booking/{booking}', [AdminReservationController::class, 'show'])->name('booking.show');
    Route::post('/booking/{booking}/override', [AdminReservationController::class, 'override'])->name('booking.override');

    Route::resource('pricing', AdminPricingController::class)->except(['create', 'show', 'edit']);
    Route::post('/pricing/class-matrix', [AdminPricingController::class, 'storeClassPrice'])->name('pricing.class_store');
    Route::delete('/pricing/class-matrix/{id}', [AdminPricingController::class, 'destroyClassPrice'])->name('pricing.class_destroy');

    Route::resource('promos', AdminPromoController::class)->except(['create', 'show', 'edit']);

    Route::get('seats', [AdminSeatController::class, 'index'])->name('seats.index');
    Route::get('seats/{airplane}/configure', [AdminSeatController::class, 'configure'])->name('seats.configure');
    Route::post('seats/{airplane}/generate', [AdminSeatController::class, 'generateLayout'])->name('seats.generate');
    Route::post('seats/{airplane}/toggle/{seat}', [AdminSeatController::class, 'toggleStatus'])->name('seats.toggle');
});


use App\Http\Controllers\Client\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('client.home');
Route::post('/flight-tracker', [HomeController::class, 'trackStatus'])->name('client.track');