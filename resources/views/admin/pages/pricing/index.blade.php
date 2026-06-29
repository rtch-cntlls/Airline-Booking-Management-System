@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="position-relative overflow-hidden rounded-4 p-4 border border-slate-200 station-hero-banner mb-4">
        <div class="position-absolute top-0 end-0 opacity-10 translate-middle-y translate-middle-x station-hero-icon">
            <i class="bi bi-graph-up-arrow"></i>
        </div>
        <div class="row align-items-center g-3 position-relative z-1">
            <div class="col-12 col-md-8 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 text-uppercase font-monospace tracking-widest px-2 py-1 real-time-badge">
                        Yield Optimization Core
                    </span>
                </div>
                <h1 class="h3 fw-bold text-white mb-1 tracking-tight">Dynamic Fare Matrix & Yield Hub</h1>
                <p class="text-slate-400 mb-0 small font-sans opacity-90">Establish cabin tariff scaling, manage inventory volume matrices, and deploy automated rule engines.</p>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <div class="d-inline-flex bg-slate-900 bg-opacity-50 px-3 py-2 rounded-3 border border-slate-700 font-monospace text-xs text-slate-300">
                    STATUS: LIVE_OPTIMIZING_PIPELINE
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-modern-success d-flex align-items-center p-3 mb-4 rounded-3 border shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase alert-title-tracking">System Confirmation</strong>
                <div class="small font-sans mt-1">{{ session('success') }}</div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-12 col-xl-5">
            <div class="card border-slate-200 rounded-4 shadow-sm overflow-hidden bg-white mb-4">
                <div class="card-header bg-white border-bottom border-slate-100 py-3 px-4">
                    <h2 class="h6 fw-bold text-slate-900 mb-0 font-sans"><i class="bi bi-layer-forward me-2"></i>Cabin Tier Multipliers</h2>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.pricing.class_store') }}" method="POST" class="d-flex flex-column gap-3">
                        @csrf
                        <div>
                            <label class="form-label text-slate-500 small fw-bold font-sans">Target Airframe Sector Path</label>
                            <select name="route_id" class="form-select form-select-sm border-slate-200 shadow-none" required>
                                <option value="">-- SELECT STRATEGIC SECTOR --</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}">{{ strtoupper($route->departureAirport->iata_code) }} &rarr; {{ strtoupper($route->arrivalAirport->iata_code) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label text-slate-500 small fw-bold font-sans">Service Code</label>
                                <select name="class" class="form-select form-select-sm border-slate-200 shadow-none">
                                    <option value="economy">ECONOMY</option>
                                    <option value="business">BUSINESS</option>
                                    <option value="first">FIRST</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label text-slate-500 small fw-bold font-sans">Scale Factor</label>
                                <input type="number" step="0.01" name="multiplier" class="form-control form-control-sm border-slate-200 shadow-none" placeholder="1.00">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-custom w-100 rounded-3 mt-2 fw-semibold">Commit Coefficient Array</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 core-sector-table">
                        <thead>
                            <tr>
                                <th>SECTOR PATH</th>
                                <th>ZONE</th>
                                <th>RATE</th>
                                <th class="text-end">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($classPrices as $price)
                                <tr>
                                    <td class="fw-bold text-slate-900">{{ strtoupper($price->route->departureAirport->iata_code) }} &rarr; {{ strtoupper($price->route->arrivalAirport->iata_code) }}</td>
                                    <td><span class="badge bg-slate-100 text-slate-600 rounded-pill">{{ strtoupper($price->class) }}</span></td>
                                    <td class="fw-bold text-slate-900">{{ number_format($price->multiplier, 2) }}x</td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.pricing.class_destroy', $price->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-action-delete px-2 py-1"><i class="bi bi-trash3"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4 text-slate-400">No active coefficients</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <div class="card border-slate-200 rounded-4 shadow-sm overflow-hidden bg-white mb-4">
                <div class="card-header bg-white border-bottom border-slate-100 py-3 px-4">
                    <h2 class="h6 fw-bold text-slate-900 mb-0 font-sans"><i class="bi bi-cpu me-2"></i>Algorithmic Yield Optimization Triggers</h2>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.pricing.store') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label text-slate-500 small fw-bold font-sans">Rule System Identifier</label>
                            <input type="text" name="rule_name" class="form-control form-control-sm border-slate-200" placeholder="e.g., HIGH_DEMAND_CAPACITY" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-slate-500 small fw-bold font-sans">Seat Cap</label>
                            <input type="number" name="remaining_seats_threshold" class="form-control form-control-sm border-slate-200">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-slate-500 small fw-bold font-sans">Days Horizon</label>
                            <input type="number" name="days_before_departure" class="form-control form-control-sm border-slate-200">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-slate-500 small fw-bold font-sans">Tariff Delta (%)</label>
                            <input type="number" name="price_modifier_percentage" class="form-control form-control-sm border-slate-200" placeholder="25.00" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-custom px-4 rounded-3 fw-semibold">Generate Logic Variant</button>
                        </div>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 core-sector-table">
                        <thead>
                            <tr>
                                <th>RULE IDENTIFIER</th>
                                <th>BOUNDARY TARGETS</th>
                                <th>DELTA</th>
                                <th>STATUS</th>
                                <th class="text-end">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rules as $rule)
                                <tr>
                                    <td class="fw-bold text-slate-900">{{ $rule->rule_name }}</td>
                                    <td class="text-slate-500 small">Seats &le; {{ $rule->remaining_seats_threshold }} | Days &le; {{ $rule->days_before_departure }}</td>
                                    <td class="fw-bold {{ $rule->price_modifier_percentage > 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $rule->price_modifier_percentage > 0 ? '+' : '' }}{{ $rule->price_modifier_percentage }}%
                                    </td>
                                    <td>
                                        <span class="badge {{ $rule->is_active ? 'bg-success bg-opacity-10 text-success' : 'bg-slate-100 text-slate-600' }} rounded-pill px-2">
                                            {{ $rule->is_active ? 'ONLINE' : 'STAGED' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.pricing.destroy', $rule->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-action-delete px-2 py-1"><i class="bi bi-trash3"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-4 text-slate-400">No active yield rules</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .text-slate-900 { color: #0f172a !important; }
    .text-slate-600 { color: #475569 !important; }
    .text-slate-500 { color: #64748b !important; }
    .text-slate-400 { color: #94a3b8 !important; }
    .bg-slate-100 { background-color: #f1f5f9 !important; }
    .bg-slate-900 { background-color: #0f172a !important; }
    .border-slate-200 { border-color: #e2e8f0 !important; }
    .border-slate-100 { border-color: #f1f5f9 !important; }
    
    .station-hero-banner { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); }
    .station-hero-icon { font-size: 8rem; color: #38bdf8; }
    .core-sector-table thead th { background-color: #fafafa !important; color: #475569 !important; font-size: 0.68rem !important; padding: 14px 20px !important; text-transform: uppercase; }
    .core-sector-table tbody td { padding: 14px 20px !important; border-bottom: 1px solid #f1f5f9; }
    
    .btn-action-delete { background: transparent; border: 1px solid transparent; color: #ef4444; }
    .btn-action-delete:hover { background-color: #fef2f2; border-color: #fee2e2; }
    .alert-modern-success { background-color: #f0fdf4 !important; border-color: #bbf7d0 !important; color: #166534 !important; }
</style>
@endsection