<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\Flight;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index()
    {
        $airports = Airport::orderBy('city')->get();

        $recommendedFlights = Flight::with(['route.departureAirport', 'route.arrivalAirport', 'airplane'])
            ->where('status', 'Scheduled')
            ->where('departure_time', '>', now())
            ->orderBy('departure_time', 'asc')
            ->take(3)
            ->get();

        return view('client.pages.landing.index', compact('airports', 'recommendedFlights'));
    }

    public function trackStatus(Request $request)
    {
        $request->validate([
            'flight_number' => 'required|string|max:10'
        ]);

        $flight = Flight::with(['route.departureAirport', 'route.arrivalAirport'])
            ->where('flight_number', strtoupper($request->flight_number))
            ->orderBy('departure_time', 'desc')
            ->first();

        if (!$flight) {
            return back()->with('error', 'No flight found with that flight number.');
        }

        return back()->with('tracked_flight', $flight);
    }
}