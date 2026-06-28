@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3 mb-4 border-bottom border-secondary-subtle gap-3">
        <div>
            <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 tracking-tight">
                <i class="bi bi-graph-up-arrow text-secondary"></i>
                Dynamic Fare Matrix & Yield Optimization Hub
            </h1>
            <p class="text-secondary mb-0 small" style="font-size: 0.825rem;">Establish structural cabin tariff scaling coefficients, manage inventory volume delta matrices, and deploy dynamic rule engines.</p>
        </div>
        <div class="bg-white px-3 py-1.5 rounded-2 border border-light-subtle shadow-xs font-monospace text-xs text-muted">
            REV_ENG_STATUS: LIVE_OPTIMIZING
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-5">
            <div class="card border border-secondary-subtle rounded-1 bg-white shadow-xs mb-4">
                <div class="card-header bg-dark text-light border-bottom border-secondary py-2 px-3">
                    <h6 class="mb-0 fw-bold font-monospace text-uppercase" style="font-size: 0.725rem; letter-spacing: 0.02em;">
                        <i class="bi bi-layer-forward text-secondary me-1.5"></i> Establish Cabin Tier Multipliers
                    </h6>
                </div>
                <div class="card-body p-3">
                    <form action="{{ route('admin.pricing.class_store') }}" method="POST" class="d-flex flex-column gap-2.5">
                        @csrf
                        <div>
                            <label class="form-label text-xs font-monospace text-uppercase fw-bold text-secondary mb-1">Target Airframe Sector Path</label>
                            <select name="route_id" class="form-select form-select-sm font-monospace text-xs rounded-1 border-light-subtle" required>
                                <option value="" class="text-muted">-- SELECT STRATEGIC SECTOR NODE --</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}">
                                        {{ strtoupper($route->departureAirport->iata_code) }} &rarr; {{ strtoupper($route->arrivalAirport->iata_code) }} [BASE: ${{ number_format($route->base_price, 2) }} USD]
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label text-xs font-monospace text-uppercase fw-bold text-secondary mb-1">Cabin Service Code</label>
                                <select name="class" class="form-select form-select-sm font-monospace text-xs rounded-1 border-light-subtle" required>
                                    <option value="economy">[Y] ECONOMY CLASS</option>
                                    <option value="business">[J] BUSINESS CLASS</option>
                                    <option value="first">[F] FIRST CLASS</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label text-xs font-monospace text-uppercase fw-bold text-secondary mb-1">Scaling Factor Rate</label>
                                <input type="number" step="0.01" name="multiplier" class="form-control form-control-sm font-monospace text-xs rounded-1 border-light-subtle" placeholder="e.g., 1.50" min="0.10" max="10.00" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold text-xs mt-1 py-2 rounded-1 shadow-xs">
                            [F5] Commit Coefficient Array
                        </button>
                    </form>
                </div>
            </div>

            <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs mb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                        <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                            <tr>
                                <th style="width: 45%; padding: 10px 16px;">SECTOR FLIGHT PATH</th>
                                <th style="width: 25%; padding: 10px 16px;">ZONE CODE</th>
                                <th style="width: 20%; padding: 10px 16px;">SCALE RATE</th>
                                <th style="width: 10%; padding: 10px 16px;" class="text-end">ACTION</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-dark">
                            @forelse($classPrices as $price)
                                <tr class="matrix-row">
                                    <td style="padding: 10px 16px;" class="fw-bold">
                                        {{ strtoupper($price->route->departureAirport->iata_code) }} <i class="bi bi-arrow-right text-muted mx-1"></i> {{ strtoupper($price->route->arrivalAirport->iata_code) }}
                                    </td>
                                    <td style="padding: 10px 16px;">
                                        <span class="badge bg-light text-dark text-uppercase border border-secondary border-opacity-25 rounded px-2 py-0.5" style="font-size: 0.65rem;">
                                            {{ $price->class }}
                                        </span>
                                    </td>
                                    <td style="padding: 10px 16px;" class="fw-bold text-primary">
                                        {{ number_format($price->multiplier, 2) }}x
                                    </td>
                                    <td style="padding: 10px 16px;" class="text-end">
                                        <form action="{{ route('admin.pricing.class_destroy', $price->id) }}" method="POST" onsubmit="return confirm('CRITICAL WARNING: Purging this cabin service class tariff coefficient resets fare scaling back to raw data defaults. Proceed?');" class="m-0">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 text-danger text-uppercase fw-bold text-decoration-none" style="font-size: 0.68rem;">[PURGE]</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted text-uppercase font-monospace text-xs" style="background-color: #fafafa;">
                                        [NULL_SET]: No scaling coefficients active.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($classPrices->hasPages())
                    <div class="p-2 border-top bg-light font-sans text-xs">{{ $classPrices->appends(['rules_page' => $rules->currentPage()])->links('pagination::bootstrap-5') }}</div>
                @endif
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="card border border-secondary-subtle rounded-1 bg-white shadow-xs mb-4">
                <div class="card-header bg-dark text-light border-bottom border-secondary py-2 px-3">
                    <h6 class="mb-0 fw-bold font-monospace text-uppercase" style="font-size: 0.725rem; letter-spacing: 0.02em;">
                        <i class="bi bi-cpu text-secondary me-1.5"></i> Deploy Algorithmic Yield Optimization Trigger
                    </h6>
                </div>
                <div class="card-body p-3">
                    <form action="{{ route('admin.pricing.store') }}" method="POST" class="row g-2.5">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label text-xs font-monospace text-uppercase fw-bold text-secondary mb-1">Algorithmic Rule Label</label>
                            <input type="text" name="rule_name" class="form-control form-control-sm text-xs rounded-1 border-light-subtle font-monospace text-uppercase" placeholder="e.g., HIGH_DEMAND_CAPACITY_CRITICAL" required style="letter-spacing: 0.02em;">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-xs font-monospace text-uppercase fw-bold text-secondary mb-1">Seat Node Alert Cap</label>
                            <input type="number" name="remaining_seats_threshold" class="form-control form-control-sm text-xs rounded-1 border-light-subtle font-monospace" placeholder="e.g., 15">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-xs font-monospace text-uppercase fw-bold text-secondary mb-1">Days Horizon Trigger</label>
                            <input type="number" name="days_before_departure" class="form-control form-control-sm text-xs rounded-1 border-light-subtle font-monospace" placeholder="e.g., 07">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-xs font-monospace text-uppercase fw-bold text-secondary mb-1">Dynamic Modifier Tariff Delta (%)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" name="price_modifier_percentage" class="form-control text-xs font-monospace rounded-start-1 border-light-subtle" placeholder="e.g., 25.00" required>
                                <span class="input-group-text font-monospace text-xs bg-light border-start-0 border-light-subtle">%</span>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex align-items-center pt-2">
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active_check" checked value="1">
                                <label class="form-check-label text-xs fw-bold font-monospace text-secondary text-uppercase ms-1" for="is_active_check">Inject Instantly Into Live Core Engine Pipeline</label>
                            </div>
                        </div>
                        <div class="col-12 text-end border-top pt-2.5 mt-2">
                            <button type="submit" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold text-xs py-2 rounded-1 shadow-xs">
                                [F8] Generate Framework Logic Variant
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs mb-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                        <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                            <tr>
                                <th style="width: 35%; padding: 10px 16px;">YIELD RULE SYSTEM IDENTIFIER</th>
                                <th style="width: 25%; padding: 10px 16px;">METRIC BOUNDARY TARGETS</th>
                                <th style="width: 15%; padding: 10px 16px;">MODIFIER DELTA</th>
                                <th style="width: 15%; padding: 10px 16px;">ENGINE PILOT</th>
                                <th style="width: 10%; padding: 10px 16px;" class="text-end">ACTION</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-dark">
                            @forelse($rules as $rule)
                                <tr class="matrix-row {{ !$rule->is_active ? 'opacity-30 bg-light text-muted' : '' }}">
                                    <td style="padding: 10px 16px;" class="fw-bold text-dark text-uppercase">
                                        {{ $rule->rule_name }}
                                    </td>
                                    <td style="padding: 10px 16px;" class="text-secondary" style="font-size: 0.68rem;">
                                        @if($rule->remaining_seats_threshold) <div class="d-inline-block bg-light px-1.5 py-0.5 border rounded border-secondary border-opacity-10 mb-0.5">SEATS &le; {{ sprintf('%02d', $rule->remaining_seats_threshold) }}</div> @endif
                                        @if($rule->days_before_departure) <div class="d-inline-block bg-light px-1.5 py-0.5 border rounded border-secondary border-opacity-10">HORIZON &le; {{ sprintf('%02d', $rule->days_before_departure) }}d</div> @endif
                                    </td>
                                    <td style="padding: 10px 16px;" class="fw-bold {{ $rule->price_modifier_percentage > 0 ? 'text-danger' : 'text-success' }}">
                                        {{ $rule->price_modifier_percentage > 0 ? '+' : '' }}{{ number_format($rule->price_modifier_percentage, 1) }}%
                                    </td>
                                    <td style="padding: 10px 16px;">
                                        <span class="badge {{ $rule->is_active ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-light text-muted border border-secondary border-opacity-25' }} rounded font-monospace px-2 py-0.5 text-xs fw-bold">
                                            {{ $rule->is_active ? '[ONLINE]' : '[STAGED]' }}
                                        </span>
                                    </td>
                                    <td style="padding: 10px 16px;" class="text-end">
                                        <form action="{{ route('admin.pricing.destroy', $rule->id) }}" method="POST" onsubmit="return confirm('CRITICAL OPTION: Purging a background structural computation logic loop completely disrupts automated tariff adjustment engines. Proceed?');" class="m-0">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 text-danger text-uppercase fw-bold text-decoration-none" style="font-size: 0.68rem;">[PURGE]</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted text-uppercase font-monospace text-xs" style="background-color: #fafafa;">
                                        [NULL_SET]: No background pipeline matrix yield tracking rules mapped.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($rules->hasPages())
                    <div class="p-2 border-top bg-light font-sans text-xs">{{ $rules->appends(['class_page' => $classPrices->currentPage()])->links('pagination::bootstrap-5') }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.725rem !important; }
.matrix-row:hover { background-color: rgba(0, 0, 0, 0.015) !important; }
.font-sans { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; }

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: #ccc; border-radius: 2px; }
::-webkit-scrollbar-thumb:hover { background: #999; }
</style>
@endsection