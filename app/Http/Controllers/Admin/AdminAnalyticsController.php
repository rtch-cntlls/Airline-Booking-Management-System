<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\Ticket;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAnalyticsController extends Controller
{
    public function revenue()
    {
        $formatCurrency = function ($number) {
            if ($number >= 1000000) return '₱' . number_format($number / 1000000, 1) . 'M';
            if ($number >= 1000) return '₱' . number_format($number / 1000, 1) . 'K';
            return '₱' . number_format($number, 2);
        };

        $now = now();
        $thisWeek = [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()];
        $lastWeek = [$now->copy()->subWeek()->startOfWeek(), $now->copy()->subWeek()->endOfWeek()];

        $getRevenue = fn($range) => Booking::where('status', 'confirmed')->whereBetween('created_at', $range)->sum('total_price');
        $getBookings = fn($range) => Booking::where('status', 'confirmed')->whereBetween('created_at', $range)->count();
        $getRefunds = fn($range) => DB::table('booking_overrides')->where('action_type', 'refund')->whereBetween('created_at', $range)->sum('refund_amount');
        $getCancelled = fn($range) => Booking::where('status', 'cancelled')->whereBetween('created_at', $range)->count();

        $calcGrowth = fn($curr, $prev) => $prev == 0 ? ($curr > 0 ? 100 : 0) : (($curr - $prev) / $prev) * 100;

        $summaryCards = [
            ['title' => 'Gross Liquidation', 'badge' => 'PHP_ACTUAL', 'value' => $formatCurrency(Booking::where('status', 'confirmed')->sum('total_price')), 'growth' => $calcGrowth($getRevenue($thisWeek), $getRevenue($lastWeek)), 'color' => 'text-dark'],
            ['title' => 'Ticket Stock Issued', 'badge' => 'OK_COUPONS', 'value' => number_format(Booking::where('status', 'confirmed')->count()), 'growth' => $calcGrowth($getBookings($thisWeek), $getBookings($lastWeek)), 'color' => 'text-dark'],
            ['title' => 'Voided Outflows', 'badge' => 'REFUNDED', 'value' => $formatCurrency(DB::table('booking_overrides')->where('action_type', 'refund')->sum('refund_amount')), 'growth' => $calcGrowth($getRefunds($thisWeek), $getRefunds($lastWeek)), 'color' => 'text-danger'],
            ['title' => 'Purged Dispositions', 'badge' => 'PNR_CNCL', 'value' => number_format(Booking::where('status', 'cancelled')->count()), 'growth' => $calcGrowth($getCancelled($thisWeek), $getCancelled($lastWeek)), 'color' => 'text-secondary']
        ];

        $chartData = Booking::where('status', 'confirmed')
            ->where('created_at', '>=', now()->subDays(30))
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
        
        $yieldByClass = Ticket::join('seats', 'tickets.seat_id', '=', 'seats.id')
            ->join('bookings', 'tickets.booking_id', '=', 'bookings.id')
            ->where('bookings.status', 'confirmed')
            ->select(
                'seats.class', 
                DB::raw('SUM(tickets.final_price) as gross_sales'), 
                DB::raw('COUNT(tickets.id) as tickets_issued'), 
                DB::raw('AVG(tickets.final_price) as average_yield')
            )
            ->groupBy('seats.class')
            ->paginate(3);

        $topRoutes = Route::with(['departureAirport', 'arrivalAirport'])
            ->leftJoin('flights', 'routes.id', '=', 'flights.route_id')
            ->leftJoin('tickets', 'flights.id', '=', 'tickets.flight_id')
            ->leftJoin('bookings', 'tickets.booking_id', '=', 'bookings.id')
            ->select('routes.id', 'routes.departure_airport_id', 'routes.arrival_airport_id', 'routes.distance_miles', DB::raw('SUM(CASE WHEN bookings.status = "confirmed" THEN tickets.final_price ELSE 0 END) as route_revenue'))
            ->groupBy('routes.id', 'routes.departure_airport_id', 'routes.arrival_airport_id', 'routes.distance_miles')
            ->orderBy('route_revenue', 'desc')
            ->paginate(5);

        $cabinLabels = $yieldByClass->pluck('class')->map(fn($c) => ucfirst($c));
        $cabinValues = $yieldByClass->pluck('gross_sales');

        $topRoutesChart = Route::with(['departureAirport', 'arrivalAirport'])
            ->leftJoin('flights', 'routes.id', '=', 'flights.route_id')
            ->leftJoin('tickets', 'flights.id', '=', 'tickets.flight_id')
            ->leftJoin('bookings', 'tickets.booking_id', '=', 'bookings.id')
            ->select(
                'routes.id', 'routes.departure_airport_id', 'routes.arrival_airport_id', 'routes.distance_miles',
                DB::raw('SUM(CASE WHEN bookings.status = "confirmed" THEN tickets.final_price ELSE 0 END) as route_revenue')
            )
            ->groupBy('routes.id', 'routes.departure_airport_id', 'routes.arrival_airport_id', 'routes.distance_miles')
            ->orderBy('route_revenue', 'desc')
            ->take(5)
            ->get()
            ->map(function ($route) {
                $route->yield_per_mile = $route->distance_miles > 0 ? ($route->route_revenue / $route->distance_miles) : 0;
                return $route;
            });
        
        $routeLabels = $topRoutesChart->map(fn($r) => $r->departureAirport->iata_code . ' → ' . $r->arrivalAirport->iata_code);
        $routeValues = $topRoutesChart->pluck('route_revenue');
        $routeEfficiency = $topRoutesChart->pluck('yield_per_mile');

        return view('admin.pages.dashboard.analytics', compact(
            'summaryCards', 'yieldByClass', 'topRoutes', 'labels', 'dataPoints', 
            'cabinLabels', 'cabinValues', 'routeLabels', 'routeValues', 'routeEfficiency', 'movingAverage'
        ));
    }

    public function performance()
    {
        $now = now();
        $thisWeek = [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()];
        $lastWeek = [$now->copy()->subWeek()->startOfWeek(), $now->copy()->subWeek()->endOfWeek()];
    
        $getCount = fn($status, $range) => Flight::where('status', $status)->whereBetween('created_at', $range)->count();
        $calcGrowth = fn($curr, $prev) => $prev == 0 ? ($curr > 0 ? 100 : 0) : (($curr - $prev) / $prev) * 100;

        $summaryCards = [
            [
                'title' => 'Network Throughput', 
                'badge' => 'TOTAL_FLIGHTS', 
                'value' => number_format(Flight::count()), 
                'growth' => $calcGrowth($getCount('Scheduled', $thisWeek) + $getCount('Landed', $thisWeek), $getCount('Scheduled', $lastWeek) + $getCount('Landed', $lastWeek))
            ],
            [
                'title' => 'On-Time Performance', 
                'badge' => 'OTP_INDEX', 
                'value' => round(Flight::whereIn('status', ['Scheduled', 'Departed', 'Landed'])->count() / max(Flight::count(), 1) * 100, 1) . '%', 
                'growth' => 100 
            ],
            [
                'title' => 'Active Delays', 
                'badge' => 'DELAYED', 
                'value' => number_format($getCount('Delayed', $thisWeek)), 
                'growth' => $calcGrowth($getCount('Delayed', $thisWeek), $getCount('Delayed', $lastWeek))
            ],
            [
                'title' => 'Enforced Cancellations', 
                'badge' => 'CANCELLED', 
                'value' => number_format($getCount('Cancelled', $thisWeek)), 
                'growth' => $calcGrowth($getCount('Cancelled', $thisWeek), $getCount('Cancelled', $lastWeek))
            ]
        ];
    
        $routePerformance = Route::with(['departureAirport', 'arrivalAirport'])
            ->withCount([
                'flights as aggregate_flights',
                'flights as delayed_flights' => fn($q) => $q->where('status', 'Delayed'),
                'flights as cancelled_flights' => fn($q) => $q->where('status', 'Cancelled')
            ])->get();
    
        return view('admin.pages.dashboard.performance', compact('summaryCards', 'routePerformance'));
    }
}