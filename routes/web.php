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
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Auth\AuthLoginController;
use App\Http\Controllers\Client\BookingManagementController;
use App\Http\Controllers\Client\ExperienceController;
use App\Http\Controllers\Client\BookingProcessController;


Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('logout');

    Route::get('/analytics/revenue', [AdminAnalyticsController::class, 'revenue'])->name('dashboard.analytics');
    Route::get('/analytics/export', [AdminAnalyticsController::class, 'export'])->name('analytics.export');
    Route::get('/analytics/performance', [AdminAnalyticsController::class, 'performance'])->name('dashboard.performance');

    Route::get('/flights/dispatch', [AdminFlightController::class, 'index'])->name('dispatch.index');
    Route::post('/flights/dispatch', [AdminFlightController::class, 'store'])->name('dispatch.store');
    Route::patch('/flights/dispatch/{flight}/status', [AdminFlightController::class, 'updateStatus'])->name('dispatch.status');
    Route::delete('/flights/dispatch/{flight}', [AdminFlightController::class, 'destroy'])->name('dispatch.destroy');

    Route::get('/routing', [AdminRouteController::class, 'routingEngineering'])->name('routing.index');
    Route::post('/routing', [AdminRouteController::class, 'storeRoute'])->name('routing.store');
    Route::post('/routing/{id}', [AdminRouteController::class, 'destroyRoute'])->name('routing.destroy');

    Route::prefix('fleet')->name('fleet.')->group(function () {
        Route::get('/', [AdminfleetController::class, 'index'])->name('index');
        Route::post('/', [AdminfleetController::class, 'store'])->name('store');
        Route::put('/{airplane}', [AdminfleetController::class, 'update'])->name('update');
        Route::delete('/{airplane}', [AdminfleetController::class, 'destroy'])->name('destroy');
    });
    
    Route::resource('station', AdminStationController::class)->except(['create', 'show', 'edit']);

    Route::get('/booking', [AdminReservationController::class, 'index'])->name('booking.index');
    Route::post('/booking/generate', [AdminReservationController::class, 'storeBooking'])->name('booking.store');
    Route::get('/flights/{flight}/seats-json', [AdminReservationController::class, 'getAvailableSeats'])->name('booking.seats_ajax');
    Route::get('/booking/{booking}', [AdminReservationController::class, 'show'])->name('booking.show');
    Route::post('/booking/{booking}/override', [AdminReservationController::class, 'override'])->name('booking.override');
    Route::get('/flights/{flight}/manifest/export', [AdminReservationController::class, 'downloadManifest'])->name('booking.manifest');

    Route::resource('pricing', AdminPricingController::class)->except(['create', 'show', 'edit']);
    Route::post('/pricing/class-matrix', [AdminPricingController::class, 'storeClassPrice'])->name('pricing.class_store');
    Route::delete('/pricing/class-matrix/{id}', [AdminPricingController::class, 'destroyClassPrice'])->name('pricing.class_destroy');

    Route::resource('promos', AdminPromoController::class)->except(['create', 'show', 'edit']);

    Route::get('seats', [AdminSeatController::class, 'index'])->name('seats.index');
    Route::get('seats/{airplane}/configure', [AdminSeatController::class, 'configure'])->name('seats.configure');
    Route::post('seats/{airplane}/generate', [AdminSeatController::class, 'generateLayout'])->name('seats.generate');
    Route::post('seats/{airplane}/toggle/{seat}', [AdminSeatController::class, 'toggleStatus'])->name('seats.toggle');
});


Route::get('/', [HomeController::class, 'index'])->name('client.home');
Route::post('/flight-tracker', [HomeController::class, 'trackStatus'])->name('client.track');
Route::get('/flights/search', [HomeController::class, 'searchFlights'])->name('client.flights.search');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthLoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthLoginController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthLoginController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthLoginController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthLoginController::class, 'logout'])->name('logout');
});

Route::get('/booking/check-in', [BookingManagementController::class, 'showCheckIn'])->name('client.checkin');
Route::post('/booking/check-in', [BookingManagementController::class, 'processCheckIn'])->name('client.checkin.process');
Route::get('/booking/flight-status', [BookingManagementController::class, 'showFlightStatus'])->name('client.flight_status');

Route::middleware(['auth'])->prefix('booking/manage')->name('client.manage.')->group(function () {
    Route::get('/', [BookingManagementController::class, 'index'])->name('index');
    Route::get('/{reference}', [BookingManagementController::class, 'showTrip'])->name('show');
    Route::post('/{reference}/cancel', [BookingManagementController::class, 'cancelTrip'])->name('cancel');
    Route::get('/{reference}/modify-seat', [BookingManagementController::class, 'modifySeat'])->name('seat.modify');
    Route::post('/{reference}/modify-seat', [BookingManagementController::class, 'updateSeat'])->name('seat.update');
    
    Route::get('/{reference}/change-date', [BookingManagementController::class, 'changeFlightDate'])->name('date.change');
    Route::post('/{reference}/change-date', [BookingManagementController::class, 'updateFlightDate'])->name('date.update');
});

Route::middleware(['auth'])->prefix('booking/checkout')->name('client.booking.')->group(function () {
    Route::post('/passenger-details', [BookingProcessController::class, 'showPassengerForm'])->name('passengers');
    Route::post('/seat-selection', [BookingProcessController::class, 'showSeatForm'])->name('seats');
    Route::post('/payment', [BookingProcessController::class, 'processPayment'])->name('payment.process');
});

Route::prefix('experience')->name('client.experience.')->group(function () {
    Route::get('/cabins', [ExperienceController::class, 'cabins'])->name('cabins');
    Route::get('/dining', [ExperienceController::class, 'dining'])->name('dining');
    Route::get('/lounges', [ExperienceController::class, 'lounges'])->name('lounges');
    Route::get('/baggage', [ExperienceController::class, 'baggage'])->name('baggage');
});