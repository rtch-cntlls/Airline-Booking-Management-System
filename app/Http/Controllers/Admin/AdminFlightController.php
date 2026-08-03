<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFlightRequest;
use App\Models\Flight;
use App\Models\Route;
use App\Models\Airplane;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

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
            $lastWeek = [$now->copy()->subWeek()->startOfWeek(), $now->copy()->subWeek()->endOfWeek()];
            $thisWeekStart = $now->copy()->startOfWeek();
  
            $colorMap = [
                'Scheduled' => ['bg' => '#eff6ff', 'text' => '#2563eb'],
                'Boarding'  => ['bg' => '#fef3c7', 'text' => '#d97706'],
                'Departed'  => ['bg' => '#ede9fe', 'text' => '#7c3aed'],
                'Landed'    => ['bg' => '#f0fdf4', 'text' => '#16a34a'],
                'Delayed'   => ['bg' => '#fef2f2', 'text' => '#dc2626'],
                'Cancelled' => ['bg' => '#f8fafc', 'text' => '#475569'],
            ];
        
            $statuses = ['Scheduled', 'Boarding', 'Departed', 'Landed', 'Delayed', 'Cancelled'];
            $summaryCards = [];
        
            foreach ($statuses as $status) {
                $currentCount = Flight::where('status', $status)->where('created_at', '>=', $thisWeekStart)->count();
                $previousCount = Flight::where('status', $status)->whereBetween('created_at', $lastWeek)->count();
                
                $growth = $previousCount > 0 ? (($currentCount - $previousCount) / $previousCount) * 100 : ($currentCount > 0 ? 100 : 0);
        
                $summaryCards[] = [
                    'title'  => $status . ' Flights',
                    'value'  => Flight::where('status', $status)->count(),
                    'badge'  => strtoupper(substr($status, 0, 3)),
                    'growth' => $growth,
                    'style'  => $colorMap[$status] ?? ['bg' => '#f1f5f9', 'text' => '#475569']
                ];
            }

        $query = Flight::with(['route.departureAirport', 'route.arrivalAirport', 'airplane']);

        $sort = $request->input('sort', 'departure_time');
        $dir = $request->input('dir', 'asc');
            
        $allowedSorts = ['flight_number', 'departure_time', 'arrival_time', 'status'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $dir);
        } else {
            $query->orderBy('departure_time', 'asc');
        }
        
        $flights = $query->paginate(10)->withQueryString();
        
        $routes = Route::with(['departureAirport', 'arrivalAirport'])->get();
        $airplanes = Airplane::where('status', 'active')->get();

        return view('admin.pages.dispatch.index', compact('flights', 'routes', 'airplanes', 'summaryCards'));
    }

    public function store(StoreFlightRequest $request)
    {
        try {
            DB::transaction(function () use ($request) {
                $validated = $request->validated();
                $validated['status'] = 'Scheduled';
                Flight::create($validated);
            });

            return redirect()->route('admin.dispatch.index')
                ->with('success', 'Flight sequence successfully injected into live operations timetable.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to create flight: ' . $e->getMessage()]);
        }
    }

    public function updateStatus(Request $request, Flight $flight)
    {
        $validated = $request->validate([
            'status' => 'required|in:Scheduled,Delayed,Boarding,Departed,Landed,Cancelled',
        ]);

        try {
            DB::transaction(function () use ($flight, $validated) {
                $flight->update($validated);
            });

            return redirect()->route('admin.dispatch.index')
                ->with('success', 'Flight status telemetry adjusted successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update flight status: ' . $e->getMessage()]);
        }
    }

    public function destroy(Flight $flight)
    {
        try {
            DB::transaction(function () use ($flight) {
                $flight->delete();
            });

            return redirect()->route('admin.dispatch.index')
                ->with('success', 'Flight deleted from operational timetable.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to delete flight: ' . $e->getMessage()]);
        }
    }
}