@extends('layout.client')

@section('title', 'Skyline Airways | Itinerary #' . strtoupper($booking->booking_reference))

@section('content')
@php
    $statusMap = [
        'confirmed' => ['label' => 'Confirmed', 'tone' => 'success'],
        'pending'   => ['label' => 'Pending Approval', 'tone' => 'warning'],
        'cancelled' => ['label' => 'Cancelled', 'tone' => 'danger'],
        'refunded'  => ['label' => 'Refunded', 'tone' => 'neutral'],
    ];
    $statusMeta = $statusMap[$booking->status] ?? [
        'label' => ucfirst((string) $booking->status),
        'tone'  => 'neutral',
    ];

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
    $groupedFlights = $booking->tickets->groupBy('flight_id');
@endphp

<main class="itinerary-page container py-5">
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-3 small mb-4 d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill flex-shrink-0" aria-hidden="true"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-3 small mb-4" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Header --}}
    <div class="itinerary-header d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-3">
        <div>
            <div class="itinerary-eyebrow">Itinerary</div>
            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                <h1 class="itinerary-title mb-0">Booking Reference</h1>
                <span class="reference-code">{{ strtoupper($booking->booking_reference) }}</span>
            </div>
        </div>

        <div class="text-md-end">
            <span class="status-caption d-block">Status</span>
            <span class="status-pill status-pill--{{ $statusMeta['tone'] }}">
                {{ $statusMeta['label'] }}
            </span>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <div class="col-lg-8 d-flex flex-column gap-4">
            @forelse($groupedFlights as $flightId => $tickets)
                @php
                    $flight = $tickets->first()?->flight;
                    $route = $flight?->route;
                    $origin = $route?->departureAirport;
                    $destination = $route?->arrivalAirport;
                    $duration = (int) ($route?->estimated_duration_minutes ?? 0);
                    $durationLabel = intdiv($duration, 60) . 'h ' . ($duration % 60) . 'm';
                    $departureAt = $flight?->departure_time;
                    $arrivalAt = $flight?->arrival_time;
                    $crossesDay = $departureAt && $arrivalAt && ! $arrivalAt->isSameDay($departureAt);
                @endphp

                <section class="segment-card" aria-label="Flight segment {{ $flight?->flight_number ?? $flightId }}">
                    <div class="segment-top d-flex flex-wrap justify-content-between align-items-start gap-2 pb-3 mb-4">
                        <div>
                            <h2 class="segment-heading mb-1">Flight Segment</h2>
                            <div class="aircraft-meta">
                                {{ $flight?->airplane?->model ?? 'Aircraft TBD' }}
                                @if($flight?->airplane?->tail_number)
                                    <span class="meta-sep" aria-hidden="true">&middot;</span>
                                    Tail {{ strtoupper($flight->airplane->tail_number) }}
                                @endif
                            </div>
                        </div>
                        <span class="flight-code-badge">
                            {{ strtoupper($flight?->flight_number ?? 'N/A') }}
                        </span>
                    </div>

                    <div class="route-panel mb-4">
                        <div class="route-grid">
                            <div class="route-endpoint">
                                <div class="route-iata">{{ strtoupper($origin?->iata_code ?? '---') }}</div>
                                <div class="route-city text-truncate">{{ $origin?->city ?? 'Unknown' }}</div>
                                <div class="route-time">{{ $departureAt?->format('g:i A, M d Y') ?? 'TBD' }}</div>
                            </div>

                            <div class="route-span">
                                <span class="span-duration">{{ $durationLabel }}</span>
                                <div class="span-line" aria-hidden="true">
                                    <span class="span-dot"></span>
                                    <span class="span-bar"></span>
                                    <i class="bi bi-airplane-fill span-plane"></i>
                                    <span class="span-bar"></span>
                                    <span class="span-dot"></span>
                                </div>
                                <span class="span-distance">
                                    {{ number_format((int) ($route?->distance_miles ?? 0)) }} mi
                                </span>
                            </div>

                            <div class="route-endpoint route-endpoint--end">
                                <div class="route-iata">{{ strtoupper($destination?->iata_code ?? '---') }}</div>
                                <div class="route-city text-truncate">{{ $destination?->city ?? 'Unknown' }}</div>
                                <div class="route-time">
                                    {{ $arrivalAt?->format('g:i A, M d Y') ?? 'TBD' }}
                                    @if($crossesDay)
                                        <sup class="day-shift">+1d</sup>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <h3 class="manifest-heading mb-3">Passengers &amp; Seat Assignments</h3>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0 manifest-table">
                            <thead>
                                <tr>
                                    <th class="ps-3">Passenger</th>
                                    <th>Passport</th>
                                    <th>Cabin</th>
                                    <th class="pe-3 text-end">Seat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tickets as $ticket)
                                    <tr class="manifest-row">
                                        <td class="ps-3 py-3 fw-medium text-dark">
                                            {{ $ticket->passenger_last_name }}, {{ $ticket->passenger_first_name }}
                                        </td>
                                        <td class="py-3 text-secondary small">
                                            {{ strtoupper($ticket->passenger_passport_number ?? 'N/A') }}
                                        </td>
                                        <td class="py-3">
                                            <span class="cabin-pill">
                                                {{ ucfirst((string) ($ticket->seat?->class ?? 'economy')) }}
                                            </span>
                                        </td>
                                        <td class="pe-3 py-3 text-end">
                                            <span class="seat-badge">
                                                {{ strtoupper($ticket->seat?->seat_number ?? 'Unassigned') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @empty
                <div class="segment-card text-center text-secondary small py-5">
                    No active flight segments are attached to this booking.
                </div>
            @endforelse
        </div>

        <aside class="col-lg-4 d-flex flex-column gap-4">
            <div class="summary-panel">
                <h2 class="panel-heading mb-3">Fare Breakdown</h2>

                <div class="breakdown-row">
                    <span>Base ticket value</span>
                    <strong>₱{{ number_format($baseValue, 2) }}</strong>
                </div>

                @if($promo)
                    <div class="breakdown-row breakdown-row--discount">
                        <span>Promo ({{ strtoupper($promo->code) }})</span>
                        <strong>-₱{{ number_format($discountAmount, 2) }}</strong>
                    </div>
                @endif

                <div class="breakdown-total pt-3 mt-3 d-flex justify-content-between align-items-baseline">
                    <span class="total-caption">Total paid</span>
                    <span class="total-price">₱{{ number_format($totalPrice, 2) }}</span>
                </div>
            </div>

            <div class="summary-panel">
                <h2 class="panel-heading mb-3">Trip Controls</h2>

                @if($booking->status === 'confirmed')
                    <div class="d-flex flex-column gap-2">
                        <a
                            href="{{ route('client.manage.seat.modify', $booking->booking_reference) }}"
                            class="control-btn"
                        >
                            <i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>
                            <span>Modify seat</span>
                        </a>

                        <a
                            href="{{ route('client.manage.date.change', $booking->booking_reference) }}"
                            class="control-btn"
                        >
                            <i class="bi bi-calendar2-event" aria-hidden="true"></i>
                            <span>Change flight date</span>
                        </a>

                        <form
                            action="{{ route('client.manage.cancel', $booking->booking_reference) }}"
                            method="POST"
                            class="mt-2"
                            data-cancel-booking-form
                        >
                            @csrf
                            <button type="submit" class="cancel-link-btn">
                                Cancel entire journey
                            </button>
                        </form>
                    </div>
                @else
                    <div class="locked-notice">
                        This itinerary cannot be modified in its current status.
                    </div>
                @endif
            </div>
        </aside>
    </div>
</main>
@push('scripts')
    <script src="{{ asset('scripts/client/itinerary-show.js') }}" defer></script>
@endpush

@endsection
