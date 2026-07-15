<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Flight;
use App\Models\Seat;
use App\Models\Booking;
use App\Models\Ticket;
use App\Models\PromoCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BookingProcessController extends Controller
{

    public function showPassengerForm(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'class' => 'required|in:first,business,economy'
        ]);

        try {
            $flight = Flight::with(['route.departureAirport', 'route.arrivalAirport', 'airplane'])->findOrFail($request->flight_id);
            $class = $request->class;
            $multiplier = $class === 'first' ? 2.50 : ($class === 'business' ? 1.75 : 1.00);
            $finalPrice = $flight->route->base_price * $multiplier;
    
            $user = Auth::user();

            return view('client.pages.booking.passengers', compact('flight', 'class', 'finalPrice', 'user'));
            
        } catch (\Exception $e) {
            return redirect()->route('client.home')
                ->withErrors(['error' => 'Unable to retrieve flight details for booking.']);
        }
    }

    public function showSeatForm(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'class' => 'required|in:first,business,economy',
            'passenger_first_name' => 'required|string|max:100',
            'passenger_last_name' => 'required|string|max:100',
            'passenger_passport_number' => 'required|string|max:20',
            'final_price' => 'required|numeric'
        ]);
    
        try {
            $flight = Flight::with(['airplane', 'route'])->findOrFail($request->flight_id);
            
            $occupiedSeatIds = Ticket::where('flight_id', $flight->id)
                ->pluck('seat_id')
                ->toArray();

            $allSeats = Seat::where('airplane_id', $flight->airplane_id)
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
        
            $passengerData = $request->only(['passenger_first_name', 'passenger_last_name', 'passenger_passport_number', 'class', 'final_price']);
        
            return view('client.pages.booking.seats', compact('flight', 'allSeats', 'occupiedSeatIds', 'passengerData', 'pricing'));

        } catch (\Exception $e) {
            return redirect()->route('client.home')
                ->withErrors(['error' => 'Unable to load the seat selection interface.']);
        }
    }
    
    public function processPayment(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'seat_id' => 'required|exists:seats,id',
            'passenger_first_name' => 'required|string',
            'passenger_last_name' => 'required|string',
            'passenger_passport_number' => 'required|string',
            'final_price' => 'required|numeric',
            'promo_code' => 'nullable|string'
        ]);

        try {
            $pnr = DB::transaction(function () use ($request) {
                $seatTaken = Ticket::where('flight_id', $request->flight_id)
                    ->where('seat_id', $request->seat_id)
                    ->exists();

                if ($seatTaken) {
                    throw new \Exception('seat_taken');
                }

                $totalPrice = $request->final_price;
                $promoId = null;

                if ($request->filled('promo_code')) {
                    $promo = PromoCode::where('code', strtoupper($request->promo_code))
                        ->where('starts_at', '<=', now())
                        ->where('expires_at', '>=', now())
                        ->first();

                    if ($promo) {
                        $promoId = $promo->id;
                        $totalPrice = $promo->type === 'percentage' 
                            ? $totalPrice - ($totalPrice * ($promo->value / 100)) 
                            : max(0, $totalPrice - $promo->value);
                    }
                }

                do {
                    $pnr = strtoupper(Str::random(6));
                } while (Booking::where('booking_reference', $pnr)->exists());

                $booking = Booking::create([
                    'booking_reference' => $pnr,
                    'user_id' => Auth::id(),
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'promo_code_id' => $promoId
                ]);

                Ticket::create([
                    'booking_id' => $booking->id,
                    'flight_id' => $request->flight_id,
                    'seat_id' => $request->seat_id,
                    'passenger_first_name' => $request->passenger_first_name,
                    'passenger_last_name' => $request->passenger_last_name,
                    'passenger_passport_number' => $request->passenger_passport_number,
                    'final_price' => $totalPrice
                ]);

                return $pnr;
            });

            return redirect()->route('client.manage.show', $pnr)
                ->with('success', "Itinerary request submitted. Your booking reference is #{$pnr} and is currently pending administrative approval.");

        } catch (\Exception $e) {
            if ($e->getMessage() === 'seat_taken') {
                return redirect()->route('client.home')
                    ->withErrors(['seat_taken' => 'The selected seat configuration was locked by another passenger session. Please try again.']);
            }

            return redirect()->back()
                ->withErrors(['error' => 'An error occurred during payment processing. Please try again.'])
                ->withInput();
        }
    }
}