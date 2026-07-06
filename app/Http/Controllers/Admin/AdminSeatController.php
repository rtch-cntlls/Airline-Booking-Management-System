<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airplane;
use Carbon\Carbon;
use App\Models\Seat;
use Illuminate\Http\Request;

class AdminSeatController extends Controller
{
    public function index(Request $request)
    {
        $fleet = Airplane::withCount('seats')->orderBy('model', 'asc')->get();

        $totalAssets = $fleet->count();
        $mappedConfigs = $fleet->where('seats_count', '>', 0)->count();
        $pendingInit = $totalAssets - $mappedConfigs;
        $totalCapacity = $fleet->sum('total_capacity');

        $styles = [
            'primary' => ['bg' => '#dbeafe', 'text' => '#1e40af'],
            'success' => ['bg' => '#dcfce7', 'text' => '#166534'],
            'warning' => ['bg' => '#fef9c3', 'text' => '#854d0e'],
            'info'    => ['bg' => '#e0f2fe', 'text' => '#075985'],
        ];

        $summaryCards = [
            ['title' => 'Total Assets', 'badge' => 'Fleet', 'value' => $totalAssets, 'style' => $styles['primary']],
            ['title' => 'Mapped Configs', 'badge' => 'Operational', 'value' => $mappedConfigs, 'style' => $styles['success']],
            ['title' => 'Pending Init', 'badge' => 'Action Required', 'value' => $pendingInit, 'style' => $styles['warning']],
            ['title' => 'Global Capacity', 'badge' => 'Total Seats', 'value' => number_format($totalCapacity), 'style' => $styles['info']],
        ];

        $sortableColumns = ['tail_number', 'model', 'total_capacity'];
        $sort = $request->get('p_sort', 'model');
        $direction = $request->get('p_dir', 'asc');

        if (!in_array($sort, $sortableColumns)) {
            $sort = 'model';
        }

        $query = Airplane::withCount('seats');

        $query->orderBy($sort, $direction === 'asc' ? 'asc' : 'desc');

        $fleet = $query->paginate(10)->withQueryString();

        return view('admin.pages.seats.index', compact('fleet', 'summaryCards'));
    }

    public function configure(Airplane $airplane)
    {
        $airplane->load(['seats' => function ($query) {
            $query->orderBy('row_number', 'asc');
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
                'type' => 'utilization',
                'title' => 'Inventory Utilization Matrix',
                'value' => $stats['total'],
                'max'   => $airplane->total_capacity,
                'pct'   => $utilizationPct,
                'is_compliant' => $stats['total'] <= $airplane->total_capacity
            ],
            ['type' => 'zone', 'title' => 'Zone A: First Class', 'value' => $stats['first'], 'border' => 'border-danger'],
            ['type' => 'zone', 'title' => 'Zone B: Business Class', 'value' => $stats['biz'], 'border' => 'border-warning'],
            ['type' => 'zone', 'title' => 'Zone C: Economy Class', 'value' => $stats['econ'], 'border' => 'border-primary'],
            [
                'type' => 'telemetry', 
                'title' => 'Active Airframe Telemetry', 
                'value' => $stats['active'], 
                'ready' => $stats['active'] > 0
            ],
        ];

        return view('admin.pages.seats.configure', compact('airplane', 'groupedSeats', 'summaryCards'));
    }

    public function generateLayout(Request $request, Airplane $airplane)
    {
        $request->validate([
            'rows' => 'required|integer|min:1|max:80',
            'columns' => 'required|string|max:1',
            'class_mapping' => 'required|array',
        ]);

        $maxColumnLetter = strtoupper($request->input('columns'));
        $totalRows = $request->input('rows');
        $classes = $request->input('class_mapping');

        $columnsCount = ord($maxColumnLetter) - ord('A') + 1;
        $calculatedCapacity = $totalRows * $columnsCount;

        if ($calculatedCapacity > $airplane->total_capacity) {
            return redirect()->back()->with('error', "Generation aborted. Structural calculations ({$calculatedCapacity} layout cells) exceed certified hull capacity constraints ({$airplane->total_capacity}).");
        }

        $airplane->seats()->delete();

        for ($row = 1; $row <= $totalRows; $row++) {
            $assignedClass = 'economy';
            if (isset($classes['first']) && $row <= $classes['first']) {
                $assignedClass = 'first';
            } elseif (isset($classes['business']) && $row <= $classes['business']) {
                $assignedClass = 'business';
            }

            for ($colOrdinal = ord('A'); $colOrdinal <= ord($maxColumnLetter); $colOrdinal++) {
                $letter = chr($colOrdinal);
                Seat::create([
                    'airplane_id' => $airplane->id,
                    'seat_number' => "{$row}{$letter}",
                    'row_number' => $row,
                    'column_letter' => $letter,
                    'class' => $assignedClass,
                    'is_active' => true,
                ]);
            }
        }

        return redirect()->route('admin.seats.configure', $airplane->id)
            ->with('success', 'Cabin map coordinates built successfully.');
    }

    public function toggleStatus(Airplane $airplane, Seat $seat)
    {
        $seat->update(['is_active' => !$seat->is_active]);
        return response()->json(['success' => true, 'is_active' => $seat->is_active]);
    }
}