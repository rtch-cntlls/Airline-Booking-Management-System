<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [App\Http\Controllers\Auth\AdminLoginController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/analytics/revenue', [App\Http\Controllers\Admin\AdminAnalyticsController::class, 'revenue'])->name('dashboard.analytics');
        Route::get('/analytics/export', [App\Http\Controllers\Admin\AdminAnalyticsController::class, 'export'])->name('analytics.export');
        Route::get('/analytics/performance', [App\Http\Controllers\Admin\AdminAnalyticsController::class, 'performance'])->name('dashboard.performance');

        Route::prefix('flights')->group(function () {
            Route::get('/dispatch', [App\Http\Controllers\Admin\AdminFlightController::class, 'index'])->name('dispatch.index');
            Route::post('/dispatch', [App\Http\Controllers\Admin\AdminFlightController::class, 'store'])->name('dispatch.store');
            Route::patch('/dispatch/{flight}/status', [App\Http\Controllers\Admin\AdminFlightController::class, 'updateStatus'])->name('dispatch.status');
            Route::delete('/dispatch/{flight}', [App\Http\Controllers\Admin\AdminFlightController::class, 'destroy'])->name('dispatch.destroy');
        });

        Route::prefix('routing')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\AdminRouteController::class, 'routingEngineering'])->name('routing.index');
            Route::post('/', [App\Http\Controllers\Admin\AdminRouteController::class, 'storeRoute'])->name('routing.store');
            Route::post('/{id}', [App\Http\Controllers\Admin\AdminRouteController::class, 'destroyRoute'])->name('routing.destroy');
        });

        Route::resource('fleet', App\Http\Controllers\Admin\AdminfleetController::class);
        Route::resource('station', App\Http\Controllers\Admin\AdminStationController::class)->except(['create', 'show', 'edit']);
                Route::resource('pricing', App\Http\Controllers\Admin\AdminPricingController::class)->except(['create', 'show', 'edit']);
        Route::post('pricing/class', [App\Http\Controllers\Admin\AdminPricingController::class, 'storeClassPrice'])->name('pricing.class_store');
        Route::delete('pricing/class/{id}', [App\Http\Controllers\Admin\AdminPricingController::class, 'destroyClassPrice'])->name('pricing.class_destroy');

        Route::resource('promos', App\Http\Controllers\Admin\AdminPromoController::class)->except(['create', 'show', 'edit']);

        Route::prefix('booking')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\AdminReservationController::class, 'index'])->name('booking.index');
            Route::post('/generate', [App\Http\Controllers\Admin\AdminReservationController::class, 'storeBooking'])->name('booking.store');
            Route::get('/flights/{flight}/seats-json', [App\Http\Controllers\Admin\AdminReservationController::class, 'getAvailableSeats'])->name('booking.seats');
            Route::get('/{booking}', [App\Http\Controllers\Admin\AdminReservationController::class, 'show'])->name('booking.show');
            Route::post('/ticket/{ticket}/approve', [App\Http\Controllers\Admin\AdminReservationController::class, 'approveTicket'])->name('booking.ticket.approve');
            Route::post('/{booking}/override', [App\Http\Controllers\Admin\AdminReservationController::class, 'override'])->name('booking.override');
            Route::get('/flights/{flight}/manifest/export', [App\Http\Controllers\Admin\AdminReservationController::class, 'downloadManifest'])->name('booking.manifest');
        });

        Route::prefix('seats')->name('seats.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\AdminSeatController::class, 'index'])->name('index');
            Route::get('/{airplane}/configure', [App\Http\Controllers\Admin\AdminSeatController::class, 'configure'])->name('configure');
            Route::post('/{airplane}/generate', [App\Http\Controllers\Admin\AdminSeatController::class, 'generateLayout'])->name('generate');
            Route::post('/{airplane}/toggle/{seat}', [App\Http\Controllers\Admin\AdminSeatController::class, 'toggleStatus'])->name('toggle');
        });
    });
});


Route::get('/', [App\Http\Controllers\Client\HomeController::class, 'index'])->name('client.home');
Route::post('/flight-tracker', [App\Http\Controllers\Client\HomeController::class, 'trackStatus'])->name('client.track');
Route::get('/flights/search', [App\Http\Controllers\Client\HomeController::class, 'searchFlights'])->name('client.flights.search');
Route::get('/flights', [App\Http\Controllers\Client\HomeController::class, 'allFlights'])->name('client.flights.index');


Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\AuthLoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AuthLoginController::class, 'login'])->name('login.post');
    Route::get('/register', [App\Http\Controllers\Auth\AuthLoginController::class, 'showRegister'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\AuthLoginController::class, 'register'])->name('register.post');
});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [App\Http\Controllers\Auth\AuthLoginController::class, 'logout'])->name('logout');


    Route::prefix('booking/manage')->name('client.manage.')->group(function () {
        Route::get('/', [App\Http\Controllers\Client\BookingManagementController::class, 'index'])->name('index');
        Route::get('/{reference}', [App\Http\Controllers\Client\BookingManagementController::class, 'showTrip'])->name('show');
        Route::post('/{reference}/cancel', [App\Http\Controllers\Client\BookingManagementController::class, 'cancelTrip'])->name('cancel');
        Route::get('/{reference}/modify-seat', [App\Http\Controllers\Client\BookingManagementController::class, 'modifySeat'])->name('seat.modify');
        Route::post('/{reference}/modify-seat', [App\Http\Controllers\Client\BookingManagementController::class, 'updateSeat'])->name('seat.update');
        Route::get('/{reference}/change-date', [App\Http\Controllers\Client\BookingManagementController::class, 'changeFlightDate'])->name('date.change');
        Route::post('/{reference}/change-date', [App\Http\Controllers\Client\BookingManagementController::class, 'updateFlightDate'])->name('date.update');
    });


    Route::prefix('booking/checkout')->name('client.booking.')->group(function () {
        Route::post('/passenger-details', [App\Http\Controllers\Client\BookingProcessController::class, 'showPassengerForm'])->name('passengers');
        Route::post('/seat-selection', [App\Http\Controllers\Client\BookingProcessController::class, 'showSeatForm'])->name('seats');
        Route::post('/payment', [App\Http\Controllers\Client\BookingProcessController::class, 'processPayment'])->name('payment.process');
    });
});

Route::get('/booking/check-in', [App\Http\Controllers\Client\BookingManagementController::class, 'showCheckIn'])->name('client.checkin');
Route::post('/booking/check-in', [App\Http\Controllers\Client\BookingManagementController::class, 'processCheckIn'])->name('client.checkin.process');
Route::get('/booking/flight-status', [App\Http\Controllers\Client\BookingManagementController::class, 'showFlightStatus'])->name('client.flight_status');

Route::prefix('experience')->name('client.experience.')->group(function () {
    Route::get('/cabins', [App\Http\Controllers\Client\ExperienceController::class, 'cabins'])->name('cabins');
    Route::get('/dining', [App\Http\Controllers\Client\ExperienceController::class, 'dining'])->name('dining');
    Route::get('/lounges', [App\Http\Controllers\Client\ExperienceController::class, 'lounges'])->name('lounges');
    Route::get('/baggage', [App\Http\Controllers\Client\ExperienceController::class, 'baggage'])->name('baggage');
});