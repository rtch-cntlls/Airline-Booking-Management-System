@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3 mb-4 border-bottom border-secondary-subtle gap-3">
        <div>
            <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 tracking-tight">
                <i class="bi bi-diagram-3-fill text-secondary"></i>
                Network Sector Registry & Dynamic Yield Matrix
            </h1>
            <p class="text-secondary mb-0 small" style="font-size: 0.825rem;">Command center interface for routing network deployment, segment block times, and real-time pricing strategy rulesets.</p>
        </div>
        <div>
            <button type="button" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold rounded-1 px-3 tracking-wide text-xs py-2 shadow-xs" data-bs-toggle="modal" data-bs-target="#createRouteModal">
                <i class="bi bi-bezier2 me-1.5 text-secondary"></i> [F2] Initialize New Sector
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 border border-success-subtle bg-success-subtle text-success-emphasis rounded-1 font-monospace text-xs mb-4 shadow-xs" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> [SYS_OK]: {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-3 border border-danger-subtle bg-danger-subtle text-danger-emphasis rounded-1 font-monospace text-xs mb-4 shadow-xs" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> [SYS_ERR]: {{ $errors->first() }}
        </div>
    @endif

    <div class="row g-3 mb-4 font-monospace text-xs">
        <div class="col-12 col-md-6">
            <div class="p-3 bg-light border border-light-subtle rounded-2 shadow-xs">
                <div class="text-muted text-uppercase tracking-wider mb-1" style="font-size: 0.65rem; font-weight: 700;">Active Station Hubs</div>
                <div class="d-flex align-items-baseline gap-1">
                    <span class="h4 fw-bold text-dark mb-0 font-monospace">{{ sprintf('%02d', $totalAirports) }}</span>
                    <span class="text-muted small" style="font-size: 0.725rem;">Node Gateways Registered</span>
                </div>
                <div class="text-secondary text-xs mt-1 border-top pt-1 border-secondary-subtle">SVEREIGN REGIONS MANAGED: {{ $countriesServed }}</div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="p-3 bg-light border border-light-subtle rounded-2 shadow-xs">
                <div class="text-muted text-uppercase tracking-wider mb-1" style="font-size: 0.65rem; font-weight: 700;">Dynamic Multi-Tier Matrices</div>
                <div class="d-flex align-items-baseline gap-1">
                    <span class="h4 fw-bold text-success mb-0 font-monospace">{{ sprintf('%02d', $pricingRules->where('is_active', true)->count()) }}</span>
                    <span class="text-muted small" style="font-size: 0.725rem;">Active Rules Online</span>
                </div>
                <div class="text-secondary text-xs mt-1 border-top pt-1 border-secondary-subtle">AUTOMATED REVENUE BALANCING ENGINE: ACTIVE</div>
            </div>
        </div>
    </div>

    <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                    <tr>
                        <th style="width: 30%; padding: 10px 16px;">SECTOR SEGMENT (ORIGIN &rarr; DESTINATION)</th>
                        <th style="width: 20%; padding: 10px 16px;" class="text-center">LEG DISTANCE</th>
                        <th style="width: 20%; padding: 10px 16px;" class="text-center">BLOCK TIME DURATION</th>
                        <th style="width: 15%; padding: 10px 16px;" class="text-center">BASE TARIFF CONFIG</th>
                        <th style="width: 15%; padding: 10px 16px;" class="text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-dark">
                    @forelse($routes as $rt)
                        <tr class="routing-row">
                            <td style="padding: 12px 16px;">
                                <div class="d-flex align-items-center gap-1.5 mb-1">
                                    <span class="fw-bold bg-light text-dark px-2 py-0.5 rounded border border-secondary border-opacity-25 shadow-inner" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                        {{ strtoupper($rt->departureAirport->iata_code) }}
                                    </span>
                                    <i class="bi bi-arrow-right text-muted small mx-1"></i>
                                    <span class="fw-bold bg-light text-dark px-2 py-0.5 rounded border border-secondary border-opacity-25 shadow-inner" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                        {{ strtoupper($rt->arrivalAirport->iata_code) }}
                                    </span>
                                </div>
                                <span class="text-muted text-uppercase font-sans" style="font-size: 0.68rem; font-weight: 500;">{{ $rt->departureAirport->city }} &rarr; {{ $rt->arrivalAirport->city }}</span>
                            </td>
                            <td style="padding: 12px 16px;" class="text-center text-dark fw-bold">
                                {{ number_format($rt->distance_miles) }} NM
                            </td>
                            <td style="padding: 12px 16px;" class="text-center text-secondary">
                                {{ sprintf('%02d', floor($rt->estimated_duration_minutes / 60)) }}h {{ sprintf('%02d', $rt->estimated_duration_minutes % 60) }}m
                            </td>
                            <td style="padding: 12px 16px;" class="text-center text-dark fw-bold">
                                ${{ number_format($rt->base_price, 2) }} USD
                            </td>
                            <td style="padding: 12px 16px;">
                                <div class="d-flex justify-content-end align-items-center">
                                    <form action="{{ route('admin.routing.destroy', $rt->id) }}" method="POST" onsubmit="return confirm('CRITICAL OPTION: Purging a sector segment wipes all structural schedule dependables attached to this pathway. Proceed?');" class="m-0">
                                        @csrf 
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 text-danger text-uppercase fw-bold text-decoration-none" style="font-size: 0.68rem;">[PURGE]</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted text-uppercase font-monospace text-xs" style="background-color: #fafafa;">
                                <i class="bi bi-slash-square d-block mb-2 text-secondary fs-4"></i>
                                [SYS_EMPTY_SET]: No active airline path matrices mapped in infrastructure registry.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                    <tr>
                        <th style="width: 35%; padding: 10px 16px;">YIELD SYSTEM IDENTIFIER RULE</th>
                        <th style="width: 25%; padding: 10px 16px;" class="text-center">INVENTORY CAPACITY LOAD FACTOR</th>
                        <th style="width: 25%; padding: 10px 16px;" class="text-center">TIME HORIZON PARAMETERS</th>
                        <th style="width: 15%; padding: 10px 16px;" class="text-end">DYNAMIC MODIFIER COEFFICIENT</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-dark">
                    @foreach($pricingRules as $rule)
                        <tr class="routing-row {{ !$rule->is_active ? 'opacity-25 bg-light text-muted' : '' }}">
                            <td style="padding: 12px 16px;" class="fw-bold text-uppercase text-dark">
                                <i class="bi bi-terminal-dash me-1.5 text-muted"></i>
                                {{ $rule->rule_name }}
                            </td>
                            <td style="padding: 12px 16px;" class="text-center text-danger fw-semibold">
                                <span class="bg-danger-subtle text-danger px-2 py-1 rounded border border-danger-subtle" style="font-size: 0.68rem;">
                                    &le; {{ sprintf('%03d', $rule->remaining_seats_threshold) }} Nodes Remaining
                                </span>
                            </td>
                            <td style="padding: 12px 16px;" class="text-center text-secondary">
                                <span class="bg-light text-dark px-2 py-1 rounded border border-secondary border-opacity-10" style="font-size: 0.68rem;">
                                    &le; {{ sprintf('%02d', $rule->days_before_departure) }} Days Out
                                </span>
                            </td>
                            <td style="padding: 12px 16px;" class="text-end fw-bold {{ $rule->price_modifier_percentage >= 0 ? 'text-success' : 'text-danger' }} card-title h6 mb-0">
                                {{ $rule->price_modifier_percentage >= 0 ? '+' : '' }}{{ number_format($rule->price_modifier_percentage, 1) }}%
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="border-top border-light-subtle p-3 bg-light d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3" style="font-size: 0.7rem; font-weight: 500;">
            <div class="text-secondary text-uppercase font-monospace text-xs">
                ALGORITHMIC ENGINE CAP: DATASTREAM_STABLE
            </div>
            <div class="text-muted text-xs">
                MATRIX LOG ACTIVE [SYS_OK]
            </div>
        </div>
    </div>
</div>

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.725rem !important; }
.routing-row:hover { background-color: rgba(0, 0, 0, 0.015) !important; }
.font-sans { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; }

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: #ccc; border-radius: 2px; }
::-webkit-scrollbar-thumb:hover { background: #999; }
</style>

@include('admin.pages.routing.create')
@endsection