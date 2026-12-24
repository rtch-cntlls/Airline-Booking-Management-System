<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class AdminStationController extends Controller
{
    private const ALLOWED_SORTS = [
        'iata_code',
        'name',
        'city',
        'timezone',
        'created_at',
    ];

    public function index(Request $request)
    {
        try {
            $query = Airport::query();

            if ($request->filled('search')) {
                $rawSearch = trim((string) $request->input('search'));
                $escaped = addcslashes(mb_substr($rawSearch, 0, 50), '%_\\');

                $query->where(function ($q) use ($escaped) {
                    $q->where('iata_code', 'like', '%' . $escaped . '%')
                        ->orWhere('name', 'like', '%' . $escaped . '%')
                        ->orWhere('city', 'like', '%' . $escaped . '%');
                });
            }

            $sort = (string) $request->input('s_sort', 'iata_code');
            $dir = strtolower((string) $request->input('s_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
            $sortColumn = in_array($sort, self::ALLOWED_SORTS, true) ? $sort : 'iata_code';

            $station = $query->orderBy($sortColumn, $dir)->paginate(10)->withQueryString();
            $timezones = DateTimeZone::listIdentifiers();

            $now = Carbon::now();
            $thisWeekStart = $now->copy()->startOfWeek();
            $lastWeek = [
                $now->copy()->subWeek()->startOfWeek(),
                $now->copy()->subWeek()->endOfWeek(),
            ];

            $totalStations = Airport::count();
            $currentCount = Airport::where('created_at', '>=', $thisWeekStart)->count();
            $previousCount = Airport::whereBetween('created_at', $lastWeek)->count();

            $growth = $previousCount > 0
                ? (($currentCount - $previousCount) / $previousCount) * 100.0
                : ($currentCount > 0 ? 100.0 : 0.0);

            $summaryCards = [
                [
                    'title'  => 'Active Stations',
                    'badge'  => 'NETWORK',
                    'value'  => sprintf('%02d', $totalStations),
                    'growth' => $growth,
                ],
            ];

            return view('admin.pages.station.index', compact('station', 'timezones', 'summaryCards'));
        } catch (Throwable $e) {
            Log::error('AdminStationController::index failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return view('admin.pages.station.index', [
                'station'      => new LengthAwarePaginator([], 0, 10),
                'timezones'    => DateTimeZone::listIdentifiers(),
                'summaryCards' => [],
            ])->with('error', 'Unable to load station nodes right now.');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'iata_code' => ['required', 'string', 'size:3', 'alpha', 'unique:airports,iata_code'],
            'name'      => ['required', 'string', 'max:255'],
            'city'      => ['required', 'string', 'max:255'],
            'country'   => ['required', 'string', 'max:255'],
            'timezone'  => ['required', 'string', Rule::in(DateTimeZone::listIdentifiers())],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                Airport::create([
                    'iata_code' => strtoupper(trim($validated['iata_code'])),
                    'name'      => trim($validated['name']),
                    'city'      => trim($validated['city']),
                    'country'   => trim($validated['country']),
                    'timezone'  => $validated['timezone'],
                ]);
            });

            return redirect()
                ->route('admin.station.index')
                ->with('success', 'Airport hub successfully registered.');
        } catch (Throwable $e) {
            Log::error('AdminStationController::store failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['error' => 'Unable to register station node.']);
        }
    }

    public function update(Request $request, Airport $station)
    {
        $validated = $request->validate([
            'iata_code' => ['required', 'string', 'size:3', 'alpha', Rule::unique('airports', 'iata_code')->ignore($station->id)],
            'name'      => ['required', 'string', 'max:255'],
            'city'      => ['required', 'string', 'max:255'],
            'country'   => ['required', 'string', 'max:255'],
            'timezone'  => ['required', 'string', Rule::in(DateTimeZone::listIdentifiers())],
        ]);

        try {
            DB::transaction(function () use ($station, $validated) {
                $locked = Airport::whereKey($station->id)->lockForUpdate()->firstOrFail();

                $locked->update([
                    'iata_code' => strtoupper(trim($validated['iata_code'])),
                    'name'      => trim($validated['name']),
                    'city'      => trim($validated['city']),
                    'country'   => trim($validated['country']),
                    'timezone'  => $validated['timezone'],
                ]);
            });

            return redirect()
                ->route('admin.station.index')
                ->with('success', 'Airport hub configurations updated successfully.');
        } catch (Throwable $e) {
            Log::error('AdminStationController::update failed', [
                'user_id'    => auth()->id(),
                'station_id' => $station->id,
                'message'    => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['error' => 'Unable to update station node.']);
        }
    }

    public function destroy(Airport $station)
    {
        try {
            DB::transaction(function () use ($station) {
                $locked = Airport::whereKey($station->id)->lockForUpdate()->firstOrFail();
                $locked->delete();
            });

            return redirect()
                ->route('admin.station.index')
                ->with('success', 'Airport hub deleted from operations records.');
        } catch (Throwable $e) {
            Log::error('AdminStationController::destroy failed', [
                'user_id'    => auth()->id(),
                'station_id' => $station->id,
                'message'    => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Unable to delete station node.']);
        }
    }
}
