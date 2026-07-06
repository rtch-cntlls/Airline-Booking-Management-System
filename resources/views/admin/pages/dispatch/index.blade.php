@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="position-relative overflow-hidden rounded-4 mb-4 p-4 border border-slate-200" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
        <div class="position-absolute top-0 end-0 opacity-10 translate-middle-y translate-middle-x" style="font-size: 8rem; color: #38bdf8;">
            <i class="bi bi-airplane-engines-fill"></i>
        </div>
        <div class="row align-items-center g-3 position-relative z-1">
            <div class="col-12 col-md-8 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 text-uppercase font-monospace tracking-widest px-2 py-1" style="font-size: 0.65rem;">
                        Live Telemetry Stream
                    </span>
                </div>
                <h1 class="h3 fw-bold text-white mb-1 tracking-tight">Central Dispatch & Operational Timetable</h1>
                <p class="text-slate-400 mb-0 small font-sans opacity-90">Manage fleet utilization matrices, track sector paths, and review individual flight capacity configurations.</p>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <button type="button" class="btn btn-action-glow btn-sm font-sans fw-semibold rounded-3 px-4 py-2.5 shadow-sm" data-bs-toggle="modal" data-bs-target="#scheduleFlightModal">
                    <i class="bi bi-plus-lg me-2"></i>Schedule Sector Flight
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-modern-success d-flex align-items-center p-3 mb-4 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase alert-title-tracking">System Confirmation</strong>
                <div class="small font-sans mt-0">{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="alert alert-modern-danger d-flex align-items-center p-3 mb-4 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase alert-title-tracking">Telemetry Exception</strong>
                <div class="small font-sans mt-0">
                    {{ session('error') ?? 'Validation errors encountered during flight telemetry compilation. Please verify inputted routes and asset parameters.' }}
                </div>
                @if($errors->any())
                    <ul class="mb-0 mt-1 ps-3 font-sans small text-opacity-75">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="row g-3 mb-4">
        @foreach($summaryCards as $card)
        <div class="col-12 col-sm-6 col-md-4 col-xl-2">
            <div class="card rounded-4 border-0 shadow-sm h-100 bg-white overflow-hidden position-relative" 
                 style="border-bottom: 4px solid #2fa8d0 !important;">
                
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="text-uppercase fw-bold text-muted" style="font-size: 0.6rem; letter-spacing: 0.05em;">
                            {{ $card['title'] }}
                        </span>
                    </div>
    
                    <div class="d-flex align-items-end justify-content-between">
                        <h3 class="h4 fw-bolder mb-0" style="color: #1e293b;">{{ $card['value'] }}</h3>
                        <span class="px-1 rounded-2 small fw-bold {{ $card['growth'] >= 0 ? 'text-success' : 'text-danger' }}" 
                              style="font-size: 0.7rem; background: rgba(0,0,0,0.03);">
                            <i class="bi {{ $card['growth'] >= 0 ? 'bi-graph-up-arrow' : 'bi-graph-down-arrow' }}"></i>
                            {{ number_format(abs($card['growth']), 0) }}%
                        </span>
                    </div>
                    <p class="text-muted mt-1 mb-0" style="font-size: 0.6rem;">vs. last week</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mb-4">
        <form action="{{ route('admin.dispatch.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group search-input-group shadow-sm">
                    <span class="input-group-text bg-white border-end-0 text-slate-400 border-slate-200">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Search flight number..." 
                           class="form-control border-start-0 ps-0 font-sans text-dark border-slate-200">
                </div>
            </div>
    
            <div class="col-12 col-md-3">
                <select name="status" class="form-select rounded-3 border-slate-200 font-sans shadow-sm">
                    <option value="">All Flight Statuses</option>
                    @foreach(['Scheduled', 'Delayed', 'Boarding', 'Departed', 'Landed', 'Cancelled'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                            {{ $s }}
                        </option>
                    @endforeach
                </select>
            </div>
    
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm px-4 py-2 rounded-3 fw-semibold font-sans shadow-sm">
                    Apply Filters
                </button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.dispatch.index') }}" 
                       class="btn btn-outline-secondary btn-sm px-3 py-2 rounded-3 fw-semibold font-sans d-inline-flex align-items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>
    <div class="card border-slate-200 rounded-4 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-slate-100 py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div class="header-indicator-pill-dark rounded-pill"></div>
                <h2 class="h6 fw-bold text-slate-900 mb-0 font-sans">Active Operational Timetable Matrix</h2>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 core-sector-table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 12%;">Flight Ref</th>
                        <th scope="col" style="width: 18%;">Route Sector</th>
                        <th scope="col" style="width: 25%;">Assigned Airframe Asset</th>
                        <th scope="col" style="width: 15%;">Departure (UTC)</th>
                        <th scope="col" style="width: 15%;">Arrival (UTC)</th>
                        <th scope="col" style="width: 10%;">Status Stream</th>
                        <th scope="col" style="width: 5%;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($flights as $flight)
                        @php
                            $statusColors = [
                                'Scheduled' => 'status-pill-scheduled',
                                'Delayed'   => 'status-pill-delayed',
                                'Boarding'  => 'status-pill-boarding',
                                'Departed'  => 'status-pill-departed',
                                'Landed'    => 'status-pill-landed',
                                'Cancelled' => 'status-pill-cancelled'
                            ];
                            $currColorClass = $statusColors[$flight->status] ?? 'bg-light text-dark';
                        @endphp
                        <tr>
                            <td>
                                <span class="fw-bold text-primary tracking-wide font-monospace table-cell-ref">
                                    {{ strtoupper($flight->flight_number) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 font-monospace table-cell-sector">
                                    <span class="fw-bold bg-slate-900 text-white px-2 py-1 rounded-2 shadow-sm">
                                        {{ strtoupper($flight->route->departureAirport->iata_code) }}
                                    </span>
                                    <i class="bi bi-arrow-right text-slate-300 fs-6"></i>
                                    <span class="fw-bold bg-slate-900 text-white px-2 py-1 rounded-2 shadow-sm">
                                        {{ strtoupper($flight->route->arrivalAirport->iata_code) }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="d-inline-flex flex-column">
                                    <span class="text-slate-800 fw-semibold table-cell-asset-model">{{ $flight->airplane->model }}</span>
                                    <span class="text-slate-400 font-monospace table-cell-asset-tail">{{ strtoupper($flight->airplane->tail_number) }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="text-slate-700 font-monospace table-cell-time text-nowrap">
                                    {{ $flight->departure_time->format('Y-m-d H:i') }}
                                </div>
                            </td>
                            <td>
                                <div class="text-slate-700 font-monospace table-cell-time text-nowrap">
                                    {{ $flight->arrival_time->format('Y-m-d H:i') }}
                                </div>
                            </td>
                            <td>
                                <form action="{{ route('admin.dispatch.status', $flight->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <div class="custom-select-wrapper">
                                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm fw-semibold rounded-2 text-uppercase font-monospace custom-status-dropdown {{ $currColorClass }}">
                                            @foreach(['Scheduled', 'Delayed', 'Boarding', 'Departed', 'Landed', 'Cancelled'] as $status)
                                                <option value="{{ $status }}" {{ $flight->status === $status ? 'selected' : '' }} class="bg-white text-dark fw-normal">
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </form>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end align-items-center">
                                    <form action="{{ route('admin.dispatch.destroy', $flight->id) }}" method="POST" onsubmit="return confirm('CRITICAL WARNING: Purging this flight tracking record instantly resets all systemic check-ins, manifesting matrices, and passenger load records. Continue?');" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-action-delete px-2 py-1 rounded-2 d-inline-flex align-items-center justify-content-center" title="Purge Record">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted bg-slate-50 bg-opacity-40">
                                <div class="py-4">
                                    <i class="bi bi-cone-striped text-slate-300 fs-1 d-block mb-3"></i>
                                    <span class="fw-semibold text-slate-600 d-block mb-1 font-sans">No Active Schedules Mapped</span>
                                    <span class="small text-slate-400 font-sans">No live segments are currently initialized within this operational dispatch matrix cycle.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-slate-50 border-top border-slate-100 p-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-2 text-slate-400 font-monospace dashboard-footer-text">
                <span class="position-relative d-flex" style="width: 6px; height: 6px;">
                    <span class="relative inline-flex rounded-full bg-success" style="width: 6px; height: 6px;"></span>
                </span>
                TELEMETRY STATUS: LIVE CONNECTED <span class="text-slate-300">|</span> ACTIVE SECTORS RECORDED: {{ count($flights) }}
            </div>
            @if(method_exists($flights, 'links'))
                <div class="custom-pagination-wrapper">
                    {{ $flights->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>

@include('admin.pages.dispatch.create')
@endsection