<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\PromoCode;
use App\Models\Seat;
use App\Models\Ticket;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingProcessController extends Controller
{
    private const FALLBACK_MULTIPLIERS = [
        'first' => 2.50,
        'business' => 1.75,
        'economy' => 1.00,
    ];

    public function showPassengerForm(Request $request)
    {
        $validated = $request->validate([
            'flight_id' => ['required', 'integer', 'exists:flights,id'],
            'class' => ['required', 'string', 'in:first,business,economy'],
        ]);

        try {
            $flight = Flight::query()
                ->with([
                    'route.departureAirport:id,city,iata_code',
                    'route.arrivalAirport:id,city,iata_code',
                    'route.classPrices:id,route_id,class,multiplier',
                    'airplane:id,model,tail_number',
                ])
                ->where('id', (int) $validated['flight_id'])
                ->where('status', 'Scheduled')
                ->where('departure_time', '>', now())
                ->firstOrFail();

            $class = $validated['class'];
            $finalPrice = $this->calculateClassFare($flight, $class);
            $user = Auth::user();
            $passengerName = $this->resolvePassengerName($user);

            return view('client.pages.booking.passengers', compact(
                'flight',
                'class',
                'finalPrice',
                'user',
                'passengerName'
            ));
        } catch (\Throwable $e) {
            Log::error('BookingProcessController@showPassengerForm failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('client.home')
                ->withErrors(['error' => 'Unable to retrieve flight details for booking.']);
        }
    }

    public function showSeatForm(Request $request)
    {
        $validated = $request->validate([
            'flight_id' => ['required', 'integer', 'exists:flights,id'],
            'class' => ['required', 'string', 'in:first,business,economy'],
            'passenger_passport_number' => ['required', 'string', 'min:4', 'max:20', 'regex:/^[A-Za-z0-9-]+$/'],
        ]);

        try {
            $flight = Flight::query()
                ->with([
                    'airplane:id,model,tail_number',
                    'route.departureAirport:id,city,iata_code',
                    'route.arrivalAirport:id,city,iata_code',
                    'route.classPrices:id,route_id,class,multiplier',
                ])
                ->where('id', (int) $validated['flight_id'])
                ->where('status', 'Scheduled')
                ->where('departure_time', '>', now())
                ->firstOrFail();

            $occupiedSeatIds = Ticket::query()
                ->where('flight_id', $flight->id)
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

            $selectedClass = $validated['class'];
            $finalPrice = $this->calculateClassFare($flight, $selectedClass);
            $passengerName = $this->resolvePassengerName(Auth::user());

            $passengerData = [
                'passenger_first_name' => $passengerName['first_name'],
                'passenger_last_name' => $passengerName['last_name'],
                'passenger_passport_number' => Str::upper(trim($validated['passenger_passport_number'])),
                'class' => $selectedClass,
                'final_price' => $finalPrice,
            ];

            return view('client.pages.booking.seats', compact(
                'flight',
                'allSeats',
                'occupiedSeatIds',
                'passengerData',
                'pricing'
            ));
        } catch (\Throwable $e) {
            Log::error('BookingProcessController@showSeatForm failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('client.home')
                ->withErrors(['error' => 'Unable to load the seat selection interface.']);
        }
    }

    public function processPayment(Request $request)
    {
        $throttleKey = 'booking-payment|'.(Auth::id() ?? 'guest').'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 15)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->except('promo_code'))
                ->withErrors(['error' => "Too many booking attempts. Please wait {$seconds} seconds."]);
        }

        $validated = $request->validate([
            'flight_id' => ['required', 'integer', 'exists:flights,id'],
            'seat_id' => ['required', 'integer', 'exists:seats,id'],
            'passenger_passport_number' => ['required', 'string', 'min:4', 'max:20', 'regex:/^[A-Za-z0-9-]+$/'],
            'promo_code' => ['nullable', 'string', 'max:32', 'regex:/^[A-Za-z0-9_-]+$/'],
        ]);

        RateLimiter::hit($throttleKey, 60);

        try {
            $passengerName = $this->resolvePassengerName(Auth::user());

            $pnr = DB::transaction(function () use ($validated, $passengerName) {
                $flight = Flight::query()
                    ->with('route.classPrices')
                    ->where('id', (int) $validated['flight_id'])
                    ->where('status', 'Scheduled')
                    ->where('departure_time', '>', now())
                    ->lockForUpdate()
                    ->firstOrFail();

                $seat = Seat::query()
                    ->where('id', (int) $validated['seat_id'])
                    ->where('airplane_id', $flight->airplane_id)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (! $seat) {
                    throw ValidationException::withMessages([
                        'seat_id' => 'Selected seat is not available on this aircraft.',
                    ]);
                }

                $seatTaken = Ticket::query()
                    ->where('flight_id', $flight->id)
                    ->where('seat_id', $seat->id)
                    ->exists();

                if ($seatTaken) {
                    throw new \RuntimeException('seat_taken');
                }

                $fare = $this->calculateClassFare($flight, $seat->class);
                $promoId = null;

                if (! empty($validated['promo_code'])) {
                    $code = Str::upper(trim($validated['promo_code']));
                    $now = now();

                    $promo = PromoCode::query()
                        ->where('code', $code)
                        ->where('starts_at', '<=', $now)
                        ->where('expires_at', '>=', $now)
                        ->where(function ($q) use ($flight) {
                            $q->whereNull('route_id')
                                ->orWhere('route_id', $flight->route_id);
                        })
                        ->lockForUpdate()
                        ->first();

                    if ($promo && ($promo->usage_limit === null || $promo->used_count < $promo->usage_limit)) {
                        $promoId = $promo->id;
                        $fare = $promo->type === 'percentage'
                            ? round(max(0, $fare * (1 - ((float) $promo->value / 100))), 2)
                            : round(max(0, $fare - (float) $promo->value), 2);

                        $promo->increment('used_count');
                    }
                }

                $pnr = $this->generateUniquePnr();

                $booking = Booking::create([
                    'booking_reference' => $pnr,
                    'user_id' => Auth::id(),
                    'total_price' => $fare,
                    'status' => 'pending',
                    'promo_code_id' => $promoId,
                ]);

                Ticket::create([
                    'booking_id' => $booking->id,
                    'flight_id' => $flight->id,
                    'seat_id' => $seat->id,
                    'passenger_first_name' => $passengerName['first_name'],
                    'passenger_last_name' => $passengerName['last_name'],
                    'passenger_passport_number' => Str::upper(trim($validated['passenger_passport_number'])),
                    'final_price' => $fare,
                ]);

                return $pnr;
            });

            return redirect()
                ->route('client.manage.show', $pnr)
                ->with('success', "Itinerary request submitted. Your booking reference is #{$pnr} and is currently pending administrative approval.");
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput($request->except('promo_code'));
        } catch (QueryException $e) {
            if (str_contains($e->getMessage(), 'tickets_flight_id_seat_id_unique') || $e->getCode() === '23000') {
                return redirect()->route('client.home')
                    ->withErrors(['seat_taken' => 'The selected seat configuration was locked by another passenger session. Please try again.']);
            }

            Log::error('BookingProcessController@processPayment DB error', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'An error occurred during payment processing. Please try again.'])
                ->withInput($request->except('promo_code'));
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'seat_taken') {
                return redirect()->route('client.home')
                    ->withErrors(['seat_taken' => 'The selected seat configuration was locked by another passenger session. Please try again.']);
            }

            throw $e;
        } catch (\Throwable $e) {
            Log::error('BookingProcessController@processPayment failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withErrors(['error' => 'An error occurred during payment processing. Please try again.'])
                ->withInput($request->except('promo_code'));
        }
    }

    private function resolvePassengerName($user): array
    {
        $fullName = trim((string) ($user?->name ?? ''));
        $parts = $fullName !== '' ? preg_split('/\s+/', $fullName, 2) : [];

        return [
            'first_name' => trim((string) ($user?->first_name ?? ($parts[0] ?? ''))),
            'last_name' => trim((string) ($user?->last_name ?? ($parts[1] ?? ''))),
        ];
    }

    private function calculateClassFare(Flight $flight, string $class): float
    {
        $basePrice = (float) ($flight->route?->base_price ?? 0);
        $multiplier = (float) ($flight->route?->classPrices?->firstWhere('class', $class)?->multiplier
            ?? self::FALLBACK_MULTIPLIERS[$class]
            ?? 1.00);

        return round($basePrice * $multiplier, 2);
    }

    private function generateUniquePnr(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $code = '';
            for ($i = 0; $i < 6; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }

            if (! Booking::where('booking_reference', $code)->exists()) {
                return $code;
            }
        }

        return Booking::generateReference('SKL');
    }
}
