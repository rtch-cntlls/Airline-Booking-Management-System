<div class="modal fade" id="createReservationModal" tabindex="-1" aria-labelledby="createReservationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 bg-white booking-modal-content">
            <div class="modal-header border-0 px-4 pt-4 pb-3">
                <div class="d-flex align-items-start gap-3">
                    <div>
                        <h5 class="modal-title fw-semibold text-dark mb-0" id="createReservationModalLabel">
                            Process Manual Booking
                        </h5>
                        <p class="text-secondary small mb-0">
                            Assign a passenger, live flight sector, and available seat.
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.booking.store') }}" method="POST" novalidate>
                @csrf

                <div class="modal-body px-4 py-2 d-flex flex-column gap-3">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 small py-2 px-3 mb-0 booking-modal-alert" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="booking-modal-section">
                        <div class="booking-modal-section-title">Flight &amp; Seat</div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="flightSelector" class="form-label small fw-medium text-dark mb-1">
                                    Operational Flight
                                </label>
                                <select
                                    name="flight_id"
                                    id="flightSelector"
                                    data-seats-url-template="{{ route('admin.booking.seats', ['flight' => '__ID__']) }}"
                                    class="form-select form-select-sm booking-modal-input @error('flight_id') is-invalid @enderror"
                                    required
                                >

                                    <option value="">Choose an active flight</option>
                                    @foreach($activeFlights as $f)
                                        <option
                                            value="{{ $f->id }}"
                                            @selected((string) old('flight_id') === (string) $f->id)
                                        >
                                            {{ strtoupper($f->flight_number) }} ·
                                            {{ strtoupper($f->route->departureAirport->iata_code ?? '---') }}
                                            &rarr;
                                            {{ strtoupper($f->route->arrivalAirport->iata_code ?? '---') }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('flight_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="seatSelector" class="form-label small fw-medium text-dark mb-1">
                                    Seat Assignment
                                </label>
                                <select
                                    name="seat_id"
                                    id="seatSelector"
                                    data-selected-seat="{{ old('seat_id') }}"
                                    class="form-select form-select-sm booking-modal-input @error('seat_id') is-invalid @enderror"
                                    required
                                    disabled
                                >
                                    <option value="">Select a flight first</option>
                                </select>
                                @error('seat_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="booking-modal-section">
                        <div class="booking-modal-section-title">Passenger Details</div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="passengerFirstName" class="form-label small fw-medium text-dark mb-1">
                                    First Name
                                </label>
                                <input
                                    type="text"
                                    id="passengerFirstName"
                                    name="passenger_first_name"
                                    value="{{ old('passenger_first_name') }}"
                                    class="form-control form-control-sm booking-modal-input @error('passenger_first_name') is-invalid @enderror"
                                    placeholder="Camille"
                                    required
                                >
                                @error('passenger_first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="passengerLastName" class="form-label small fw-medium text-dark mb-1">
                                    Last Name
                                </label>
                                <input
                                    type="text"
                                    id="passengerLastName"
                                    name="passenger_last_name"
                                    value="{{ old('passenger_last_name') }}"
                                    class="form-control form-control-sm booking-modal-input @error('passenger_last_name') is-invalid @enderror"
                                    placeholder="Santos"
                                    required
                                >
                                @error('passenger_last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="passengerPassport" class="form-label small fw-medium text-dark mb-1">
                                    Passport Number
                                </label>
                                <input
                                    type="text"
                                    id="passengerPassport"
                                    name="passenger_passport_number"
                                    value="{{ old('passenger_passport_number') }}"
                                    class="form-control form-control-sm text-uppercase booking-modal-input @error('passenger_passport_number') is-invalid @enderror"
                                    placeholder="P1234567A"
                                >
                                @error('passenger_passport_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="promoCodeInput" class="form-label small fw-medium text-dark mb-1">
                                    Voucher Code
                                </label>
                                <input
                                    type="text"
                                    id="promoCodeInput"
                                    name="promo_code"
                                    value="{{ old('promo_code') }}"
                                    class="form-control form-control-sm text-uppercase booking-modal-input @error('promo_code') is-invalid @enderror"
                                    placeholder="SKYLINE26"
                                >
                                @error('promo_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pt-3 pb-4 d-flex justify-content-between align-items-center">
                    <span class="text-secondary small">Confirmed immediately on save</span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm px-3 py-2" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-sm btn-dark px-4 py-2 rounded-3">
                            Confirm Booking
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
