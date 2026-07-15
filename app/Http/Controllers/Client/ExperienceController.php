<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Airplane;
use App\Models\RouteClassPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExperienceController extends Controller
{
    public function cabins()
    {
        try {
            $fleetModels = Airplane::where('status', 'active')
                ->withCount([
                    'seats as first_seats_count' => function ($query) { $query->where('class', 'first')->where('is_active', true); },
                    'seats as business_seats_count' => function ($query) { $query->where('class', 'business')->where('is_active', true); },
                    'seats as economy_seats_count' => function ($query) { $query->where('class', 'economy')->where('is_active', true); }
                ])
                ->get();

            $classMultipliers = RouteClassPrice::select('class', DB::raw('AVG(multiplier) as avg_mult'))
                ->groupBy('class')
                ->pluck('avg_mult', 'class');

            $cabinSpecs = [
                'first' => [
                    'marketing_name' => 'First Class Sanctuary',
                    'pitch' => '82" Private Suite',
                    'configuration' => '1-2-1 Aisle Access',
                    'amenity' => 'Bric\'s Kit & Lounge Wear',
                    'highlights' => ['Sliding Privacy Doors', 'Fully Flat Bed 180°', 'Caviar & Dom Pérignon Service']
                ],
                'business' => [
                    'marketing_name' => 'Business Class Q-Suite',
                    'pitch' => '78" Fully Flat Bed',
                    'configuration' => '1-2-1 Reversed Herringbone',
                    'amenity' => 'Diptyque Luxury Kits',
                    'highlights' => ['Oversized 21" HD Screen', 'On-Demand Dine Anytime', 'Ergonomic Seat Memory']
                ],
                'economy' => [
                    'marketing_name' => 'Premium Economy Space',
                    'pitch' => '34" Ergonomic Pitch',
                    'configuration' => '3-3-3 Standard Cabin',
                    'amenity' => 'Eco-Thread Refresh Kit',
                    'highlights' => ['6-Way Adjustable Headrest', 'USB-A & C Fast Charging Ports', 'Curated Regional Menus']
                ]
            ];

            return view('client.pages.experience.cabins', compact('fleetModels', 'classMultipliers', 'cabinSpecs'));

        } catch (\Exception $e) {
            return redirect()->route('client.home')
                ->withErrors(['error' => 'Unable to load cabin information.']);
        }
    }

    public function dining() {
        return view('client.pages.experience.dining'); 
    }
    public function lounges() {
        return view('client.pages.experience.lounges');
    }
    public function baggage() {
        return view('client.pages.experience.baggage');
    }
}