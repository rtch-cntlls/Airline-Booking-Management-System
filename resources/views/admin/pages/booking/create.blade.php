<div class="modal fade" id="createReservationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white border-0">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="bi bi-ticket-perforated"></i> New Reservation
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="row g-0">
                <div class="col-md-4 bg-dark p-4 d-flex flex-column border-end border-secondary">
                    <h6 class="text-uppercase text-secondary fw-bold small mb-3">
                        <i class="bi bi-info-circle me-1"></i> Provisioning
                    </h6>
                    <p class="text-white small mb-0">
                        Create a new passenger reservation. Ensure the flight selection and seat assignment are synchronized with the live schedule.
                    </p>
                    <div class="mt-auto pt-4 text-primary small">
                        <i class="bi bi-shield-check"></i> System Log Active
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <form action="{{ route('admin.booking.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Operational Flight</label>
                            <select name="flight_id" id="flightSelector" class="form-select form-select-sm" required>
                                <option value="">-- Choose Live Schedule --</option>
                                @foreach($activeFlights as $f)
                                    <option value="{{ $f->id }}">
                                        {{ $f->flight_number }} | {{ $f->route->departureAirport->iata_code }} ➔ {{ $f->route->arrivalAirport->iata_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Seat Assignment</label>
                            <select name="seat_id" id="seatSelector" class="form-select form-select-sm" required disabled>
                                <option value="">-- Select flight first --</option>
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">First Name</label>
                                <input type="text" name="passenger_first_name" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Last Name</label>
                                <input type="text" name="passenger_last_name" class="form-control form-control-sm" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Passport Number</label>
                            <input type="text" name="passenger_passport_number" class="form-control form-control-sm" placeholder="e.g., A1234567">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Voucher Code</label>
                            <input type="text" name="promo_code" class="form-control form-control-sm" placeholder="e.g., FLYSKY2026">
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <button type="button" class="btn btn-dark px-3 btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-custom btn-sm px-4">
                                <i class="bi bi-check-circle me-1"></i> Confirm Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>