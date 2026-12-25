<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BookingConfirmed;
use App\Models\Booking;
use App\Models\BookingOverride;
use App\Models\DynamicPricingRule;
use App\Models\Flight;
use App\Models\PromoCode;
use App\Models\RouteClassPrice;
use App\Models\Seat;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class AdminReservationController extends Controller
{
    private const ALLOWED_SORTS = [
        'booking_reference',
        'total_price',
        'status',
        'created_at',
    ];

    private const ALLOWED_STATUSES = [
        'pending',
        'confirmed',
        'cancelled',
        'refunded',
    ];

    public function index(Request $request)
    {
        $query = Booking::query()
            ->with([
                'user',
                'overrides',
                'tickets.flight.route.departureAirport',
                'tickets.flight.route.arrivalAirport',
            ]);

        if ($request->filled('search')) {
            $rawSearch = trim((string) $request->input('search'));
            $escaped = addcslashes(mb_substr($rawSearch, 0, 60), '%_\\');

            $query->where(function ($q) use ($escaped) {
                $q->where('booking_reference', 'like', '%' . $escaped . '%')
                    ->orWhereHas('tickets', function ($tQ) use ($escaped) {
                        $tQ->where('passenger_first_name', 'like', '%' . $escaped . '%')
                            ->orWhere('passenger_last_name', 'like', '%' . $escaped . '%')
                            ->orWhere('passenger_passport_number', 'like', '%' . $escaped . '%')
                            ->orWhereHas('flight', function ($fQ) use ($escaped) {
                                $fQ->where('flight_number', 'like', '%' . $escaped . '%');
                            });
                    });
            });
        }

        if ($request->filled('status')) {
            $status = strtolower((string) $request->input('status'));
            if (in_array($status, self::ALLOWED_STATUSES, true)) {
                $query->where('status', $status);
            }
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->input('date'));
        }

        $sort = (string) $request->input('s', 'created_at');
        $direction = strtolower((string) $request->input('d', 'desc')) === 'asc' ? 'asc' : 'desc';
        $sortColumn = in_array($sort, self::ALLOWED_SORTS, true) ? $sort : 'created_at';

        $bookings = $query->orderBy($sortColumn, $direction)
            ->paginate(15)
            ->withQueryString();

        $now = Carbon::now();
        $currentWeekStart = $now->copy()->startOfWeek();
        $prevWeekStart = $now->copy()->subWeek()->startOfWeek();
        $prevWeekEnd = $now->copy()->subWeek()->endOfWeek();

        $totalsByStatus = Booking::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $currentByStatus = Booking::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', $currentWeekStart)
            ->groupBy('status')
            ->pluck('total', 'status');

        $previousByStatus = Booking::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->whereBetween('created_at', [$prevWeekStart, $prevWeekEnd])
            ->groupBy('status')
            ->pluck('total', 'status');

        $meta = [
            'confirmed' => ['title' => 'Confirmed', 'badge' => 'LIVE'],
            'pending'   => ['title' => 'Pending',   'badge' => 'QUEUE'],
            'cancelled' => ['title' => 'Cancelled', 'badge' => 'VOID'],
            'refunded'  => ['title' => 'Refunded',  'badge' => 'REVOKE'],
        ];

        $summaryCards = [];
        foreach ($meta as $statusKey => $info) {
            $curr = (int) ($currentByStatus[$statusKey] ?? 0);
            $prev = (int) ($previousByStatus[$statusKey] ?? 0);
            $growth = $prev > 0 ? (($curr - $prev) / $prev) * 100.0 : ($curr > 0 ? 100.0 : 0.0);

            $summaryCards[] = [
                'title'  => $info['title'],
                'value'  => (int) ($totalsByStatus[$statusKey] ?? 0),
                'badge'  => $info['badge'],
                'growth' => $growth,
            ];
        }

        $activeFlights = Flight::with(['route.departureAirport', 'route.arrivalAirport', 'airplane'])
            ->whereIn('status', ['Scheduled', 'Delayed'])
            ->get();

        return view('admin.pages.booking.index', compact('bookings', 'activeFlights', 'summaryCards'));
    }

    public function getAvailableSeats(Flight $flight)
    {
        try {
            $occupiedSeatIds = Ticket::query()
                ->where('flight_id', $flight->id)
                ->whereHas('booking', fn ($q) => $q->whereNotIn('status', ['cancelled', 'refunded']))
                ->pluck('seat_id');

            $seats = Seat::query()
                ->where('airplane_id', $flight->airplane_id)
                ->where('is_active', true)
                ->whereNotIn('id', $occupiedSeatIds)
                ->orderBy('row_number')
                ->orderBy('column_letter')
                ->get(['id', 'seat_number', 'row_number', 'column_letter', 'class']);

            return response()->json($seats);
        } catch (Throwable $e) {
            Log::error('AdminReservationController::getAvailableSeats failed', [
                'flight_id' => $flight->id,
                'message'   => $e->getMessage(),
            ]);

            return response()->json(['message' => 'Failed to load seats.'], 500);
        }
    }

    public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'flight_id'                 => ['required', 'integer', 'exists:flights,id'],
            'seat_id'                   => ['required', 'integer', 'exists:seats,id'],
            'passenger_first_name'      => ['required', 'string', 'max:100'],
            'passenger_last_name'       => ['required', 'string', 'max:100'],
            'passenger_passport_number' => ['nullable', 'string', 'max:50'],
            'promo_code'                => ['nullable', 'string', 'max:40'],
        ]);

        try {
            $booking = DB::transaction(function () use ($validated) {
                $flight = Flight::with('route')
                    ->whereKey($validated['flight_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $seat = Seat::whereKey($validated['seat_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ((int) $seat->airplane_id !== (int) $flight->airplane_id || !$seat->is_active) {
                    throw new \RuntimeException('Selected seat is not available on this airframe.');
                }

                $seatTaken = Ticket::where('flight_id', $flight->id)
                    ->where('seat_id', $seat->id)
                    ->whereHas('booking', fn ($q) => $q->whereNotIn('status', ['cancelled', 'refunded']))
                    ->lockForUpdate()
                    ->exists();

                if ($seatTaken) {
                    throw new \RuntimeException('Selected seat has already been assigned.');
                }

                $basePrice = (float) ($flight->route->base_price ?? 0);
                $classModifier = (float) (RouteClassPrice::where('route_id', $flight->route_id)
                    ->where('class', $seat->class)
                    ->value('multiplier') ?? 1.00);

                $calculatedFare = $basePrice * $classModifier;

                $totalSeats = Seat::where('airplane_id', $flight->airplane_id)
                    ->where('is_active', true)
                    ->count();

                $soldSeatsCount = Ticket::where('flight_id', $flight->id)
                    ->whereHas('booking', fn ($q) => $q->whereNotIn('status', ['cancelled', 'refunded']))
                    ->count();

                $remainingSeats = max($totalSeats - $soldSeatsCount, 0);
                $daysToDeparture = $flight->departure_time
                    ? now()->startOfDay()->diffInDays(Carbon::parse($flight->departure_time)->startOfDay(), false)
                    : null;

                $matchingRules = DynamicPricingRule::where('is_active', true)
                    ->get()
                    ->filter(function (DynamicPricingRule $rule) use ($remainingSeats, $daysToDeparture) {
                        $hasSeatRule = $rule->remaining_seats_threshold !== null;
                        $hasTimeRule = $rule->days_before_departure !== null;

                        if (!$hasSeatRule && !$hasTimeRule) {
                            return false;
                        }

                        $seatMatches = !$hasSeatRule || $remainingSeats <= (int) $rule->remaining_seats_threshold;
                        $timeMatches = !$hasTimeRule || ($daysToDeparture !== null && $daysToDeparture <= (int) $rule->days_before_departure);

                        return $seatMatches && $timeMatches;
                    });

                $dynamicRule = $matchingRules
                    ->sortByDesc(fn (DynamicPricingRule $rule) => (float) $rule->price_modifier_percentage)
                    ->first();

                if ($dynamicRule) {
                    $calculatedFare += ($calculatedFare * ((float) $dynamicRule->price_modifier_percentage / 100));
                }

                $promoId = null;
                if (!empty($validated['promo_code'])) {
                    $code = strtoupper(trim($validated['promo_code']));
                    $promo = PromoCode::where('code', $code)
                        ->where('starts_at', '<=', now())
                        ->where('expires_at', '>=', now())
                        ->where(function ($q) use ($flight) {
                            $q->whereNull('route_id')->orWhere('route_id', $flight->route_id);
                        })
                        ->lockForUpdate()
                        ->first();

                    if ($promo && ($promo->usage_limit === null || $promo->used_count < $promo->usage_limit)) {
                        $promoId = $promo->id;
                        if ($promo->type === 'percentage') {
                            $calculatedFare -= ($calculatedFare * ((float) $promo->value / 100));
                        } else {
                            $calculatedFare -= (float) $promo->value;
                        }
                        $promo->increment('used_count');
                    }
                }

                $finalFare = max($calculatedFare, 0.00);

                $created = Booking::create([
                    'booking_reference' => strtoupper(Str::random(6)),
                    'user_id'           => Auth::id(),
                    'total_price'       => $finalFare,
                    'status'            => 'confirmed',
                    'promo_code_id'     => $promoId,
                ]);

                Ticket::create([
                    'booking_id'                => $created->id,
                    'flight_id'                 => $flight->id,
                    'seat_id'                   => $seat->id,
                    'passenger_first_name'      => trim($validated['passenger_first_name']),
                    'passenger_last_name'       => trim($validated['passenger_last_name']),
                    'passenger_passport_number' => $validated['passenger_passport_number']
                        ? strtoupper(trim($validated['passenger_passport_number']))
                        : null,
                    'final_price'               => $finalFare,
                ]);

                return $created;
            });

            return redirect()
                ->route('admin.booking.index')
                ->with('success', "Booking confirmed under reference {$booking->booking_reference}.");
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['seat_id' => $e->getMessage()]);
        } catch (Throwable $e) {
            Log::error('AdminReservationController::storeBooking failed', [
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);

            return back()->withInput()->withErrors(['error' => 'Unable to process manual booking.']);
        }
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'tickets.flight', 'tickets.seat', 'overrides.admin']);
        return view('admin.pages.booking.show', compact('booking'));
    }

    public function override(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'action_type'   => ['required', 'string', Rule::in(['modify_price', 'cancel', 'refund'])],
            'reason'        => ['required', 'string', 'min:5', 'max:500'],
            'refund_amount' => ['required_if:action_type,refund', 'nullable', 'numeric', 'min:0', 'max:' . $booking->total_price],
            'new_total'     => ['required_if:action_type,modify_price', 'nullable', 'numeric', 'min:0'],
        ]);

        try {
            DB::transaction(function () use ($request, $booking, $validated) {
                $locked = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
                $refund = 0.00;

                if ($validated['action_type'] === 'cancel') {
                    $locked->status = 'cancelled';
                } elseif ($validated['action_type'] === 'refund') {
                    $locked->status = 'refunded';
                    $refund = (float) ($validated['refund_amount'] ?? 0);
                } elseif ($validated['action_type'] === 'modify_price') {
                    $locked->total_price = (float) ($validated['new_total'] ?? $locked->total_price);
                }

                $locked->save();

                BookingOverride::create([
                    'booking_id'    => $locked->id,
                    'admin_id'      => Auth::id(),
                    'action_type'   => $validated['action_type'],
                    'reason'        => trim($validated['reason']),
                    'refund_amount' => $refund,
                ]);
            });

            return redirect()
                ->route('admin.booking.show', $booking->id)
                ->with('success', 'Booking administrative override processed successfully.');
        } catch (Throwable $e) {
            Log::error('AdminReservationController::override failed', [
                'user_id'    => Auth::id(),
                'booking_id' => $booking->id,
                'message'    => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Unable to process administrative override.']);
        }
    }

    public function approveTicket($ticketId)
    {
        try {
            $booking = DB::transaction(function () use ($ticketId) {
                $ticket = Ticket::with('booking.user')->findOrFail($ticketId);
                $lockedBooking = Booking::whereKey($ticket->booking_id)->lockForUpdate()->firstOrFail();
                $lockedBooking->update(['status' => 'confirmed']);
                return $lockedBooking->load('user');
            });

            if ($booking->user && $booking->user->email) {
                Mail::to($booking->user->email)->send(new BookingConfirmed($booking));
            }

            return redirect()->back()->with('success', 'Booking confirmed and email sent to user.');
        } catch (Throwable $e) {
            Log::error('AdminReservationController::approveTicket failed', [
                'user_id'   => Auth::id(),
                'ticket_id' => $ticketId,
                'message'   => $e->getMessage(),
            ]);

            return redirect()->back()->withErrors(['error' => 'Unable to approve ticket.']);
        }
    }

    public function downloadManifest(Flight $flight)
    {
        $flight->load('tickets.booking');
        $fileName = "manifest_flight_{$flight->id}_" . now()->format('Ymd') . '.csv';

        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename={$fileName}",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($flight) {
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
                    $ticket->booking->status ?? 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
