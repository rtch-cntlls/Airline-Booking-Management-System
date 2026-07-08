@extends('layout.admin')

@section('content')
<div>
    <div class="card border-0 overflow-hidden position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(rgba(255, 255, 255, 0.319), rgba(255,255,255,0.9)), url('{{ asset('images/bg-image.avif') }}'); background-size: cover; background-position: center; z-index: 0;">
        </div>
    
        <div class="card-body position-relative" style="z-index: 1;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="card-title fw-bold mb-1 text-dark">Reservation Lifecycle Audit</h5>
                    <p class="text-muted small mb-0">
                        Monitoring active booking states, transactional integrity, and administrative override logs.
                    </p>
                </div>
                <div class="text-end d-none d-md-block">
                    <button type="button" class="btn btn-custom1 btn-sm px-3 py-2 text-white" data-bs-toggle="modal" data-bs-target="#createReservationModal">
                        <i class="bi bi-plus-lg me-2"></i>Process Manual Booking
                    </button>
                    <button type="button" class="btn btn-dark btn-sm px-3 py-2 text-white">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Manifests
                    </button>
                </div>
            </div>
            
            @include('admin.pages.booking.card')
            
        </div>
    </div>
    <div class="py-4">
        <form action="{{ route('admin.booking.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-slate-400">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by reference, name, or flight..." class="form-control border-start-0 ps-0 font-sans text-dark">
                </div>
            </div>
   
            <div class="col-12 col-md-3">
                <select name="status" class="form-select font-sans rounded-3 border-slate-200 text-slate-700 py-2">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>
    
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm px-4 py-2 rounded-3 fw-semibold font-sans">Filter Parameters</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.booking.index') }}" class="btn btn-slate-light btn-sm px-3 py-2 rounded-3 fw-semibold font-sans d-inline-flex align-items-center">Reset</a>
                @endif
            </div>
        </form>
    </div>
    @include('components.alert')
    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
            <h2 class="h6 fw-bold text-dark mb-0">Reservation Log Matrix</h2>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Full audit trail of PNR records, manifest composition, and fiscal status.</p>
        </div>
    
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr class="text-uppercase text-muted" style="font-size: 0.7rem;">
                        <th class="ps-3"><a href="?s=booking_reference&d={{ request('d') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">PNR</a></th>
                        <th>Manifest Data</th>
                        <th>Flight Routing</th>
                        <th class="text-center"><a href="?s=total_price&d={{ request('d') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Gross Fare</a></th>
                        <th class="text-center"><a href="?s=status&d={{ request('d') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Status</a></th>
                        <th class="text-end pe-3">Audit Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        @php $firstTicket = $booking->tickets->first(); @endphp
                        <tr>
                            <td class="ps-3">
                                <span class="fw-bold bg-dark text-white px-2 py-1 rounded font-monospace" style="font-size: 0.75rem;">
                                    {{ strtoupper($booking->booking_reference) }}
                                </span>
                                @if($booking->overrides->count() > 0)
                                    <div class="text-danger mt-1" style="font-size: 0.6rem;">
                                        <i class="bi bi-exclamation-triangle-fill"></i> {{ $booking->overrides->count() }} OVERRIDE(S)
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold text-dark" style="font-size: 0.85rem;">
                                    {{ $firstTicket ? $firstTicket->passenger_first_name . ' ' . $firstTicket->passenger_last_name : 'N/A' }}
                                </div>
                                <div class="text-muted" style="font-size: 0.7rem;">
                                    PAX: {{ $booking->tickets->count() }} | PPT: {{ $firstTicket ? strtoupper($firstTicket->passenger_passport_number) : '---' }}
                                </div>
                            </td>
                            <td>
                                @if($firstTicket && $firstTicket->flight)
                                    <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $firstTicket->flight->flight_number }}</div>
                                    <div class="text-muted font-monospace" style="font-size: 0.65rem;">
                                        {{ $firstTicket->flight->route->departureAirport->iata_code }} 
                                        <i class="bi bi-arrow-right"></i> 
                                        {{ $firstTicket->flight->route->arrivalAirport->iata_code }}
                                    </div>
                                @else
                                    <span class="text-muted fst-italic" style="font-size: 0.75rem;">Unassigned</span>
                                @endif
                            </td>
                            <td class="text-center fw-bold text-dark font-monospace">₱{{ number_format($booking->total_price, 2) }}</td>
                            <td class="text-center">
                                <span class="badge border px-2 py-1 rounded-2 font-monospace fw-bold 
                                    {{ $booking->status === 'confirmed' ? 'bg-success-subtle text-success border-success-subtle' : 
                                      ($booking->status === 'pending' ? 'bg-warning-subtle text-warning border-warning-subtle' : 'bg-light text-muted border-light') }}" 
                                    style="font-size: 0.7rem;">{{ strtoupper($booking->status) }}</span>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.booking.show', $booking->id) }}" 
                                   class="btn btn-sm btn-primary rounded-2 py-1 px-3 shadow-sm" 
                                   style="font-size: 0.7rem;">
                                    VIEW LOG
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-database-slash d-block fs-2 mb-2"></i> No active reservation logs found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $bookings->appends(request()->query())->links('pagination::bootstrap-5') }}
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


