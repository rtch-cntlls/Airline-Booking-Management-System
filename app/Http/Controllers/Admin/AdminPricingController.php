<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DynamicPricingRule;
use App\Models\Route;
use App\Models\RouteClassPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class AdminPricingController extends Controller
{
    public function index()
    {
        $rules = DynamicPricingRule::query()
            ->latest()
            ->paginate(10, ['*'], 'rules_page')
            ->withQueryString();

        $classPrices = RouteClassPrice::query()
            ->with(['route.departureAirport', 'route.arrivalAirport'])
            ->latest()
            ->paginate(15, ['*'], 'class_page')
            ->withQueryString();

        $routes = Route::query()
            ->with(['departureAirport', 'arrivalAirport'])
            ->get();

        return view('admin.pages.pricing.index', compact('rules', 'classPrices', 'routes'));
    }

    public function storeClassPrice(Request $request)
    {
        $validated = $request->validate([
            'route_id'   => ['required', 'integer', 'exists:routes,id'],
            'class'      => ['required', 'string', Rule::in(['first', 'business', 'economy'])],
            'multiplier' => ['required', 'numeric', 'min:0.10', 'max:10.00'],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                RouteClassPrice::updateOrCreate(
                    [
                        'route_id' => (int) $validated['route_id'],
                        'class'    => $validated['class'],
                    ],
                    [
                        'multiplier' => (float) $validated['multiplier'],
                    ]
                );
            });

            return redirect()
                ->route('admin.pricing.index')
                ->with('success', 'Cabin class multiplier updated for the selected route.');
        } catch (Throwable $e) {
            Log::error('AdminPricingController::storeClassPrice failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return back()->withInput()->withErrors(['error' => 'Unable to save cabin tier multiplier.']);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rule_name'                   => ['required', 'string', 'max:255'],
            'remaining_seats_threshold'   => ['nullable', 'integer', 'min:0'],
            'days_before_departure'       => ['nullable', 'integer', 'min:0'],
            'price_modifier_percentage'   => ['required', 'numeric', 'min:-100', 'max:500'],
            'is_active'                   => ['nullable', 'boolean'],
        ]);

        try {
            DB::transaction(function () use ($request, $validated) {
                DynamicPricingRule::create([
                    'rule_name'                   => trim($validated['rule_name']),
                    'remaining_seats_threshold'   => $validated['remaining_seats_threshold'] ?? null,
                    'days_before_departure'       => $validated['days_before_departure'] ?? null,
                    'price_modifier_percentage'   => (float) $validated['price_modifier_percentage'],
                    'is_active'                   => $request->boolean('is_active'),
                ]);
            });

            return back()->with('success', 'Dynamic pricing rule created.');
        } catch (Throwable $e) {
            Log::error('AdminPricingController::store failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return back()->withInput()->withErrors(['error' => 'Unable to create pricing rule.']);
        }
    }

    public function update(Request $request, DynamicPricingRule $pricing)
    {
        $validated = $request->validate([
            'rule_name'                   => ['required', 'string', 'max:255'],
            'remaining_seats_threshold'   => ['nullable', 'integer', 'min:0'],
            'days_before_departure'       => ['nullable', 'integer', 'min:0'],
            'price_modifier_percentage'   => ['required', 'numeric', 'min:-100', 'max:500'],
            'is_active'                   => ['nullable', 'boolean'],
        ]);

        try {
            DB::transaction(function () use ($request, $pricing, $validated) {
                $locked = DynamicPricingRule::whereKey($pricing->id)->lockForUpdate()->firstOrFail();
                $locked->update([
                    'rule_name'                   => trim($validated['rule_name']),
                    'remaining_seats_threshold'   => $validated['remaining_seats_threshold'] ?? null,
                    'days_before_departure'       => $validated['days_before_departure'] ?? null,
                    'price_modifier_percentage'   => (float) $validated['price_modifier_percentage'],
                    'is_active'                   => $request->boolean('is_active'),
                ]);
            });

            return back()->with('success', 'Dynamic pricing rule updated.');
        } catch (Throwable $e) {
            Log::error('AdminPricingController::update failed', [
                'user_id' => auth()->id(),
                'rule_id' => $pricing->id,
                'message' => $e->getMessage(),
            ]);

            return back()->withInput()->withErrors(['error' => 'Unable to update pricing rule.']);
        }
    }

    public function destroy(DynamicPricingRule $pricing)
    {
        try {
            DB::transaction(function () use ($pricing) {
                DynamicPricingRule::whereKey($pricing->id)->lockForUpdate()->delete();
            });

            return back()->with('success', 'Dynamic pricing rule removed.');
        } catch (Throwable $e) {
            Log::error('AdminPricingController::destroy failed', [
                'user_id' => auth()->id(),
                'rule_id' => $pricing->id,
                'message' => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Unable to delete pricing rule.']);
        }
    }

    public function destroyClassPrice($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $classPrice = RouteClassPrice::whereKey($id)->lockForUpdate()->firstOrFail();
                $classPrice->delete();
            });

            return back()->with('success', 'Cabin tier multiplier removed.');
        } catch (Throwable $e) {
            Log::error('AdminPricingController::destroyClassPrice failed', [
                'user_id'  => auth()->id(),
                'class_id' => $id,
                'message'  => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Unable to delete cabin tier multiplier.']);
        }
    }
}
