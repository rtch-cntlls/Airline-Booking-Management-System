@extends('layout.admin')

@section('content')
<div>
    <div class="card border-0 overflow-hidden position-relative mb-4">
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(rgba(255, 255, 255, 0.319), rgba(255,255,255,0.9)), url('{{ asset('images/bg-image.avif') }}'); background-size: cover; background-position: center; z-index: 0;">
        </div> 
        <div class="card-body position-relative" style="z-index: 1;">
            <h5 class=" fw-bolder text-dark mb-1">Pricing & Yield Command Matrix</h5>
        <p class="text-muted small">Operational control for tariff coefficients and automated yield optimization triggers.</p>    
        </div>
    </div>
    @include('components.alert')

    <div class="row g-4">
        <div class="col-12 col-xl-5">
            <div class="card border-0 shadow-sm rounded-2 overflow-hidden">
                <div class="card-header py-3 px-4 d-flex align-items-center" style="background-color: #14205c;">
                    <i class="bi bi-graph-up-arrow text-white me-2"></i>
                    <h2 class="h6 fw-bold text-white mb-0 text-uppercase" style="letter-spacing: 0.05em; font-size: 0.75rem;">Cabin Tier Multipliers</h2>
                </div>
                
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('admin.pricing.class_store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Strategic Sector Path</label>
                            <select name="route_id" class="form-select border-2 border-light rounded-1" required>
                                <option value="">Select Path...</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}">{{ strtoupper($route->departureAirport->iata_code) }} ➔ {{ strtoupper($route->arrivalAirport->iata_code) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Service Class</label>
                                <select name="class" class="form-select border-2 border-light rounded-1">
                                    <option value="economy">ECONOMY</option>
                                    <option value="business">BUSINESS</option>
                                    <option value="first">FIRST</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Scale Factor</label>
                                <input type="number" step="0.01" name="multiplier" class="form-control border-2 border-light rounded-1" placeholder="1.00x">
                            </div>
                        </div>
                        <button type="submit" class="btn text-white w-100 fw-bold text-uppercase py-2" style="background-color: #14205c; font-size: 0.75rem;">Apply Coefficient</button>
                    </form>
                </div>

                @if($classPrices->isEmpty())
                    <div class="text-center py-5 border-top border-light bg-light text-muted">
                        <i class="bi bi-slash-circle fs-5 d-block mb-2"></i>
                        <span class="small fw-bold">NO COEFFICIENTS ACTIVE</span>
                    </div>
                @else
                    <table class="table align-middle mb-0">
                        <thead class="bg-light text-uppercase text-muted" style="font-size: 0.65rem;">
                            <tr><th class="ps-4">Sector</th><th>Tier</th><th>Rate</th><th class="text-end pe-4">Action</th></tr>
                        </thead>
                        <tbody>
                            @foreach($classPrices as $price)
                            <tr>
                                <td class="ps-4 fw-bold font-monospace">{{ strtoupper($price->route->departureAirport->iata_code) }}➔{{ strtoupper($price->route->arrivalAirport->iata_code) }}</td>
                                <td><span class="badge bg-light text-dark border">{{ strtoupper($price->class) }}</span></td>
                                <td class="fw-bold">{{ number_format($price->multiplier, 2) }}x</td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('admin.pricing.class_destroy', $price->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="card border-0 shadow-sm rounded-2 overflow-hidden">
                <div class="card-header py-3 px-4 d-flex align-items-center" style="background-color: #14205c;">
                    <i class="bi bi-cpu text-white me-2"></i>
                    <h2 class="h6 fw-bold text-white mb-0 text-uppercase" style="letter-spacing: 0.05em; font-size: 0.75rem;">Yield Optimization Triggers</h2>
                </div>

                <div class="card-body p-4 bg-white">
                    <form action="{{ route('admin.pricing.store') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Rule Identifier</label>
                            <input type="text" name="rule_name" class="form-control border-2 border-light rounded-1" placeholder="e.g., Q3_SURGE_PRICING" required>
                        </div>
                        <div class="col-md-3">
                            <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Seat Threshold</label>
                            <input type="number" name="remaining_seats_threshold" class="form-control border-2 border-light rounded-1" placeholder="00">
                        </div>
                        <div class="col-md-3">
                            <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Days Horizon</label>
                            <input type="number" name="days_before_departure" class="form-control border-2 border-light rounded-1" placeholder="00">
                        </div>
                        <div class="col-12">
                            <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem;">Tariff Adjustment Delta (%)</label>
                            <input type="number" name="price_modifier_percentage" class="form-control border-2 border-light rounded-1" placeholder="0.00" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn text-white w-100 fw-bold text-uppercase py-2" style="background-color: #14205c; font-size: 0.75rem;">Generate Logic Variant</button>
                        </div>
                    </form>
                </div>

                @if($rules->isEmpty())
                    <div class="text-center py-5 border-top border-light bg-light text-muted">
                        <i class="bi bi-cpu-fill fs-5 d-block mb-2 opacity-25"></i>
                        <span class="small fw-bold">NO ALGORITHMIC TRIGGERS DEFINED</span>
                    </div>
                @else
                    <table class="table align-middle mb-0">
                        <thead class="bg-light text-uppercase text-muted" style="font-size: 0.65rem;">
                            <tr><th class="ps-4">Identifier</th><th>Boundaries</th><th>Delta</th><th>System Status</th><th class="text-end pe-4">Action</th></tr>
                        </thead>
                        <tbody>
                            @foreach($rules as $rule)
                            <tr>
                                <td class="ps-4 fw-bold">{{ $rule->rule_name }}</td>
                                <td class="small text-muted font-monospace">Seats ≤ {{ $rule->remaining_seats_threshold }} | Days ≤ {{ $rule->days_before_departure }}</td>
                                <td class="fw-bold {{ $rule->price_modifier_percentage > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $rule->price_modifier_percentage > 0 ? '+' : '' }}{{ $rule->price_modifier_percentage }}%
                                </td>
                                <td>
                                    <span class="badge {{ $rule->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}" style="font-size: 0.6rem;">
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
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection