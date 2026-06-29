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