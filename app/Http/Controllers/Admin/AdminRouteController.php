<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\DynamicPricingRule;
use App\Models\Route;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class AdminRouteController extends Controller
{
    private const ALLOWED_ROUTE_SORTS = [
        'id',
        'departureAirport.iata_code',
        'distance_miles',
        'base_price',
        'estimated_duration_minutes',
        'created_at',
    ];

    private const ALLOWED_PRICING_SORTS = [
        'id',
        'days_before_departure',
        'multiplier',
        'is_active',
        'created_at',
    ];

    public function routingEngineering(Request $request)
    {
        try {
            $now = Carbon::now();
            $thisWeekStart = $now->copy()->startOfWeek();
            $lastWeek = [
                $now->copy()->subWeek()->startOfWeek(),
                $now->copy()->subWeek()->endOfWeek(),
            ];

            $calcGrowth = static function (int $current, int $previous): float {
                if ($previous === 0) {
                    return $current > 0 ? 100.0 : 0.0;
                }

                return (($current - $previous) / $previous) * 100.0;
            };

            $totalAirports = Airport::count();
            $airportCurrent = Airport::where('created_at', '>=', $thisWeekStart)->count();
            $airportPrevious = Airport::whereBetween('created_at', $lastWeek)->count();

            $activeRulesCount = DynamicPricingRule::where('is_active', true)->count();
            $rulesCurrent = DynamicPricingRule::where('is_active', true)
                ->where('created_at', '>=', $thisWeekStart)
                ->count();
            $rulesPrevious = DynamicPricingRule::where('is_active', true)
                ->whereBetween('created_at', $lastWeek)
                ->count();

            $summaryCards = [
                [
                    'title'  => 'Registered Active Gateways',
                    'badge'  => 'AIRPORTS',
                    'value'  => sprintf('%02d', $totalAirports),
                    'growth' => $calcGrowth($airportCurrent, $airportPrevious),
                ],
                [
                    'title'  => 'Active Pricing Multipliers',
                    'badge'  => 'OPERATIONAL',
                    'value'  => sprintf('%02d', $activeRulesCount),
                    'growth' => $calcGrowth($rulesCurrent, $rulesPrevious),
                ],
            ];

            $query = Route::query()->with(['departureAirport', 'arrivalAirport']);

            if ($request->filled('search')) {
                $rawSearch = trim((string) $request->input('search'));
                $escaped = addcslashes(mb_substr($rawSearch, 0, 50), '%_\\');

                $query->where(function ($q) use ($escaped) {
                    $q->whereHas('departureAirport', function ($sub) use ($escaped) {
                        $sub->where('city', 'like', '%' . $escaped . '%')
                            ->orWhere('iata_code', 'like', '%' . $escaped . '%');
                    })->orWhereHas('arrivalAirport', function ($sub) use ($escaped) {
                        $sub->where('city', 'like', '%' . $escaped . '%')
                            ->orWhere('iata_code', 'like', '%' . $escaped . '%');
                    });
                });
            }

            $sort = (string) $request->input('p_sort', 'id');
            $dir = strtolower((string) $request->input('p_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $sortColumn = in_array($sort, self::ALLOWED_ROUTE_SORTS, true) ? $sort : 'id';

            if ($sortColumn === 'departureAirport.iata_code') {
                $query->leftJoin('airports as dep', 'routes.departure_airport_id', '=', 'dep.id')
                    ->orderBy('dep.iata_code', $dir)
                    ->select('routes.*');
            } else {
                $query->orderBy('routes.' . $sortColumn, $dir);
            }

            $routes = $query->paginate(10)->withQueryString();

            $pSort = (string) $request->input('r_sort', 'days_before_departure');
            $pDir = strtolower((string) $request->input('r_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $pricingSortColumn = in_array($pSort, self::ALLOWED_PRICING_SORTS, true)
                ? $pSort
                : 'days_before_departure';

            $pricingRules = DynamicPricingRule::orderBy($pricingSortColumn, $pDir)
                ->paginate(10)
                ->withQueryString();

            return view('admin.pages.routing.index', [
                'totalAirports'   => $totalAirports,
                'countriesServed' => Airport::distinct('country')->count('country'),
                'airports'        => Airport::orderBy('iata_code', 'asc')->get(),
                'routes'          => $routes,
                'pricingRules'    => $pricingRules,
                'summaryCards'    => $summaryCards,
            ]);
        } catch (Throwable $e) {
            Log::error('AdminRouteController::routingEngineering failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return view('admin.pages.routing.index', [
                'totalAirports'   => 0,
                'countriesServed' => 0,
                'airports'        => collect(),
                'routes'          => new LengthAwarePaginator([], 0, 10),
                'pricingRules'    => new LengthAwarePaginator([], 0, 10),
                'summaryCards'    => [],
            ])->with('error', 'Unable to load routing engineering data right now.');
        }
    }

    public function storeRoute(Request $request)
    {
        $validated = $request->validate([
            'departure_airport_id'       => ['required', 'integer', 'exists:airports,id', 'different:arrival_airport_id'],
            'arrival_airport_id'         => ['required', 'integer', 'exists:airports,id'],
            'distance_miles'             => ['required', 'integer', 'min:1', 'max:20000'],
            'base_price'                 => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'estimated_duration_minutes' => ['required', 'integer', 'min:1', 'max:3000'],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $exists = Route::where('departure_airport_id', $validated['departure_airport_id'])
                    ->where('arrival_airport_id', $validated['arrival_airport_id'])
                    ->lockForUpdate()
                    ->exists();

                if ($exists) {
                    throw new \RuntimeException('Duplicate route corridor.');
                }

                Route::create($validated);
            });

            return back()->with('success', 'Flight navigation sector successfully engineered.');
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['route' => 'A route corridor between those two airports already exists.']);
        } catch (Throwable $e) {
            Log::error('AdminRouteController::storeRoute failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['error' => 'Unable to save the flight sector.']);
        }
    }

    public function destroyRoute(int $id)
    {
        try {
            $deleted = DB::transaction(function () use ($id) {
                $route = Route::whereKey($id)->lockForUpdate()->first();
                if (!$route) {
                    return false;
                }

                // Guard deletion if flights already reference this corridor
                if (method_exists($route, 'flights') && $route->flights()->exists()) {
                    return null;
                }

                $route->delete();
                return true;
            });

            if ($deleted === false) {
                return back()->withErrors(['error' => 'Route sector not found.']);
            }

            if ($deleted === null) {
                return back()->withErrors([
                    'error' => 'Cannot delete a route sector that still has scheduled or historical flights.',
                ]);
            }

            return back()->with('success', 'Sector deleted from operational tracking.');
        } catch (Throwable $e) {
            Log::error('AdminRouteController::destroyRoute failed', [
                'user_id'  => auth()->id(),
                'route_id' => $id,
                'message'  => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Unable to delete the route sector.']);
        }
    }
}
