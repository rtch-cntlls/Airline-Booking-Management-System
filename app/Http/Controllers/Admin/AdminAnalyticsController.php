<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\Route;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class AdminAnalyticsController extends Controller
{
    public function revenue(Request $request)
    {
        $formatCurrency = static function (float $number): string {
            if ($number >= 1_000_000) {
                return '₱' . number_format($number / 1_000_000, 1) . 'M';
            }
            if ($number >= 1_000) {
                return '₱' . number_format($number / 1_000, 1) . 'K';
            }
            return '₱' . number_format($number, 2);
        };

        $calcGrowth = static fn (float $curr, float $prev): float => $prev <= 0.0
            ? ($curr > 0.0 ? 100.0 : 0.0)
            : (($curr - $prev) / $prev) * 100.0;

        try {
            $start = Carbon::parse($request->get('start_date', now()->subDays(30)->format('Y-m-d')))->startOfDay();
            $end = Carbon::parse($request->get('end_date', now()->format('Y-m-d')))->endOfDay();

            if ($start->gt($end)) {
                [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
            }

            $durationDays = max(1, $start->diffInDays($end) + 1);
            $prevStart = $start->copy()->subDays($durationDays);
            $prevEnd = $start->copy()->subSecond();

            $currRevenue = (float) Booking::where('status', 'confirmed')->whereBetween('created_at', [$start, $end])->sum('total_price');
            $prevRevenue = (float) Booking::where('status', 'confirmed')->whereBetween('created_at', [$prevStart, $prevEnd])->sum('total_price');

            $currBookings = (float) Booking::where('status', 'confirmed')->whereBetween('created_at', [$start, $end])->count();
            $prevBookings = (float) Booking::where('status', 'confirmed')->whereBetween('created_at', [$prevStart, $prevEnd])->count();

            $currRefunds = (float) DB::table('booking_overrides')
                ->where('action_type', 'refund')
                ->whereBetween('created_at', [$start, $end])
                ->sum('refund_amount');
            $prevRefunds = (float) DB::table('booking_overrides')
                ->where('action_type', 'refund')
                ->whereBetween('created_at', [$prevStart, $prevEnd])
                ->sum('refund_amount');

            $currCancelled = (float) Booking::where('status', 'cancelled')->whereBetween('created_at', [$start, $end])->count();
            $prevCancelled = (float) Booking::where('status', 'cancelled')->whereBetween('created_at', [$prevStart, $prevEnd])->count();

            $summaryCards = [
                [
                    'title' => 'Total Revenue',
                    'badge' => 'Confirmed',
                    'value' => $formatCurrency($currRevenue),
                    'growth' => $calcGrowth($currRevenue, $prevRevenue),
                    'style' => ['bg' => '#eff6ff', 'text' => '#1d4ed8'],
                ],
                [
                    'title' => 'Active Bookings',
                    'badge' => 'Tickets',
                    'value' => number_format($currBookings),
                    'growth' => $calcGrowth($currBookings, $prevBookings),
                    'style' => ['bg' => '#f0fdf4', 'text' => '#15803d'],
                ],
                [
                    'title' => 'Refunded Amount',
                    'badge' => 'Refunds',
                    'value' => $formatCurrency($currRefunds),
                    'growth' => $calcGrowth($currRefunds, $prevRefunds),
                    'style' => ['bg' => '#fffbeb', 'text' => '#b45309'],
                ],
                [
                    'title' => 'Cancelled Seats',
                    'badge' => 'PNR Cancel',
                    'value' => number_format($currCancelled),
                    'growth' => $calcGrowth($currCancelled, $prevCancelled),
                    'style' => ['bg' => '#fef2f2', 'text' => '#b91c1c'],
                ],
            ];

            $chartData = Booking::where('status', 'confirmed')
                ->whereBetween('created_at', [$start, $end])
                ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as daily_revenue'))
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->get();

            $labels = $chartData->pluck('date');
            $dataPoints = $chartData->pluck('daily_revenue')->map(fn ($v) => (float) $v)->toArray();

            $movingAverage = [];
            foreach ($dataPoints as $index => $value) {
                $slice = array_slice($dataPoints, max(0, $index - 6), min($index + 1, 7));
                $movingAverage[] = array_sum($slice) / max(1, count($slice));
            }

            $sort = in_array($request->get('sort'), ['class', 'tickets_issued', 'gross_sales', 'average_yield'], true)
                ? $request->get('sort')
                : 'gross_sales';
            $direction = $request->get('dir') === 'asc' ? 'asc' : 'desc';

            $yieldByClass = Ticket::join('seats', 'tickets.seat_id', '=', 'seats.id')
                ->join('bookings', 'tickets.booking_id', '=', 'bookings.id')
                ->where('bookings.status', 'confirmed')
                ->whereBetween('bookings.created_at', [$start, $end])
                ->select(
                    'seats.class',
                    DB::raw('SUM(tickets.final_price) as gross_sales'),
                    DB::raw('COUNT(tickets.id) as tickets_issued'),
                    DB::raw('AVG(tickets.final_price) as average_yield')
                )
                ->groupBy('seats.class')
                ->orderBy($sort, $direction)
                ->paginate(5)
                ->appends(array_merge($request->query(), ['sort' => $sort, 'dir' => $direction]));

            $routeSort = in_array($request->get('r_sort'), ['departure_airport_id', 'distance_miles', 'yield_per_mile', 'route_revenue'], true)
                ? $request->get('r_sort')
                : 'route_revenue';
            $routeDir = $request->get('r_dir') === 'asc' ? 'asc' : 'desc';

            $topRoutes = Route::with(['departureAirport', 'arrivalAirport'])
                ->leftJoin('flights', 'routes.id', '=', 'flights.route_id')
                ->leftJoin('tickets', 'flights.id', '=', 'tickets.flight_id')
                ->leftJoin('bookings', 'tickets.booking_id', '=', 'bookings.id')
                ->where('bookings.status', 'confirmed')
                ->whereBetween('bookings.created_at', [$start, $end])
                ->select(
                    'routes.id',
                    'routes.departure_airport_id',
                    'routes.arrival_airport_id',
                    'routes.distance_miles',
                    DB::raw('SUM(tickets.final_price) as route_revenue'),
                    DB::raw('SUM(tickets.final_price) / NULLIF(routes.distance_miles, 0) as yield_per_mile')
                )
                ->groupBy('routes.id', 'routes.departure_airport_id', 'routes.arrival_airport_id', 'routes.distance_miles')
                ->orderBy($routeSort, $routeDir)
                ->paginate(5)
                ->appends(array_merge($request->query(), ['r_sort' => $routeSort, 'r_dir' => $routeDir]));

            $cabinLabels = $yieldByClass->pluck('class')->map(fn ($c) => ucfirst((string) $c));
            $cabinValues = $yieldByClass->pluck('gross_sales')->map(fn ($v) => (float) $v);

            $topRoutesChart = $topRoutes->getCollection()->take(5);
            $routeLabels = $topRoutesChart->map(
                fn ($r) => ($r->departureAirport->iata_code ?? '---') . ' → ' . ($r->arrivalAirport->iata_code ?? '---')
            );
            $routeValues = $topRoutesChart->pluck('route_revenue')->map(fn ($v) => (float) $v);
            $routeEfficiency = $topRoutesChart->pluck('yield_per_mile')->map(fn ($v) => (float) $v);

            return view('admin.pages.dashboard.analytics', compact(
                'summaryCards',
                'yieldByClass',
                'topRoutes',
                'labels',
                'dataPoints',
                'movingAverage',
                'cabinLabels',
                'cabinValues',
                'routeLabels',
                'routeValues',
                'routeEfficiency'
            ));
        } catch (Throwable $e) {
            Log::error('AdminAnalyticsController::revenue failed', [
                'message' => $e->getMessage(),
                'query' => $request->query(),
            ]);

            $emptyPaginator = new LengthAwarePaginator([], 0, 5);
            $summaryCards = [
                ['title' => 'Total Revenue', 'badge' => 'Confirmed', 'value' => $formatCurrency(0), 'growth' => 0.0, 'style' => ['bg' => '#eff6ff', 'text' => '#1d4ed8']],
                ['title' => 'Active Bookings', 'badge' => 'Tickets', 'value' => '0', 'growth' => 0.0, 'style' => ['bg' => '#f0fdf4', 'text' => '#15803d']],
                ['title' => 'Refunded Amount', 'badge' => 'Refunds', 'value' => $formatCurrency(0), 'growth' => 0.0, 'style' => ['bg' => '#fffbeb', 'text' => '#b45309']],
                ['title' => 'Cancelled Seats', 'badge' => 'PNR Cancel', 'value' => '0', 'growth' => 0.0, 'style' => ['bg' => '#fef2f2', 'text' => '#b91c1c']],
            ];

            return view('admin.pages.dashboard.analytics', [
                'summaryCards' => $summaryCards,
                'yieldByClass' => $emptyPaginator,
                'topRoutes' => $emptyPaginator,
                'labels' => collect(),
                'dataPoints' => [],
                'movingAverage' => [],
                'cabinLabels' => collect(),
                'cabinValues' => collect(),
                'routeLabels' => collect(),
                'routeValues' => collect(),
                'routeEfficiency' => collect(),
            ])->with('error', 'Unable to load revenue analytics right now.');
        }
    }

    public function export(Request $request): StreamedResponse
    {
        try {
            $start = Carbon::parse($request->get('start_date', now()->subDays(30)->format('Y-m-d')))->startOfDay();
            $end = Carbon::parse($request->get('end_date', now()->format('Y-m-d')))->endOfDay();

            if ($start->gt($end)) {
                [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
            }
        } catch (Throwable $e) {
            Log::warning('AdminAnalyticsController::export invalid date range', [
                'message' => $e->getMessage(),
                'query' => $request->query(),
            ]);
            $start = now()->subDays(30)->startOfDay();
            $end = now()->endOfDay();
        }

        $filename = "Operational_Report_{$start->format('Y-m-d')}_to_{$end->format('Y-m-d')}.csv";

        return new StreamedResponse(function () use ($start, $end) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Route', 'Distance (nm)', 'Yield/mi', 'Revenue']);

            try {
                $rows = Route::with(['departureAirport', 'arrivalAirport'])
                    ->leftJoin('flights', 'routes.id', '=', 'flights.route_id')
                    ->leftJoin('tickets', 'flights.id', '=', 'tickets.flight_id')
                    ->leftJoin('bookings', 'tickets.booking_id', '=', 'bookings.id')
                    ->where('bookings.status', 'confirmed')
                    ->whereBetween('bookings.created_at', [$start, $end])
                    ->select(
                        'routes.id',
                        'routes.departure_airport_id',
                        'routes.arrival_airport_id',
                        'routes.distance_miles',
                        DB::raw('SUM(tickets.final_price) as route_revenue'),
                        DB::raw('SUM(tickets.final_price) / NULLIF(routes.distance_miles, 0) as yield_per_mile')
                    )
                    ->groupBy('routes.id', 'routes.departure_airport_id', 'routes.arrival_airport_id', 'routes.distance_miles')
                    ->get();

                foreach ($rows as $row) {
                    $dep = $row->departureAirport->iata_code ?? '---';
                    $arr = $row->arrivalAirport->iata_code ?? '---';
                    fputcsv($handle, [
                        "{$dep} - {$arr}",
                        $row->distance_miles,
                        number_format((float) $row->yield_per_mile, 2, '.', ''),
                        (float) $row->route_revenue,
                    ]);
                }
            } catch (Throwable $e) {
                Log::error('AdminAnalyticsController::export stream failed', [
                    'message' => $e->getMessage(),
                ]);
                fputcsv($handle, ['Export failed', '', '', '']);
            } finally {
                fclose($handle);
            }
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function performance(Request $request)
    {
        $calcGrowth = static fn (float $curr, float $prev): float => $prev <= 0.0
            ? ($curr > 0.0 ? 100.0 : 0.0)
            : (($curr - $prev) / $prev) * 100.0;

        try {
            $start = Carbon::parse($request->get('start_date', now()->subDays(30)->format('Y-m-d')))->startOfDay();
            $end = Carbon::parse($request->get('end_date', now()->format('Y-m-d')))->endOfDay();

            if ($start->gt($end)) {
                [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
            }

            $durationDays = max(1, $start->diffInDays($end) + 1);
            $prevStart = $start->copy()->subDays($durationDays);
            $prevEnd = $start->copy()->subSecond();

            $getCount = static fn (string $status, Carbon $from, Carbon $to): int => Flight::where('status', $status)
                ->whereBetween('created_at', [$from, $to])
                ->count();

            $totalFlights = Flight::whereBetween('created_at', [$start, $end])->count();
            $prevTotalFlights = Flight::whereBetween('created_at', [$prevStart, $prevEnd])->count();
            $onTimeFlights = Flight::whereIn('status', ['Scheduled', 'Departed', 'Landed'])
                ->whereBetween('created_at', [$start, $end])
                ->count();

            $delayedCurr = $getCount('Delayed', $start, $end);
            $delayedPrev = $getCount('Delayed', $prevStart, $prevEnd);
            $cancelledCurr = $getCount('Cancelled', $start, $end);
            $cancelledPrev = $getCount('Cancelled', $prevStart, $prevEnd);

            $summaryCards = [
                [
                    'title' => 'Network Throughput',
                    'badge' => 'Flights',
                    'value' => number_format($totalFlights),
                    'growth' => $calcGrowth((float) $totalFlights, (float) $prevTotalFlights),
                    'style' => ['bg' => '#eff6ff', 'text' => '#1d4ed8'],
                ],
                [
                    'title' => 'On-Time Performance',
                    'badge' => 'OTP',
                    'value' => round(($onTimeFlights / max($totalFlights, 1)) * 100, 1) . '%',
                    'growth' => 0,
                    'style' => ['bg' => '#f0fdf4', 'text' => '#15803d'],
                ],
                [
                    'title' => 'Active Delay Flights',
                    'badge' => 'Delayed',
                    'value' => number_format($delayedCurr),
                    'growth' => $calcGrowth((float) $delayedCurr, (float) $delayedPrev),
                    'style' => ['bg' => '#fffbeb', 'text' => '#b45309'],
                ],
                [
                    'title' => 'Enforced Cancellations',
                    'badge' => 'Cancelled',
                    'value' => number_format($cancelledCurr),
                    'growth' => $calcGrowth((float) $cancelledCurr, (float) $cancelledPrev),
                    'style' => ['bg' => '#fef2f2', 'text' => '#b91c1c'],
                ],
            ];

            $allowedSort = ['aggregate_flights', 'delayed_flights', 'cancelled_flights'];
            $sort = in_array($request->get('p_sort'), $allowedSort, true)
                ? $request->get('p_sort')
                : 'aggregate_flights';
            $dir = $request->get('p_dir') === 'asc' ? 'asc' : 'desc';

            $routePerformance = Route::with(['departureAirport', 'arrivalAirport'])
                ->withCount([
                    'flights as aggregate_flights' => fn ($q) => $q->whereBetween('created_at', [$start, $end]),
                    'flights as delayed_flights' => fn ($q) => $q->where('status', 'Delayed')->whereBetween('created_at', [$start, $end]),
                    'flights as cancelled_flights' => fn ($q) => $q->where('status', 'Cancelled')->whereBetween('created_at', [$start, $end]),
                ])
                ->orderBy($sort, $dir)
                ->paginate(10)
                ->through(function ($rp) {
                    $disrupted = $rp->delayed_flights + $rp->cancelled_flights;
                    $rp->reliability = $rp->aggregate_flights > 0
                        ? (($rp->aggregate_flights - $disrupted) / $rp->aggregate_flights) * 100
                        : 100;
                    return $rp;
                })
                ->appends($request->query());

            return view('admin.pages.dashboard.performance', compact('summaryCards', 'routePerformance'));
        } catch (Throwable $e) {
            Log::error('AdminAnalyticsController::performance failed', [
                'message' => $e->getMessage(),
                'query' => $request->query(),
            ]);

            $summaryCards = [
                ['title' => 'Network Throughput', 'badge' => 'Flights', 'value' => '0', 'growth' => 0.0, 'style' => ['bg' => '#eff6ff', 'text' => '#1d4ed8']],
                ['title' => 'On-Time Performance', 'badge' => 'OTP', 'value' => '0%', 'growth' => 0.0, 'style' => ['bg' => '#f0fdf4', 'text' => '#15803d']],
                ['title' => 'Active Delay Flights', 'badge' => 'Delayed', 'value' => '0', 'growth' => 0.0, 'style' => ['bg' => '#fffbeb', 'text' => '#b45309']],
                ['title' => 'Enforced Cancellations', 'badge' => 'Cancelled', 'value' => '0', 'growth' => 0.0, 'style' => ['bg' => '#fef2f2', 'text' => '#b91c1c']],
            ];

            return view('admin.pages.dashboard.performance', [
                'summaryCards' => $summaryCards,
                'routePerformance' => new LengthAwarePaginator([], 0, 10),
            ])->with('error', 'Unable to load network performance right now.');
        }
    }
}
