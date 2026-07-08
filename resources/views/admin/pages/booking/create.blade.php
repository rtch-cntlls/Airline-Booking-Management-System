<div class="modal fade" id="createReservationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-none overflow-hidden" style="background: #f8f9fa;">
            <div class="row g-0">
                <div class="col-md-4 text-white p-4 d-flex flex-column" 
                     style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('/images/bg-image.avif'); background-size: cover; background-position: center;">
                    <h5 class="fw-bold mb-3"><i class="bi bi-ticket-perforated me-2"></i>Booking</h5>
                    <p class="small text-white-50">
                        Create a new passenger reservation. Ensure seat assignment is synchronized with the live flight schedule.
                    </p>
                    <div class="mt-auto">
                        <div class="d-flex align-items-center gap-2 small">
                            <span class="badge bg-warning rounded-pill text-dark">SECURE</span>
                            <span class="text-white-50">Log Active</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                        <h6 class="text-uppercase fw-bold text-dark mb-0" style="letter-spacing: 2px; font-size: 0.75rem;">
                            Passenger Reservation
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" style="font-size: 0.5rem;"></button>
                    </div>

                    <form action="{{ route('admin.booking.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-2">
                            <div class="col-12 mb-2">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Operational Flight</label>
                                <select name="flight_id" id="flightSelector" class="form-select form-select-sm border-0 bg-light rounded-0 shadow-none" required>
                                    <option value="">Choose Flight</option>
                                    @foreach($activeFlights as $f)
                                        <option value="{{ $f->id }}">{{ $f->flight_number }} | {{ $f->route->departureAirport->iata_code }} ➔ {{ $f->route->arrivalAirport->iata_code }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Seat Assignment</label>
                                <select name="seat_id" id="seatSelector" class="form-select form-select-sm border-0 bg-light rounded-0 shadow-none" required disabled>
                                    <option value="">Select flight first</option>
                                </select>
                            </div>

                            <div class="col-6 mb-2">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">First Name</label>
                                <input type="text" name="passenger_first_name" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" required>
                            </div>
                            <div class="col-6 mb-2">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Last Name</label>
                                <input type="text" name="passenger_last_name" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" required>
                            </div>

                            <div class="col-12 mb-2">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Passport Number</label>
                                <input type="text" name="passenger_passport_number" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" placeholder="A1234567">
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Voucher Code</label>
                                <input type="text" name="promo_code" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" placeholder="FLYSKY2026">
                            </div>
                        </div>

                        <div class="d-grid mt-2">
                            <button type="submit" class="btn btn-dark btn-sm rounded-0 py-2 fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">
                                Confirm Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>