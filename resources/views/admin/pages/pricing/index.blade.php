@extends('layout.admin')

@section('content')
<div>
    <div class="card border-0 overflow-hidden position-relative mb-4 rounded-2 shadow-sm">
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(rgba(255, 255, 255, 0.8), rgba(255,255,255,0.95)), url('{{ asset('images/bg-image.avif') }}'); background-size: cover; background-position: center;">
        </div> 
        <div class="card-body position-relative p-4" style="z-index: 1;">
            <h5 class="fw-bolder text-dark mb-1">Pricing & Yield Command Matrix</h5>
            <p class="text-muted small mb-0">Operational control for tariff coefficients and automated yield optimization triggers.</p>    
        </div>
    </div>

    @include('components.alert')

    <div class="row g-4">
        <div class="col-12 col-xl-5">
            <div class="card border-gray-200 rounded-2 shadow-sm overflow-hidden bg-white">
                <div class="card-header py-3 px-4 d-flex align-items-center bg-dark">
                    <i class="bi bi-graph-up-arrow text-white me-2"></i>
                    <h2 class="h6 fw-bold text-white mb-0 text-uppercase" style="letter-spacing: 0.05em; font-size: 0.75rem;">Cabin Tier Multipliers</h2>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('admin.pricing.class_store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Strategic Sector Path</label>
                            <select name="route_id" class="form-select border-2 rounded-2" required>
                                <option value="">Select Path...</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}">{{ strtoupper($route->departureAirport->iata_code) }} ➔ {{ strtoupper($route->arrivalAirport->iata_code) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Service Class</label>
                                <select name="class" class="form-select border-2 rounded-2">
                                    <option value="economy">ECONOMY</option>
                                    <option value="business">BUSINESS</option>
                                    <option value="first">FIRST</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Scale Factor</label>
                                <input type="number" step="0.01" name="multiplier" class="form-control border-2 rounded-2" placeholder="1.00x">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 fw-bold text-uppercase py-2 rounded-2" style="font-size: 0.75rem;">Apply Coefficient</button>
                    </form>
                </div>

                <div class="table-responsive border-top border-gray-200">
                    <table class="table align-middle mb-0 table-hover">
                        <thead class="text-uppercase text-muted" style="font-size: 0.65rem;">
                            <tr><th class="ps-4">Sector</th><th>Tier</th><th>Rate</th><th class="text-end pe-4">Action</th></tr>
                        </thead>
                        <tbody>
                            @forelse($classPrices as $price)
                            <tr style="font-size: 0.85rem;">
                                <td class="ps-4 fw-bold font-monospace">{{ strtoupper($price->route->departureAirport->iata_code) }}➔{{ strtoupper($price->route->arrivalAirport->iata_code) }}</td>
                                <td><span class="badge bg-light text-dark border rounded-1">{{ strtoupper($price->class) }}</span></td>
                                <td class="fw-bold font-monospace">{{ number_format($price->multiplier, 2) }}x</td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('admin.pricing.class_destroy', $price->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-4 text-muted small">NO ACTIVE COEFFICIENTS</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="card border-gray-200 rounded-2 shadow-sm overflow-hidden bg-white">
                <div class="card-header py-3 px-4 d-flex align-items-center bg-dark">
                    <i class="bi bi-cpu text-white me-2"></i>
                    <h2 class="h6 fw-bold text-white mb-0 text-uppercase" style="letter-spacing: 0.05em; font-size: 0.75rem;">Yield Optimization Triggers</h2>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('admin.pricing.store') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Rule Identifier</label>
                            <input type="text" name="rule_name" class="form-control border-2 rounded-2" placeholder="e.g., Q3_SURGE_PRICING" required>
                        </div>
                        <div class="col-md-3">
                            <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Seat Threshold</label>
                            <input type="number" name="remaining_seats_threshold" class="form-control border-2 rounded-2" placeholder="00">
                        </div>
                        <div class="col-md-3">
                            <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Days Horizon</label>
                            <input type="number" name="days_before_departure" class="form-control border-2 rounded-2" placeholder="00">
                        </div>
                        <div class="col-12">
                            <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Tariff Adjustment Delta (%)</label>
                            <input type="number" name="price_modifier_percentage" class="form-control border-2 rounded-2" placeholder="0.00" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-dark w-100 fw-bold text-uppercase py-2 rounded-2" style="font-size: 0.75rem;">Generate Logic Variant</button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive border-top border-gray-200">
                    <table class="table align-middle mb-0 table-hover">
                        <thead class="text-uppercase text-muted" style="font-size: 0.65rem;">
                            <tr><th class="ps-4">Identifier</th><th>Boundaries</th><th>Delta</th><th>System Status</th><th class="text-end pe-4">Action</th></tr>
                        </thead>
                        <tbody>
                            @forelse($rules as $rule)
                            <tr style="font-size: 0.85rem;">
                                <td class="ps-4 fw-bold">{{ $rule->rule_name }}</td>
                                <td class="text-muted font-monospace" style="font-size: 0.75rem;">S:{{ $rule->remaining_seats_threshold }} | D:{{ $rule->days_before_departure }}</td>
                                <td class="fw-bold font-monospace {{ $rule->price_modifier_percentage > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $rule->price_modifier_percentage > 0 ? '+' : '' }}{{ $rule->price_modifier_percentage }}%
                                </td>
                                <td>
                                    <span class="badge {{ $rule->is_active ? 'bg-success-subtle text-success border-success-subtle' : 'bg-secondary-subtle text-secondary border-secondary-subtle' }} border rounded-1" style="font-size: 0.6rem;">
                                        {{ $rule->is_active ? 'LIVE_SYSTEM' : 'STAGED_BLANK' }}
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('admin.pricing.destroy', $rule->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center py-4 text-muted small">NO ALGORITHMIC TRIGGERS DEFINED</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection