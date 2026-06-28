@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3 mb-2 border-bottom border-secondary-subtle gap-3">
        <div>
            <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 tracking-tight">
                <i class="bi bi-terminal-split text-secondary"></i>
                Reservation Log Console & Manifest Terminal
            </h1>
            <p class="text-secondary mb-0 small" style="font-size: 0.825rem;">Review commercial ticket entries, audit passenger metrics records, and process immediate manual administrative reservations.</p>
        </div>
        <div>
            <button type="button" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold rounded-1 px-3 tracking-wide text-xs py-2 shadow-xs" data-bs-toggle="modal" data-bs-target="#createReservationModal">
                <i class="bi bi-plus-square-fill me-1.5 text-secondary"></i> [F2] Process Manual Booking
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 border border-success-subtle bg-success-subtle text-success-emphasis rounded-1 font-monospace text-xs mb-4 shadow-xs" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> [SYS_OK]: {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="p-3 border border-danger-subtle bg-danger-subtle text-danger-emphasis rounded-1 font-monospace text-xs mb-4 shadow-xs" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> [SYS_ERR]: {{ $errors->first() }}
        </div>
    @endif

    <div class="py-4">
        <form action="{{ route('admin.booking.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted font-monospace text-xs"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="QUERY REFERENCE, MANIFEST NAME, OR FLIGHT REF..." class="form-control form-control-sm border-start-0 ps-0 text-xs font-monospace text-uppercase" style="letter-spacing: 0.02em;">
                </div>
            </div>
            <div class="col-12 col-md-4">
                <select name="status" class="form-select form-select-sm font-monospace text-xs text-uppercase border-light-subtle">
                    <option value="">-- ALL SYSTEMIC STATUSES --</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>[PENDING]</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>[CONFIRMED]</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>[CANCELLED]</option>
                    <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>[REFUNDED]</option>
                </select>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm px-3 font-monospace text-uppercase fw-bold text-xs">Filter</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.booking.index') }}" class="btn btn-link text-secondary text-decoration-none font-monospace text-uppercase text-xs align-self-center px-1">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                    <tr>
                        <th style="width: 15%; padding: 10px 16px;">PNR RECORD</th>
                        <th style="width: 20%; padding: 10px 16px;">OPERATIONAL FLIGHT</th>
                        <th style="width: 25%; padding: 10px 16px;">PASSENGER MANIFEST SPEC</th>
                        <th style="width: 15%; padding: 10px 16px;" class="text-center">GROSS FARE</th>
                        <th style="width: 10%; padding: 10px 16px;" class="text-center">STATUS</th>
                        <th style="width: 15%; padding: 10px 16px;" class="text-end">AUDIT DIRECTIVES</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-dark">
                    @forelse($bookings as $booking)
                        @php $firstTicket = $booking->tickets->first(); @endphp
                        <tr class="transaction-row">
                            <td style="padding: 12px 16px;">
                                <span class="fw-bold text-primary tracking-wide" style="font-size: 0.75rem;">
                                    {{ strtoupper($booking->booking_reference) }}
                                </span>
                            </td>
                            <td style="padding: 12px 16px;">
                                @if($firstTicket && $firstTicket->flight)
                                    <div class="fw-bold text-dark">{{ $firstTicket->flight->flight_number }}</div>
                                    <span class="text-muted d-block font-mono" style="font-size: 0.68rem;">
                                        {{ $firstTicket->flight->route->departureAirport->iata_code }} &rarr; {{ $firstTicket->flight->route->arrivalAirport->iata_code }}
                                    </span>
                                @else
                                    <span class="text-muted">[UNASSIGNED]</span>
                                @endif
                            </td>
                            <td style="padding: 12px 16px;" class="font-sans">
                                @if($firstTicket)
                                    <div class="text-dark fw-bold text-uppercase" style="font-size: 0.725rem;">{{ $firstTicket->passenger_last_name }}, {{ $firstTicket->passenger_first_name }}</div>
                                    <span class="text-muted font-monospace" style="font-size: 0.68rem;">PPT: {{ strtoupper($firstTicket->passenger_passport_number) ?? 'N/A' }}</span>
                                @else
                                    <span class="text-muted font-monospace">[EMPTY_MANIFEST]</span>
                                @endif
                            </td>
                            <td style="padding: 12px 16px;" class="text-center text-dark fw-bold">
                                ${{ number_format($booking->total_price, 2) }}
                            </td>
                            <td style="padding: 12px 16px;" class="text-center">
                                <span class="badge @if($booking->status==='confirmed') bg-success-subtle text-success border border-success-subtle @elseif($booking->status==='pending') bg-warning-subtle text-warning border border-warning-subtle @else bg-light text-muted border @endif px-2 py-1 rounded font-monospace text-xs" style="font-size: 0.65rem;">
                                    {{ strtoupper($booking->status) }}
                                </span>
                            </td>
                            <td style="padding: 12px 16px;">
                                <div class="d-flex justify-content-end align-items-center gap-2">
                                    <span class="text-muted me-2" style="font-size: 0.68rem;">{{ $booking->created_at->format('Y-m-d H:i') }}</span>
                                    <a href="{{ route('admin.booking.show', $booking->id) }}" class="btn btn-link p-0 text-primary text-uppercase fw-bold text-decoration-none" style="font-size: 0.68rem;">[AUDIT]</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted text-uppercase font-monospace text-xs" style="background-color: #fafafa;">
                                <i class="bi bi-slash-square d-block mb-2 text-secondary fs-4"></i>
                                [NO_RECORDS_FOUND]: Zero validated transaction logs matches active datastream parameters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="border-top border-light-subtle p-3 bg-light d-flex justify-content-end align-items-center font-sans text-xs">
                {{ $bookings->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

<div class="modal fade" id="createReservationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <form action="{{ route('admin.booking.store') }}" method="POST" class="modal-content border border-secondary rounded-2 shadow-sm font-monospace text-xs overflow-hidden">
            @csrf
            <div class="modal-header bg-dark text-white py-2.5 px-3">
                <h5 class="modal-title fw-bold text-uppercase h6 font-monospace d-flex align-items-center gap-2" style="font-size: 0.75rem; letter-spacing: 0.02em;">
                    <i class="bi bi-terminal-plus text-secondary"></i> Administrative Reservation Provisioning
                </h5>
                <button type="button" class="btn-close btn-close-white" style="font-size: 0.65rem;" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 d-flex flex-column gap-3 bg-white text-dark">
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Operational Flight Instance</label>
                    <select name="flight_id" id="flightSelector" class="form-select form-select-sm border-light-subtle rounded-1 font-monospace text-xs text-uppercase" required>
                        <option value="">-- Choose Live Infrastructure Schedule --</option>
                        @foreach($activeFlights as $f)
                            <option value="{{ $f->id }}">
                                {{ $f->flight_number }} // {{ $f->route->departureAirport->iata_code }} &rarr; {{ $f->route->arrivalAirport->iata_code }} ({{ $f->departure_time->format('M d, H:i') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Available Seat Matrix Assignment</label>
                    <select name="seat_id" id="seatSelector" class="form-select form-select-sm border-light-subtle rounded-1 font-monospace text-xs text-uppercase" required disabled>
                        <option value="">-- Select active flight payload first --</option>
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Passenger First Name</label>
                        <input type="text" name="passenger_first_name" class="form-control form-control-sm border-light-subtle rounded-1 text-uppercase font-sans fw-bold" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Passenger Last Name</label>
                        <input type="text" name="passenger_last_name" class="form-control form-control-sm border-light-subtle rounded-1 text-uppercase font-sans fw-bold" required>
                    </div>
                </div>
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Passport Identity Identification Document</label>
                    <input type="text" name="passenger_passport_number" class="form-control form-control-sm border-light-subtle rounded-1 font-monospace text-uppercase" placeholder="e.g. A1234567">
                </div>
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Systemic Campaign Voucher Code</label>
                    <input type="text" name="promo_code" class="form-control form-control-sm border-light-subtle rounded-1 font-monospace text-uppercase" placeholder="e.g. FLYSKY2026">
                </div>
            </div>
            <div class="modal-footer border-top border-light-subtle bg-light py-2 px-3">
                <button type="button" class="btn btn-secondary btn-sm font-monospace text-uppercase fw-bold text-xs" data-bs-dismiss="modal">[Esc] Close</button>
                <button type="submit" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold text-xs">[F8] Commit Transaction Log</button>
            </div>
        </form>
    </div>
</div>

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.725rem !important; }
.transaction-row:hover { background-color: rgba(0, 0, 0, 0.015) !important; }
.font-sans { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; }

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: #ccc; border-radius: 2px; }
::-webkit-scrollbar-thumb:hover { background: #999; }
</style>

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