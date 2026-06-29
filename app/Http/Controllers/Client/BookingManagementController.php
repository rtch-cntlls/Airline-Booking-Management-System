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
        $trips = \App\Models\Booking::with([
            'tickets.flight.route.departureAirport',
            'tickets.flight.route.arrivalAirport',
            'tickets.flight.airplane'
        ])
        ->where('user_id', Auth::id())
        ->whereIn('status', ['pending', 'confirmed'])
        ->orderBy('created_at', 'desc')
        ->get();
    
        return view('client.pages.manage.index', compact('trips'));
    }

    public function showTrip($reference)
    {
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
            return redirect()->back()
                ->withInput()
                ->withErrors(['checkin_error' => 'No active booking record matches that PNR and Last Name combination.']);
        }

        return redirect()->back()->with([
            'success' => 'Digital flight manifest successfully processed.',
            'activeCheckIn' => $booking
        ]);
    }

    public function showFlightStatus(Request $request)
    {
        $flightData = null;
    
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
    }

/**
 * Interface Target: Render the custom horizontal layout grid map.
 */
    public function modifySeat(Request $request, $reference)
    {
        $booking = \App\Models\Booking::with('promoCode')
            ->where('booking_reference', strtoupper($reference))
            ->where('user_id', \Auth::id())
            ->where('status', 'confirmed')
            ->firstOrFail();

        $ticket = \App\Models\Ticket::with('seat')->where('booking_id', $booking->id)->firstOrFail();
        $flight = \App\Models\Flight::with(['airplane', 'route'])->findOrFail($ticket->flight_id);
        
        // Track row exclusions so passengers can select their currently assigned node if needed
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

        // Structural multipliers matching your initial booking step configurations
        $pricing = [
            'base' => $flight->route->base_price,
            'first' => 2.50,
            'business' => 1.75,
            'economy' => 1.00
        ];

        return view('client.pages.manage.modify-seat', compact('booking', 'ticket', 'flight', 'allSeats', 'occupiedSeatIds', 'pricing'));
    }

    /**
     * Action Vector: Determine the target tier class, update the fare, and save the record.
     */
    public function updateSeat(Request $request, $reference)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'seat_id' => 'required|exists:seats,id'
        ]);

        $booking = \App\Models\Booking::where('booking_reference', strtoupper($reference))
            ->where('user_id', \Auth::id())
            ->firstOrFail();

        $ticket = \App\Models\Ticket::where('id', $request->ticket_id)
            ->where('booking_id', $booking->id)
            ->firstOrFail();

        $flight = \App\Models\Flight::with('route')->findOrFail($ticket->flight_id);
        $targetSeat = \App\Models\Seat::findOrFail($request->seat_id);

        // Race condition barrier check
        $seatTaken = \App\Models\Ticket::where('flight_id', $ticket->flight_id)
            ->where('seat_id', $request->seat_id)
            ->where('id', '!=', $ticket->id)
            ->exists();

        if ($seatTaken) {
            return redirect()->back()->withErrors(['seat_error' => 'The chosen node coordinates have already been reserved.']);
        }

        // Dynamic pricing matrix calculation
        $multipliers = [
            'first' => 2.50,
            'business' => 1.75,
            'economy' => 1.00
        ];

        $basePrice = $flight->route->base_price;
        $targetMultiplier = $multipliers[$targetSeat->class] ?? 1.00;
        
        // Calculate new total fare base cost
        $newTotalPrice = $basePrice * $targetMultiplier;

        // Apply active promotional discount code offsets if present
        if ($booking->promoCode) {
            $newTotalPrice = max(0, $newTotalPrice - $booking->promoCode->value);
        }

        // Wrap state tracking mutations inside a transactional block
        \DB::transaction(function () use ($ticket, $booking, $targetSeat, $newTotalPrice) {
            // 1. Move passenger to new seat location coordinates
            $ticket->update(['seat_id' => $targetSeat->id]);

            // 2. Adjust total collected funds to mirror the changes
            $booking->update(['total_price' => $newTotalPrice]);
        });

        return redirect()->route('client.manage.show', $reference)
            ->with('success', "Seat reassigned to {$targetSeat->seat_number} ({$targetSeat->class} Class). Invoice adjusted.");
    }

    /**
     * Interface Target: Display alternative matching flights for scheduling changes.
     */
    public function changeFlightDate(Request $request, $reference)
    {
        $booking = Booking::with('tickets.flight.route')->where('booking_reference', strtoupper($reference))
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $currentFlight = $booking->tickets->first()->flight;

        // Find alternative flights servicing the exact same route index map
        $alternativeFlights = Flight::where('route_id', $currentFlight->route_id)
            ->where('id', '!=', $currentFlight->id)
            ->where('departure_time', '>=', now())
            ->orderBy('departure_time', 'asc')
            ->get();

        return view('client.pages.manage.change-date', compact('booking', 'currentFlight', 'alternativeFlights'));
    }

    /**
     * Action Vector: Process the structural flight reallocation change step.
     */
    public function updateFlightDate(Request $request, $reference)
    {
        $request->validate([
            'new_flight_id' => 'required|exists:flights,id'
        ]);

        $booking = Booking::with('tickets')->where('booking_reference', strtoupper($reference))
            ->where('user_id', Auth::id())
            ->firstOrFail();

        DB::transaction(function () use ($booking, $request) {
            foreach ($booking->tickets as $ticket) {
                // Find matching seat tier class code on the alternate airframe payload
                $newFlight = Flight::findOrFail($request->new_flight_id);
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

        return redirect()->route('client.pages.manage.show', $reference)
            ->with('success', 'Flight segment scheduling window reallocated successfully.');
    }

    /**
     * Action Vector: Process entire trip cancellation and drop child rows under database rules.
     */
    public function cancelTrip($reference)
    {
        $booking = Booking::where('booking_reference', strtoupper($reference))
            ->where('user_id', Auth::id())
            ->firstOrFail();

        DB::transaction(function () use ($booking) {
            // Nullify and tear down database reservation connections
            $booking->tickets()->delete();
            $booking->update(['status' => 'cancelled']);
        });

        return redirect()->route('client.pages.manage.show', $reference)
            ->with('success', "Flight itinerary reference #{$reference} has been officially cancelled. Seat allocations released.");
    }
}