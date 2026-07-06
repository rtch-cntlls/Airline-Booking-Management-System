@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 overflow-hidden position-relative mb-4">
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(rgba(255, 255, 255, 0.319), rgba(255,255,255,0.9)), url('{{ asset('images/bg-image.avif') }}'); background-size: cover; background-position: center; z-index: 0;">
        </div>
    
        <div class="card-body position-relative" style="z-index: 1;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="card-title fw-bold mb-1 text-dark">Route Engineering & Corridor Management</h5>
                    <p class="text-muted small mb-0">
                        Define new flight paths, configure dynamic pricing, and manage network-wide connectivity.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-custom1 btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#createRouteModal">
                        <i class="bi bi-plus-lg me-1"></i> Initialize New Sector
                    </button>
                    <button type="button" class="btn btn-dark btn-sm px-3 py-2">
                        <i class="bi bi-download me-1"></i> Export Registry
                    </button>
                </div>
            </div>
            
            @include('admin.pages.routing.card')
            
        </div>
    </div>
    <div class="mb-4">
        <form action="{{ route('admin.routing.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-slate-400"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by IATA code, city, or name..." class="form-control border-start-0 ps-0 font-sans text-dark">
                </div>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm px-4 py-2 rounded-3 fw-semibold font-sans">Filter Parameters</button>
                @if(request('search'))
                    <a href="{{ route('admin.routing.index') }}" class="btn btn-slate-light btn-sm px-3 py-2 rounded-3 fw-semibold font-sans d-inline-flex align-items-center">Reset</a>
                @endif
            </div>
        </form>
    </div>
    @include('components.alert')
    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
            <h2 class="h6 fw-bold text-dark mb-0">Sector Routing Registry Matrix</h2>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Comprehensive registry of operational flight corridors and structural segment pricing.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr class="text-uppercase" style="font-size: 0.7rem;">
                        <th style="width: 32%;"><a href="?p_sort=departureAirport.iata_code&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Sector Segment Details</a></th>
                        <th class="text-center" style="width: 18%;"><a href="?p_sort=distance_miles&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Leg Distance</a></th>
                        <th class="text-center" style="width: 22%;"><a href="?p_sort=estimated_duration_minutes&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Block Duration</a></th>
                        <th class="text-center" style="width: 18%;"><a href="?p_sort=base_price&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Base Tariff</a></th>
                        <th class="text-end" style="width: 10%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routes as $rt)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="fw-bold bg-dark text-white px-2 py-0 rounded font-monospace" style="font-size: 0.725rem;">{{ strtoupper($rt->departureAirport->iata_code) }}</span>
                                <i class="bi bi-arrow-right text-muted"></i>
                                <span class="fw-bold bg-dark text-white px-2 py-0 rounded font-monospace" style="font-size: 0.725rem;">{{ strtoupper($rt->arrivalAirport->iata_code) }}</span>
                            </div>
                            <div class="text-muted font-sans" style="font-size: 0.75rem;">{{ $rt->departureAirport->city }} to {{ $rt->arrivalAirport->city }}</div>
                        </td>
                        <td class="text-center fw-semibold text-dark font-monospace">{{ number_format($rt->distance_miles) }} <span class="text-muted fw-normal" style="font-size: 0.7rem;">NM</span></td>
                        <td class="text-center">
                            <span class="font-monospace text-slate-600 bg-slate-50 px-2 py-1 rounded" style="font-size: 0.75rem;">
                                <i class="bi bi-clock me-1"></i>{{ sprintf('%02d', floor($rt->estimated_duration_minutes / 60)) }}h {{ sprintf('%02d', $rt->estimated_duration_minutes % 60) }}m
                            </span>
                        </td>
                        <td class="text-center font-monospace text-dark fw-bold">₱{{ number_format($rt->base_price, 2) }}</td>
                        <td class="text-end">
                            <form action="{{ route('admin.routing.destroy', $rt->id) }}" method="POST" onsubmit="return confirm('CRITICAL: Purging segment?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger border-0"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-bezier2 fs-1 mb-2 opacity-50"></i>
                            <h6 class="fw-bold">No Sectors Registered</h6>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
                {{ $routes->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
            <h2 class="h6 fw-bold text-dark mb-0">Dynamic Pricing Modifier Ruleset</h2>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Configured yield strategy thresholds and algorithmic price adjustments.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr class="text-uppercase" style="font-size: 0.7rem;">
                        <th style="width: 35%;">
                            <a href="?r_sort=rule_name&r_dir={{ request('r_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Strategy Rule</a>
                        </th>
                        <th class="text-center" style="width: 25%;">
                            <a href="?r_sort=remaining_seats_threshold&r_dir={{ request('r_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Inventory Threshold</a>
                        </th>
                        <th class="text-center" style="width: 25%;">
                            <a href="?r_sort=days_before_departure&r_dir={{ request('r_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Time Horizon</a>
                        </th>
                        <th class="text-end" style="width: 15%;">
                            <a href="?r_sort=price_modifier_percentage&r_dir={{ request('r_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Modifier</a>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pricingRules as $rule)
                    <tr class="{{ !$rule->is_active ? 'opacity-50' : '' }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-sliders text-muted"></i>
                                <span class="fw-semibold text-dark" style="font-size: 0.8rem;">{{ $rule->rule_name }}</span>
                                @if(!$rule->is_active)
                                    <span class="badge bg-secondary-subtle text-secondary" style="font-size: 0.6rem;">INACTIVE</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="font-monospace text-danger" style="font-size: 0.75rem;">&le; {{ sprintf('%03d', $rule->remaining_seats_threshold) }} Seats</span>
                        </td>
                        <td class="text-center">
                            <span class="font-monospace text-primary" style="font-size: 0.75rem;">&le; {{ sprintf('%02d', $rule->days_before_departure) }} Days</span>
                        </td>
                        <td class="text-end font-monospace fw-bold {{ $rule->price_modifier_percentage >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $rule->price_modifier_percentage >= 0 ? '▲ +' : '▼ ' }}{{ number_format($rule->price_modifier_percentage, 1) }}%
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted small">No active pricing rulesets defined.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
                {{ $pricingRules->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

@include('admin.pages.routing.create')
@endsection


