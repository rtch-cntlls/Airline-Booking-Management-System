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
                    <h5 class="card-title fw-bold mb-1 text-dark">Network Performance Metrics</h5>
                    <p class="text-muted small mb-0">
                        Real-time tracking of flight throughput, schedule adherence, and active network disruptions.
                    </p>
                </div>
                <div class="text-end d-none d-md-block">
                    <button type="button" class="btn btn-dark btn-sm px-3 py-2">
                        <i class="bi bi-file-earmark-bar-graph me-1"></i> Generate Analysis
                    </button>
                </div>
            </div>
            
            @include('admin.pages.dashboard.includes.card2')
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

    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
            <h2 class="h6 fw-bold text-dark mb-0">Route Sector Corridors Overview</h2>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Real-time breakdown of aggregate flight paths and operational health scores.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr class="text-uppercase" style="font-size: 0.7rem;">
                        <th style="width: 32%;"><a href="?p_sort=departureAirport.iata_code&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Flight Path Sector</a></th>
                        <th style="width: 18%;"><a href="?p_sort=aggregate_flights&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Network Volume</a></th>
                        <th style="width: 15%;"><a href="?p_sort=delayed_flights&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Delayed</a></th>
                        <th style="width: 15%;"><a href="?p_sort=cancelled_flights&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Cancelled</a></th>
                        <th style="width: 20%;" class="text-end"><a href="?p_sort=reliability&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Reliability (NRI)</a></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routePerformance as $rp)
                        @php 
                            $badgeStyle = $rp->reliability < 75 ? 'bg-danger-subtle text-danger border-danger-subtle' : 
                                         ($rp->reliability < 90 ? 'bg-warning-subtle text-warning border-warning-subtle' : 'bg-success-subtle text-success border-success-subtle');
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-bold bg-dark text-white px-2 py-0 rounded font-monospace" style="font-size: 0.725rem;">{{ strtoupper($rp->departureAirport->iata_code) }}</span>
                                    <i class="bi bi-arrow-right text-muted"></i>
                                    <span class="fw-bold bg-dark text-white px-2 py-0 rounded font-monospace" style="font-size: 0.725rem;">{{ strtoupper($rp->arrivalAirport->iata_code) }}</span>
                                </div>
                                <div class="text-muted font-sans" style="font-size: 0.75rem;">{{ $rp->departureAirport->city }} to {{ $rp->arrivalAirport->city }}</div>
                            </td>
                            <td class="fw-semibold text-dark font-monospace">{{ sprintf('%03d', $rp->aggregate_flights) }} <span class="text-muted fw-normal font-sans ms-0" style="font-size: 0.7rem;">Legs</span></td>
                            <td><span class="font-monospace {{ $rp->delayed_flights > 0 ? 'text-warning fw-bold' : 'text-muted opacity-50' }}">{{ sprintf('%02d', $rp->delayed_flights) }}</span></td>
                            <td><span class="font-monospace {{ $rp->cancelled_flights > 0 ? 'text-danger fw-bold' : 'text-muted opacity-50' }}">{{ sprintf('%02d', $rp->cancelled_flights) }}</span></td>
                            <td class="text-end">
                                <span class="badge border px-2 py-1 rounded-2 font-monospace fw-bold {{ $badgeStyle }}" style="font-size: 0.75rem;">{{ number_format($rp->reliability, 1) }}%</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center justify-content-center text-muted">
                                    <i class="bi bi-radar fs-1 mb-2 opacity-50"></i>
                                    <h6 class="fw-bold text-secondary">No Active Telemetry</h6>
                                    <p class="small mb-0">There are currently no flight paths or active route corridors to display.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
                {{ $routePerformance->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection