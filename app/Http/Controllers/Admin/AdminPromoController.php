<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use App\Models\Route;
use Illuminate\Http\Request;

class AdminPromoController extends Controller
{
    public function index()
    {
        $promos = PromoCode::with(['route.departureAirport', 'route.arrivalAirport'])
            ->latest()
            ->paginate(15);

        $routes = Route::with(['departureAirport', 'arrivalAirport'])->get();

        return view('admin.pages.promos.index', compact('promos', 'routes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'route_id'    => 'nullable|exists:routes,id',
            'code'        => 'required|string|unique:promo_codes,code|max:50|alpha_dash',
            'type'        => 'required|in:fixed,percentage',
            'value'       => 'required|numeric|min:0.01',
            'starts_at'   => 'required|date',
            'expires_at'  => 'required|date|after:starts_at',
            'usage_limit' => 'nullable|integer|min:1'
        ]);

        PromoCode::create($data);
        return redirect()->back()->with('success', 'Campaign incentive system code registered.');
    }

    public function update(Request $request, PromoCode $promo)
    {
        $data = $request->validate([
            'route_id'    => 'nullable|exists:routes,id',
            'code'        => 'required|string|max:50|alpha_dash|unique:promo_codes,code,' . $promo->id,
            'type'        => 'required|in:fixed,percentage',
            'value'       => 'required|numeric|min:0.01',
            'starts_at'   => 'required|date',
            'expires_at'  => 'required|date|after:starts_at',
            'usage_limit' => 'nullable|integer|min:1'
        ]);

        $promo->update($data);
        return redirect()->back()->with('success', 'Campaign coupon code profile structural changes active.');
    }

    public function destroy(PromoCode $promo)
    {
        $promo->delete();
        return redirect()->back()->with('success', 'Campaign discount voucher code removed from inventory.');
    }
}