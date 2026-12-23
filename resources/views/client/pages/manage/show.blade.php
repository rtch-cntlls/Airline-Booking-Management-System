@extends('layout.client')

@section('title', 'Skyline Airways | Itinerary #' . $booking->booking_reference)

@section('content')
<main class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 p-3 shadow-sm small mb-4 d-flex align-items-center">
            <i class="bi bi-check-circle-fill text-success fs-5 me-2"></i> <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-4 p-3 shadow-sm small mb-4">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-1 rounded-pill small text-uppercase tracking-wider">Itinerary Details</span>
                <h2 class="fw-bold text-dark tracking-tight mb-0">Booking Reference: <span class="text-primary font-monospace">{{ $booking->booking_reference }}</span></h2>
            </div>
            <div class="text-md-end">
                <span class="text-muted small d-block">Booking Status</span>
                @php
                    $statusColors = [
                        'confirmed' => 'bg-success text-success',
                        'pending'   => 'bg-warning text-dark',
                        'cancelled' => 'bg-danger text-danger',
                        'refunded'  => 'bg-secondary text-secondary'
                    ];
                @endphp
                <span class="badge {{ $statusColors[$booking->status] ?? 'bg-light text-dark' }} bg-opacity-10 px-4 py-2 rounded-pill small fw-bold text-uppercase border">
                    {{ $booking->status }}
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">

            @forelse($booking->tickets->groupBy('flight_id') as $flightId => $tickets)
                @php
                    $flight = $tickets->first()?->flight;
                    $route = $flight?->route;
                    $duration = (int) ($route?->estimated_duration_minutes ?? 0);
                @endphp

                <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                        <div>
                            <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-plane-departure text-muted me-2"></i>Flight Segment</h5>
                            <span class="text-muted small">Aircraft: {{ $flight?->airplane?->model ?? 'TBD' }} (Tail: {{ $flight?->airplane?->tail_number ?? 'N/A' }})</span>
                        </div>
                        <span class="text-dark fw-bold bg-light px-3 py-1 rounded-3 small font-monospace">
                            {{ $flight?->flight_number ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="bg-light p-4 rounded-4 mb-4">
                        <div class="row align-items-center text-center text-md-start">
                            <div class="col-md-4">
                                <h2 class="fw-black text-dark tracking-tighter mb-0">{{ $route?->departureAirport?->iata_code ?? '---' }}</h2>
                                <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $route?->departureAirport?->city ?? 'Unknown' }}</h6>
                                <span class="text-muted small">{{ $flight?->departure_time?->format('h:i A, M d Y') ?? 'TBD' }}</span>
                            </div>

                            <div class="col-md-4 my-3 my-md-0 text-center">
                                <span class="text-muted small d-block mb-1">{{ intdiv($duration, 60) }}h {{ $duration % 60 }}m Duration</span>
                                <div class="position-relative border-top w-70 mx-auto">
                                    <i class="fa-solid fa-plane position-absolute top-50 start-50 translate-middle text-secondary opacity-50 bg-light px-2" style="font-size: 0.8rem;"></i>
                                </div>
                                <span class="text-muted small d-block mt-1">{{ number_format((int) ($route?->distance_miles ?? 0)) }} mi</span>
                            </div>

                            <div class="col-md-4 text-md-end">
                                <h2 class="fw-black text-dark tracking-tighter mb-0">{{ $route?->arrivalAirport?->iata_code ?? '---' }}</h2>
                                <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $route?->arrivalAirport?->city ?? 'Unknown' }}</h6>
                                <span class="text-muted small">{{ $flight?->arrival_time?->format('h:i A, M d Y') ?? 'TBD' }}</span>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-users text-muted me-2"></i>Assigned Passengers & Manifest</h6>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <thead class="bg-light rounded-3">
                                <tr>
                                    <th class="text-secondary small fw-bold text-uppercase py-2 ps-3">Passenger Name</th>
                                    <th class="text-secondary small fw-bold text-uppercase py-2">Passport Ref</th>
                                    <th class="text-secondary small fw-bold text-uppercase py-2">Class Tier</th>
                                    <th class="text-secondary small fw-bold text-uppercase py-2 pe-3 text-end">Seat Assignment</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tickets as $ticket)
                                    <tr class="border-bottom-dashed">
                                        <td class="py-3 ps-3">
                                            <strong class="text-dark d-block">{{ $ticket->passenger_last_name }}, {{ $ticket->passenger_first_name }}</strong>
                                        </td>
                                        <td class="py-3 text-muted small font-monospace">
                                            {{ $ticket->passenger_passport_number ?? 'N/A' }}
                                        </td>
                                        <td class="py-3">
                                            <span class="badge bg-dark bg-opacity-10 text-dark text-uppercase small px-2 py-1">
                                                {{ $ticket->seat?->class ?? 'economy' }}
                                            </span>
                                        </td>
                                        <td class="py-3 pe-3 text-end">
                                            <span class="badge bg-primary text-white font-monospace px-3 py-1.5 rounded-2">
                                                {{ $ticket->seat?->seat_number ?? 'Unassigned' }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="card border-0 p-4 rounded-4 shadow-sm bg-white mb-4 text-center text-muted small">
                    No active flight segments are attached to this booking.
                </div>
            @endforelse
        </div>

        <div class="col-lg-4">
            @php
                $totalPrice = (float) $booking->total_price;
                $promo = $booking->promoCode;
                $discountAmount = 0.0;

                if ($promo) {
                    if ($promo->type === 'percentage') {
                        $rate = min(0.99, max(0.0, (float) $promo->value / 100));
                        $discountAmount = $totalPrice > 0 ? round(($totalPrice / (1 - $rate)) - $totalPrice, 2) : 0.0;
                    } else {
                        $discountAmount = (float) $promo->value;
                    }
                }

                $baseValue = $totalPrice + $discountAmount;
            @endphp

            <div class="card border-0 p-4 rounded-4 shadow-sm bg-white mb-4">
                <h5 class="fw-bold text-dark mb-3">Fare Manifest Breakdown</h5>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Base Value Tickets</span>
                    <strong class="text-dark font-monospace">₱{{ number_format($baseValue, 2) }}</strong>
                </div>

                @if($promo)
                    <div class="d-flex justify-content-between align-items-center mb-2 text-success">
                        <span class="small">Promo Campaign Code ({{ $promo->code }})</span>
                        <span class="font-monospace">-[₱{{ number_format($discountAmount, 2) }}]</span>
                    </div>
                @endif

                <hr class="my-2 opacity-10">

                <div class="d-flex justify-content-between align-items-center mb-0">
                    <span class="fw-bold text-dark small">Total Collected Funds</span>
                    <h4 class="fw-bold text-primary font-monospace mb-0">₱{{ number_format($totalPrice, 2) }}</h4>
                </div>
            </div>

            <div class="card border-0 p-4 rounded-4 shadow-sm bg-white mb-4">
                <h5 class="fw-bold text-dark mb-3">Flight Controls</h5>

                @if($booking->status === 'confirmed')
                    <a href="{{ route('client.manage.seat.modify', $booking->booking_reference) }}" class="btn btn-outline-dark w-100 rounded-pill mb-2 btn-sm py-2 fw-medium text-decoration-none d-block text-center">
                        <i class="fa-solid fa-chair me-2 small"></i> Modify Seat Map Matrix
                    </a>

                    <a href="{{ route('client.manage.date.change', $booking->booking_reference) }}" class="btn btn-outline-dark w-100 rounded-pill mb-4 btn-sm py-2 fw-medium text-decoration-none d-block text-center">
                        <i class="fa-solid fa-repeat me-2 small"></i> Change Flight Date
                    </a>

                    <form action="{{ route('client.manage.cancel', $booking->booking_reference) }}" method="POST" onsubmit="if (!confirm('Warning: Confirm complete flight reservation cancellation? This instantly releases your assigned cabin coordinates back to public system inventory.')) return false; this.querySelector('button[type=submit]').disabled = true;">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger w-100 text-decoration-none small fw-bold">
                            Cancel Entire Journey
                        </button>
                    </form>
                @else
                    <div class="alert alert-secondary border-0 rounded-3 small text-center mb-0 text-muted">
                        This reservation itinerary cannot be altered or modified in its current state.
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>
@endsection
