<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airplane;
use App\Models\Seat;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class AdminSeatController extends Controller
{
    private const ALLOWED_SORTS = [
        'tail_number',
        'model',
        'total_capacity',
    ];

    public function index(Request $request)
    {
        try {
            $allFleet = Airplane::withCount('seats')->get(['id', 'total_capacity']);

            $totalAssets = $allFleet->count();
            $mappedConfigs = $allFleet->where('seats_count', '>', 0)->count();
            $pendingInit = $totalAssets - $mappedConfigs;
            $totalCapacity = (int) $allFleet->sum('total_capacity');

            $summaryCards = [
                ['title' => 'Total Assets',    'badge' => 'Fleet',           'value' => number_format($totalAssets)],
                ['title' => 'Mapped Configs',  'badge' => 'Operational',     'value' => number_format($mappedConfigs)],
                ['title' => 'Pending Init',    'badge' => 'Action Required', 'value' => number_format($pendingInit)],
                ['title' => 'Global Capacity', 'badge' => 'Total Seats',     'value' => number_format($totalCapacity)],
            ];

            $sort = (string) $request->input('p_sort', 'model');
            $direction = strtolower((string) $request->input('p_dir', 'asc')) === 'desc' ? 'desc' : 'asc';
            $sortColumn = in_array($sort, self::ALLOWED_SORTS, true) ? $sort : 'model';

            $fleet = Airplane::withCount('seats')
                ->orderBy($sortColumn, $direction)
                ->paginate(10)
                ->withQueryString();

            return view('admin.pages.seats.index', compact('fleet', 'summaryCards'));
        } catch (Throwable $e) {
            Log::error('AdminSeatController::index failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
            ]);

            return view('admin.pages.seats.index', [
                'fleet'        => new LengthAwarePaginator([], 0, 10),
                'summaryCards' => [],
            ])->with('error', 'Unable to load cabin configuration ledger right now.');
        }
    }

    public function configure(Airplane $airplane)
    {
        $airplane->load(['seats' => function ($query) {
            $query->orderBy('row_number', 'asc')->orderBy('column_letter', 'asc');
        }]);

        $flatSeats = $airplane->seats;
        $groupedSeats = $flatSeats->groupBy('row_number');

        $stats = [
            'first'  => $flatSeats->where('class', 'first')->count(),
            'biz'    => $flatSeats->where('class', 'business')->count(),
            'econ'   => $flatSeats->where('class', 'economy')->count(),
            'active' => $flatSeats->where('is_active', true)->count(),
            'total'  => $flatSeats->count(),
        ];

        $utilizationPct = $airplane->total_capacity > 0
            ? min(($stats['total'] / $airplane->total_capacity) * 100, 100)
            : 0;

        $summaryCards = [
            [
                'type'         => 'utilization',
                'title'        => 'Inventory Utilization Matrix',
                'value'        => $stats['total'],
                'max'          => $airplane->total_capacity,
                'pct'          => $utilizationPct,
                'is_compliant' => $stats['total'] <= $airplane->total_capacity,
            ],
            ['type' => 'zone', 'title' => 'Zone A: First Class',    'value' => $stats['first']],
            ['type' => 'zone', 'title' => 'Zone B: Business Class', 'value' => $stats['biz']],
            ['type' => 'zone', 'title' => 'Zone C: Economy Class',  'value' => $stats['econ']],
            [
                'type'  => 'telemetry',
                'title' => 'Active Airframe Seats',
                'value' => $stats['active'],
                'ready' => $stats['active'] > 0,
            ],
        ];

        return view('admin.pages.seats.configure', compact('airplane', 'groupedSeats', 'summaryCards'));
    }

    public function generateLayout(Request $request, Airplane $airplane)
    {
        $validated = $request->validate([
            'rows'                   => ['required', 'integer', 'min:1', 'max:80'],
            'columns'                => ['required', 'string', 'size:1', 'regex:/^[A-Ka-k]$/'],
            'class_mapping'          => ['required', 'array'],
            'class_mapping.first'    => ['nullable', 'integer', 'min:0', 'max:80'],
            'class_mapping.business' => ['nullable', 'integer', 'min:0', 'max:80'],
        ]);

        $maxColumnLetter = strtoupper($validated['columns']);
        $totalRows = (int) $validated['rows'];
        $firstLimit = (int) ($validated['class_mapping']['first'] ?? 0);
        $businessLimit = (int) ($validated['class_mapping']['business'] ?? 0);

        $columnsCount = ord($maxColumnLetter) - ord('A') + 1;
        $calculatedCapacity = $totalRows * $columnsCount;

        if ($calculatedCapacity > $airplane->total_capacity) {
            return redirect()->back()->with(
                'error',
                "Generation aborted. Layout ({$calculatedCapacity} seats) exceeds certified hull capacity ({$airplane->total_capacity})."
            );
        }

        try {
            DB::transaction(function () use ($airplane, $totalRows, $maxColumnLetter, $firstLimit, $businessLimit) {
                $locked = Airplane::whereKey($airplane->id)->lockForUpdate()->firstOrFail();
                $locked->seats()->delete();

                $now = now();
                $rowsToInsert = [];

                for ($row = 1; $row <= $totalRows; $row++) {
                    $assignedClass = 'economy';
                    if ($firstLimit > 0 && $row <= $firstLimit) {
                        $assignedClass = 'first';
                    } elseif ($businessLimit > 0 && $row <= $businessLimit) {
                        $assignedClass = 'business';
                    }

                    for ($colOrdinal = ord('A'); $colOrdinal <= ord($maxColumnLetter); $colOrdinal++) {
                        $letter = chr($colOrdinal);
                        $rowsToInsert[] = [
                            'airplane_id'   => $locked->id,
                            'seat_number'   => "{$row}{$letter}",
                            'row_number'    => $row,
                            'column_letter' => $letter,
                            'class'         => $assignedClass,
                            'is_active'     => true,
                            'created_at'    => $now,
                            'updated_at'    => $now,
                        ];
                    }
                }

                foreach (array_chunk($rowsToInsert, 250) as $chunk) {
                    Seat::insert($chunk);
                }
            });

            return redirect()
                ->route('admin.seats.configure', $airplane->id)
                ->with('success', 'Cabin map coordinates built successfully.');
        } catch (Throwable $e) {
            Log::error('AdminSeatController::generateLayout failed', [
                'user_id'     => auth()->id(),
                'airplane_id' => $airplane->id,
                'message'     => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Unable to generate cabin layout.');
        }
    }

    public function toggleStatus(Airplane $airplane, Seat $seat)
    {
        if ((int) $seat->airplane_id !== (int) $airplane->id) {
            return response()->json(['success' => false, 'message' => 'Seat does not belong to this airframe.'], 404);
        }

        try {
            $isActive = DB::transaction(function () use ($seat) {
                $locked = Seat::whereKey($seat->id)->lockForUpdate()->firstOrFail();
                $nextState = !$locked->is_active;
                $locked->update(['is_active' => $nextState]);
                return $nextState;
            });

            return response()->json(['success' => true, 'is_active' => $isActive]);
        } catch (Throwable $e) {
            Log::error('AdminSeatController::toggleStatus failed', [
                'user_id' => auth()->id(),
                'seat_id' => $seat->id,
                'message' => $e->getMessage(),
            ]);

            return response()->json(['success' => false, 'message' => 'Unable to toggle seat status.'], 500);
        }
    }
}
