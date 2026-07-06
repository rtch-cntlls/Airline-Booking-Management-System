@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="position-relative overflow-hidden rounded-4 mb-4 p-4 border border-slate-200" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
        <div class="position-absolute top-0 end-0 opacity-10 translate-middle-y translate-middle-x" style="font-size: 8rem; color: #38bdf8;">
            <i class="bi bi-diagram-3-fill"></i>
        </div>
        <div class="row align-items-center g-3 position-relative z-1">
            <div class="col-12 col-md-8 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 text-uppercase font-monospace tracking-widest px-2 py-1" style="font-size: 0.65rem;">
                        Core Datastream Matrix
                    </span>
                </div>
                <h1 class="h3 fw-bold text-white mb-1 tracking-tight">Network Sector Registry & Dynamic Yield</h1>
                <p class="text-slate-400 mb-0 small font-sans opacity-90">Routing optimization nodes, active flight segment operational blocks, and yield management logic matrices.</p>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <button type="button" class="btn btn-action-glow btn-sm font-sans fw-semibold rounded-3 px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#createRouteModal">
                    <i class="bi bi-bezier2 me-2"></i>Initialize New Sector
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-modern-success d-flex align-items-center p-3 mb-4 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">System Confirmation</strong>
                <div class="small font-sans mt-1">{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-modern-danger d-flex align-items-center p-3 mb-4 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">Execution Error</strong>
                <div class="small font-sans mt-1">{{ $errors->first() }}</div>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        @foreach($summaryCards as $card)
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card rounded-4 border-0 shadow-sm h-100 bg-white overflow-hidden position-relative" 
                 style="border-bottom: 4px solid #2fa8d0 !important;">
                
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-uppercase fw-bold tracking-widest text-muted" style="font-size: 0.65rem; letter-spacing: 0.05em;">
                                {{ $card['title'] }}
                            </span>
                        </div>
                        <span class="badge rounded-pill" style="background-color: rgba(47, 168, 208, 0.1); color: #2fa8d0; font-size: 0.6rem;">
                            {{ $card['badge'] }}
                        </span>
                    </div>
    
                    <div class="d-flex align-items-baseline justify-content-between">
                        <h3 class="h3 fw-bolder mb-0" style="color: #1e293b;">
                            {{ is_numeric($card['value']) ? sprintf('%02d', $card['value']) : $card['value'] }}
                        </h3>
                        
                        <span class="px-2 py-1 rounded-2 small fw-bold {{ $card['growth'] >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}" 
                              style="font-size: 0.75rem;">
                            <i class="bi {{ $card['growth'] >= 0 ? 'bi-graph-up-arrow' : 'bi-graph-down-arrow' }} me-1"></i>
                            {{ number_format(abs($card['growth']), 1) }}%
                        </span>
                    </div>
                    
                    <p class="text-muted mt-2 mb-0" style="font-size: 0.65rem;">vs. previous week</p>
                </div>
            </div>
        </div>
        @endforeach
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
    <div class="card border-slate-200 rounded-4 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-slate-100 py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div style="width: 4px; height: 16px; background-color: #0f172a;" class="rounded-pill"></div>
                <h2 class="h6 fw-bold text-slate-900 mb-0 font-sans">Sector Routing Registry Matrix</h2>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 core-sector-table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 32%;">Sector Segment Details</th>
                        <th scope="col" class="text-center" style="width: 18%;">Leg Distance</th>
                        <th scope="col" class="text-center" style="width: 22%;">Block Duration Block Time</th>
                        <th scope="col" class="text-center" style="width: 18%;">Localized Base Tariff</th>
                        <th scope="col" class="text-end" style="width: 10%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routes as $rt)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-bold bg-slate-900 text-white px-2 py-1 rounded-2 font-monospace tracking-wider shadow-sm" style="font-size: 0.725rem;">
                                        {{ strtoupper($rt->departureAirport->iata_code) }}
                                    </span>
                                    <i class="bi bi-arrow-right text-slate-300 fs-6"></i>
                                    <span class="fw-bold bg-slate-900 text-white px-2 py-1 rounded-2 font-monospace tracking-wider shadow-sm" style="font-size: 0.725rem;">
                                        {{ strtoupper($rt->arrivalAirport->iata_code) }}
                                    </span>
                                </div>
                                <div class="text-slate-500 font-sans d-flex align-items-center gap-1" style="font-size: 0.75rem; font-weight: 400;">
                                    <span>{{ $rt->departureAirport->city }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span>{{ $rt->arrivalAirport->city }}</span>
                                </div>
                            </td>
                            <td class="text-center font-monospace text-slate-700 fw-semibold">
                                {{ number_format($rt->distance_miles) }} <span class="text-slate-400 small font-sans fw-normal ms-">NM</span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1 bg-slate-50 border border-slate-100 rounded-3 px-2 py-1 text-slate-600 font-monospace" style="font-size: 0.75rem;">
                                    <i class="bi bi-clock text-slate-400"></i>
                                    {{ sprintf('%02d', floor($rt->estimated_duration_minutes / 60)) }}h {{ sprintf('%02d', $rt->estimated_duration_minutes % 60) }}m
                                </div>
                            </td>
                            <td class="text-center font-monospace text-slate-900 fw-bold">
                                ₱{{ number_format($rt->base_price, 2) }}
                            </td>
                            <td class="text-end">
                                <form action="{{ route('admin.routing.destroy', $rt->id) }}" method="POST" onsubmit="return confirm('CRITICAL OPTION: Purging a sector segment wipes all structural schedule dependables attached to this pathway. Proceed?');" class="m-0">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-action-delete px-2 py-1 rounded-2 d-inline-flex align-items-center justify-content-center" title="Purge Record">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted bg-slate-50 bg-opacity-40">
                                <div class="py-4">
                                    <i class="bi bi-cone-striped text-slate-300 fs-1 d-block mb-3"></i>
                                    <span class="fw-semibold text-slate-600 d-block mb-1 font-sans">No Sectors Registered</span>
                                    <span class="small text-slate-400 font-sans">No active global airline route matrices mapped in the operational registry.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-4 py-3 border-top border-slate-100 bg-slate-50">
                {{ $routes->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <div class="card border-slate-200 rounded-4 shadow-sm overflow-hidden bg-white">
        <div class="card-header bg-white border-bottom border-slate-100 py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div style="width: 4px; height: 16px; background-color: #3b82f6;" class="rounded-pill"></div>
                <h2 class="h6 fw-bold text-slate-900 mb-0 font-sans">Dynamic Pricing Modifier Ruleset Config</h2>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 core-sector-table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 35%;">Yield Strategy Identifier Rule</th>
                        <th scope="col" class="text-center" style="width: 25%;">Inventory Capacity Threshold</th>
                        <th scope="col" class="text-center" style="width: 25%;">Time Horizon Horizon Metrics</th>
                        <th scope="col" class="text-end" style="width: 15%;">Dynamic Modifier Coefficient</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pricingRules as $rule)
                        <tr class="{{ !$rule->is_active ? 'rule-disabled-row' : '' }}">
                            <td class="fw-semibold text-slate-800">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-sliders text-slate-400"></i>
                                    <span class="text-uppercase tracking-wide" style="font-size: 0.775rem;">{{ $rule->rule_name }}</span>
                                    @if(!$rule->is_active)
                                        <span class="badge bg-slate-100 text-slate-400 border border-slate-200 font-sans ms-1" style="font-size: 0.6rem; font-weight: 500;">INACTIVE</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill font-monospace" style="font-size: 0.7rem; font-weight: 500;">
                                    &le; {{ sprintf('%03d', $rule->remaining_seats_threshold) }} Seats Remaining
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-sky-subtle text-sky-emphasis border border-sky-subtle px-2 py-1 rounded-pill font-monospace" style="font-size: 0.7rem; font-weight: 500;">
                                    &le; {{ sprintf('%02d', $rule->days_before_departure) }} Days Out
                                </span>
                            </td>
                            <td class="text-end font-monospace fw-bold h6 mb-0 {{ $rule->price_modifier_percentage >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ $rule->price_modifier_percentage >= 0 ? '▲ +' : '▼ ' }}{{ number_format($rule->price_modifier_percentage, 1) }}%
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-4 py-3 border-top border-slate-100 bg-slate-50">
                {{ $pricingRules->links('pagination::bootstrap-5') }}
            </div>
        </div>
        <div class="bg-slate-50 border-top border-slate-100 p-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2 text-slate-400 font-monospace" style="font-size: 0.68rem;">
                <span class="position-relative d-flex h-2 w-2" style="width: 6px; height: 6px;">
                    <span class="relative inline-flex rounded-full bg-success" style="width: 6px; height: 6px;"></span>
                </span>
                ALGORITHMIC ENGINE CAP: DATASTREAM_STABLE
            </div>
            <div class="text-slate-400 font-monospace" style="font-size: 0.68rem;">
                MATRIX ENGINE FEED DISPATCHED [SYS_ACTIVE]
            </div>
        </div>
    </div>
</div>

@include('admin.pages.routing.create')
@endsection