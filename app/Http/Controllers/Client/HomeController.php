<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        try {
            $airports = Airport::orderBy('city')->get();

            $recommendedFlights = Flight::with(['route.departureAirport', 'route.arrivalAirport', 'airplane'])
                ->where('status', 'Scheduled')
                ->where('departure_time', '>', now())
                ->orderBy('departure_time', 'asc')
                ->take(6)
                ->get();

            return view('client.pages.landing.index', compact('airports', 'recommendedFlights'));
        } catch (\Exception $e) {
            return back()->with('error', 'Unable to load flight options at this time.');
        }
    }

    public function trackStatus(Request $request)
    {
        $request->validate([
            'flight_number' => 'required|string|max:10'
        ]);

        try {
            $flight = Flight::with(['route.departureAirport', 'route.arrivalAirport'])
                ->where('flight_number', strtoupper($request->flight_number))
                ->orderBy('departure_time', 'desc')
                ->first();

            if (!$flight) {
                return back()->with('error', 'No flight found with that flight number.');
            }

            return back()->with('tracked_flight', $flight);
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while tracking the flight.');
        }
    }

    public function searchFlights(Request $request)
    {
        $request->validate([
            'departure_airport_id' => 'required|exists:airports,id',
            'arrival_airport_id'   => 'required|exists:airports,id|different:departure_airport_id',
            'departure_date'       => 'required|date|after_or_equal:today',
            'class'                => 'required|string|in:economy,business,first'
        ]);

        try {
            $searchParams = $request->only(['departure_airport_id', 'arrival_airport_id', 'departure_date', 'class']);

            $flights = Flight::with(['route.departureAirport', 'route.arrivalAirport', 'airplane'])
                ->where('status', 'Scheduled')
                ->whereHas('route', function($query) use ($request) {
                    $query->where('departure_airport_id', $request->departure_airport_id)
                          ->where('arrival_airport_id', $request->arrival_airport_id);
                })
                ->whereDate('departure_time', $request->departure_date)
                ->where('departure_time', '>', now())
                ->orderBy('departure_time', 'asc')
                ->get();

            $airports = Airport::orderBy('city')->get();

            return view('client.pages.landing.search_results', compact('flights', 'airports', 'searchParams'));
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while searching for flights.');
        }
    }
}