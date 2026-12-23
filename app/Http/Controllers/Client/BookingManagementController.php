<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\Seat;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingManagementController extends Controller
{
    private const FALLBACK_MULTIPLIERS = [
        'first' => 2.50,
        'business' => 1.75,
        'economy' => 1.00,
    ];

    public function index()
    {
        try {
            $trips = Booking::query()
                ->with([
                    'tickets.flight.route.departureAirport:id,city,iata_code',
                    'tickets.flight.route.arrivalAirport:id,city,iata_code',
                    'tickets.flight.airplane:id,model,tail_number',
                    'tickets.seat:id,seat_number,class',
                ])
                ->where('user_id', Auth::id())
                ->whereIn('status', ['pending', 'confirmed', 'cancelled', 'refunded'])
                ->orderByDesc('created_at')
                ->get();

            return view('client.pages.manage.index', compact('trips'));
        } catch (\Throwable $e) {
            Log::error('BookingManagementController@index failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('client.home')
                ->withErrors(['error' => 'Unable to retrieve your booking history.']);
        }
    }

    public function showTrip(string $reference)
    {
        try {
            $normalizedRef = Str::upper(trim($reference));

            $booking = Booking::query()
                ->with([
                    'tickets.flight.route.departureAirport:id,city,iata_code',
                    'tickets.flight.route.arrivalAirport:id,city,iata_code',
                    'tickets.flight.airplane:id,model,tail_number',
                    'tickets.seat:id,seat_number,class',
                    'promoCode:id,code,type,value',
                ])
                ->where('booking_reference', $normalizedRef)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            return view('client.pages.manage.show', compact('booking'));
        } catch (ModelNotFoundException) {
            return redirect()->route('client.manage.index')
                ->withErrors(['error' => 'The requested booking reference could not be found.']);
        } catch (\Throwable $e) {
            Log::error('BookingManagementController@showTrip failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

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
        $throttleKey = 'checkin|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->except('pnr'))
                ->withErrors(['checkin_error' => "Too many check-in attempts. Try again in {$seconds} seconds."]);
        }

        $validated = $request->validate([
            'pnr' => ['required', 'string', 'min:6', 'max:16', 'regex:/^[A-Za-z0-9-]+$/'],
            'last_name' => ['required', 'string', 'max:100'],
        ]);

        RateLimiter::hit($throttleKey, 60);

        try {
            $pnr = Str::upper(trim($validated['pnr']));
            $lastName = Str::lower(trim($validated['last_name']));

            $booking = Booking::query()
                ->with([
                    'tickets.flight.route.departureAirport:id,city,iata_code',
                    'tickets.flight.route.arrivalAirport:id,city,iata_code',
                    'tickets.flight.airplane:id,model,tail_number',
                    'tickets.seat:id,seat_number,class',
                ])
                ->where('booking_reference', $pnr)
                ->where('status', 'confirmed')
                ->whereHas('tickets', function ($query) use ($lastName) {
                    $query->whereRaw('LOWER(passenger_last_name) = ?', [$lastName]);
                })
                ->first();

            if (! $booking) {
                return back()
                    ->withInput($request->except('pnr'))
                    ->withErrors(['checkin_error' => 'No active booking record matches that PNR and Last Name combination.']);
            }

            return back()->with([
                'success' => 'Digital flight manifest successfully processed.',
                'activeCheckIn' => $booking,
            ]);
        } catch (\Throwable $e) {
            Log::error('BookingManagementController@processCheckIn failed', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->except('pnr'))
                ->withErrors(['checkin_error' => 'Unable to process check-in right now.']);
        }
    }

    public function showFlightStatus(Request $request)
    {
        $flightData = null;

        try {
            if ($request->filled('flight_number')) {
                $throttleKey = 'flight-status|'.$request->ip();

                if (RateLimiter::tooManyAttempts($throttleKey, 30)) {
                    $seconds = RateLimiter::availableIn($throttleKey);

                    return back()
                        ->withInput()
                        ->withErrors(['status_error' => "Too many requests. Please wait {$seconds} seconds."]);
                }

                $validated = $request->validate([
                    'flight_number' => ['required', 'string', 'min:3', 'max:10', 'regex:/^[A-Za-z0-9]+$/'],
                ]);

                RateLimiter::hit($throttleKey, 60);

                $flightData = Flight::query()
                    ->with([
                        'route.departureAirport:id,city,iata_code',
                        'route.arrivalAirport:id,city,iata_code',
                        'airplane:id,model,tail_number',
                    ])
                    ->where('flight_number', Str::upper(trim($validated['flight_number'])))
                    ->orderByDesc('departure_time')
                    ->first();
            }

            return view('client.pages.manage.status', compact('flightData'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('BookingManagementController@showFlightStatus failed', [
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['status_error' => 'Unable to retrieve flight status information at this time.']);
        }
    }

    public function modifySeat(Request $request, string $reference)
    {
        try {
            $booking = Booking::query()
                ->with(['promoCode', 'tickets.seat'])
                ->where('booking_reference', Str::upper(trim($reference)))
                ->where('user_id', Auth::id())
                ->where('status', 'confirmed')
                ->firstOrFail();

            $ticketId = $request->query('ticket_id');
            $ticket = $ticketId
                ? $booking->tickets->firstWhere('id', (int) $ticketId)
                : $booking->tickets->first();

            if (! $ticket) {
                return redirect()->route('client.manage.show', $booking->booking_reference)
                    ->withErrors(['error' => 'No ticket found for seat modification.']);
            }

            $flight = Flight::query()
                ->with(['airplane', 'route.classPrices'])
                ->findOrFail($ticket->flight_id);

            $occupiedSeatIds = Ticket::query()
                ->where('flight_id', $flight->id)
                ->where('id', '!=', $ticket->id)
                ->pluck('seat_id')
                ->all();

            $allSeats = Seat::query()
                ->where('airplane_id', $flight->airplane_id)
                ->where('is_active', true)
                ->orderBy('row_number')
                ->orderBy('column_letter')
                ->get()
                ->groupBy('row_number');

            $classMultipliers = $flight->route->classPrices->pluck('multiplier', 'class');
            $pricing = [
                'base' => (float) $flight->route->base_price,
                'first' => (float) ($classMultipliers['first'] ?? self::FALLBACK_MULTIPLIERS['first']),
                'business' => (float) ($classMultipliers['business'] ?? self::FALLBACK_MULTIPLIERS['business']),
                'economy' => (float) ($classMultipliers['economy'] ?? self::FALLBACK_MULTIPLIERS['economy']),
            ];

            return view('client.pages.manage.modify-seat', compact(
                'booking',
                'ticket',
                'flight',
                'allSeats',
                'occupiedSeatIds',
                'pricing'
            ));
        } catch (\Throwable $e) {
            Log::error('BookingManagementController@modifySeat failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('client.manage.index')
                ->withErrors(['error' => 'Unable to load the seat selection interface.']);
        }
    }

    public function updateSeat(Request $request, string $reference)
    {
        $validated = $request->validate([
            'ticket_id' => ['required', 'integer', 'exists:tickets,id'],
            'seat_id' => ['required', 'integer', 'exists:seats,id'],
        ]);

        try {
            $normalizedRef = Str::upper(trim($reference));

            $result = DB::transaction(function () use ($validated, $normalizedRef) {
                $booking = Booking::query()
                    ->with('promoCode')
                    ->where('booking_reference', $normalizedRef)
                    ->where('user_id', Auth::id())
                    ->where('status', 'confirmed')
                    ->lockForUpdate()
                    ->firstOrFail();

                $ticket = Ticket::query()
                    ->where('id', (int) $validated['ticket_id'])
                    ->where('booking_id', $booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $flight = Flight::query()
                    ->with(['route.classPrices'])
                    ->findOrFail($ticket->flight_id);

                $targetSeat = Seat::query()
                    ->where('id', (int) $validated['seat_id'])
                    ->where('airplane_id', $flight->airplane_id)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (! $targetSeat) {
                    throw ValidationException::withMessages([
                        'seat_id' => 'Selected seat is unavailable for this aircraft.',
                    ]);
                }

                $seatTaken = Ticket::query()
                    ->where('flight_id', $flight->id)
                    ->where('seat_id', $targetSeat->id)
                    ->where('id', '!=', $ticket->id)
                    ->exists();

                if ($seatTaken) {
                    throw ValidationException::withMessages([
                        'seat_id' => 'The chosen seat has already been reserved.',
                    ]);
                }

                $multiplier = (float) ($flight->route->classPrices
                    ->firstWhere('class', $targetSeat->class)?->multiplier
                    ?? self::FALLBACK_MULTIPLIERS[$targetSeat->class]
                    ?? 1.00);

                $newTicketPrice = round((float) $flight->route->base_price * $multiplier, 2);
                $ticket->update([
                    'seat_id' => $targetSeat->id,
                    'final_price' => $newTicketPrice,
                ]);

                $subtotal = (float) Ticket::query()
                    ->where('booking_id', $booking->id)
                    ->sum('final_price');

                $newTotalPrice = $this->applyPromoDiscount($subtotal, $booking->promoCode);
                $booking->update(['total_price' => $newTotalPrice]);

                return $targetSeat;
            });

            return redirect()
                ->route('client.manage.show', $normalizedRef)
                ->with('success', "Seat reassigned to {$result->seat_number} ({$result->class} Class). Invoice adjusted.");
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            Log::error('BookingManagementController@updateSeat failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['seat_error' => 'Unable to update seat assignment. Please try again.'])
                ->withInput();
        }
    }

    public function changeFlightDate(Request $request, string $reference)
    {
        try {
            $booking = Booking::query()
                ->with(['tickets.flight.route', 'tickets.seat'])
                ->where('booking_reference', Str::upper(trim($reference)))
                ->where('user_id', Auth::id())
                ->where('status', 'confirmed')
                ->firstOrFail();

            $currentFlight = $booking->tickets->first()?->flight;

            if (! $currentFlight) {
                return redirect()->route('client.manage.index')
                    ->withErrors(['error' => 'No active flight segment found on this booking.']);
            }

            $alternativeFlights = Flight::query()
                ->where('route_id', $currentFlight->route_id)
                ->where('id', '!=', $currentFlight->id)
                ->where('status', 'Scheduled')
                ->where('departure_time', '>=', now())
                ->orderBy('departure_time')
                ->get();

            return view('client.pages.manage.change-date', compact('booking', 'currentFlight', 'alternativeFlights'));
        } catch (\Throwable $e) {
            Log::error('BookingManagementController@changeFlightDate failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('client.manage.index')
                ->withErrors(['error' => 'Unable to retrieve flight scheduling options.']);
        }
    }

    public function updateFlightDate(Request $request, string $reference)
    {
        $validated = $request->validate([
            'new_flight_id' => ['required', 'integer', 'exists:flights,id'],
        ]);

        $normalizedRef = Str::upper(trim($reference));

        try {
            DB::transaction(function () use ($normalizedRef, $validated) {
                $booking = Booking::query()
                    ->with(['tickets.seat', 'promoCode'])
                    ->where('booking_reference', $normalizedRef)
                    ->where('user_id', Auth::id())
                    ->where('status', 'confirmed')
                    ->lockForUpdate()
                    ->firstOrFail();

                $newFlight = Flight::query()
                    ->with('route.classPrices')
                    ->where('id', (int) $validated['new_flight_id'])
                    ->where('status', 'Scheduled')
                    ->where('departure_time', '>=', now())
                    ->lockForUpdate()
                    ->firstOrFail();

                $assignedSeatIds = Ticket::query()
                    ->where('flight_id', $newFlight->id)
                    ->lockForUpdate()
                    ->pluck('seat_id')
                    ->all();

                $reassignments = [];

                foreach ($booking->tickets as $ticket) {
                    $seatClass = $ticket->seat?->class ?? 'economy';

                    $fallbackSeat = Seat::query()
                        ->where('airplane_id', $newFlight->airplane_id)
                        ->where('class', $seatClass)
                        ->where('is_active', true)
                        ->whereNotIn('id', $assignedSeatIds)
                        ->lockForUpdate()
                        ->first();

                    if (! $fallbackSeat) {
                        throw ValidationException::withMessages([
                            'new_flight_id' => "Cabin class ({$seatClass}) has no available seats on the selected flight.",
                        ]);
                    }

                    $assignedSeatIds[] = $fallbackSeat->id;
                    $multiplier = (float) ($newFlight->route->classPrices
                        ->firstWhere('class', $seatClass)?->multiplier
                        ?? self::FALLBACK_MULTIPLIERS[$seatClass]
                        ?? 1.00);

                    $reassignments[] = [
                        'ticket' => $ticket,
                        'seat_id' => $fallbackSeat->id,
                        'final_price' => round((float) $newFlight->route->base_price * $multiplier, 2),
                    ];
                }

                foreach ($reassignments as $item) {
                    $item['ticket']->update([
                        'flight_id' => $newFlight->id,
                        'seat_id' => $item['seat_id'],
                        'final_price' => $item['final_price'],
                    ]);
                }

                $subtotal = collect($reassignments)->sum('final_price');
                $booking->update([
                    'total_price' => $this->applyPromoDiscount((float) $subtotal, $booking->promoCode),
                ]);
            });

            return redirect()
                ->route('client.manage.show', $normalizedRef)
                ->with('success', 'Flight segment scheduling window reallocated successfully.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Throwable $e) {
            Log::error('BookingManagementController@updateFlightDate failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Unable to change flight date. Please try again.']);
        }
    }

    public function cancelTrip(string $reference)
    {
        $normalizedRef = Str::upper(trim($reference));

        try {
            DB::transaction(function () use ($normalizedRef) {
                $booking = Booking::query()
                    ->where('booking_reference', $normalizedRef)
                    ->where('user_id', Auth::id())
                    ->whereIn('status', ['pending', 'confirmed'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $booking->tickets()->delete();
                $booking->update(['status' => 'cancelled']);
            });

            return redirect()
                ->route('client.manage.index')
                ->with('success', "Flight itinerary reference #{$normalizedRef} has been officially cancelled.");
        } catch (\Throwable $e) {
            Log::error('BookingManagementController@cancelTrip failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'An error occurred while processing your cancellation. Please try again or contact support.']);
        }
    }

    private function applyPromoDiscount(float $subtotal, ?object $promo): float
    {
        if (! $promo) {
            return round($subtotal, 2);
        }

        if ($promo->type === 'percentage') {
            $discounted = $subtotal * (1 - ((float) $promo->value / 100));
            return round(max(0, $discounted), 2);
        }

        return round(max(0, $subtotal - (float) $promo->value), 2);
    }
}
