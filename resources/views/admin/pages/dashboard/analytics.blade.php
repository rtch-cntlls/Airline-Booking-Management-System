@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">

    <div class="card border-0 overflow-hidden position-relative bg-light">
        <div class="card-body position-relative" style="z-index: 1;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="card-title fw-bold mb-1 text-dark">Executive Operational Summary</h5>
                    <p class="text-muted small mb-0">
                        Overview of real-time flight bookings, financial liquidations, and current operational flow.
                    </p>
                </div>
                <div class="text-end d-none d-md-block">
                    <a href="{{ route('admin.analytics.export', request()->query()) }}" class="btn btn-dark btn-sm px-3 py-2">
                        <i class="bi bi-download me-1"></i> Export Report
                    </a>
                </div>
            </div>
            
            <div class="row g-3 mb-2">
                @foreach($summaryCards as $card)
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card rounded-2 border-0 shadow-sm h-100 bg-white overflow-hidden">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 0.05em;">
                                    {{ $card['title'] }}
                                </span>
                                <span class="badge rounded-pill" style="background-color: {{ $card['style']['bg'] }}; color: {{ $card['style']['text'] }}; font-size: 0.6rem;">
                                    {{ $card['badge'] }}
                                </span>
                            </div>
            
                            <div class="d-flex align-items-baseline justify-content-between">
                                <h3 class="h3 fw-bolder mb-0" style="color: {{ $card['style']['text'] }}">{{ $card['value'] }}</h3>
                                <span class="px-2 py-1 rounded-2 small fw-bold {{ $card['growth'] >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}" 
                                      style="font-size: 0.75rem;">
                                    <i class="bi {{ $card['growth'] >= 0 ? 'bi-graph-up-arrow' : 'bi-graph-down-arrow' }} me-1"></i>
                                    {{ number_format(abs($card['growth']), 1) }}%
                                </span>
                            </div>
                            
                            <p class="text-muted mt-2 mb-0" style="font-size: 0.65rem;">Compared to previous week</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div>
                <form method="GET" action="{{ url()->current() }}" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="small fw-bold text-muted">Start Date</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date', now()->subDays(30)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="small fw-bold text-muted">End Date</label>
                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date', now()->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-custom1 btn-sm py-2 w-50">Apply Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12 col-xl-6">
            <div class="card border-0 rounded-2 shadow-sm bg-white overflow-hidden">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                    <h6 class="fw-bold text-dark mb-1">Cabin Yield Distribution</h6>
                    <p class="text-muted small mb-0" style="font-size: 0.75rem;">
                        Analytical breakdown of revenue performance per cabin class.
                    </p>
                </div>
            
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted" style="font-size: 0.70rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-4"><a href="?sort=class&dir={{ request('dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Cabin</a></th>
                                <th class="text-center"><a href="?sort=tickets_issued&dir={{ request('dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Issued</a></th>
                                <th class="text-end"><a href="?sort=gross_sales&dir={{ request('dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Revenue</a></th>
                                <th class="text-end pe-4"><a href="?sort=average_yield&dir={{ request('dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Yield Index</a></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($yieldByClass as $yield)
                            <tr>
                                <td class="ps-4">
                                    <span class="d-block fw-bold text-dark">{{ ucfirst($yield->class) }}</span>
                                    <small class="text-muted d-block" style="font-size: 0.65rem;">Configured Capacity</small>
                                </td>
                                <td class="text-center font-monospace text-dark fw-medium">{{ number_format($yield->tickets_issued) }}</td>
                                <td class="text-end font-monospace">₱{{ number_format($yield->gross_sales, 0) }}</td>
                                <td class="text-end pe-4" style="width: 150px;">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <span class="font-monospace fw-bold" style="color: #142fb7;">{{ number_format($yield->average_yield, 0) }}</span>
                                        <div class="progress flex-grow-1" style="height: 4px; max-width: 60px;">
                                            <div class="progress-bar" style="width: 75%; background-color: #142fb7;"></div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-airplane fs-5 d-block mb-2 opacity-50"></i>
                                        <p class="mb-0 fw-medium small">No Yield Data Available</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 py-3">
                    {{ $yieldByClass->appends(request()->query())->links() }}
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
            <div class="card border-0 rounded-2 shadow-sm bg-white overflow-hidden">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 px-4">
                    <h6 class=" fw-bold text-dark mb-1">High-Yield Route Sectors</h6>
                    <p class="text-muted small mb-0" style="font-size: 0.75rem;">
                        Comparative analysis of route efficiency and revenue generation.
                    </p>
                </div>
            
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted" style="font-size: 0.70rem; text-transform: uppercase;">
                            <tr>
                                <th class="ps-4">
                                    <a href="?r_sort=departure_airport_id&r_dir={{ request('r_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Sector Pair</a>
                                </th>
                                <th class="text-center">
                                    <a href="?r_sort=distance_miles&r_dir={{ request('r_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Dist. (nm)</a>
                                </th>
                                <th class="text-end">
                                    <a href="?r_sort=yield_per_mile&r_dir={{ request('r_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Yield/mi</a>
                                </th>
                                <th class="text-end pe-4">
                                    <a href="?r_sort=route_revenue&r_dir={{ request('r_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Revenue</a>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topRoutes as $route)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <span class="fw-bold text-dark">{{ $route->departureAirport->iata_code }}</span>
                                        <i class="bi bi-arrow-right mx-2 text-primary"></i>
                                        <span class="fw-bold text-dark">{{ $route->arrivalAirport->iata_code }}</span>
                                    </div>
                                    <small class="text-muted d-block" style="font-size: 0.65rem;">{{ $route->departureAirport->city }} → {{ $route->arrivalAirport->city }}</small>
                                </td>
                                <td class="text-center font-monospace text-muted">{{ number_format($route->distance_miles) }}</td>
                                <td class="text-end font-monospace text-success fw-bold">₱{{ number_format($route->yield_per_mile, 1) }}</td>
                                <td class="text-end pe-4 fw-bold text-dark font-monospace">₱{{ number_format($route->route_revenue, 0) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="py-3 text-muted">
                                        <i class="bi bi-airplane-engines fs-2 d-block mb-2 opacity-50"></i>
                                        <p class="m-0 fw-medium small">No Route Data Available</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-0 py-3">
                    {{ $topRoutes->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection