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
    <div class="row mt-3">
        <div class="col-12 col-xl-6">
            <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
                <div class="card-header bg-white border-bottom-0 py-3 px-4 d-flex align-items-center">
                    <div style="width: 4px; height: 20px; background-color: #2fa8d0;" class="me-3 rounded-pill"></div>
                    <h2 class="h6 fw-bold text-dark mb-0">Cabin Yield Distribution</h2>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light text-muted" style="font-size: 0.70rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-4">Cabin</th>
                                <th class="text-center">Issued</th>
                                <th class="text-end">Revenue</th>
                                <th class="text-end pe-4">Yield Index</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($yieldByClass as $yield)
                            <tr>
                                <td class="ps-4">
                                    <span class="d-block fw-bold text-dark">{{ ucfirst($yield->class) }}</span>
                                    <small class="text-muted d-block" style="font-size: 0.65rem;">Configured Capacity</small>
                                </td>
                                <td class="text-center font-monospace text-dark fw-medium">{{ number_format($yield->tickets_issued) }}</td>
                                <td class="text-end font-monospace">₱{{ number_format($yield->gross_sales, 0) }}</td>
                                <td class="text-end pe-4" style="width: 120px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="font-monospace fw-bold" style="color: #2fd080;">{{ number_format($yield->average_yield, 0) }}</span>
                                        <div class="progress flex-grow-1" style="height: 4px;">
                                            <div class="progress-bar" style="width: 75%; background-color: #2fd080;"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-6">
            @include('admin.pages.dashboard.chart.cabin')
        </div>
        <div class="col-12 col-xl-12">
            @include('admin.pages.dashboard.chart.revenue')
        </div>
        <div class="col-12 col-xl-6">
            @include('admin.pages.dashboard.chart.route')
        </div>
        <div class="col-12 col-xl-6">
            <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
                <div class="card-header bg-white border-bottom-0 py-3 px-4 d-flex align-items-center">
                    <div style="width: 4px; height: 20px; background-color: #2fa8d0;" class="me-3 rounded-pill"></div>
                    <h2 class="h6 fw-bold text-dark mb-0">High-Yield Route Sectors</h2>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light text-muted" style="font-size: 0.70rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-4">Sector Pair</th>
                                <th class="text-center">Distance</th>
                                <th class="text-end pe-4">Segment Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topRoutes as $route)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <span class="fw-bold text-dark">{{ $route->departureAirport->iata_code }}</span>
                                        <i class="bi bi-dot mx-1 text-muted"></i>
                                        <span class="fw-bold text-dark">{{ $route->arrivalAirport->iata_code }}</span>
                                    </div>
                                    <small class="text-muted" style="font-size: 0.65rem;">{{ $route->departureAirport->city }} to {{ $route->arrivalAirport->city }}</small>
                                </td>
                                <td class="text-center font-monospace text-muted">{{ $route->distance_miles }} nm</td>
                                <td class="text-end pe-4 fw-bold text-dark font-monospace">₱{{ number_format($route->route_revenue, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection