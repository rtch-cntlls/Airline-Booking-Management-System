<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFlightRequest;
use App\Models\Airplane;
use App\Models\Flight;
use App\Models\Route;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class AdminFlightController extends Controller
{
    private const STATUSES = [
        'Scheduled',
        'Boarding',
        'Departed',
        'Landed',
        'Delayed',
        'Cancelled',
    ];

    private const ALLOWED_SORTS = [
        'flight_number',
        'departure_time',
        'arrival_time',
        'status',
    ];

    public function index(Request $request)
    {
        try {
            $now = Carbon::now();

            DB::transaction(function () use ($now) {
                Flight::where('status', 'Scheduled')
                    ->where('departure_time', '<=', $now)
                    ->update(['status' => 'Boarding']);

                Flight::whereIn('status', ['Boarding', 'Departed'])
                    ->where('arrival_time', '<=', $now)
                    ->update(['status' => 'Landed']);
            });

            $lastWeek = [
                $now->copy()->subWeek()->startOfWeek(),
                $now->copy()->subWeek()->endOfWeek(),
            ];
            $thisWeekStart = $now->copy()->startOfWeek();

            // Aggregate status counts in a single query instead of N+1 count queries
            $totalsByStatus = Flight::query()
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $currentWeekByStatus = Flight::query()
                ->select('status', DB::raw('COUNT(*) as total'))
                ->where('created_at', '>=', $thisWeekStart)
                ->groupBy('status')
                ->pluck('total', 'status');

            $lastWeekByStatus = Flight::query()
                ->select('status', DB::raw('COUNT(*) as total'))
                ->whereBetween('created_at', $lastWeek)
                ->groupBy('status')
                ->pluck('total', 'status');

            $summaryCards = [];
            foreach (self::STATUSES as $status) {
                $currentCount = (int) ($currentWeekByStatus[$status] ?? 0);
                $previousCount = (int) ($lastWeekByStatus[$status] ?? 0);

                $growth = $previousCount > 0
                    ? (($currentCount - $previousCount) / $previousCount) * 100
                    : ($currentCount > 0 ? 100.0 : 0.0);

                $summaryCards[] = [
                    'title'  => $status . ' Flights',
                    'value'  => (int) ($totalsByStatus[$status] ?? 0),
                    'badge'  => strtoupper(substr($status, 0, 3)),
                    'growth' => $growth,
                ];
            }

            $query = Flight::with(['route.departureAirport', 'route.arrivalAirport', 'airplane']);

            if ($request->filled('search')) {
                $rawSearch = trim((string) $request->input('search'));
                $escaped = addcslashes(mb_substr($rawSearch, 0, 40), '%_\\');

                $query->where(function ($q) use ($escaped) {
                    $q->where('flight_number', 'like', '%' . $escaped . '%')
                        ->orWhereHas('airplane', function ($aq) use ($escaped) {
                            $aq->where('tail_number', 'like', '%' . $escaped . '%');
                        });
                });
            }

            if ($request->filled('status')) {
                $statusFilter = (string) $request->input('status');
                if (in_array($statusFilter, self::STATUSES, true)) {
                    $query->where('status', $statusFilter);
                }
            }

            $sort = (string) $request->input('sort', 'departure_time');
            $dir = strtolower((string) $request->input('dir', 'asc')) === 'desc' ? 'desc' : 'asc';

            $sortColumn = in_array($sort, self::ALLOWED_SORTS, true) ? $sort : 'departure_time';
            $query->orderBy($sortColumn, $dir);

            $flights = $query->paginate(10)->withQueryString();
            $routes = Route::with(['departureAirport', 'arrivalAirport'])->get();
            $airplanes = Airplane::where('status', 'active')->get();

            return view('admin.pages.dispatch.index', compact('flights', 'routes', 'airplanes', 'summaryCards'));
        } catch (Throwable $e) {
            Log::error('AdminFlightController::index failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return view('admin.pages.dispatch.index', [
                'flights'      => new LengthAwarePaginator([], 0, 10),
                'routes'       => collect(),
                'airplanes'    => collect(),
                'summaryCards' => [],
            ])->with('error', 'Unable to load the dispatch timetable right now.');
        }
    }

    public function store(StoreFlightRequest $request)
    {
        try {
            $validated = $request->validated();

            DB::transaction(function () use ($validated) {
                $airplane = Airplane::where('id', $validated['airplane_id'])
                    ->where('status', 'active')
                    ->lockForUpdate()
                    ->firstOrFail();

                Flight::create([
                    'flight_number'  => strtoupper(trim((string) $validated['flight_number'])),
                    'route_id'       => $validated['route_id'],
                    'airplane_id'    => $airplane->id,
                    'departure_time' => $validated['departure_time'],
                    'arrival_time'   => $validated['arrival_time'],
                    'status'         => 'Scheduled',
                ]);
            });

            return redirect()
                ->route('admin.dispatch.index')
                ->with('success', 'Flight sequence injected into the live operations timetable.');
        } catch (Throwable $e) {
            Log::error('AdminFlightController::store failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['error' => 'Unable to schedule the flight. Verify aircraft availability and try again.']);
        }
    }

    public function updateStatus(Request $request, Flight $flight)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(self::STATUSES)],
        ]);

        try {
            DB::transaction(function () use ($flight, $validated) {
                $lockedFlight = Flight::whereKey($flight->id)->lockForUpdate()->firstOrFail();

                $lockedFlight->update([
                    'status' => $validated['status'],
                ]);
            });

            return redirect()
                ->route('admin.dispatch.index')
                ->with('success', 'Flight status updated.');
        } catch (Throwable $e) {
            Log::error('AdminFlightController::updateStatus failed', [
                'user_id'   => auth()->id(),
                'flight_id' => $flight->id,
                'message'   => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Unable to update flight status.']);
        }
    }

    public function destroy(Flight $flight)
    {
        try {
            $deleted = DB::transaction(function () use ($flight) {
                $lockedFlight = Flight::whereKey($flight->id)->lockForUpdate()->firstOrFail();

                if (in_array($lockedFlight->status, ['Boarding', 'Departed'], true)) {
                    return false;
                }

                $lockedFlight->delete();
                return true;
            });

            if (!$deleted) {
                return back()->withErrors([
                    'error' => 'Active flights (Boarding or Departed) cannot be purged. Cancel or land the flight first.',
                ]);
            }

            return redirect()
                ->route('admin.dispatch.index')
                ->with('success', 'Flight removed from the operational timetable.');
        } catch (Throwable $e) {
            Log::error('AdminFlightController::destroy failed', [
                'user_id'   => auth()->id(),
                'flight_id' => $flight->id,
                'message'   => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Unable to delete flight.']);
        }
    }
}
