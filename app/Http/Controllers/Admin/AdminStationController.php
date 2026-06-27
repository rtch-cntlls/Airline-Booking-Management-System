<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use Illuminate\Http\Request;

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

        $station = $query->orderBy('iata_code', 'asc')->paginate(10);
      
        $timezones = \DateTimeZone::listIdentifiers();

        return view('admin.pages.station.index', compact('station', 'timezones'));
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

    public function update(Request $request, Airport $airport)
    {
        $validated = $request->validate([
            'iata_code' => ['required', 'string', 'size:3', Rule::unique('airports')->ignore($airport->id)],
            'name'      => 'required|string|max:255',
            'city'      => 'required|string|max:255',
            'country'   => 'required|string|max:255',
            'timezone'  => 'required|string|in:' . implode(',', \DateTimeZone::listIdentifiers()),
        ]);

        $validated['iata_code'] = strtoupper($validated['iata_code']);

        $airport->update($validated);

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