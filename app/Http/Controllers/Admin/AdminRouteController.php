<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Airport;
use App\Models\DynamicPricingRule;
use App\Models\Route;
use Carbon\Carbon;

class AdminRouteController extends Controller
{
    public function routingEngineering(Request $request)
    {
        $thisWeekStart = Carbon::now()->startOfWeek();
        $lastWeek = [now()->copy()->subWeek()->startOfWeek(), now()->copy()->subWeek()->endOfWeek()];
        
        $calcGrowth = function($current, $previous) {
            if ($previous == 0) return $current > 0 ? 100 : 0;
            return (($current - $previous) / $previous) * 100;
        };

        $summaryCards = [
            [
                'title'  => 'Registered Active Gateways',
                'badge'  => 'AIRPORTS',
                'value'  => sprintf('%02d', Airport::count()),
                'growth' => $calcGrowth(
                    Airport::where('created_at', '>=', $thisWeekStart)->count(),
                    Airport::whereBetween('created_at', $lastWeek)->count()
                ),
                'style'  => ['bg' => '#eff6ff', 'text' => '#2563eb']
            ],
            [
                'title'  => 'Active Pricing Multipliers',
                'badge'  => 'OPERATIONAL',
                'value'  => sprintf('%02d', DynamicPricingRule::where('is_active', true)->count()),
                'growth' => $calcGrowth(
                    DynamicPricingRule::where('is_active', true)->where('created_at', '>=', $thisWeekStart)->count(),
                    DynamicPricingRule::where('is_active', true)->whereBetween('created_at', $lastWeek)->count()
                ),
                'style'  => ['bg' => '#f0fdf4', 'text' => '#16a34a']
            ]
        ];

        $query = Route::query()->with(['departureAirport', 'arrivalAirport']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->whereHas('departureAirport', fn($sub) => $sub->where('city', 'like', "%{$s}%")->orWhere('iata_code', 'like', "%{$s}%"))
                  ->orWhereHas('arrivalAirport', fn($sub) => $sub->where('city', 'like', "%{$s}%")->orWhere('iata_code', 'like', "%{$s}%"));
            });
        }

        $sort = $request->get('p_sort', 'id');
        $dir = $request->get('p_dir', 'desc');

        if ($sort === 'departureAirport.iata_code') {
            $query->join('airports as dep', 'routes.departure_airport_id', '=', 'dep.id')
                  ->orderBy('dep.iata_code', $dir)
                  ->select('routes.*');
        } else {
            $query->orderBy($sort, $dir);
        }

        $routes = $query->paginate(10)->withQueryString();

        $pSort = $request->get('r_sort', 'days_before_departure');
        $pDir = $request->get('r_dir', 'desc');
        $pricingRules = DynamicPricingRule::orderBy($pSort, $pDir)->paginate(10)->withQueryString();

        return view('admin.pages.routing.index', [
            'totalAirports' => Airport::count(),
            'countriesServed' => Airport::distinct('country')->count('country'),
            'airports' => Airport::orderBy('iata_code', 'asc')->get(),
            'routes' => $routes,
            'pricingRules' => $pricingRules,
            'summaryCards' => $summaryCards
        ]);
    }

    public function storeRoute(Request $request)
    {
        $validated = $request->validate([
            'departure_airport_id' => 'required|exists:airports,id|different:arrival_airport_id',
            'arrival_airport_id'   => 'required|exists:airports,id',
            'distance_miles'       => 'required|integer|min:1',
            'base_price'           => 'required|numeric|min:0',
            'estimated_duration_minutes' => 'required|integer|min:1',
        ]);

        Route::create($validated);
        return back()->with('success', 'Flight navigation sector successfully engineered.');
    }

    public function destroyRoute($id)
    {
        Route::findOrFail($id)->delete();
        return back()->with('success', 'Sector deleted from operational tracking.');
    }
}