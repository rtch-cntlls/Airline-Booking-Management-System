<?php

namespace App\Http\Controllers\Admin;

use App\Models\Airplane;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminfleetController extends Controller
{

    public function index(Request $request)
    {
        $query = Airplane::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('model', 'like', '%' . $request->search . '%')
                  ->orWhere('tail_number', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $fleet = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.pages.fleet.index', compact('fleet'));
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
            'tail_number'    => ['required', 'string', 'max:20', Rule::unique('airplanes')->ignore($airplane->id)],
            'model'          => 'required|string|max:250',
            'total_capacity' => 'required|integer|min:1|max:1000',
            'status'         => 'required|in:active,maintenance,retired',
        ]);

        $airplane->update($validated);

        return redirect()->route('admin.fleet.index')
            ->with('success', 'Aircraft updated successfully.');
    }

    public function destroy(Airplane $airplane)
    {
       
        if ($airplane->seats()->exists()) {
             return redirect()->route('admin.fleet.index')
                ->with('error', 'Cannot delete aircraft. It has configured seats attached.');
        }

        $airplane->delete();

        return redirect()->route('admin.fleet.index')
            ->with('success', 'Aircraft removed from inventory.');
    }
}