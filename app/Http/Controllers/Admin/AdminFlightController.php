<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\Route;
use App\Models\Airplane;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminFlightController extends Controller
{
    public function index(Request $request)
    {
        Flight::where('status', 'Scheduled')
            ->where('departure_time', '<=', Carbon::now())
            ->update(['status' => 'Boarding']);

        Flight::whereIn('status', ['Boarding', 'Departed'])
            ->where('arrival_time', '<=', Carbon::now())
            ->update(['status' => 'Landed']);

        $now = Carbon::now();
        $lastWeekStart = Carbon::now()->subWeek()->startOfWeek();
        $lastWeekEnd = Carbon::now()->subWeek()->endOfWeek();
        $thisWeekStart = Carbon::now()->startOfWeek();

        $statuses = ['Scheduled', 'Delayed', 'Boarding', 'Departed', 'Landed', 'Cancelled'];
        $summaryCards = [];

        foreach ($statuses as $status) {
            $currentCount = Flight::where('status', $status)->where('created_at', '>=', $thisWeekStart)->count();
            $previousCount = Flight::where('status', $status)->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])->count();
            
            $growth = $previousCount > 0 ? (($currentCount - $previousCount) / $previousCount) * 100 : ($currentCount > 0 ? 100 : 0);

            $summaryCards[] = [
                'title'  => $status . ' Flights',
                'value'  => Flight::where('status', $status)->count(),
                'badge'  => 'Status Group',
                'growth' => $growth
            ];
        }

        $query = Flight::with(['route.departureAirport', 'route.arrivalAirport', 'airplane']);

        if ($request->filled('search')) {
            $query->where('flight_number', 'like', "%{$request->search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $flights = $query->orderBy('departure_time', 'asc')->paginate(10)->withQueryString();
        
        $routes = Route::with(['departureAirport', 'arrivalAirport'])->get();
        $airplanes = Airplane::where('status', 'active')->get();

        return view('admin.pages.dispatch.index', compact('flights', 'routes', 'airplanes', 'summaryCards'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'flight_number'     => 'required|string|max:10|unique:flights,flight_number',
            'route_id'          => 'required|exists:routes,id',
            'airplane_id'       => 'required|exists:airplanes,id',
            'departure_time'    => 'required|date|after:now',
            'arrival_time'      => 'required|date|after:departure_time',
            'status'            => 'required|in:Scheduled,Delayed,Boarding,Departed,Landed,Cancelled',
        ]);

        Flight::create($validated);

        return redirect()->route('admin.dispatch.index')
            ->with('success', 'Flight sequence successfully injected into live operations timetable.');
    }

    public function updateStatus(Request $request, Flight $flight)
    {
        $validated = $request->validate([
            'status' => 'required|in:Scheduled,Delayed,Boarding,Departed,Landed,Cancelled',
        ]);

        $flight->update($validated);

        return redirect()->route('admin.dispatch.index')
            ->with('success', 'Flight status telemetry adjusted successfully.');
    }

    public function destroy(Flight $flight)
    {
        $flight->delete();

        return redirect()->route('admin.dispatch.index')
            ->with('success', 'Flight deleted from operational timetable.');
    }
}