<?php

namespace App\Http\Controllers\Admin;

use App\Models\Airplane;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;


class AdminfleetController extends Controller
{

    public function index(Request $request)
    {
        $now = Carbon::now();
        $thisWeekStart = Carbon::now()->startOfWeek();
        $lastWeekStart = Carbon::now()->subWeek()->startOfWeek();
        $lastWeekEnd = Carbon::now()->subWeek()->endOfWeek();
    
        $statuses = ['active', 'maintenance', 'retired'];
        $summaryCards = [];
    
        foreach ($statuses as $status) {
            $currentCount = Airplane::where('status', $status)
                ->where('created_at', '>=', $thisWeekStart)->count();
            
            $previousCount = Airplane::where('status', $status)
                ->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])->count();
    
            $growth = $previousCount > 0 
                ? (($currentCount - $previousCount) / $previousCount) * 100 
                : ($currentCount > 0 ? 100 : 0);
    
            $badgeMap = [
                'active'      => 'OPERATIONAL',
                'maintenance' => 'SERVICE',
                'retired'     => 'ARCHIVED'
            ];
    
            $colorMap = [
                'active'      => '#2fa8d0',
                'maintenance' => '#2fa8d0',
                'retired'     => '#2fa8d0'
            ];
    
            $summaryCards[] = [
                'title'  => ucwords($status) . ' Units',
                'value'  => Airplane::where('status', $status)->count(),
                'growth' => $growth,
                'badge'  => $badgeMap[$status],
                'color'  => $colorMap[$status]
            ];
        }
    
        $query = Airplane::query();
        if ($request->filled('search')) {
            $query->where(fn($q) => $q->where('model', 'like', "%{$request->search}%")
                                     ->orWhere('tail_number', 'like', "%{$request->search}%"));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
    
        $fleet = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
    
        return view('admin.pages.fleet.index', compact('fleet', 'summaryCards'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tail_number'    => 'required|string|max:20|unique:airplanes,tail_number',
            'model'          => 'required|string|max:250',
            'total_capacity' => 'required|integer|min:1|max:1000',
            'status'         => 'required|in:active,maintenance,retired',
        ]);

        Airplane::create($validated);

        return redirect()->route('admin.fleet.index')
            ->with('success', 'Aircraft added successfully.');
    }

    public function update(Request $request, Airplane $airplane)
    {
        $validated = $request->validate([
            'tail_number'    => 'required|string|max:20|unique:airplanes,tail_number,' . $airplane->id,
            'model'          => 'required|string|max:250',
            'total_capacity' => 'required|integer|min:1|max:1000',
            'status'         => 'required|in:active,maintenance,retired',
        ]);
    
        $airplane->update($validated);
    
        return redirect()->route('admin.fleet.index')
            ->with('success', 'Airframe profile updated successfully.');
    }
    
    public function destroy(Airplane $airplane)
    {
        $airplane->delete();
    
        return redirect()->route('admin.fleet.index')
            ->with('success', 'Airframe record purged from system.');
    }
}