<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DynamicPricingRule;
use App\Models\RouteClassPrice;
use App\Models\Route;
use Illuminate\Http\Request;

class AdminPricingController extends Controller
{
    public function index()
    {
        $rules = DynamicPricingRule::latest()->paginate(10, ['*'], 'rules_page');
        
        // Fetch base multi-class modifiers with relationship mappings
        $classPrices = RouteClassPrice::with(['route.departureAirport', 'route.arrivalAirport'])
            ->latest()
            ->paginate(15, ['*'], 'class_page');

        // Fetch valid engineered routes for the dropdown selector
        $routes = Route::with(['departureAirport', 'arrivalAirport'])->get();

        return view('admin.pages.pricing.index', compact('rules', 'classPrices', 'routes'));
    }

    public function storeClassPrice(Request $request)
    {
        $validated = $request->validate([
            'route_id'   => 'required|exists:routes,id',
            'class'      => 'required|in:first,business,economy',
            'multiplier' => 'required|numeric|min:0.10|max:10.00',
        ]);

        // Prevent duplicate structural definitions for the same route + cabin class tier
        RouteClassPrice::updateOrCreate(
            ['route_id' => $validated['route_id'], 'class' => $validated['class']],
            ['multiplier' => $validated['multiplier']]
        );

        return redirect()->route('admin.pricing.index')
            ->with('success', 'Cabin class multiplier structural parameters mapped to route vector.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rule_name' => 'required|string|max:255',
            'remaining_seats_threshold' => 'nullable|integer|min:0',
            'days_before_departure' => 'nullable|integer|min:0',
            'price_modifier_percentage' => 'required|numeric|min:-100|max:500',
            'is_active' => 'sometimes|boolean'
        ]);

        $data['is_active'] = $request->has('is_active');
        DynamicPricingRule::create($data);

        return redirect()->back()->with('success', 'Dynamic pricing matrix threshold rules generated.');
    }

    public function update(Request $request, DynamicPricingRule $pricing)
    {
        $data = $request->validate([
            'rule_name' => 'required|string|max:255',
            'remaining_seats_threshold' => 'nullable|integer|min:0',
            'days_before_departure' => 'nullable|integer|min:0',
            'price_modifier_percentage' => 'required|numeric|min:-100|max:500',
            'is_active' => 'sometimes|boolean'
        ]);

        $data['is_active'] = $request->has('is_active');
        $pricing->update($data);

        return redirect()->back()->with('success', 'Dynamic revenue pricing threshold matrix updated.');
    }

    public function destroy(DynamicPricingRule $pricing)
    {
        $pricing->delete();
        return redirect()->back()->with('success', 'Target dynamic algorithm threshold dropped.');
    }

    public function destroyClassPrice($id)
    {
        $classPrice = RouteClassPrice::findOrFail($id);
        $classPrice->delete();

        return redirect()->back()->with('success', 'Sector class multiplier removed from pricing matrix.');
    }
}