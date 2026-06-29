@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="position-relative overflow-hidden rounded-4 p-4 border border-slate-200 station-hero-banner">
        <div class="position-absolute top-0 end-0 opacity-10 translate-middle-y translate-middle-x station-hero-icon">
            <i class="bi bi-terminal-split"></i>
        </div>
        <div class="row align-items-center g-3 position-relative z-1">
            <div class="col-12 col-md-8 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 text-uppercase font-monospace tracking-widest px-2 py-1 real-time-badge">
                        Operational Data Stream
                    </span>
                    <span class="text-slate-400 small font-monospace">v3.1_Live</span>
                </div>
                <h1 class="h3 fw-bold text-white mb-1 tracking-tight">Reservation Log & Manifest Terminal</h1>
                <p class="text-slate-400 mb-0 small font-sans opacity-90">Review commercial ticket entries, audit passenger metrics, and process immediate manual administrative reservations.</p>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <button type="button" class="btn btn-action-glow btn-sm font-sans fw-semibold rounded-3 px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#createReservationModal">
                    <i class="bi bi-plus-lg me-2"></i>Process Manual Booking
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-modern-success d-flex align-items-center p-3 mb-4 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase alert-title-tracking">System Confirmation</strong>
                <div class="small font-sans mt-1">{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-modern-danger d-flex align-items-center p-3 mb-4 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase alert-title-tracking">Execution Error</strong>
                <div class="small font-sans mt-1">{{ $errors->first() }}</div>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="py-4">
        <form action="{{ route('admin.booking.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-slate-400"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by reference, name, or flight..." class="form-control border-start-0 ps-0 font-sans text-dark">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <select name="status" class="form-select form-select-sm font-sans text-dark shadow-none border-slate-200">
                    <option value="">-- ALL SYSTEMIC STATUSES --</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>PENDING</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>CONFIRMED</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>CANCELLED</option>
                    <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>REFUNDED</option>
                </select>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm px-4 py-2 rounded-3 fw-semibold font-sans">Filter Data</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.booking.index') }}" class="btn btn-slate-light btn-sm px-3 py-2 rounded-3 fw-semibold font-sans">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card border-slate-200 rounded-4 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-slate-100 py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div class="header-indicator-pill-dark rounded-pill"></div>
                <h2 class="h6 fw-bold text-slate-900 mb-0 font-sans">Reservation Log Matrix</h2>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 core-sector-table">
                <thead>
                    <tr>
                        <th>PNR RECORD</th>
                        <th>OPERATIONAL FLIGHT</th>
                        <th>PASSENGER MANIFEST SPEC</th>
                        <th class="text-center">GROSS FARE</th>
                        <th class="text-center">STATUS</th>
                        <th class="text-end">AUDIT</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        @php $firstTicket = $booking->tickets->first(); @endphp
                        <tr>
                            <td><span class="fw-bold bg-slate-900 text-white px-2 py-1 rounded-2 font-monospace table-cell-ref">{{ strtoupper($booking->booking_reference) }}</span></td>
                            <td>
                                @if($firstTicket && $firstTicket->flight)
                                    <div class="fw-semibold text-slate-900">{{ $firstTicket->flight->flight_number }}</div>
                                    <div class="text-slate-400 font-monospace" style="font-size: 0.65rem;">{{ $firstTicket->flight->route->departureAirport->iata_code }} &rarr; {{ $firstTicket->flight->route->arrivalAirport->iata_code }}</div>
                                @else
                                    <span class="text-slate-400 font-monospace">[UNASSIGNED]</span>
                                @endif
                            </td>
                            <td>
                                @if($firstTicket)
                                    <div class="fw-semibold text-slate-900">{{ $firstTicket->passenger_last_name }}, {{ $firstTicket->passenger_first_name }}</div>
                                    <div class="text-slate-500 font-monospace" style="font-size: 0.68rem;">PPT: {{ strtoupper($firstTicket->passenger_passport_number) }}</div>
                                @else
                                    <span class="text-slate-400 font-monospace">[EMPTY_MANIFEST]</span>
                                @endif
                            </td>
                            <td class="text-center fw-bold text-slate-900">${{ number_format($booking->total_price, 2) }}</td>
                            <td class="text-center">
                                <span class="badge {{ $booking->status === 'confirmed' ? 'bg-success bg-opacity-10 text-success' : 'bg-slate-100 text-slate-600' }} rounded-pill px-2 py-1 font-monospace" style="font-size: 0.65rem;">
                                    {{ strtoupper($booking->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.booking.show', $booking->id) }}" class="btn btn-sm btn-outline-dark rounded-2 py-0 px-2 font-monospace" style="font-size: 0.7rem;">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-slate-400">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="bg-slate-50 border-top border-slate-100 p-3 d-flex justify-content-between align-items-center">
            <div class="text-slate-400 font-monospace" style="font-size: 0.68rem;">DATASTREAM ACCESS: SYSTEM_OK</div>
            @if($bookings->hasPages())
                <div class="custom-pagination-wrapper font-sans">
                    {{ $bookings->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@include('admin.pages.booking.create')
<script>
    document.getElementById('flightSelector').addEventListener('change', function() {
        const flightId = this.value;
        const seatSelector = document.getElementById('seatSelector');
        
        if(!flightId) {
            seatSelector.innerHTML = '<option value="">-- Select active flight payload first --</option>';
            seatSelector.disabled = true;
            return;
        }
        
        seatSelector.innerHTML = '<option value="">POLING SEATING MATRIX GRID RECORDS...</option>';
        seatSelector.disabled = true;
        
        fetch(`/admin/flights/${flightId}/seats-json`)
            .then(response => response.json())
            .then(data => {
                seatSelector.innerHTML = '<option value="">-- CHOOSE AUTHORIZED ASSIGNED CELL NODE --</option>';
                if(data.length === 0) {
                    seatSelector.innerHTML = '<option value="">[ZERO_CELLS_FREE]: FLIGHT CAPACITY COMPLETE</option>';
                    return;
                }
                data.forEach(seat => {
                    const option = document.createElement('option');
                    option.value = seat.id;
                    option.textContent = `ROW NODE ${seat.seat_number} [ZONE: ${seat.class.toUpperCase()}]`;
                    seatSelector.appendChild(option);
                });
                seatSelector.disabled = false;
            })
            .catch(error => {
                seatSelector.innerHTML = '<option value="">[ERR]: CELL TELEMETRY INITIALIZATION EXCEPTION</option>';
                console.error('System validation polling structural failure:', error);
            });
    });
    </script>
@endsection