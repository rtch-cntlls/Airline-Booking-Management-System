<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DynamicPricingRule;
use App\Models\RouteClassPrice;
use Illuminate\Http\Request;

class AdminPricingController extends Controller
{
    public function index()
    {
        $rules = DynamicPricingRule::latest()->paginate(10, ['*'], 'rules_page');
        
        // Fetching base multi-class modifiers with relationship mappings
        $classPrices = RouteClassPrice::with('route')->latest()->paginate(15, ['*'], 'class_page');

        return view('admin.pages.pricing.index', compact('rules', 'classPrices'));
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
}