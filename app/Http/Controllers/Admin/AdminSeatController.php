<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airplane;
use Carbon\Carbon;
use App\Models\Seat;
use Illuminate\Http\Request;

class AdminSeatController extends Controller
{
    public function index()
    {

        $fleet = Airplane::withCount('seats')->orderBy('model', 'asc')->get();

        $totalAssets = $fleet->count();
        $mappedConfigs = $fleet->where('seats_count', '>', 0)->count();
        $pendingInit = $totalAssets - $mappedConfigs;
        
        $totalCapacity = $fleet->sum('total_capacity');

        $summaryCards = [
            [
                'title' => 'Total Assets',
                'badge' => 'Fleet Count',
                'value' => sprintf('%02d', $totalAssets),
                'icon' => 'bi-airplane'
            ],
            [
                'title' => 'Mapped Configurations',
                'badge' => 'Operational',
                'value' => sprintf('%02d', $mappedConfigs),
                'icon' => 'bi-check-circle'
            ],
            [
                'title' => 'Pending Initialization',
                'badge' => 'Attention',
                'value' => sprintf('%02d', $pendingInit),
                'icon' => 'bi-exclamation-triangle'
            ],
            [
                'title' => 'Global Capacity',
                'badge' => 'Total Seats',
                'value' => number_format($totalCapacity),
                'icon' => 'bi-people'
            ]
        ];

        return view('admin.pages.seats.index', compact('fleet', 'summaryCards'));
    }

    public function configure(Airplane $airplane)
    {
        $airplane->load(['seats' => function ($query) {
            $query->orderBy('row_number', 'asc');
        }]);

        $groupedSeats = $airplane->seats->groupBy('row_number');

        return view('admin.pages.seats.configure', compact('airplane', 'groupedSeats'));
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