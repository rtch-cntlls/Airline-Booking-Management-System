<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use App\Models\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class AdminPromoController extends Controller
{
    public function index()
    {
        $promos = PromoCode::query()
            ->with(['route.departureAirport', 'route.arrivalAirport'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $routes = Route::query()
            ->with(['departureAirport', 'arrivalAirport'])
            ->get();

        return view('admin.pages.promos.index', compact('promos', 'routes'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);

        $validated = $request->validate([
            'route_id'    => ['nullable', 'integer', 'exists:routes,id'],
            'code'        => ['required', 'string', 'max:50', 'alpha_dash', 'unique:promo_codes,code'],
            'type'        => ['required', 'string', Rule::in(['fixed', 'percentage'])],
            'value'       => ['required', 'numeric', 'min:0.01'],
            'starts_at'   => ['required', 'date'],
            'expires_at'  => ['required', 'date', 'after:starts_at'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
        ]);

        try {
            DB::transaction(function () use ($validated) {
                PromoCode::create([
                    'route_id'    => $validated['route_id'] ?? null,
                    'code'        => $validated['code'],
                    'type'        => $validated['type'],
                    'value'       => (float) $validated['value'],
                    'starts_at'   => $validated['starts_at'],
                    'expires_at'  => $validated['expires_at'],
                    'usage_limit' => $validated['usage_limit'] ?? null,
                ]);
            });

            return redirect()
                ->route('admin.promos.index')
                ->with('success', 'Promo code registered successfully.');
        } catch (Throwable $e) {
            Log::error('AdminPromoController::store failed', [
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);

            return back()->withInput()->withErrors(['error' => 'Unable to create promo code.']);
        }
    }

    public function update(Request $request, PromoCode $promo)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);

        $validated = $request->validate([
            'route_id'    => ['nullable', 'integer', 'exists:routes,id'],
            'code'        => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('promo_codes', 'code')->ignore($promo->id),
            ],
            'type'        => ['required', 'string', Rule::in(['fixed', 'percentage'])],
            'value'       => ['required', 'numeric', 'min:0.01'],
            'starts_at'   => ['required', 'date'],
            'expires_at'  => ['required', 'date', 'after:starts_at'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
        ]);

        try {
            DB::transaction(function () use ($promo, $validated) {
                $locked = PromoCode::whereKey($promo->id)->lockForUpdate()->firstOrFail();
                $locked->update([
                    'route_id'    => $validated['route_id'] ?? null,
                    'code'        => $validated['code'],
                    'type'        => $validated['type'],
                    'value'       => (float) $validated['value'],
                    'starts_at'   => $validated['starts_at'],
                    'expires_at'  => $validated['expires_at'],
                    'usage_limit' => $validated['usage_limit'] ?? null,
                ]);
            });

            return redirect()
                ->route('admin.promos.index')
                ->with('success', 'Promo code updated successfully.');
        } catch (Throwable $e) {
            Log::error('AdminPromoController::update failed', [
                'user_id'  => Auth::id(),
                'promo_id' => $promo->id,
                'message'  => $e->getMessage(),
            ]);

            return back()->withInput()->withErrors(['error' => 'Unable to update promo code.']);
        }
    }

    public function destroy(PromoCode $promo)
    {
        try {
            DB::transaction(function () use ($promo) {
                PromoCode::whereKey($promo->id)->lockForUpdate()->delete();
            });

            return redirect()
                ->route('admin.promos.index')
                ->with('success', 'Promo code removed.');
        } catch (Throwable $e) {
            Log::error('AdminPromoController::destroy failed', [
                'user_id'  => Auth::id(),
                'promo_id' => $promo->id,
                'message'  => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'Unable to delete promo code.']);
        }
    }
}
