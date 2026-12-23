@extends('layout.client')
@section('title', 'Skyline Airways | Horizontal Cabin Seat Selection')
@section('content')

<style>
    .horizontal-fuselage-scroll {
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: thin;
        scrollbar-color: rgba(33, 37, 41, 0.3) transparent;
        padding-bottom: 1.5rem;
    }
    .horizontal-fuselage-scroll::-webkit-scrollbar {
        height: 6px;
    }
    .horizontal-fuselage-scroll::-webkit-scrollbar-thumb {
        background-color: rgba(33, 37, 41, 0.2);
        border-radius: 10px;
    }
    .cabin-section-divider {
        border-left: 2px dashed rgba(33, 37, 41, 0.15);
        padding-left: 1.5rem;
        margin-left: 0.5rem;
    }
    .seat-node-box {
        position: relative;
        width: 48px;
        height: 48px;
        display: inline-block;
    }
    .seat-node-box .btn {
        width: 100%;
        height: 100%;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .btn-check:checked + .btn-outline-dark {
        background-color: #212529 !important;
        color: #ffffff !important;
        border-color: #212529 !important;
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .nose-cone-cap {
        background: linear-gradient(90deg, rgba(33,37,41,0.03) 0%, rgba(33,37,41,0.0) 100%);
        border-left: 4px solid #212529;
        border-radius: 24px 0 0 24px;
        width: 80px;
    }
</style>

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
@endphp

<main class="container-fluid px-md-5 py-3">
    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-4 shadow-sm small mb-4">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-xl-8 col-lg-7">
            <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white">

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-5 gap-3 bg-light p-3 rounded-3 border">
                    <div class="d-flex align-items-center gap-3 small text-muted">
                        <div><span class="d-inline-block rounded-2 bg-dark" style="width: 14px; height: 14px; vertical-align: middle;"></span> Selection</div>
                        <div><span class="d-inline-block rounded-2 bg-white border border-2" style="width: 14px; height: 14px; vertical-align: middle;"></span> Vacant</div>
                        <div><span class="d-inline-block rounded-2 bg-secondary opacity-25" style="width: 14px; height: 14px; vertical-align: middle;"></span> Occupied</div>
                    </div>
                    <div class="font-monospace text-uppercase tracking-wider text-secondary small fw-bold">
                        <i class="fa-solid fa-arrows-left-right me-1"></i> Swipe/Scroll Horizontally to explore rows
                    </div>
                </div>

                <form action="{{ route('client.booking.payment.process') }}" method="POST" id="horizontalLopaForm" onsubmit="document.getElementById('submitBookingBtn').disabled = true;">
                    @csrf
                    <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                    <input type="hidden" name="passenger_first_name" value="{{ $passengerData['passenger_first_name'] }}">
                    <input type="hidden" name="passenger_last_name" value="{{ $passengerData['passenger_last_name'] }}">
                    <input type="hidden" name="passenger_passport_number" value="{{ $passengerData['passenger_passport_number'] }}">

                    <div class="horizontal-fuselage-scroll border rounded-4 bg-light p-4">
                        <div class="d-flex align-items-stretch" style="min-width: 1400px;">

                            <div class="nose-cone-cap d-flex flex-column justify-content-center text-center text-muted font-monospace p-2 me-3 small">
                                <i class="fa-solid fa-headset mb-2"></i>
                                <span class="fw-bold text-uppercase" style="font-size:0.6rem; letter-spacing:0.1em;">FLT DECK</span>
                            </div>

                            <div class="d-flex gap-3 align-items-center">
                                @foreach($allSeats as $rowNumber => $seatsInRow)
                                    <div class="d-flex flex-column gap-2 text-center position-relative @if($rowNumber == 6 || $rowNumber == 11) cabin-section-divider @endif">

                                        <div class="font-monospace text-muted fw-black mb-2 pb-1 border-bottom border-2 text-center" style="font-size: 0.7rem;">
                                            ROW {{ str_pad((string) $rowNumber, 2, '0', STR_PAD_LEFT) }}
                                        </div>

                                        <div class="d-flex flex-column gap-2">
                                            @foreach(['A', 'B', 'C'] as $letter)
                                                @php
                                                    $seat = $seatsInRow->firstWhere('column_letter', $letter);
                                                    $isOccupied = ! $seat || isset($occupiedLookup[$seat->id]);
                                                    $seatFare = $seat ? round((float) $pricing['base'] * (float) ($pricing[$seat->class] ?? 1.0), 2) : 0;
                                                @endphp
                                                <div class="seat-node-box">
                                                    @if($seat)
                                                        <input type="radio"
                                                               name="seat_id"
                                                               value="{{ $seat->id }}"
                                                               id="seat_{{ $seat->id }}"
                                                               class="btn-check dynamic-lopa-node"
                                                               data-seat-number="{{ $seat->seat_number }}"
                                                               data-class="{{ $seat->class }}"
                                                               data-calculated-fare="{{ $seatFare }}"
                                                               {{ $isOccupied ? 'disabled' : '' }}
                                                               {{ (! $isOccupied && (int) old('seat_id', $preferredSeatId) === (int) $seat->id) ? 'checked' : '' }}>

                                                        <label class="btn @if($isOccupied) btn-secondary opacity-25 border-0 @else btn-outline-dark bg-white @endif font-monospace fw-bold rounded-3"
                                                               for="seat_{{ $seat->id }}"
                                                               title="{{ ucfirst($seat->class) }} Class - {{ $seat->seat_number }}{{ $letter === 'A' ? ' (Window)' : '' }}">
                                                            {{ $letter }}
                                                        </label>
                                                    @else
                                                        <div class="w-100 h-100 bg-secondary opacity-10 rounded-3"></div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="py-2 my-1 bg-secondary bg-opacity-10 rounded-2 text-muted font-monospace text-uppercase fw-bold" style="font-size: 0.55rem; letter-spacing: 2px;">
                                            AISLE
                                        </div>

                                        <div class="d-flex flex-column gap-2">
                                            @foreach(['D', 'E', 'F'] as $letter)
                                                @php
                                                    $seat = $seatsInRow->firstWhere('column_letter', $letter);
                                                    $isOccupied = ! $seat || isset($occupiedLookup[$seat->id]);
                                                    $seatFare = $seat ? round((float) $pricing['base'] * (float) ($pricing[$seat->class] ?? 1.0), 2) : 0;
                                                @endphp
                                                <div class="seat-node-box">
                                                    @if($seat)
                                                        <input type="radio"
                                                               name="seat_id"
                                                               value="{{ $seat->id }}"
                                                               id="seat_{{ $seat->id }}"
                                                               class="btn-check dynamic-lopa-node"
                                                               data-seat-number="{{ $seat->seat_number }}"
                                                               data-class="{{ $seat->class }}"
                                                               data-calculated-fare="{{ $seatFare }}"
                                                               {{ $isOccupied ? 'disabled' : '' }}
                                                               {{ (! $isOccupied && (int) old('seat_id', $preferredSeatId) === (int) $seat->id) ? 'checked' : '' }}>

                                                        <label class="btn @if($isOccupied) btn-secondary opacity-25 border-0 @else btn-outline-dark bg-white @endif font-monospace fw-bold rounded-3"
                                                               for="seat_{{ $seat->id }}"
                                                               title="{{ ucfirst($seat->class) }} Class - {{ $seat->seat_number }}{{ $letter === 'F' ? ' (Window)' : '' }}">
                                                            {{ $letter }}
                                                        </label>
                                                    @else
                                                        <div class="w-100 h-100 bg-secondary opacity-10 rounded-3"></div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>

                                    </div>
                                @endforeach
                            </div>

                        </div>
                    </div>

                    <div class="mt-4 pt-2 text-start max-w-sm">
                        <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Promotional Value Add Token</label>
                        <input type="text"
                               name="promo_code"
                               value="{{ old('promo_code') }}"
                               maxlength="32"
                               pattern="[A-Za-z0-9_-]+"
                               class="form-control bg-light border-0 px-3 py-2.5 rounded-3 text-dark font-monospace tracking-widest text-uppercase"
                               placeholder="Enter coupon token...">
                    </div>
                </form>
            </div>
        </div>

        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white h-100 d-flex flex-column justify-content-between position-sticky" style="top: 2rem;">
                <div>
                    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">Live Ledger Calculation</h5>

                    <div class="mb-4">
                        <span class="text-muted d-block font-monospace text-uppercase mb-1" style="font-size: 0.65rem;">Assigned Passenger</span>
                        <strong class="text-uppercase d-block mb-1 text-dark">{{ $passengerData['passenger_last_name'] }}, {{ $passengerData['passenger_first_name'] }}</strong>
                        <span class="badge bg-light text-dark border font-monospace px-2.5 py-1 text-uppercase small">Passport: {{ strtoupper($passengerData['passenger_passport_number']) }}</span>
                    </div>

                    <div class="mb-4 bg-light p-3 rounded-3 border border-opacity-50">
                        <span class="text-muted d-block font-monospace text-uppercase mb-1" style="font-size: 0.65rem;">Selected Coordinates</span>
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="fw-bold font-monospace text-dark mb-0" id="ledgerSeatNumber">--</h4>
                            <span id="ledgerClassBadge" class="badge bg-dark text-white rounded-pill px-3 py-1.5 text-uppercase small" style="font-size: 0.7rem;">
                                {{ $passengerData['class'] }}
                            </span>
                        </div>
                    </div>

                    <div class="small text-muted border-top pt-3 mt-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Equipment Model:</span>
                            <strong class="text-dark">{{ $flight->airplane?->model ?? 'Aircraft TBD' }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Route Payload:</span>
                            <strong class="text-dark">{{ $flight->route?->departureAirport?->iata_code ?? '---' }} &rarr; {{ $flight->route?->arrivalAirport?->iata_code ?? '---' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="border-top pt-4 mt-5">
                    <div class="d-flex justify-content-between align-items-end mb-4">
                        <span class="text-muted small fw-bold text-uppercase pb-1">Total Fare:</span>
                        <h2 class="fw-black text-dark mb-0 font-monospace tracking-tight">₱<span id="ledgerPriceView">{{ number_format((float) $passengerData['final_price'], 2) }}</span></h2>
                    </div>

                    <button type="submit" form="horizontalLopaForm" id="submitBookingBtn" class="btn btn-dark w-100 rounded-pill py-3 fw-bold tracking-wide shadow-sm">
                        Confirm &amp; Issue Itinerary <i class="fa-solid fa-arrow-right ms-2 fs-6"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const radioNodes = document.querySelectorAll('.dynamic-lopa-node');
    const viewPrice = document.getElementById('ledgerPriceView');
    const textSeatView = document.getElementById('ledgerSeatNumber');
    const elementClassBadge = document.getElementById('ledgerClassBadge');

    function syncLedger(inputElement) {
        if (!inputElement) return;

        const fare = parseFloat(inputElement.getAttribute('data-calculated-fare') || '0');
        const cabinClass = inputElement.getAttribute('data-class') || 'economy';
        const seatNo = inputElement.getAttribute('data-seat-number') || '--';

        viewPrice.textContent = fare.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        textSeatView.textContent = seatNo;

        elementClassBadge.textContent = cabinClass + ' class';
        elementClassBadge.className = 'badge rounded-pill px-3 py-1.5 text-uppercase small ' +
            (cabinClass === 'first' ? 'bg-dark text-white' : (cabinClass === 'business' ? 'bg-secondary text-white' : 'bg-light text-dark border'));
    }

    radioNodes.forEach(radio => {
        radio.addEventListener('change', function () {
            if (this.checked) syncLedger(this);
        });
    });

    const initialChecked = document.querySelector('.dynamic-lopa-node:checked');
    if (initialChecked) {
        syncLedger(initialChecked);
    }
});
</script>
@endsection
