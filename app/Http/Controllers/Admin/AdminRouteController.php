<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Airport;
use App\Models\DynamicPricingRule;
use App\Models\Route;
use Illuminate\Support\Facades\DB;

class AdminRouteController extends Controller
{
    public function routingEngineering()
    {
        $totalAirports = Airport::count();
        $countriesServed = Airport::distinct('country')->count('country');
        
        $airports = Airport::orderBy('iata_code', 'asc')->get();

        $routes = Route::with(['departureAirport', 'arrivalAirport'])->orderBy('id', 'desc')->get();
      
        $pricingRules = DynamicPricingRule::orderBy('days_before_departure', 'desc')->get();

        return view('admin.pages.routing.index', compact(
            'totalAirports', 
            'countriesServed', 
            'airports',
            'routes',
            'pricingRules'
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
