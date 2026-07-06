@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="position-relative overflow-hidden rounded-4 p-4 border border-slate-200 station-hero-banner mb-4">
        <div class="position-absolute top-0 end-0 opacity-10 translate-middle-y translate-middle-x station-hero-icon">
            <i class="bi bi-broadcast"></i>
        </div>
        <div class="row align-items-center g-3 position-relative z-1">
            <div class="col-12 col-md-8 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 text-uppercase font-monospace tracking-widest px-2 py-1 real-time-badge">
                        Network Infrastructure Matrix
                    </span>
                </div>
                <h1 class="h3 fw-bold text-white mb-1 tracking-tight">Network Telemetry Center</h1>
                <p class="text-slate-400 mb-0 small font-sans opacity-90">Monitor live air operations network throughput, real-time schedule stability metrics, and systemic disruptions.</p>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <div class="bg-slate-900 bg-opacity-50 border border-white border-opacity-10 px-3 py-2 rounded-3 d-inline-flex align-items-center gap-2">
                    <span class="position-relative d-flex" style="width: 8px; height: 8px;">
                        <span class="animate-ping position-absolute h-full w-full rounded-full bg-success opacity-75"></span>
                        <span class="relative rounded-full bg-success" style="width: 8px; height: 8px;"></span>
                    </span>
                    <span class="text-white fw-bold font-monospace small" style="font-size: 0.75rem;">LIVE FEED: CONNECTED</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @foreach($summaryCards as $card)
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card rounded-4 border-0 shadow-sm h-100 bg-white overflow-hidden position-relative" 
                 style="border-bottom: 4px solid #2fa8d0 !important;">
                
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="text-uppercase fw-bold tracking-widest text-muted" style="font-size: 0.65rem; letter-spacing: 0.05em;">
                            {{ $card['title'] }}
                        </span>
                        <span class="badge rounded-pill" style="background-color: rgba(47, 168, 208, 0.1); color: #2fa8d0; font-size: 0.6rem;">
                            {{ $card['badge'] }}
                        </span>
                    </div>
    
                    <div class="d-flex align-items-baseline justify-content-between">
                        <h3 class="h3 fw-bolder mb-0" style="color: #1e293b;">{{ $card['value'] }}</h3>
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

    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
            <h2 class="h6 fw-bold text-dark mb-0">Route Sector Corridors Overview</h2>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Real-time breakdown of aggregate flight paths and operational health scores.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 32%;" class="text-uppercase tracking-wider">Flight Path Sector Corridor</th>
                        <th scope="col" style="width: 18%;" class="text-uppercase tracking-wider">Network Volume</th>
                        <th scope="col" style="width: 15%;" class="text-uppercase tracking-wider">Delayed Nodes</th>
                        <th scope="col" style="width: 15%;" class="text-uppercase tracking-wider">Cancelled Nodes</th>
                        <th scope="col" style="width: 20%;" class="text-end text-uppercase tracking-wider">Reliability Index (NRI)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routePerformance as $rp)
                        @php 
                            $disrupted = $rp->delayed_flights + $rp->cancelled_flights;
                            $reliability = $rp->aggregate_flights > 0 ? (($rp->aggregate_flights - $disrupted) / $rp->aggregate_flights) * 100 : 100;
                            
                            $badgeStyle = 'bg-success-subtle text-success border-success-subtle';
                            if ($reliability < 75) {
                                $badgeStyle = 'bg-danger-subtle text-danger border-danger-subtle';
                            } elseif ($reliability < 90) {
                                $badgeStyle = 'bg-warning-subtle text-warning border-warning-subtle';
                            }
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-bold bg-dark text-white px-2 py-0 rounded font-monospace" style="font-size: 0.725rem; letter-spacing: 0.05em;">
                                        {{ strtoupper($rp->departureAirport->iata_code) }}
                                    </span>
                                    <i class="bi bi-arrow-right text-muted small"></i>
                                    <span class="fw-bold bg-dark text-white px-2 py-0 rounded font-monospace" style="font-size: 0.725rem; letter-spacing: 0.05em;">
                                        {{ strtoupper($rp->arrivalAirport->iata_code) }}
                                    </span>
                                </div>
                                <div class="text-muted font-sans text-xs" style="font-weight: 400; font-size: 0.75rem;">
                                    {{ $rp->departureAirport->city }} to {{ $rp->arrivalAirport->city }}
                                </div>
                            </td>
                            <td class="fw-semibold text-dark font-monospace">
                                {{ sprintf('%03d', $rp->aggregate_flights) }} <span class="text-muted fw-normal font-sans ms-0" style="font-size: 0.7rem;">Legs</span>
                            </td>
                            <td>
                                <span class="font-monospace {{ $rp->delayed_flights > 0 ? 'text-warning fw-bold' : 'text-muted opacity-50' }}">
                                    {{ sprintf('%02d', $rp->delayed_flights) }}
                                </span>
                            </td>
                            <td>
                                <span class="font-monospace {{ $rp->cancelled_flights > 0 ? 'text-danger fw-bold' : 'text-muted opacity-50' }}">
                                    {{ sprintf('%02d', $rp->cancelled_flights) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <span class="badge border px-2 py-1 rounded-2 font-monospace fw-bold {{ $badgeStyle }}" style="font-size: 0.75rem;">
                                    {{ number_format($reliability, 1) }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted bg-light bg-opacity-50">
                                <div class="py-3">
                                    <i class="bi bi-exclamation-triangle text-secondary fs-3 d-block mb-2"></i>
                                    <span class="fw-medium text-secondary d-block">No Core Corridors Tracked</span>
                                    <span class="small text-muted font-sans">No route telemetry metrics are actively passing through monitored sectors.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-light bg-opacity-50 border-top border-gray-200 py-2 px-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div class="text-secondary font-monospace small tracking-wider" style="font-size: 0.7rem; font-weight: 500;">
                SECURITY STATUS: SECURE_ENCRYPTED_LINK
            </div>
            <div class="text-muted font-monospace small" style="font-size: 0.7rem;">
                REGISTRY_STREAM_COUNT: {{ sprintf('%03d', count($routePerformance)) }}
            </div>
        </div>
    </div>
</div>
@endsection