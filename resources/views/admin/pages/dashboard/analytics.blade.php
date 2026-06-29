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
                        Financial Infrastructure
                    </span>
                </div>
                <h1 class="h3 fw-bold text-white mb-1 tracking-tight">Revenue & Yield Audit</h1>
                <p class="text-slate-400 mb-0 small font-sans opacity-90">Monitor cash liquidation, physical segment load-factors, and airframe asset optimization.</p>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <div class="bg-slate-900 d-inline-flex px-3 py-2 rounded-3 border border-slate-700 shadow-sm align-items-center gap-2">
                    <span class="position-relative d-flex" style="width: 8px; height: 8px;">
                        <span class="position-absolute inline-flex h-full w-full rounded-full bg-success opacity-75"></span>
                        <span class="relative inline-flex rounded-full bg-success" style="width: 8px; height: 8px;"></span>
                    </span>
                    <span class="text-slate-300 fw-bold font-monospace small tracking-wider" style="font-size: 0.75rem;">LEDGER: SYNCHRONIZED</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-gray-200 rounded-3 shadow-sm h-100 bg-white">
                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted fw-medium text-uppercase tracking-wider small" style="font-size: 0.7rem;">Gross Liquidation</span>
                            <span class="badge bg-light text-secondary border border-gray-200 font-monospace" style="font-size: 0.65rem;">PHP_ACTUAL</span>
                        </div>
                        <h3 class="h3 fw-bold text-dark mb-0 tracking-tight">₱{{ number_format($revenueMetrics['gross_revenue'], 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-gray-200 rounded-3 shadow-sm h-100 bg-white">
                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted fw-medium text-uppercase tracking-wider small" style="font-size: 0.7rem;">Ticket Stock Issued</span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace" style="font-size: 0.65rem;">OK_COUPONS</span>
                        </div>
                        <h3 class="h3 fw-bold text-dark mb-0 tracking-tight">{{ number_format($revenueMetrics['total_bookings']) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-gray-200 rounded-3 shadow-sm h-100 bg-white">
                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted fw-medium text-uppercase tracking-wider small" style="font-size: 0.7rem;">Voided Outflows</span>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace" style="font-size: 0.65rem;">REFUNDED</span>
                        </div>
                        <h3 class="h3 fw-bold text-danger mb-0 tracking-tight">₱{{ number_format($revenueMetrics['refunded_capital'], 2) }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-gray-200 rounded-3 shadow-sm h-100 bg-white">
                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted fw-medium text-uppercase tracking-wider small" style="font-size: 0.7rem;">Purged Dispositions</span>
                            <span class="badge bg-light text-muted border border-gray-200 font-monospace" style="font-size: 0.65rem;">PNR_CNCL</span>
                        </div>
                        <h3 class="h3 fw-bold text-secondary mb-0 tracking-tight">{{ number_format($revenueMetrics['cancelled_count']) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-6">
            <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white">
                <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3 d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="h6 fw-bold text-dark mb-0">Cabin Yield Balancer</h2>
                        <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Performance broken down by ticket class configuration.</p>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 custom-dashboard-table">
                        <thead>
                            <tr>
                                <th scope="col" class="text-uppercase tracking-wider">Cabin Class</th>
                                <th scope="col" class="text-center text-uppercase tracking-wider">Coupons Issued</th>
                                <th scope="col" class="text-center text-uppercase tracking-wider">Gross Liquidation</th>
                                <th scope="col" class="text-end text-uppercase tracking-wider">Avg Unit Yield</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($yieldByClass as $yield)
                                <tr>
                                    <td class="fw-semibold text-dark">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-light text-secondary border border-gray-200 rounded font-monospace" style="padding: 0.25rem 0.4rem;">
                                                {{ substr($yield->class, 0, 1) }}
                                            </span>
                                            {{ $yield->class }}
                                        </div>
                                    </td>
                                    <td class="text-center text-secondary font-monospace">
                                        {{ sprintf('%04d', $yield->tickets_issued) }}
                                    </td>
                                    <td class="text-center fw-semibold text-dark font-monospace">
                                        ₱{{ number_format($yield->gross_sales, 2) }}
                                    </td>
                                    <td class="text-end fw-bold text-success font-monospace">
                                        ₱{{ number_format($yield->average_yield, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white">
                <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3 d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="h6 fw-bold text-dark mb-0">Sector Volume Performance</h2>
                        <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Calculated output optimized against distance metrics.</p>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 custom-dashboard-table">
                        <thead>
                            <tr>
                                <th scope="col" class="text-uppercase tracking-wider">Route Sector Pair</th>
                                <th scope="col" class="text-center text-uppercase tracking-wider">Distance Stage</th>
                                <th scope="col" class="text-end text-uppercase tracking-wider">Calculated Revenue Output</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topRoutes as $route)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-bold bg-dark text-white px-2 py-1 rounded small tracking-wider font-monospace" style="font-size: 0.725rem;">
                                                {{ strtoupper($route->departureAirport->iata_code) }}
                                            </span>
                                            <i class="bi bi-arrow-right text-muted small"></i>
                                            <span class="fw-bold bg-dark text-white px-2 py-1 rounded small tracking-wider font-monospace" style="font-size: 0.725rem;">
                                                {{ strtoupper($route->arrivalAirport->iata_code) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-center text-secondary font-monospace">
                                        {{ sprintf('%04d', $route->distance_miles) }} <span class="small text-muted font-sans ms-0">NM</span>
                                    </td>
                                    <td class="text-end fw-bold text-dark font-monospace">
                                        ₱{{ number_format($route->route_revenue, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted bg-light bg-opacity-50">
                                        <div class="py-3">
                                            <i class="bi bi-exclamation-circle text-secondary fs-3 d-block mb-2"></i>
                                            <span class="fw-medium text-secondary d-block">No Active Tractions Captured</span>
                                            <span class="small text-muted">Localized flight segment accounting matches standard zero track records.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection