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
                    <h5 class="card-title fw-bold mb-1 text-dark">Central Dispatch & Operational Timetable</h5>
                    <p class="text-muted small mb-0">
                        Real-time monitoring of flight scheduling, aircraft status, and network-wide operational flow.
                    </p>
                </div>
                <div class="d-flex justify-content-between gap-2">
                    <button type="button" class="btn btn-custom1 btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#scheduleFlightModal">
                        <i class="bi bi-plus-lg me-2"></i>Schedule Sector Flight
                    </button>
                    <button type="button" class="btn btn-dark btn-sm px-3 py-2">
                        <i class="bi bi-download me-1"></i> Export Report
                    </button>
                </div>
            </div>
            
            @include('admin.pages.dispatch.card')
            
        </div>
    </div>
    <div class="py-3">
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
    @include('components.alert')
    <div class="card border-slate-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-slate-100 py-3 px-4">
            <h2 class="h6 fw-bold text-slate-900 mb-0">Active Operational Timetable Matrix</h2>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Live dispatch monitoring and airframe assignment tracking.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted text-uppercase" style="font-size: 0.7rem;">
                    <tr>
                        <th class="ps-4"><a href="?sort=flight_number&dir={{ request('dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Flight Ref</a></th>
                        <th><a href="?sort=route_id&dir={{ request('dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Route Sector</a></th>
                        <th>Assigned Airframe</th>
                        <th><a href="?sort=departure_time&dir={{ request('dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Departure (UTC)</a></th>
                        <th><a href="?sort=arrival_time&dir={{ request('dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Arrival (UTC)</a></th>
                        <th>Status Stream</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($flights as $flight)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-primary font-monospace">{{ strtoupper($flight->flight_number) }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2 font-monospace">
                                <span class="fw-bold bg-slate-900 text-white px-2 py-1 rounded-2 shadow-sm" style="font-size: 0.7rem;">{{ strtoupper($flight->route->departureAirport->iata_code) }}</span>
                                <i class="bi bi-arrow-right text-slate-400"></i>
                                <span class="fw-bold bg-slate-900 text-white px-2 py-1 rounded-2 shadow-sm" style="font-size: 0.7rem;">{{ strtoupper($flight->route->arrivalAirport->iata_code) }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="d-inline-flex flex-column">
                                <span class="text-slate-800 fw-semibold" style="font-size: 0.85rem;">{{ $flight->airplane->model }}</span>
                                <span class="text-slate-400 font-monospace" style="font-size: 0.7rem;">{{ strtoupper($flight->airplane->tail_number) }}</span>
                            </div>
                        </td>
                        <td><span class="font-monospace text-slate-600 small">{{ $flight->departure_time->format('M d,y h:i') }}</span></td>
                        <td><span class="font-monospace text-slate-600 small">{{ $flight->arrival_time->format('M d,y h:i') }}</span></td>
                        <td>
                            <form action="{{ route('admin.dispatch.status', $flight->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="form-select form-select-sm fw-bold border-0" style="width: 120px; font-size: 0.7rem; background-color: #f1f5f9;">
                                    @foreach(['Scheduled', 'Delayed', 'Boarding', 'Departed', 'Landed', 'Cancelled'] as $s)
                                        <option value="{{ $s }}" {{ $flight->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="text-end pe-4">
                            <form action="{{ route('admin.dispatch.destroy', $flight->id) }}" method="POST" onsubmit="return confirm('Purge flight from dispatch?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded-2 py-1 px-3 shadow-sm" style="font-size: 0.7rem;">
                                    <i class="bi bi-trash3 me-1"></i> DELETE
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-airplane fs-2 d-block mb-2 opacity-50"></i>
                            <p class="small">No live segments initialized in the dispatch matrix.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $flights->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

@include('admin.pages.dispatch.create')
@endsection