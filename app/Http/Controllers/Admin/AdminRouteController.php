<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Airport;
use App\Models\DynamicPricingRule;
use App\Models\Route;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminRouteController extends Controller
{
    public function routingEngineering(Request $request)
    {
        $totalAirports = Airport::count();
        $countriesServed = Airport::distinct('country')->count('country');
        
        $airports = Airport::orderBy('iata_code', 'asc')->get();

        $routes = Route::with(['departureAirport', 'arrivalAirport'])->orderBy('id', 'desc')->get();
      
        $pricingRules = DynamicPricingRule::orderBy('days_before_departure', 'desc')->get();

        $calcGrowth = function($current, $previous) {
            if ($previous == 0) return $current > 0 ? 100 : 0;
            return (($current - $previous) / $previous) * 100;
        };

        $styleMap = [
            'AIRPORTS'    => ['bg' => '#eff6ff', 'text' => '#2563eb'],
            'OPERATIONAL' => ['bg' => '#f0fdf4', 'text' => '#16a34a'],
        ];
    
        $thisWeekStart = Carbon::now()->startOfWeek();
        $lastWeek = [now()->copy()->subWeek()->startOfWeek(), now()->copy()->subWeek()->endOfWeek()];
    
        $summaryCards = [
            [
                'title'  => 'Registered Active Gateways',
                'badge'  => 'AIRPORTS',
                'value'  => sprintf('%02d', Airport::count()),
                'growth' => $calcGrowth(
                    Airport::where('created_at', '>=', $thisWeekStart)->count(),
                    Airport::whereBetween('created_at', $lastWeek)->count()
                ),
                'style'  => $styleMap['AIRPORTS']
            ],
            [
                'title'  => 'Active Pricing Multipliers',
                'badge'  => 'OPERATIONAL',
                'value'  => sprintf('%02d', DynamicPricingRule::where('is_active', true)->count()),
                'growth' => $calcGrowth(
                    DynamicPricingRule::where('is_active', true)->where('created_at', '>=', $thisWeekStart)->count(),
                    DynamicPricingRule::where('is_active', true)->whereBetween('created_at', $lastWeek)->count()
                ),
                'style'  => $styleMap['OPERATIONAL']
            ]
        ];

        $query = Route::query()->with(['departureAirport', 'arrivalAirport']);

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

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('departureAirport', fn($q) => $q->where('city', 'like', "%{$searchTerm}%")
                                                        ->orWhere('iata_code', 'like', "%{$searchTerm}%"))
                ->orWhereHas('arrivalAirport', fn($q) => $q->where('city', 'like', "%{$searchTerm}%")
                                                            ->orWhere('iata_code', 'like', "%{$searchTerm}%"));
        }

        $routes = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();
        $pricingQuery = DynamicPricingRule::query();

        $pSort = $request->get('r_sort', 'days_before_departure');
        $pDir = $request->get('r_dir', 'desc');
        
        $pricingRules = $pricingQuery->orderBy($pSort, $pDir)->paginate(10)->withQueryString();

        return view('admin.pages.routing.index', compact(
            'totalAirports', 
            'countriesServed', 
            'airports',
            'routes',
            'pricingRules', 'summaryCards'
        ));
    }

    public function storeRoute(Request $request)
    {
        $validated = $request->validate([
            'departure_airport_id'        => 'required|exists:airports,id|different:arrival_airport_id',
            'arrival_airport_id'          => 'required|exists:airports,id',
            'distance_miles'              => 'required|integer|min:1',
            'base_price'                  => 'required|numeric|min:0',
            'estimated_duration_minutes'  => 'required|integer|min:1',
        ], [
            'departure_airport_id.different' => 'The arrival destination must differ from the origin hub segment.'
        ]);

        Route::create($validated);

        return redirect()->route('admin.routing.store')
            ->with('success', 'Flight navigation sector successfully engineered.');
    }

    public function destroyRoute($id)
    {
        $route = Route::findOrFail($id);
        $route->delete();

        return redirect()->route('admin.routing.destroy')
            ->with('success', 'Sector deleted from operational tracking.');
    }
}
