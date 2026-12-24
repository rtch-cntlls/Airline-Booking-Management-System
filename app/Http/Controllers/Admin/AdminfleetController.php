<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airplane;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class AdminfleetController extends Controller
{
    private const STATUSES = ['active', 'maintenance', 'retired'];

    private const BADGES = [
        'active'      => 'OPERATIONAL',
        'maintenance' => 'SERVICE',
        'retired'     => 'ARCHIVED',
    ];

    private const ALLOWED_SORTS = [
        'tail_number',
        'model',
        'total_capacity',
        'status',
        'created_at',
    ];

    public function index(Request $request)
    {
        try {
            $now = Carbon::now();
            $thisWeekStart = $now->copy()->startOfWeek();
            $lastWeekStart = $now->copy()->subWeek()->startOfWeek();
            $lastWeekEnd = $now->copy()->subWeek()->endOfWeek();

            $totalsByStatus = Airplane::query()
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status');

            $currentByStatus = Airplane::query()
                ->select('status', DB::raw('COUNT(*) as total'))
                ->where('created_at', '>=', $thisWeekStart)
                ->groupBy('status')
                ->pluck('total', 'status');

            $previousByStatus = Airplane::query()
                ->select('status', DB::raw('COUNT(*) as total'))
                ->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])
                ->groupBy('status')
                ->pluck('total', 'status');

            $summaryCards = [];
            foreach (self::STATUSES as $status) {
                $currentCount = (int) ($currentByStatus[$status] ?? 0);
                $previousCount = (int) ($previousByStatus[$status] ?? 0);

                $growth = $previousCount > 0
                    ? (($currentCount - $previousCount) / $previousCount) * 100.0
                    : ($currentCount > 0 ? 100.0 : 0.0);

                $summaryCards[] = [
                    'title'  => ucwords($status) . ' Units',
                    'value'  => (int) ($totalsByStatus[$status] ?? 0),
                    'growth' => $growth,
                    'badge'  => self::BADGES[$status] ?? strtoupper($status),
                ];
            }

            $query = Airplane::query();

            if ($request->filled('search')) {
                $rawSearch = trim((string) $request->input('search'));
                $escaped = addcslashes(mb_substr($rawSearch, 0, 50), '%_\\');

                $query->where(function ($q) use ($escaped) {
                    $q->where('model', 'like', '%' . $escaped . '%')
                        ->orWhere('tail_number', 'like', '%' . $escaped . '%');
                });
            }

            if ($request->filled('status')) {
                $statusFilter = (string) $request->input('status');
                if (in_array($statusFilter, self::STATUSES, true)) {
                    $query->where('status', $statusFilter);
                }
            }

            $sort = (string) $request->input('p_sort', 'created_at');
            $direction = strtolower((string) $request->input('p_dir', 'desc')) === 'asc' ? 'asc' : 'desc';
            $sortColumn = in_array($sort, self::ALLOWED_SORTS, true) ? $sort : 'created_at';

            $query->orderBy($sortColumn, $direction);

            $fleet = $query->paginate(10)->withQueryString();

            return view('admin.pages.fleet.index', compact('fleet', 'summaryCards'));
        } catch (Throwable $e) {
            Log::error('AdminfleetController::index failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return view('admin.pages.fleet.index', [
                'fleet'        => new LengthAwarePaginator([], 0, 10),
                'summaryCards' => [],
            ])->with('error', 'Unable to load fleet inventory right now.');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tail_number'    => ['required', 'string', 'max:20', 'unique:airplanes,tail_number'],
            'model'          => ['required', 'string', 'max:250'],
            'total_capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'status'         => ['required', 'string', Rule::in(self::STATUSES)],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                Airplane::create([
                    'tail_number'    => strtoupper(trim($validated['tail_number'])),
                    'model'          => trim($validated['model']),
                    'total_capacity' => (int) $validated['total_capacity'],
                    'status'         => $validated['status'],
                ]);
            });

            return redirect()
                ->route('admin.fleet.index')
                ->with('success', 'Aircraft added successfully.');
        } catch (Throwable $e) {
            Log::error('AdminfleetController::store failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['error' => 'Unable to commission airframe.']);
        }
    }

    public function update(Request $request, Airplane $airplane)
    {
        $validated = $request->validate([
            'tail_number'    => ['required', 'string', 'max:20', Rule::unique('airplanes', 'tail_number')->ignore($airplane->id)],
            'model'          => ['required', 'string', 'max:250'],
            'total_capacity' => ['required', 'integer', 'min:1', 'max:1000'],
            'status'         => ['required', 'string', Rule::in(self::STATUSES)],
        ]);

        try {
            DB::transaction(function () use ($airplane, $validated) {
                $locked = Airplane::whereKey($airplane->id)->lockForUpdate()->firstOrFail();

                $locked->update([
                    'tail_number'    => strtoupper(trim($validated['tail_number'])),
                    'model'          => trim($validated['model']),
                    'total_capacity' => (int) $validated['total_capacity'],
                    'status'         => $validated['status'],
                ]);
            });

            return redirect()
                ->route('admin.fleet.index')
                ->with('success', 'Airframe profile updated successfully.');
        } catch (Throwable $e) {
            Log::error('AdminfleetController::update failed', [
                'user_id'     => auth()->id(),
                'airplane_id' => $airplane->id,
                'message'     => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->withErrors(['error' => 'Unable to update airframe profile.']);
        }
    }

    public function destroy(Airplane $airplane)
    {
        try {
            DB::transaction(function () use ($airplane) {
                $locked = Airplane::whereKey($airplane->id)->lockForUpdate()->firstOrFail();
                $locked->delete();
            });

            return redirect()
                ->route('admin.fleet.index')
                ->with('success', 'Airframe record purged from system.');
        } catch (Throwable $e) {
            Log::error('AdminfleetController::destroy failed', [
                'user_id'     => auth()->id(),
                'airplane_id' => $airplane->id,
                'message'     => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Unable to delete airframe record.']);
        }
    }
}
