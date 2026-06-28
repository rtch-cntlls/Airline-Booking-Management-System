@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center pb-3 mb-4 border-bottom border-secondary-subtle gap-3">
        <div>
            <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 tracking-tight">
                <i class="bi bi-activity text-secondary"></i>
                AOCC Network Telemetry Terminal
            </h1>
            <p class="text-secondary mb-0 small" style="font-size: 0.825rem;">Monitor live global air operations network throughput, real-time schedule stability metrics, and systemic disruption vectors.</p>
        </div>
        <div class="bg-white px-3 py-1.5 rounded-2 border border-light-subtle shadow-xs font-monospace text-xs text-muted d-flex align-items-center gap-2">
            <span class="spinner-grow spinner-grow-sm text-primary" style="width: 8px; height: 8px;" role="status"></span>
            STREAMING FEED: REFRESH_OK
        </div>
    </div>

    <div class="row g-3 mb-4 font-monospace text-xs">
        <div class="col-6 col-xl-3">
            <div class="border border-light-subtle rounded-2 p-3 bg-light shadow-xs h-100">
                <span class="text-uppercase tracking-wider d-block mb-1 text-muted" style="font-size: 0.65rem; font-weight: 700;">Network Throughput Volume</span>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-bold text-dark font-monospace mb-0 h4">{{ number_format($networkMetrics['total_flights']) }}</h3>
                    <span class="text-muted small" style="font-size: 0.725rem;">Sectors Logged</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="rounded-2 p-3 bg-white shadow-xs h-100">
                <span class="text-uppercase tracking-wider d-block mb-1 text-muted" style="font-size: 0.65rem; font-weight: 700;">On-Time Performance (OTP)</span>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-bold text-success font-monospace mb-0 h4">{{ $networkMetrics['on_time_rate'] }}%</h3>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-1.5 py-0.5 rounded text-xs" style="font-size: 0.65rem;">SYS_NOMINAL</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="rounded-2 p-3 bg-white shadow-xs h-100">
                <span class="text-uppercase tracking-wider d-block mb-1 text-muted" style="font-size: 0.65rem; font-weight: 700;">Active Disruption Delays</span>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-bold text-warning font-monospace mb-0 h4">{{ sprintf('%02d', $networkMetrics['delayed_count']) }}</h3>
                    <span class="text-muted small" style="font-size: 0.725rem;">Nodes Affected</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="rounded-2 p-3 bg-white shadow-xs h-100">
                <span class="text-uppercase tracking-wider d-block mb-1 text-muted" style="font-size: 0.65rem; font-weight: 700;">Cancellations Enforced</span>
                <div class="d-flex align-items-baseline gap-2">
                    <h3 class="fw-bold text-danger font-monospace mb-0 h4">{{ sprintf('%02d', $networkMetrics['cancelled_count']) }}</h3>
                    <span class="text-muted small" style="font-size: 0.725rem;">Frames Dropped</span>
                </div>
            </div>
        </div>
    </div>

    <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                    <tr>
                        <th style="width: 30%; padding: 10px 16px;">SECTOR LOG FLIGHT PATH (DEP &rarr; ARR)</th>
                        <th style="width: 18%; padding: 10px 16px;">NETWORK VOLUME</th>
                        <th style="width: 15%; padding: 10px 16px;">DELAYED NODES</th>
                        <th style="width: 15%; padding: 10px 16px;">CANCELLED NODES</th>
                        <th style="width: 22%; padding: 10px 16px;" class="text-end">NETWORK RELIABILITY INDEX (NRI)</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-dark">
                    @forelse($routePerformance as $rp)
                        @php 
                            $disrupted = $rp->delayed_flights + $rp->cancelled_flights;
                            $reliability = $rp->aggregate_flights > 0 ? (($rp->aggregate_flights - $disrupted) / $rp->aggregate_flights) * 100 : 100;
                            
                            $statusColor = 'text-success border-success-subtle bg-success-subtle';
                            if ($reliability < 75) {
                                $statusColor = 'text-danger border-danger-subtle bg-danger-subtle';
                            } elseif ($reliability < 90) {
                                $statusColor = 'text-warning border-warning-subtle bg-warning-subtle';
                            }
                        @endphp
                        <tr class="telemetry-row">
                            <td style="padding: 12px 16px;">
                                <div class="d-flex align-items-center gap-1.5 mb-1">
                                    <span class="fw-bold bg-light text-dark px-2 py-0.5 rounded border border-secondary border-opacity-25 shadow-inner" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                        {{ strtoupper($rp->departureAirport->iata_code) }}
                                    </span>
                                    <i class="bi bi-arrow-right text-muted small mx-1"></i>
                                    <span class="fw-bold bg-light text-dark px-2 py-0.5 rounded border border-secondary border-opacity-25 shadow-inner" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                        {{ strtoupper($rp->arrivalAirport->iata_code) }}
                                    </span>
                                </div>
                                <span class="text-muted text-uppercase font-sans" style="font-size: 0.68rem; font-weight: 500;">{{ $rp->departureAirport->city }} &rarr; {{ $rp->arrivalAirport->city }}</span>
                            </td>
                            <td style="padding: 12px 16px;" class="text-dark fw-bold">
                                {{ sprintf('%03d', $rp->aggregate_flights) }} <span class="text-muted fw-normal font-sans" style="font-size: 0.7rem;">Legs</span>
                            </td>
                            <td style="padding: 12px 16px;">
                                <span class="{{ $rp->delayed_flights > 0 ? 'text-warning fw-bold' : 'text-muted opacity-50' }}">
                                    {{ sprintf('%02d', $rp->delayed_flights) }}
                                </span>
                            </td>
                            <td style="padding: 12px 16px;">
                                <span class="{{ $rp->cancelled_flights > 0 ? 'text-danger fw-bold' : 'text-muted opacity-50' }}">
                                    {{ sprintf('%02d', $rp->cancelled_flights) }}
                                </span>
                            </td>
                            <td style="padding: 12px 16px;" class="text-end">
                                <span class="badge border px-2.5 py-1 rounded fw-bold text-xs {{ $statusColor }}">
                                    {{ number_format($reliability, 1) }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted text-uppercase font-monospace text-xs" style="background-color: #fafafa;">
                                <i class="bi bi-slash-square d-block mb-2 text-secondary fs-4"></i>
                                [SYS_EMPTY]: No route telemetry frames captured over monitored sector corridors.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-top border-light-subtle p-3 bg-light d-flex justify-content-between align-items-center" style="font-size: 0.7rem; font-weight: 500;">
            <div class="text-secondary text-uppercase font-monospace text-xs">
                DATASTREAM SECURITY STATUS: ENCRYPTED_STABLE
            </div>
            <div class="text-muted text-xs font-monospace">
                REGISTRY_COUNT: {{ sprintf('%03d', count($routePerformance)) }} [SYS_OK]
            </div>
        </div>
    </div>
</div>

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.725rem !important; }
.telemetry-row:hover { background-color: rgba(0, 0, 0, 0.015) !important; }
.font-sans { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; }

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: #ccc; border-radius: 2px; }
::-webkit-scrollbar-thumb:hover { background: #999; }
</style>
@endsection