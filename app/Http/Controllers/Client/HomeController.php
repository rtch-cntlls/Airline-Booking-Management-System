<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class HomeController extends Controller
{
    public function index()
    {
        try {
            $airports = Airport::query()
                ->select(['id', 'city', 'iata_code'])
                ->orderBy('city')
                ->get();

            $recommendedFlights = Flight::query()
                ->select([
                    'id',
                    'flight_number',
                    'route_id',
                    'airplane_id',
                    'departure_time',
                    'arrival_time',
                    'status',
                ])
                ->with([
                    'route:id,departure_airport_id,arrival_airport_id,base_price,estimated_duration_minutes',
                    'route.departureAirport:id,city,iata_code',
                    'route.arrivalAirport:id,city,iata_code',
                    'route.classPrices:id,route_id,class,multiplier',
                    'airplane:id,model',
                ])
                ->where('status', 'Scheduled')
                ->where('departure_time', '>', now())
                ->orderBy('departure_time', 'asc')
                ->take(6)
                ->get();

            return view('client.pages.landing.index', compact('airports', 'recommendedFlights'));
        } catch (\Throwable $e) {
            Log::error('HomeController@index failed', [
                'error' => $e->getMessage(),
            ]);

            return view('client.pages.landing.index', [
                'airports' => collect(),
                'recommendedFlights' => collect(),
            ])->with('error', 'Unable to load flight options at this time.');
        }
    }

    public function trackStatus(Request $request)
    {
        $throttleKey = 'track-flight|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 20)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'flight_number' => "Too many tracking requests. Please wait {$seconds} seconds.",
            ]);
        }

        $validated = $request->validate([
            'flight_number' => ['required', 'string', 'min:3', 'max:10', 'regex:/^[A-Za-z0-9]+$/'],
        ], [
            'flight_number.regex' => 'Flight number may only contain letters and numbers.',
        ]);

        RateLimiter::hit($throttleKey, 60);

        try {
            $flightNumber = Str::upper(trim($validated['flight_number']));

            $flight = Flight::query()
                ->select([
                    'id',
                    'flight_number',
                    'route_id',
                    'departure_time',
                    'arrival_time',
                    'status',
                ])
                ->with([
                    'route:id,departure_airport_id,arrival_airport_id',
                    'route.departureAirport:id,city,iata_code',
                    'route.arrivalAirport:id,city,iata_code',
                ])
                ->where('flight_number', $flightNumber)
                ->orderByDesc('departure_time')
                ->first();

            if (! $flight || ! $flight->route) {
                return back()
                    ->with('error', 'No flight found with that flight number.')
                    ->withInput();
            }

            return back()->with('tracked_flight', [
                'flight_number' => $flight->flight_number,
                'status' => $flight->status,
                'departure_time' => $flight->departure_time?->toIso8601String(),
                'arrival_time' => $flight->arrival_time?->toIso8601String(),
                'departure_iata' => $flight->route->departureAirport?->iata_code ?? '---',
                'departure_city' => $flight->route->departureAirport?->city ?? 'Unknown',
                'arrival_iata' => $flight->route->arrivalAirport?->iata_code ?? '---',
                'arrival_city' => $flight->route->arrivalAirport?->city ?? 'Unknown',
            ]);
        } catch (\Throwable $e) {
            Log::error('HomeController@trackStatus failed', [
                'flight_number_hash' => hash('sha256', Str::upper(trim($validated['flight_number']))),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'An error occurred while tracking the flight.')
                ->withInput();
        }
    }

    public function searchFlights(Request $request)
    {
        $throttleKey = 'search-flights|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 30)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->with('error', "Too many search requests. Please wait {$seconds} seconds.")
                ->withInput();
        }

        $validated = $request->validate([
            'departure_airport_id' => ['required', 'integer', 'exists:airports,id'],
            'arrival_airport_id'   => ['required', 'integer', 'exists:airports,id', 'different:departure_airport_id'],
            'departure_date'       => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'class'                => ['required', 'string', 'in:economy,business,first'],
        ]);

        RateLimiter::hit($throttleKey, 60);

        try {
            $searchParams = [
                'departure_airport_id' => (int) $validated['departure_airport_id'],
                'arrival_airport_id'   => (int) $validated['arrival_airport_id'],
                'departure_date'       => $validated['departure_date'],
                'class'                => $validated['class'],
            ];

            $flights = Flight::query()
                ->select([
                    'id',
                    'flight_number',
                    'route_id',
                    'airplane_id',
                    'departure_time',
                    'arrival_time',
                    'status',
                ])
                ->with([
                    'route:id,departure_airport_id,arrival_airport_id,base_price,estimated_duration_minutes',
                    'route.departureAirport:id,city,iata_code',
                    'route.arrivalAirport:id,city,iata_code',
                    'route.classPrices:id,route_id,class,multiplier',
                    'airplane:id,model',
                ])
                ->where('status', 'Scheduled')
                ->whereHas('route', function ($query) use ($searchParams) {
                    $query->where('departure_airport_id', $searchParams['departure_airport_id'])
                        ->where('arrival_airport_id', $searchParams['arrival_airport_id']);
                })
                ->whereDate('departure_time', $searchParams['departure_date'])
                ->where('departure_time', '>', now())
                ->orderBy('departure_time', 'asc')
                ->get();

            $airports = Airport::query()
                ->select(['id', 'city', 'iata_code'])
                ->orderBy('city')
                ->get();

            return view('client.pages.landing.search_results', compact('flights', 'airports', 'searchParams'));
        } catch (\Throwable $e) {
            Log::error('HomeController@searchFlights failed', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->with('error', 'An error occurred while searching for flights.')
                ->withInput();
        }
    }

        public function allFlights(Request $request)
    {
        try {
            $filters = [
                'departure_airport_id' => $request->filled('departure_airport_id') ? (int) $request->input('departure_airport_id') : null,
                'arrival_airport_id'   => $request->filled('arrival_airport_id') ? (int) $request->input('arrival_airport_id') : null,
                'departure_date'       => $request->filled('departure_date') ? trim((string) $request->input('departure_date')) : null,
                'class'                => in_array($request->input('class'), ['economy', 'business', 'first'], true)
                    ? $request->input('class')
                    : 'economy',
            ];

            $query = Flight::query()
                ->select([
                    'id',
                    'flight_number',
                    'route_id',
                    'airplane_id',
                    'departure_time',
                    'arrival_time',
                    'status',
                ])
                ->with([
                    'route:id,departure_airport_id,arrival_airport_id,base_price,estimated_duration_minutes',
                    'route.departureAirport:id,city,iata_code',
                    'route.arrivalAirport:id,city,iata_code',
                    'route.classPrices:id,route_id,class,multiplier',
                    'airplane:id,model',
                ])
                ->where('status', 'Scheduled')
                ->where('departure_time', '>', now());

            if ($filters['departure_airport_id']) {
                $query->whereHas('route', function ($q) use ($filters) {
                    $q->where('departure_airport_id', $filters['departure_airport_id']);
                });
            }

            if ($filters['arrival_airport_id']) {
                $query->whereHas('route', function ($q) use ($filters) {
                    $q->where('arrival_airport_id', $filters['arrival_airport_id']);
                });
            }

            if ($filters['departure_date']) {
                $query->whereDate('departure_time', $filters['departure_date']);
            }

            $flights = $query->orderBy('departure_time', 'asc')
                ->paginate(9)
                ->withQueryString();

            $airports = Airport::query()
                ->select(['id', 'city', 'iata_code'])
                ->orderBy('city')
                ->get();

            return view('client.pages.flights.index', compact('flights', 'airports', 'filters'));
        } catch (\Throwable $e) {
            Log::error('HomeController@allFlights failed', [
                'error' => $e->getMessage(),
            ]);

            return view('client.pages.flights.index', [
                'flights'  => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 9),
                'airports' => collect(),
                'filters'  => [
                    'departure_airport_id' => null,
                    'arrival_airport_id'   => null,
                    'departure_date'       => null,
                    'class'                => 'economy',
                ],
            ])->with('error', 'Unable to load available flights right now.');
        }
    }

}
