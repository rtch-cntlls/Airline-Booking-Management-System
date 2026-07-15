@extends('layout.client')
@section('title', 'Skyline Airways | Relocate Seat Node Layout')
@section('content')

<style>
    .horizontal-fuselage-scroll { overflow-x: auto; white-space: nowrap; padding-bottom: 1.5rem; }
    .seat-node-box { position: relative; width: 48px; height: 48px; display: inline-block; }
    .seat-node-box .btn { width: 100%; height: 100%; padding: 0; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; }
    .btn-check:checked + .btn-outline-dark { background-color: #212529 !important; color: #fff !important; border-color: #212529 !important; }
</style>
@include('components.toast')
<main class="container my-5 py-4">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white">
                <h4 class="fw-bold text-dark mb-1">Modify Cabin Seating Matrix</h4>
                <p class="text-muted small mb-4">Moving between structural tier classes will adjust your ticket invoice pricing automatically.</p>

                <form action="{{ route('client.manage.seat.update', $booking->booking_reference) }}" method="POST" id="seatUpdateForm">
                    @csrf
                    <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">

                    <div class="horizontal-fuselage-scroll border rounded-4 bg-light p-4 mb-4">
                        <div class="d-flex gap-3 align-items-center">
                            @foreach($allSeats as $rowNumber => $seatsInRow)
                                <div class="d-flex flex-column gap-2 text-center">
                                    <div class="font-monospace text-muted small fw-bold mb-1">R-{{ str_pad($rowNumber, 2, '0', STR_PAD_LEFT) }}</div>
                                    
                                    <div class="d-flex flex-column gap-1">
                                        @foreach(['A', 'B', 'C'] as $letter)
                                            @php 
                                                $seat = $seatsInRow->firstWhere('column_letter', $letter);
                                                $isOccupied = $seat ? in_array($seat->id, $occupiedSeatIds) : true;
                                            @endphp
                                            <div class="seat-node-box">
                                                @if($seat)
                                                    <input type="radio" name="seat_id" value="{{ $seat->id }}" id="seat_{{ $seat->id }}" 
                                                           class="btn-check lopa-modifier-node" 
                                                           data-seat-number="{{ $seat->seat_number }}"
                                                           data-class="{{ $seat->class }}"
                                                           data-fare="{{ ($pricing['base'] * $pricing[$seat->class]) - ($booking->promoCode ? $booking->promoCode->value : 0) }}"
                                                           {{ $isOccupied ? 'disabled' : '' }} 
                                                           {{ $ticket->seat_id == $seat->id ? 'checked' : '' }}>
                                                    <label class="btn @if($isOccupied) btn-secondary opacity-25 border-0 @else btn-outline-dark bg-white @endif font-monospace fw-bold rounded-2" for="seat_{{ $seat->id }}">{{ $letter }}</label>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="bg-secondary bg-opacity-10 py-0.5 rounded-1 small font-monospace text-muted" style="font-size:0.5rem">AISLE</div>

                                    <div class="d-flex flex-column gap-1">
                                        @foreach(['D', 'E', 'F'] as $letter)
                                            @php 
                                                $seat = $seatsInRow->firstWhere('column_letter', $letter);
                                                $isOccupied = $seat ? in_array($seat->id, $occupiedSeatIds) : true;
                                            @endphp
                                            <div class="seat-node-box">
                                                @if($seat)
                                                    <input type="radio" name="seat_id" value="{{ $seat->id }}" id="seat_{{ $seat->id }}" 
                                                           class="btn-check lopa-modifier-node" 
                                                           data-seat-number="{{ $seat->seat_number }}"
                                                           data-class="{{ $seat->class }}"
                                                           data-fare="{{ ($pricing['base'] * $pricing[$seat->class]) - ($booking->promoCode ? $booking->promoCode->value : 0) }}"
                                                           {{ $isOccupied ? 'disabled' : '' }} 
                                                           {{ $ticket->seat_id == $seat->id ? 'checked' : '' }}>
                                                    <label class="btn @if($isOccupied) btn-secondary opacity-25 border-0 @else btn-outline-dark bg-white @endif font-monospace fw-bold rounded-2" for="seat_{{ $seat->id }}">{{ $letter }}</label>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark rounded-pill px-5 py-2.5 fw-medium">Confirm Modifications</button>
                        <a href="{{ route('client.manage.show', $booking->booking_reference) }}" class="btn btn-light border rounded-pill px-4 py-2.5 text-muted">Discard</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 p-4 rounded-4 shadow-sm bg-white position-sticky h-auto" style="top: 2rem;">
                <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">Calculated Adjustments</h5>
                
                <div class="mb-4 bg-light p-3 rounded-3 border">
                    <span class="text-muted d-block font-monospace text-uppercase mb-1" style="font-size: 0.65rem;">Selected Target</span>
                    <div class="d-flex align-items-center justify-content-between">
                        <h3 class="fw-bold font-monospace text-dark mb-0" id="previewSeatNumber">--</h3>
                        <span id="previewClassBadge" class="badge bg-dark text-white rounded-pill px-3 py-1 text-uppercase small">--</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-end pt-2">
                    <span class="text-muted small fw-bold text-uppercase">New Adjusted Total:</span>
                    <h3 class="fw-black text-primary mb-0 font-monospace">₱<span id="previewPriceView">0.00</span></h3>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const nodes = document.querySelectorAll('.lopa-modifier-node');
    const seatView = document.getElementById('previewSeatNumber');
    const badgeView = document.getElementById('previewClassBadge');
    const priceView = document.getElementById('previewPriceView');

    function refreshSummary(input) {
        if (!input) return;
        const targetFare = parseFloat(input.getAttribute('data-fare'));
        const classTier = input.getAttribute('data-class');
        const seatNum = input.getAttribute('data-seat-number');

        seatView.textContent = seatNum;
        priceView.textContent = targetFare.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        badgeView.textContent = classTier;
        
        badgeView.className = "badge rounded-pill px-3 py-1 text-uppercase small " + 
            (classTier === 'first' ? 'bg-dark text-white' : (classTier === 'business' ? 'bg-secondary text-white' : 'bg-light text-dark border'));
    }

    nodes.forEach(radio => {
        radio.addEventListener('change', function() { if(this.checked) refreshSummary(this); });
    });

    // Initialize display values on view load
    const activeChecked = document.querySelector('.lopa-modifier-node:checked');
    if (activeChecked) refreshSummary(activeChecked);
});
</script>
@endsection