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
        $revenueMetrics = [
            'gross_revenue'    => Booking::where('status', 'confirmed')->sum('total_price'),
            'total_bookings'   => Booking::where('status', 'confirmed')->count(),
            'refunded_capital' => DB::table('booking_overrides')->where('action_type', 'refund')->sum('refund_amount'),
            'cancelled_count'  => Booking::where('status', 'cancelled')->count()
        ];

        $yieldByClass = Ticket::join('seats', 'tickets.seat_id', '=', 'seats.id')
            ->select(
                'seats.class', 
                DB::raw('SUM(tickets.final_price) as gross_sales'), 
                DB::raw('COUNT(tickets.id) as tickets_issued'), 
                DB::raw('AVG(tickets.final_price) as average_yield') 
            )
            ->groupBy('seats.class')
            ->get();

            $topRoutes = Route::with(['departureAirport', 'arrivalAirport'])
            ->leftJoin('flights', 'routes.id', '=', 'flights.route_id')
            ->leftJoin('tickets', 'flights.id', '=', 'tickets.flight_id')
            ->leftJoin('bookings', 'tickets.booking_id', '=', 'bookings.id')
            ->select(
                'routes.id', 
                'routes.departure_airport_id',
                'routes.arrival_airport_id',
                'routes.distance_miles',
                DB::raw('SUM(CASE WHEN bookings.status = "confirmed" THEN tickets.final_price ELSE 0 END) as route_revenue')
            )
            ->groupBy(
                'routes.id',
                'routes.departure_airport_id',
                'routes.arrival_airport_id',
                'routes.distance_miles'
            )
            ->orderBy('route_revenue', 'desc')
            ->take(5)
            ->get(); 

        return view('admin.pages.dashboard.analytics', compact('revenueMetrics', 'yieldByClass', 'topRoutes'));
    }

    public function performance()
    {
        $totalFlights     = Flight::count();
        $completedFlights = Flight::where('status', 'Landed')->count();
        $delayedFlights   = Flight::where('status', 'Delayed')->count();
        $cancelledFlights = Flight::where('status', 'Cancelled')->count();

        $onTimeFlights = Flight::whereIn('status', ['Scheduled', 'Departed', 'Landed'])->count();
        $onTimePerformanceRate = $totalFlights > 0 ? ($onTimeFlights / $totalFlights) * 100 : 100;

        $networkMetrics = [
            'total_flights'   => $totalFlights,
            'on_time_rate'    => round($onTimePerformanceRate, 1),
            'delayed_count'   => $delayedFlights,
            'cancelled_count' => $cancelledFlights,
            'completed_count' => $completedFlights
        ];

        $routePerformance = Route::with(['departureAirport', 'arrivalAirport'])
            ->withCount([
                'flights as aggregate_flights',
                'flights as delayed_flights' => function($query) { $query->where('status', 'Delayed'); },
                'flights as cancelled_flights' => function($query) { $query->where('status', 'Cancelled'); }
            ])->get();

        return view('admin.pages.dashboard.performance', compact('networkMetrics', 'routePerformance'));
    }
}