@extends('layout.client')

@section('title', 'Skyline Airways | Seat Selection')


@section('content')
@include('components.toast')

@php
    $occupiedLookup = array_flip($occupiedSeatIds);
    $preferredSeatId = null;

    foreach ($allSeats as $rowSeats) {
        foreach ($rowSeats as $candidate) {
            if ($candidate->class === $passengerData['class'] && ! isset($occupiedLookup[$candidate->id])) {
                $preferredSeatId = $candidate->id;
                break 2;
            }
        }
    }

    $originCode = strtoupper($flight->route?->departureAirport?->iata_code ?? '---');
    $destinationCode = strtoupper($flight->route?->arrivalAirport?->iata_code ?? '---');
    $passportNumber = strtoupper($passengerData['passenger_passport_number']);
@endphp

<main class="seat-page container-fluid px-md-5 py-4">
    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 small mb-4" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4 align-items-start">
        <div class="col-xl-8 col-lg-7">
            <section class="seat-card" aria-labelledby="seat-selection-heading">
                <div class="seat-card-header d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4 pb-3">
                    <div>
                        <div class="seat-step">Step 2 of 2</div>
                        <h1 id="seat-selection-heading" class="seat-title mb-1">Select Your Seat</h1>
                        <p class="seat-subtitle mb-0">
                            {{ strtoupper($flight->flight_number) }} &middot; {{ $originCode }} &rarr; {{ $destinationCode }}
                        </p>
                    </div>

                    <div class="seat-legend">
                        <span class="legend-item">
                            <span class="legend-swatch legend-swatch--selected" aria-hidden="true"></span>
                            Selected
                        </span>
                        <span class="legend-item">
                            <span class="legend-swatch legend-swatch--available" aria-hidden="true"></span>
                            Available
                        </span>
                        <span class="legend-item">
                            <span class="legend-swatch legend-swatch--occupied" aria-hidden="true"></span>
                            Occupied
                        </span>
                    </div>
                </div>

                <form
                    action="{{ route('client.booking.payment.process') }}"
                    method="POST"
                    id="horizontalLopaForm"
                    data-seat-form
                >
                    @csrf
                    <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                    <input type="hidden" name="passenger_first_name" value="{{ $passengerData['passenger_first_name'] }}">
                    <input type="hidden" name="passenger_last_name" value="{{ $passengerData['passenger_last_name'] }}">
                    <input type="hidden" name="passenger_passport_number" value="{{ $passengerData['passenger_passport_number'] }}">

                    <div class="cabin-scroll" role="region" aria-label="Aircraft seat map, scroll horizontally to view all rows">
                        <div class="cabin-track">
                            <div class="flight-deck-marker" aria-hidden="true">
                                <i class="bi bi-compass"></i>
                                <span>Nose</span>
                            </div>

                            <div class="cabin-rows">
                                @foreach($allSeats as $rowNumber => $seatsInRow)
                                    @php
                                        $sectionBreak = in_array((int) $rowNumber, [6, 11], true);
                                    @endphp
                                    <div class="cabin-row {{ $sectionBreak ? 'cabin-row--divider' : '' }}">
                                        <div class="row-label">
                                            Row {{ str_pad((string) $rowNumber, 2, '0', STR_PAD_LEFT) }}
                                        </div>

                                        <div class="seat-group">
                                            @foreach(['A', 'B', 'C'] as $letter)
                                                @php
                                                    $seat = $seatsInRow->firstWhere('column_letter', $letter);
                                                    $isOccupied = ! $seat || isset($occupiedLookup[$seat->id]);
                                                    $seatFare = $seat
                                                        ? round((float) $pricing['base'] * (float) ($pricing[$seat->class] ?? 1.0), 2)
                                                        : 0;
                                                    $isChecked = $seat
                                                        && ! $isOccupied
                                                        && (int) old('seat_id', $preferredSeatId) === (int) $seat->id;
                                                @endphp
                                                <div class="seat-slot">
                                                    @if($seat)
                                                        <input
                                                            type="radio"
                                                            name="seat_id"
                                                            value="{{ $seat->id }}"
                                                            id="seat_{{ $seat->id }}"
                                                            class="btn-check seat-radio"
                                                            data-seat-number="{{ $seat->seat_number }}"
                                                            data-class="{{ $seat->class }}"
                                                            data-calculated-fare="{{ $seatFare }}"
                                                            @disabled($isOccupied)
                                                            @checked($isChecked)
                                                        >
                                                        <label
                                                            class="seat-btn {{ $isOccupied ? 'seat-btn--occupied' : 'seat-btn--available' }}"
                                                            for="seat_{{ $seat->id }}"
                                                            title="{{ ucfirst($seat->class) }} · {{ $seat->seat_number }}{{ $letter === 'A' ? ' (Window)' : '' }}"
                                                        >
                                                            {{ $letter }}
                                                        </label>
                                                    @else
                                                        <div class="seat-placeholder" aria-hidden="true"></div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="aisle-label" aria-hidden="true">Aisle</div>

                                        <div class="seat-group">
                                            @foreach(['D', 'E', 'F'] as $letter)
                                                @php
                                                    $seat = $seatsInRow->firstWhere('column_letter', $letter);
                                                    $isOccupied = ! $seat || isset($occupiedLookup[$seat->id]);
                                                    $seatFare = $seat
                                                        ? round((float) $pricing['base'] * (float) ($pricing[$seat->class] ?? 1.0), 2)
                                                        : 0;
                                                    $isChecked = $seat
                                                        && ! $isOccupied
                                                        && (int) old('seat_id', $preferredSeatId) === (int) $seat->id;
                                                @endphp
                                                <div class="seat-slot">
                                                    @if($seat)
                                                        <input
                                                            type="radio"
                                                            name="seat_id"
                                                            value="{{ $seat->id }}"
                                                            id="seat_{{ $seat->id }}"
                                                            class="btn-check seat-radio"
                                                            data-seat-number="{{ $seat->seat_number }}"
                                                            data-class="{{ $seat->class }}"
                                                            data-calculated-fare="{{ $seatFare }}"
                                                            @disabled($isOccupied)
                                                            @checked($isChecked)
                                                        >
                                                        <label
                                                            class="seat-btn {{ $isOccupied ? 'seat-btn--occupied' : 'seat-btn--available' }}"
                                                            for="seat_{{ $seat->id }}"
                                                            title="{{ ucfirst($seat->class) }} · {{ $seat->seat_number }}{{ $letter === 'F' ? ' (Window)' : '' }}"
                                                        >
                                                            {{ $letter }}
                                                        </label>
                                                    @else
                                                        <div class="seat-placeholder" aria-hidden="true"></div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="promo-field mt-4">
                        <label for="promoCodeInput" class="promo-label">Promo Code (Optional)</label>
                        <input
                            type="text"
                            id="promoCodeInput"
                            name="promo_code"
                            value="{{ old('promo_code') }}"
                            maxlength="32"
                            pattern="[A-Za-z0-9_-]+"
                            class="form-control promo-input text-uppercase"
                            placeholder="e.g. FLY2026"
                        >
                    </div>
                </form>
            </section>
        </div>

        <aside class="col-xl-4 col-lg-5">
            <div class="ledger-card">
                <div class="ledger-header pb-3 mb-4">
                    <h2 class="ledger-title mb-0">Booking Summary</h2>
                    <span class="ledger-subtitle">Live fare calculation</span>
                </div>

                <div class="mb-4">
                    <div class="ledger-caption">Passenger</div>
                    <div class="passenger-name">
                        {{ $passengerData['passenger_last_name'] }}, {{ $passengerData['passenger_first_name'] }}
                    </div>
                    <div class="passport-chip mt-1">
                        Passport {{ $passportNumber }}
                    </div>
                </div>

                <div class="seat-summary-box mb-4">
                    <div class="ledger-caption">Selected Seat</div>
                    <div class="d-flex align-items-center justify-content-between mt-1">
                        <span class="selected-seat-value" id="ledgerSeatNumber">--</span>
                        <span class="cabin-badge" id="ledgerClassBadge">
                            {{ ucfirst((string) $passengerData['class']) }} Class
                        </span>
                    </div>
                </div>

                <div class="ledger-specs mb-4">
                    <div class="spec-row">
                        <span>Aircraft</span>
                        <strong>{{ $flight->airplane?->model ?? 'Airbus A320' }}</strong>
                    </div>
                    <div class="spec-row">
                        <span>Route</span>
                        <strong>{{ $originCode }} &rarr; {{ $destinationCode }}</strong>
                    </div>
                </div>

                <div class="ledger-total pt-3">
                    <div class="d-flex align-items-baseline justify-content-between mb-3">
                        <span class="total-label">Estimated total</span>
                        <span class="total-value">
                            ₱<span id="ledgerPriceView">{{ number_format((float) $passengerData['final_price'], 2) }}</span>
                        </span>
                    </div>

                    <button
                        type="submit"
                        form="horizontalLopaForm"
                        id="submitBookingBtn"
                        class="confirm-booking-btn"
                    >
                        <span>Confirm &amp; Issue Itinerary</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </aside>
    </div>
</main>

@push('scripts')
    <script src="{{ asset('scripts/client/seat-selection.js') }}" defer></script>
@endpush
@endsection
