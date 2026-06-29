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
    /**
     * Stage 1: Display Passenger Manifest Collection Form
     */
    public function showPassengerForm(Request $request)
    {
        $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'class' => 'required|in:first,business,economy'
        ]);

        $flight = Flight::with(['route.departureAirport', 'route.arrivalAirport', 'airplane'])->findOrFail($request->flight_id);
        $class = $request->class;

        // Calculate exact tier multi-tier rate
        $multiplier = $class === 'first' ? 2.50 : ($class === 'business' ? 1.75 : 1.00);
        $finalPrice = $flight->route->base_price * $multiplier;

        return view('client.pages.booking.passengers', compact('flight', 'class', 'finalPrice'));
    }

    /**
     * Stage 2: Display Interactive Seat Selection Grid
     */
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
    
        $flight = Flight::with(['airplane', 'route'])->findOrFail($request->flight_id);
        
        // Fetch live system bookings to flag occupied spaces instantly
        $occupiedSeatIds = Ticket::where('flight_id', $flight->id)
            ->pluck('seat_id')
            ->toArray();
    
        // Pull ALL seats for this aircraft tail number to build out the LOPA framework
        $allSeats = Seat::where('airplane_id', $flight->airplane_id)
            ->where('is_active', true)
            ->orderBy('row_number')
            ->orderBy('column_letter')
            ->get()
            ->groupBy('row_number'); // Matrix rows lookup engine
    
        // Collect base price and multipliers to dynamically update prices via data-attributes
        $pricing = [
            'base' => $flight->route->base_price,
            'first' => 2.50,
            'business' => 1.75,
            'economy' => 1.00
        ];
    
        $passengerData = $request->only(['passenger_first_name', 'passenger_last_name', 'passenger_passport_number', 'class', 'final_price']);
    
        return view('client.pages.booking.seats', compact('flight', 'allSeats', 'occupiedSeatIds', 'passengerData', 'pricing'));
    }

    /**
     * Stage 3: Secure Booking Execution Transaction (Payment & PNR Output)
     */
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

        return DB::transaction(function () use ($request) {
            // Re-verify real-time availability to avoid race conditions
            $seatTaken = Ticket::where('flight_id', $request->flight_id)->where('seat_id', $request->seat_id)->exists();
            if ($seatTaken) {
                return redirect()->route('client.home')->withErrors(['seat_taken' => 'The selected seat configuration was locked by another passenger session. Please try again.']);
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
                    if ($promo->type === 'percentage') {
                        $totalPrice -= ($totalPrice * ($promo->value / 100));
                    } else {
                        $totalPrice = max(0, $totalPrice - $promo->value);
                    }
                }
            }

            // Generate clean unique 6-character PNR
            do {
                $pnr = strtoupper(Str::random(6));
            } while (Booking::where('booking_reference', $pnr)->exists());

            // Write to Bookings Table
            $booking = Booking::create([
                'booking_reference' => $pnr,
                'user_id' => Auth::id(),
                'total_price' => $totalPrice,
                'status' => 'confirmed',
                'promo_code_id' => $promoId
            ]);

            // Write to Tickets Table
            Ticket::create([
                'booking_id' => $booking->id,
                'flight_id' => $request->flight_id,
                'seat_id' => $request->seat_id,
                'passenger_first_name' => $request->passenger_first_name,
                'passenger_last_name' => $request->passenger_last_name,
                'passenger_passport_number' => $request->passenger_passport_number,
                'final_price' => $totalPrice
            ]);

            return redirect()->route('client.manage.show', $pnr)
                ->with('success', "Itinerary confirmed successfully. Your corporate booking locator reference is #{$pnr}.");
        });
    }
}