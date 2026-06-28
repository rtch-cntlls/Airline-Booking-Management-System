<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\Route;
use App\Models\Airplane;
use Illuminate\Http\Request;

class AdminFlightController extends Controller
{
    public function index()
    {
        $flights = Flight::with(['route.departureAirport', 'route.arrivalAirport', 'airplane'])
            ->orderBy('departure_time', 'asc')
            ->paginate(15);

        $routes = Route::with(['departureAirport', 'arrivalAirport'])->get();
        $airplanes = Airplane::where('status', 'active')->get();

        return view('admin.pages.dispatch.index', compact('flights', 'routes', 'airplanes'));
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