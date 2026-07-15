<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminStationController extends Controller
{
    public function index(Request $request)
    {
        $query = Airport::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('iata_code', 'like', '%' . $request->search . '%')
                ->orWhere('name', 'like', '%' . $request->search . '%')
                ->orWhere('city', 'like', '%' . $request->search . '%');
            });
        }

        $sort = $request->get('s_sort', 'iata_code');
        $dir = $request->get('s_dir', 'asc');
 
        $allowedSorts = ['iata_code', 'name', 'city', 'timezone'];
        $sort = in_array($sort, $allowedSorts) ? $sort : 'iata_code';

        $station = $query->orderBy($sort, $dir)->paginate(10)->withQueryString();
        
        $timezones = \DateTimeZone::listIdentifiers();

        $thisWeekStart = now()->startOfWeek();
        $lastWeek = [now()->copy()->subWeek()->startOfWeek(), now()->copy()->subWeek()->endOfWeek()];

        $calcGrowth = function($current, $previous) {
            if ($previous == 0) return $current > 0 ? 100 : 0;
            return (($current - $previous) / $previous) * 100;
        };

        $summaryCards = [
            [
                'title'  => 'Active Stations',
                'badge'  => 'NETWORK',
                'value'  => sprintf('%02d', Airport::count()),
                'growth' => $calcGrowth(
                    Airport::where('created_at', '>=', $thisWeekStart)->count(),
                    Airport::whereBetween('created_at', $lastWeek)->count()
                ),
                'style'  => ['bg' => '#fef3c7', 'text' => '#d97706']
            ]
        ];

        return view('admin.pages.station.index', compact('station', 'timezones', 'summaryCards'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'iata_code' => 'required|string|size:3|unique:airports,iata_code',
            'name'      => 'required|string|max:255',
            'city'      => 'required|string|max:255',
            'country'   => 'required|string|max:255',
            'timezone'  => 'required|string|in:' . implode(',', \DateTimeZone::listIdentifiers()),
        ]);

        $validated['iata_code'] = strtoupper($validated['iata_code']);

        Airport::create($validated);

        return redirect()->route('admin.station.index')
            ->with('success', 'Airport hub successfully registered.');
    }

    public function update(Request $request, Airport $station)
    {
        $validated = $request->validate([
           'iata_code' => 'required|string|size:3|unique:airports,iata_code,' . $station->id,
            'name'      => 'required|string|max:255',
            'city'      => 'required|string|max:255',
            'country'   => 'required|string|max:255',
            'timezone'  => 'required|string|in:' . implode(',', \DateTimeZone::listIdentifiers()),
        ]);

        $validated['iata_code'] = strtoupper($validated['iata_code']);

        $station->update($validated);

        return redirect()->route('admin.station.index')
            ->with('success', 'Airport Hub configurations updated successfully.');
    }

    public function destroy(Airport $airport)
    {
        $airport->delete();

        return redirect()->route('admin.station.index')
            ->with('success', 'Airport hub deleted from operations records.');
    }
}