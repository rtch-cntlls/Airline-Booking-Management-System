<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\Seat;
use App\Models\Ticket;

class BookingManagementController extends Controller
{

    public function index()
    {
        try {
            $trips = \App\Models\Booking::with([
                'tickets.flight.route.departureAirport',
                'tickets.flight.route.arrivalAirport',
                'tickets.flight.airplane'
            ])
            ->where('user_id', \Auth::id())
            ->whereIn('status', ['pending', 'confirmed', 'cancelled'])
            ->orderBy('created_at', 'desc')
            ->get();
        
            return view('client.pages.manage.index', compact('trips'));
        } catch (\Exception $e) {
            return redirect()->route('dashboard')
                ->withErrors(['error' => 'Unable to retrieve your booking history.']);
        }
    }
    
    public function showTrip($reference)
    {
        try {
            $booking = \App\Models\Booking::with([
                'tickets.flight.route.departureAirport',
                'tickets.flight.route.arrivalAirport',
                'tickets.flight.airplane',
                'tickets.seat',
                'promoCode'
            ])
            ->where('booking_reference', strtoupper($reference))
            ->firstOrFail();
    
            return view('client.pages.manage.show', compact('booking'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('client.manage.index')
                ->withErrors(['error' => 'The requested booking reference could not be found.']);
        } catch (\Exception $e) {
            return redirect()->route('client.manage.index')
                ->withErrors(['error' => 'An error occurred while loading the booking details.']);
        }
    }

    public function showCheckIn()
    {
        return view('client.pages.manage.checkin');
    }

    public function processCheckIn(Request $request)
    {
        $request->validate([
            'pnr' => 'required|string|size:6',
            'last_name' => 'required|string|max:100',
        ]);
    
        try {
            return DB::transaction(function () use ($request) {
                $booking = \App\Models\Booking::with([
                    'tickets.flight.route.departureAirport',
                    'tickets.flight.route.arrivalAirport',
                    'tickets.flight.airplane',
                    'tickets.seat'
                ])
                ->where('booking_reference', strtoupper($request->input('pnr')))
                ->whereHas('tickets', function ($query) use ($request) {
                    $query->where('passenger_last_name', 'LIKE', $request->input('last_name'));
                })
                ->first();
    
                if (!$booking) {
                    throw new \Exception('No active booking record matches that PNR and Last Name combination.');
                }
    
                return redirect()->back()->with([
                    'success' => 'Digital flight manifest successfully processed.',
                    'activeCheckIn' => $booking
                ]);
            });
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['checkin_error' => $e->getMessage()]);
        }
    }

    public function showFlightStatus(Request $request)
    {
        $flightData = null;

        try {
            if ($request->has('flight_number')) {
                $request->validate([
                    'flight_number' => 'required|string|max:15'
                ]);

                $flightData = \App\Models\Flight::with([
                    'route.departureAirport', 
                    'route.arrivalAirport', 
                    'airplane'
                ])
                ->where('flight_number', strtoupper($request->input('flight_number')))
                ->first();
            }

            return view('client.pages.manage.status', compact('flightData'));

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['status_error' => 'Unable to retrieve flight status information at this time.']);
        }
    }

    public function modifySeat(Request $request, $reference)
    {
        try {
            $booking = \App\Models\Booking::with('promoCode')
                ->where('booking_reference', strtoupper($reference))
                ->where('user_id', \Auth::id())
                ->where('status', 'confirmed')
                ->firstOrFail();
    
            $ticket = \App\Models\Ticket::with('seat')->where('booking_id', $booking->id)->firstOrFail();
            $flight = \App\Models\Flight::with(['airplane', 'route'])->findOrFail($ticket->flight_id);
            
            $occupiedSeatIds = \App\Models\Ticket::where('flight_id', $flight->id)
                ->where('id', '!=', $ticket->id)
                ->pluck('seat_id')
                ->toArray();
    
            $allSeats = \App\Models\Seat::where('airplane_id', $flight->airplane_id)
                ->where('is_active', true)
                ->orderBy('row_number')
                ->orderBy('column_letter')
                ->get()
                ->groupBy('row_number');
    
            $pricing = [
                'base' => $flight->route->base_price,
                'first' => 2.50,
                'business' => 1.75,
                'economy' => 1.00
            ];
    
            return view('client.pages.manage.modify-seat', compact('booking', 'ticket', 'flight', 'allSeats', 'occupiedSeatIds', 'pricing'));
    
        } catch (\Exception $e) {
            return redirect()->route('client.manage.index')
                ->withErrors(['error' => 'Unable to load the seat selection interface.']);
        }
    }

    public function updateSeat(Request $request, $reference)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'seat_id' => 'required|exists:seats,id'
        ]);

        try {
            DB::transaction(function () use ($request, $reference) {
                $booking = \App\Models\Booking::where('booking_reference', strtoupper($reference))
                    ->where('user_id', \Auth::id())
                    ->firstOrFail();

                $ticket = \App\Models\Ticket::where('id', $request->ticket_id)
                    ->where('booking_id', $booking->id)
                    ->firstOrFail();

                $flight = \App\Models\Flight::with('route')->findOrFail($ticket->flight_id);
                $targetSeat = \App\Models\Seat::findOrFail($request->seat_id);

                $seatTaken = \App\Models\Ticket::where('flight_id', $ticket->flight_id)
                    ->where('seat_id', $request->seat_id)
                    ->where('id', '!=', $ticket->id)
                    ->exists();

                if ($seatTaken) {
                    throw new \Exception('The chosen node coordinates have already been reserved.');
                }

                $multipliers = [
                    'first' => 2.50,
                    'business' => 1.75,
                    'economy' => 1.00
                ];

                $basePrice = $flight->route->base_price;
                $targetMultiplier = $multipliers[$targetSeat->class] ?? 1.00;
                $newTotalPrice = $basePrice * $targetMultiplier;

                if ($booking->promoCode) {
                    $newTotalPrice = max(0, $newTotalPrice - $booking->promoCode->value);
                }

                $ticket->update(['seat_id' => $targetSeat->id]);
                $booking->update(['total_price' => $newTotalPrice]);

                session()->flash('success', "Seat reassigned to {$targetSeat->seat_number} ({$targetSeat->class} Class). Invoice adjusted.");
            });

            return redirect()->route('client.manage.show', $reference);

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['seat_error' => $e->getMessage()])
                ->withInput();
        }
    }

    public function changeFlightDate(Request $request, $reference)
    {
        try {
            $booking = Booking::with('tickets.flight.route')
                ->where('booking_reference', strtoupper($reference))
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $currentFlight = $booking->tickets->first()->flight;

            $alternativeFlights = Flight::where('route_id', $currentFlight->route_id)
                ->where('id', '!=', $currentFlight->id)
                ->where('departure_time', '>=', now())
                ->orderBy('departure_time', 'asc')
                ->get();

            return view('client.pages.manage.change-date', compact('booking', 'currentFlight', 'alternativeFlights'));

        } catch (\Exception $e) {
            return redirect()->route('client.manage.index')
                ->withErrors(['error' => 'Unable to retrieve flight scheduling options.']);
        }
    }

    public function updateFlightDate(Request $request, $reference)
    {
        $request->validate([
            'new_flight_id' => 'required|exists:flights,id'
        ]);

        $booking = Booking::with('tickets')->where('booking_reference', strtoupper($reference))
            ->where('user_id', Auth::id())
            ->firstOrFail();

        try {
            DB::transaction(function () use ($booking, $request) {
                $newFlight = Flight::findOrFail($request->new_flight_id);

                foreach ($booking->tickets as $ticket) {
                    $currentSeat = Seat::findOrFail($ticket->seat_id);

                    $fallbackSeat = Seat::where('airplane_id', $newFlight->airplane_id)
                        ->where('class', $currentSeat->class)
                        ->whereNotIn('id', Ticket::where('flight_id', $newFlight->id)->pluck('seat_id')->toArray())
                        ->first();

                    if (!$fallbackSeat) {
                        throw new \Exception("Target cabin classification class inventory fully depleted on the chosen alternate payload segment.");
                    }

                    $ticket->update([
                        'flight_id' => $newFlight->id,
                        'seat_id' => $fallbackSeat->id
                    ]);
                }
            });

            return redirect()->route('client.manage.show', $reference)
                ->with('success', 'Flight segment scheduling window reallocated successfully.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function cancelTrip($reference)
    {
        try {
            $booking = Booking::where('booking_reference', strtoupper($reference))
                ->where('user_id', Auth::id())
                ->firstOrFail();
    
            DB::transaction(function () use ($booking) {
                $booking->tickets()->delete();
                $booking->update(['status' => 'cancelled']);
            });
    
            return redirect()->route('client.manage.index')
                ->with('success', "Flight itinerary reference #{$reference} has been officially cancelled.");
    
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'An error occurred while processing your cancellation. Please try again or contact support.']);
        }
    }
}