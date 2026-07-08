<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\Ticket;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminAnalyticsController extends Controller
{
    public function revenue(Request $request)
    {
        $formatCurrency = function ($number) {
            if ($number >= 1000000) return '₱' . number_format($number / 1000000, 1) . 'M';
            if ($number >= 1000) return '₱' . number_format($number / 1000, 1) . 'K';
            return '₱' . number_format($number, 2);
        };
    
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $dateRange = [$startDate, $endDate];
    
        $calcGrowth = fn($curr, $prev) => $prev == 0 ? ($curr > 0 ? 100 : 0) : (($curr - $prev) / $prev) * 100;
        
        $duration = \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) + 1;
        $currentRange = $dateRange;
        $previousRange = [\Carbon\Carbon::parse($startDate)->subDays($duration), \Carbon\Carbon::parse($startDate)->subSecond()];
 
        $summaryCards = [
            [
                'title' => 'Total Revenue', 
                'badge' => 'ACTUAL', 
                'value' => $formatCurrency(Booking::where('status', 'confirmed')->whereBetween('created_at', $dateRange)->sum('total_price')), 
                'growth' => $calcGrowth(Booking::where('status', 'confirmed')->whereBetween('created_at', $currentRange)->sum('total_price'), Booking::where('status', 'confirmed')->whereBetween('created_at', $previousRange)->sum('total_price')), 
                'style' => ['bg' => '#eff6ff', 'text' => '#2563eb', 'border' => '#3b82f6']
            ],
            [
                'title' => 'Active Bookings', 
                'badge' => 'TICKETS', 
                'value' => number_format(Booking::where('status', 'confirmed')->whereBetween('created_at', $dateRange)->count()), 
                'growth' => $calcGrowth(Booking::where('status', 'confirmed')->whereBetween('created_at', $currentRange)->count(), Booking::where('status', 'confirmed')->whereBetween('created_at', $previousRange)->count()), 
                'style' => ['bg' => '#f0fdf4', 'text' => '#16a34a', 'border' => '#22c55e']
            ],
            [
                'title' => 'Refunded Amount', 
                'badge' => 'REFUNDS', 
                'value' => $formatCurrency(DB::table('booking_overrides')->where('action_type', 'refund')->whereBetween('created_at', $dateRange)->sum('refund_amount')), 
                'growth' => $calcGrowth(DB::table('booking_overrides')->where('action_type', 'refund')->whereBetween('created_at', $currentRange)->sum('refund_amount'), DB::table('booking_overrides')->where('action_type', 'refund')->whereBetween('created_at', $previousRange)->sum('refund_amount')), 
                'style' => ['bg' => '#fffbeb', 'text' => '#d97706', 'border' => '#f59e0b']
            ],
            [
                'title' => 'Cancelled Seats', 
                'badge' => 'PNR_CNCL', 
                'value' => number_format(Booking::where('status', 'cancelled')->whereBetween('created_at', $dateRange)->count()), 
                'growth' => $calcGrowth(Booking::where('status', 'cancelled')->whereBetween('created_at', $currentRange)->count(), Booking::where('status', 'cancelled')->whereBetween('created_at', $previousRange)->count()), 
                'style' => ['bg' => '#fef2f2', 'text' => '#dc2626', 'border' => '#ef4444']
            ]
        ];
    
        $chartData = Booking::where('status', 'confirmed')
            ->whereBetween('created_at', $dateRange)
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_price) as daily_revenue'))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();
    
        $labels = $chartData->pluck('date');
        $dataPoints = $chartData->pluck('daily_revenue')->toArray();
        $movingAverage = [];
        foreach ($dataPoints as $index => $value) {
            $slice = array_slice($dataPoints, max(0, $index - 6), min($index + 1, 7));
            $movingAverage[] = array_sum($slice) / count($slice);
        }
 
        $sort = in_array($request->get('sort'), ['class', 'tickets_issued', 'gross_sales', 'average_yield']) ? $request->get('sort') : 'gross_sales';
        $direction = $request->get('dir') === 'asc' ? 'asc' : 'desc';
        
        $yieldByClass = Ticket::join('seats', 'tickets.seat_id', '=', 'seats.id')
            ->join('bookings', 'tickets.booking_id', '=', 'bookings.id')
            ->where('bookings.status', 'confirmed')
            ->whereBetween('bookings.created_at', $dateRange)
            ->select(
                'seats.class', 
                DB::raw('SUM(tickets.final_price) as gross_sales'), 
                DB::raw('COUNT(tickets.id) as tickets_issued'), 
                DB::raw('AVG(tickets.final_price) as average_yield')
            )
            ->groupBy('seats.class')
            ->orderBy($sort, $direction)
            ->paginate(3)
            ->appends(array_merge($request->query(), ['sort' => $sort, 'dir' => $direction]));
    
        $routeSort = in_array($request->get('r_sort'), ['departure_airport_id', 'distance_miles', 'yield_per_mile', 'route_revenue']) ? $request->get('r_sort') : 'route_revenue';
        $routeDir = $request->get('r_dir') === 'asc' ? 'asc' : 'desc';
                
        $topRoutes = Route::with(['departureAirport', 'arrivalAirport'])
            ->leftJoin('flights', 'routes.id', '=', 'flights.route_id')
            ->leftJoin('tickets', 'flights.id', '=', 'tickets.flight_id')
            ->leftJoin('bookings', 'tickets.booking_id', '=', 'bookings.id')
            ->where('bookings.status', 'confirmed')
            ->whereBetween('bookings.created_at', $dateRange)
            ->select(
                'routes.id', 'routes.departure_airport_id', 'routes.arrival_airport_id', 'routes.distance_miles',
                DB::raw('SUM(tickets.final_price) as route_revenue'),
                DB::raw('SUM(tickets.final_price) / NULLIF(routes.distance_miles, 0) as yield_per_mile')
            )
            ->groupBy('routes.id', 'routes.departure_airport_id', 'routes.arrival_airport_id', 'routes.distance_miles')
            ->orderBy($routeSort, $routeDir)
            ->paginate(5)
            ->appends(array_merge($request->query(), ['r_sort' => $routeSort, 'r_dir' => $routeDir]));
    
        $topRoutesChart = $topRoutes->getCollection()->take(5);
        $cabinLabels = $yieldByClass->pluck('class')->map(fn($c) => ucfirst($c));
        $cabinValues = $yieldByClass->pluck('gross_sales');
        
        $routeLabels = $topRoutesChart->map(fn($r) => $r->departureAirport->iata_code . ' → ' . $r->arrivalAirport->iata_code);
        $routeValues = $topRoutesChart->pluck('route_revenue');
        $routeEfficiency = $topRoutesChart->pluck('yield_per_mile');
                
        return view('admin.pages.dashboard.analytics', compact(
            'summaryCards', 'yieldByClass', 'topRoutes', 'labels', 'dataPoints', 
            'cabinLabels', 'cabinValues', 'routeLabels', 'routeValues', 'routeEfficiency', 'movingAverage'
        ));
    }

    public function export(Request $request)
    {
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $dateRange = [$startDate, $endDate];

        $filename = "Operational_Report_{$startDate}_to_{$endDate}.csv";

        $response = new StreamedResponse(function () use ($dateRange) {
            $handle = fopen('php://output', 'w');
   
            fputcsv($handle, ['Route', 'Distance (nm)', 'Yield/mi', 'Revenue']);

            $data = \App\Models\Route::with(['departureAirport', 'arrivalAirport'])
                ->leftJoin('flights', 'routes.id', '=', 'flights.route_id')
                ->leftJoin('tickets', 'flights.id', '=', 'tickets.flight_id')
                ->leftJoin('bookings', 'tickets.booking_id', '=', 'bookings.id')
                ->where('bookings.status', 'confirmed')
                ->whereBetween('bookings.created_at', $dateRange)
                ->select(
                    'routes.departure_airport_id', 'routes.arrival_airport_id', 'routes.distance_miles',
                    DB::raw('SUM(tickets.final_price) as route_revenue'),
                    DB::raw('SUM(tickets.final_price) / NULLIF(routes.distance_miles, 0) as yield_per_mile')
                )
                ->groupBy('routes.id', 'routes.departure_airport_id', 'routes.arrival_airport_id', 'routes.distance_miles')
                ->get();

            foreach ($data as $row) {
                fputcsv($handle, [
                    $row->departureAirport->iata_code . ' - ' . $row->arrivalAirport->iata_code,
                    $row->distance_miles,
                    number_format($row->yield_per_mile, 2),
                    $row->route_revenue
                ]);
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);

        return $response;
    }

    public function performance(Request $request)
    {
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        $dateRange = [$startDate, $endDate];
        $dateRangeWithTime = [\Carbon\Carbon::parse($startDate)->startOfDay(), \Carbon\Carbon::parse($endDate)->endOfDay()];

        $getCount = fn($status, $range) => Flight::where('status', $status)->whereBetween('created_at', $range)->count();
        $calcGrowth = fn($curr, $prev) => $prev == 0 ? ($curr > 0 ? 100 : 0) : (($curr - $prev) / $prev) * 100;

        $duration = \Carbon\Carbon::parse($startDate)->diffInDays(\Carbon\Carbon::parse($endDate)) + 1;
        $prevStart = \Carbon\Carbon::parse($startDate)->subDays($duration);
        $prevEnd = \Carbon\Carbon::parse($startDate)->subSecond();
        $prevRange = [$prevStart, $prevEnd];

        $summaryCards = [
            [
                'title' => 'Network Throughput', 'badge' => 'TOTAL_FLIGHTS', 
                'value' => number_format(Flight::whereBetween('created_at', $dateRangeWithTime)->count()), 
                'growth' => $calcGrowth(Flight::whereBetween('created_at', $dateRangeWithTime)->count(), Flight::whereBetween('created_at', $prevRange)->count()), 
                'style' => ['bg' => '#eff6ff', 'text' => '#2563eb']
            ],
            [
                'title' => 'On-Time Performance', 'badge' => 'OTP_INDEX', 
                'value' => round(Flight::whereIn('status', ['Scheduled', 'Departed', 'Landed'])->whereBetween('created_at', $dateRangeWithTime)->count() / max(Flight::whereBetween('created_at', $dateRangeWithTime)->count(), 1) * 100, 1) . '%', 
                'growth' => 0, 
                'style' => ['bg' => '#f0fdf4', 'text' => '#16a34a']
            ],
            [
                'title' => 'Active Delay Flights', 'badge' => 'DELAYED', 
                'value' => number_format($getCount('Delayed', $dateRangeWithTime)), 
                'growth' => $calcGrowth($getCount('Delayed', $dateRangeWithTime), $getCount('Delayed', $prevRange)), 
                'style' => ['bg' => '#fffbeb', 'text' => '#d97706']
            ],
            [
                'title' => 'Enforced Cancellations', 'badge' => 'CANCELLED', 
                'value' => number_format($getCount('Cancelled', $dateRangeWithTime)), 
                'growth' => $calcGrowth($getCount('Cancelled', $dateRangeWithTime), $getCount('Cancelled', $prevRange)), 
                'style' => ['bg' => '#fef2f2', 'text' => '#dc2626']
            ]
        ];
        
        $sort = $request->get('p_sort', 'aggregate_flights');
        $dir = $request->get('p_dir', 'desc');

        $routePerformance = Route::with(['departureAirport', 'arrivalAirport'])
            ->withCount([
                'flights as aggregate_flights' => fn($q) => $q->whereBetween('created_at', $dateRangeWithTime),
                'flights as delayed_flights' => fn($q) => $q->where('status', 'Delayed')->whereBetween('created_at', $dateRangeWithTime),
                'flights as cancelled_flights' => fn($q) => $q->where('status', 'Cancelled')->whereBetween('created_at', $dateRangeWithTime)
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
    }
}