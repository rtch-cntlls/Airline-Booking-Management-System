<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\Seat;
use App\Models\Ticket;
use App\Models\PromoCode;
use App\Models\RouteClassPrice;
use App\Models\DynamicPricingRule;
use App\Models\BookingOverride;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmed;

class AdminReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'tickets.flight.route.departureAirport', 'tickets.flight.route.arrivalAirport']);

        $sort = $request->query('s', 'created_at');
        $direction = $request->query('d', 'desc');
       
        $allowedSorts = ['booking_reference', 'total_price', 'status', 'created_at'];
        $sort = in_array($sort, $allowedSorts) ? $sort : 'created_at';
        $direction = in_array($direction, ['asc', 'desc']) ? $direction : 'desc';

        $query->orderBy($sort, $direction);

        $bookings = $query->paginate(15)->withQueryString();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('booking_reference', 'LIKE', "%{$search}%")
                  ->orWhereHas('tickets', function($tQ) use ($search) {
                      $tQ->where('passenger_first_name', 'LIKE', "%{$search}%")
                         ->orWhere('passenger_last_name', 'LIKE', "%{$search}%")
                         ->orWhere('passenger_passport_number', 'LIKE', "%{$search}%")
                         ->orWhereHas('flight', function($fQ) use ($search) {
                             $fQ->where('flight_number', 'LIKE', "%{$search}%");
                         });
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        $now = now();
        $currentWeekStart = $now->copy()->startOfWeek();
        $prevWeekStart = $now->copy()->subWeek()->startOfWeek();
        $prevWeekEnd = $now->copy()->subWeek()->endOfWeek();

        $getCount = fn($start, $end, $status) => Booking::where('status', $status)
            ->whereBetween('created_at', [$start, $end])->count();

        $currConfirmed = $getCount($currentWeekStart, $now, 'confirmed');
        $prevConfirmed = $getCount($prevWeekStart, $prevWeekEnd, 'confirmed');
        $confirmedGrowth = $prevConfirmed > 0 ? (($currConfirmed - $prevConfirmed) / $prevConfirmed) * 100 : 0;

        $summaryCards = [
            ['title' => 'Confirmed', 'value' => Booking::where('status', 'confirmed')->count(), 'badge' => 'LIVE', 'growth' => $confirmedGrowth, 'style' => ['bg' => '#dcfce7', 'text' => '#166534']],
            ['title' => 'Pending', 'value' => Booking::where('status', 'pending')->count(), 'badge' => 'QUEUE', 'growth' => 0, 'style' => ['bg' => '#fef9c3', 'text' => '#854d0e']],
            ['title' => 'Cancelled', 'value' => Booking::where('status', 'cancelled')->count(), 'badge' => 'VOID', 'growth' => 0, 'style' => ['bg' => '#fee2e2', 'text' => '#991b1b']],
            ['title' => 'Refunded', 'value' => Booking::where('status', 'refunded')->count(), 'badge' => 'REVOKE', 'growth' => 0, 'style' => ['bg' => '#f3f4f6', 'text' => '#374151']],
        ];

        $bookings = $query->latest()->paginate(15)->withQueryString();
        
        $activeFlights = Flight::with(['route.departureAirport', 'route.arrivalAirport', 'airplane'])->whereIn('status', ['Scheduled', 'Delayed'])->get();

        return view('admin.pages.booking.index', compact('bookings', 'activeFlights', 'summaryCards'));
    }

    public function getAvailableSeats(Flight $flight)
    {
        $occupiedSeatIds = Ticket::where('flight_id', $flight->id)->pluck('seat_id')->toArray();
        
        $seats = Seat::where('airplane_id', $flight->airplane_id)
            ->where('is_active', true)
            ->whereNotIn('id', occupiedSeatIds)
            ->orderBy('row_number', 'asc')
            ->orderBy('column_letter', 'asc')
            ->get();

        return response()->json($seats);
    }

    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'flight_id'                 => 'required|exists:flights,id',
            'seat_id'                   => 'required|exists:seats,id',
            'passenger_first_name'      => 'required|string|max:100',
            'passenger_last_name'       => 'required|string|max:100',
            'passenger_passport_number' => 'nullable|string|max:50',
            'promo_code'                => 'nullable|string'
        ]);

        return DB::transaction(function () use ($validated) {
            $flight = Flight::with('route')->findOrFail($validated['flight_id']);
            $seat = Seat::findOrFail($validated['seat_id']);

            $basePrice = $flight->route->base_price;

            $classModifier = RouteClassPrice::where('route_id', $flight->route_id)
                ->where('class', $seat->class)
                ->value('multiplier') ?? 1.00;

            $calculatedFare = $basePrice * $classModifier;

            $daysToDeparture = now()->diffInDays($flight->departure_time, false);
            $soldSeatsCount = Ticket::where('flight_id', $flight->id)->count();

            $dynamicRule = DynamicPricingRule::where('is_active', true)
                ->where(function ($query) use ($daysToDeparture, $soldSeatsCount) {
                    $query->where('days_before_departure', '>=', $daysToDeparture)
                          ->orWhere('remaining_seats_threshold', '>=', $soldSeatsCount);
                })
                ->orderBy('price_modifier_percentage', 'desc')
                ->first();

            if ($dynamicRule) {
                $calculatedFare += ($calculatedFare * ($dynamicRule->price_modifier_percentage / 100));
            }

            $promoId = null;
            if (!empty($validated['promo_code'])) {
                $promo = PromoCode::where('code', strtoupper($validated['promo_code']))
                    ->where('starts_at', '<=', now())
                    ->where('expires_at', '>=', now())
                    ->where(function($q) use ($flight) {
                        $q->whereNull('route_id')->orWhere('route_id', $flight->route_id);
                    })
                    ->first();

                if ($promo && ($promo->usage_limit === null || $promo->used_count < $promo->usage_limit)) {
                    $promoId = $promo->id;
                    if ($promo->type === 'percentage') {
                        $calculatedFare -= ($calculatedFare * ($promo->value / 100));
                    } else {
                        $calculatedFare -= $promo->value;
                    }
                    $promo->increment('used_count');
                }
            }

            $finalFare = max($calculatedFare, 0.00);

            $booking = Booking::create([
                'booking_reference' => strtoupper(Str::random(6)),
                'user_id'           => Auth::id() ?? null,
                'total_price'       => $finalFare,
                'status'            => 'confirmed',
                'promo_code_id'     => $promoId
            ]);

            Ticket::create([
                'booking_id'                => $booking->id,
                'flight_id'                 => $flight->id,
                'seat_id'                   => $seat->id,
                'passenger_first_name'      => $validated['passenger_first_name'],
                'passenger_last_name'       => $validated['passenger_last_name'],
                'passenger_passport_number' => $validated['passenger_passport_number'],
                'final_price'               => $finalFare
            ]);

            return redirect()->route('admin.booking.index')
                ->with('success', "Transaction Logized. Seat {$seat->seat_number} assigned under reference: {$booking->booking_reference}");
        });
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'tickets.flight', 'tickets.seat', 'overrides.admin']);
        return view('admin.pages.booking.show', compact('booking'));
    }
    
    public function override(Request $request, Booking $booking)
    {
        $request->validate([
            'action_type' => 'required|in:modify_price,cancel,refund',
            'reason' => 'required|string|min:5',
            'refund_amount' => 'required_if:action_type,refund|numeric|min:0|max:' . $booking->total_price,
            'new_total' => 'required_if:action_type,modify_price|numeric|min:0'
        ]);

        DB::transaction(function () use ($request, $booking) {
            $refund = 0.00;

            if ($request->action_type === 'cancel') {
                $booking->status = 'cancelled';
            } elseif ($request->action_type === 'refund') {
                $booking->status = 'refunded';
                $refund = $request->refund_amount;
            } elseif ($request->action_type === 'modify_price') {
                $booking->total_price = $request->new_total;
            }

            $booking->save();

            BookingOverride::create([
                'booking_id' => $booking->id,
                'admin_id' => Auth::id() ?? 1,
                'action_type' => $request->action_type,
                'reason' => $request->reason,
                'refund_amount' => $refund
            ]);
        });

        return redirect()->route('admin.booking.show', $booking->id)
                         ->with('success', 'Booking administrative override processed successfully.');
    }

    public function approveTicket($ticketId)
    {
        $ticket = \App\Models\Ticket::findOrFail($ticketId);
        $booking = $ticket->booking;
    
        $booking->update(['status' => 'confirmed']);
    
        if ($booking->user && $booking->user->email) {
            Mail::to($booking->user->email)->send(new BookingConfirmed($booking));
        }
    
        return redirect()->back()->with('success', 'Booking confirmed and email sent to user.');
    }

    public function downloadManifest(Flight $flight)
    {
        $flight->load('tickets.booking');
        $fileName = "manifest_flight_{$flight->id}_" . now()->format('Ymd') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($flight) {
            $file = fopen('php://output', 'w');
  
            fputcsv($file, ['Ticket ID', 'Booking Ref', 'Seat ID', 'First Name', 'Last Name', 'Passport Number', 'Fare Paid', 'Status']);

            foreach ($flight->tickets as $ticket) {
                fputcsv($file, [
                    $ticket->id,
                    $ticket->booking->booking_reference ?? 'N/A',
                    $ticket->seat_id,
                    $ticket->passenger_first_name,
                    $ticket->passenger_last_name,
                    $ticket->passenger_passport_number ?? 'None',
                    $ticket->final_price,
                    $ticket->booking->status ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}