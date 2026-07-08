@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 overflow-hidden position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(rgba(255, 255, 255, 0.319), rgba(255,255,255,0.9)), url('{{ asset('images/bg-image.avif') }}'); background-size: cover; background-position: center; z-index: 0;">
        </div>
    
        <div class="card-body position-relative" style="z-index: 1;">
            <div class="d-flex justify-content-between align-items-center mb-3">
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
    <div class="py-3">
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
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Comprehensive registry of operational flight corridors, structural pricing, and network latency metrics.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr class="text-uppercase text-muted" style="font-size: 0.7rem;">
                        <th class="ps-3" style="width: 35%;">Sector Path & Coverage</th>
                        <th class="text-center" style="width: 15%;"><a href="?p_sort=distance_miles&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Distance</a></th>
                        <th class="text-center" style="width: 20%;"><a href="?p_sort=estimated_duration_minutes&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Block Duration</a></th>
                        <th class="text-center" style="width: 15%;"><a href="?p_sort=base_price&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Base Tariff</a></th>
                        <th class="text-end pe-3" style="width: 15%;">Management</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routes as $rt)
                    <tr>
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="fw-bold bg-dark text-white px-2 py-1 rounded font-monospace" style="font-size: 0.75rem;">{{ strtoupper($rt->departureAirport->iata_code) }}</span>
                                <i class="bi bi-arrow-right text-muted"></i>
                                <span class="fw-bold bg-dark text-white px-2 py-1 rounded font-monospace" style="font-size: 0.75rem;">{{ strtoupper($rt->arrivalAirport->iata_code) }}</span>
                            </div>
                            <div class="text-dark fw-semibold" style="font-size: 0.8rem;">{{ $rt->departureAirport->name }} &rarr; {{ $rt->arrivalAirport->name }}</div>
                            <div class="text-muted" style="font-size: 0.7rem;">{{ $rt->departureAirport->city }}, {{ $rt->departureAirport->country }}</div>
                        </td>
                        <td class="text-center fw-semibold text-dark font-monospace">{{ number_format($rt->distance_miles) }} NM</td>
                        <td class="text-center">
                            <span class="font-monospace text-slate-600 bg-slate-100 px-2 py-1 rounded" style="font-size: 0.75rem;">
                                <i class="bi bi-clock me-1"></i>{{ floor($rt->estimated_duration_minutes / 60) }}h {{ $rt->estimated_duration_minutes % 60 }}m
                            </span>
                        </td>
                        <td class="text-center font-monospace text-dark fw-bold">₱{{ number_format($rt->base_price, 2) }}</td>
                        <td class="text-end pe-3">
                            <div class="d-flex justify-content-end gap-2">
                                <form action="{{ route('admin.routing.destroy', $rt->id) }}" method="POST" onsubmit="return confirm('CRITICAL: Purge routing segment?');">
                                    @csrf @method('DELETE')
                                    <button type="submit"  class="btn btn-sm btn-danger rounded-2 py-1 px-3 shadow-sm">
                                        <i class="bi bi-trash3"></i> DELETE
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-bezier2 fs-1 mb-2 opacity-50"></i>
                            <h6 class="fw-bold">No Sectors Registered</h6>
                            <p class="small">Configure new flight corridors to populate the registry.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $routes->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h6 fw-bold text-dark mb-0">Dynamic Pricing Modifier Ruleset</h2>
                <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Algorithmic yield management and inventory-based tariff adjustments.</p>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr class="text-uppercase text-muted" style="font-size: 0.7rem;">
                        <th class="ps-3">Strategy Rule</th>
                        <th class="text-center">Inventory Threshold</th>
                        <th class="text-center">Time Horizon</th>
                        <th class="text-center">Modifier</th>
                        <th class="text-end pe-3">Lifecycle</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pricingRules as $rule)
                    <tr class="{{ !$rule->is_active ? 'bg-light' : '' }}">
                        <td class="ps-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-cpu text-primary"></i>
                                <div>
                                    <div class="fw-semibold text-dark" style="font-size: 0.85rem;">{{ $rule->rule_name }}</div>
                                    <div class="text-muted" style="font-size: 0.65rem;">
                                        ID: #{{ sprintf('%04d', $rule->id) }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge border text-dark font-monospace" style="font-size: 0.75rem;">
                                {{ $rule->remaining_seats_threshold ?? 'N/A' }} <span class="text-muted fw-normal">Seats left</span>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge border text-dark font-monospace" style="font-size: 0.75rem;">
                                {{ $rule->days_before_departure ?? 'N/A' }} <span class="text-muted fw-normal">Days out</span>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="fw-bold font-monospace {{ $rule->price_modifier_percentage >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $rule->price_modifier_percentage >= 0 ? '+' : '' }}{{ number_format($rule->price_modifier_percentage, 1) }}%
                            </div>
                            <div class="text-muted" style="font-size: 0.65rem;">
                                {{ $rule->price_modifier_percentage >= 0 ? 'Yield Uplift' : 'Volume Discount' }}
                            </div>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-flex flex-column align-items-end">
                                <span class="badge {{ $rule->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} rounded-pill mb-1" style="font-size: 0.6rem;">
                                    {{ $rule->is_active ? 'ACTIVE' : 'INACTIVE' }}
                                </span>
                                <small class="text-muted font-monospace" style="font-size: 0.65rem;">
                                    UPDATED: {{ $rule->updated_at->format('M d, Y') }}
                                </small>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-gear-wide-connected d-block fs-2 mb-2 opacity-50"></i>
                            No pricing rulesets defined.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $pricingRules->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

@include('admin.pages.routing.create')
@endsection


