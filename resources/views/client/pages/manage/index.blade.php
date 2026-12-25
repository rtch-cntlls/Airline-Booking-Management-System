@extends('layout.client')

@section('title', 'Skyline Airways | My Trips')

@section('content')
@include('components.toast')

<main class="trips-page container my-5 py-2">
    <div class="row">
        <div class="col-xl-10 mx-auto">
            <div class="trips-toolbar d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-3">
                <div>
                    <h2 class="trips-heading mb-1">Active Bookings</h2>
                    <p class="trips-subheading mb-0">
                        Confirmed, pending, and historical reservations tied to your account.
                    </p>
                </div>

                <a href="{{ route('client.home') }}" class="new-trip-btn">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Book new journey</span>
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3  mb-4 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill flex-shrink-0" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->has('error'))
                <div class="alert alert-danger border-0 rounded-3  mb-4 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill flex-shrink-0" aria-hidden="true"></i>
                    <span>{{ $errors->first('error') }}</span>
                </div>
            @endif

            @if($trips->isEmpty())
                <div class="trips-empty text-center">
                    <div class="trips-empty-icon mx-auto mb-3" aria-hidden="true">
                        <i class="bi bi-luggage"></i>
                    </div>
                    <h3 class="trips-empty-title mb-1">No bookings on your account yet</h3>
                    <p class="trips-empty-copy mx-auto mb-4">
                        Upcoming and past itineraries will appear here once you complete a reservation.
                    </p>
                    <a href="{{ route('client.home') }}" class="empty-cta-btn">
                        Explore destinations
                    </a>
                </div>
            @else
                <div class="d-flex flex-column gap-4">
                    @foreach($trips as $booking)
                        @php
                            $statusMeta = match ($booking->status) {
                                'confirmed' => ['label' => 'Confirmed', 'tone' => 'success'],
                                'pending'   => ['label' => 'Pending',   'tone' => 'warning'],
                                'refunded'  => ['label' => 'Refunded',  'tone' => 'neutral'],
                                default     => ['label' => 'Cancelled', 'tone' => 'danger'],
                            };
                        @endphp

                        <article class="trip-card">
                            <div class="trip-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                                <div class="d-flex flex-wrap align-items-center gap-4">
                                    <div>
                                        <span class="trip-meta-label">Reference</span>
                                        <span class="trip-ref">{{ strtoupper($booking->booking_reference) }}</span>
                                    </div>
                                    <div class="trip-meta-divider">
                                        <span class="trip-meta-label">Total fare</span>
                                        <span class="trip-total">₱{{ number_format((float) $booking->total_price, 2) }}</span>
                                    </div>
                                </div>

                                <span class="trip-status trip-status--{{ $statusMeta['tone'] }}">
                                    {{ $statusMeta['label'] }}
                                </span>
                            </div>

                            <div class="trip-card-body">
                                @forelse($booking->tickets as $ticket)
                                    @php
                                        $flight = $ticket->flight;
                                        $route = $flight?->route;
                                        $origin = $route?->departureAirport;
                                        $destination = $route?->arrivalAirport;

                                        $duration = (int) ($route?->estimated_duration_minutes ?? 0);
                                        $durationLabel = $duration > 0
                                            ? intdiv($duration, 60) . 'h ' . ($duration % 60) . 'm non-stop'
                                            : 'Direct';

                                        $departureAt = $flight?->departure_time;
                                        $arrivalAt = $flight?->arrival_time;
                                        $crossesDay = $departureAt && $arrivalAt && ! $arrivalAt->isSameDay($departureAt);
                                    @endphp

                                    <div class="trip-leg-row {{ ! $loop->last ? 'trip-leg-row--divided' : '' }}">
                                        <div class="row align-items-center g-4">
                                            <div class="col-6 col-md-3">
                                                <span class="leg-caption">Origin</span>
                                                <div class="leg-iata">{{ strtoupper($origin?->iata_code ?? '---') }}</div>
                                                <div class="leg-city text-truncate">{{ $origin?->city ?? 'Unknown' }}</div>
                                                <div class="leg-date">{{ $departureAt?->format('M d, Y') ?? 'TBD' }}</div>
                                                <div class="leg-time-chip mt-2">
                                                    Dep {{ $departureAt?->format('g:i A') ?? '--:--' }}
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-4 text-center">
                                                <span class="leg-flight-code">
                                                    Flight {{ strtoupper($flight?->flight_number ?? 'N/A') }}
                                                </span>
                                                <div class="leg-track my-2" aria-hidden="true">
                                                    <span class="leg-dot"></span>
                                                    <span class="leg-bar"></span>
                                                    <i class="bi bi-airplane-fill leg-plane"></i>
                                                    <span class="leg-bar"></span>
                                                    <span class="leg-dot"></span>
                                                </div>
                                                <span class="leg-duration">{{ $durationLabel }}</span>
                                            </div>

                                            <div class="col-6 col-md-3 text-md-end">
                                                <span class="leg-caption">Destination</span>
                                                <div class="leg-iata">{{ strtoupper($destination?->iata_code ?? '---') }}</div>
                                                <div class="leg-city text-truncate">{{ $destination?->city ?? 'Unknown' }}</div>
                                                <div class="leg-date">{{ $arrivalAt?->format('M d, Y') ?? 'TBD' }}</div>
                                                <div class="leg-time-chip mt-2">
                                                    Arr {{ $arrivalAt?->format('g:i A') ?? '--:--' }}
                                                    @if($crossesDay)
                                                        <sup class="leg-day-shift">+1d</sup>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-2 text-md-end trip-passenger-col">
                                                <span class="leg-caption">Passenger</span>
                                                <div class="passenger-label text-truncate" title="{{ $ticket->passenger_first_name }} {{ $ticket->passenger_last_name }}">
                                                    {{ $ticket->passenger_first_name }} {{ $ticket->passenger_last_name }}
                                                </div>
                                                @if($ticket->seat?->seat_number)
                                                    <div class="seat-label mb-3">Seat {{ strtoupper($ticket->seat->seat_number) }}</div>
                                                @else
                                                    <div class="mb-3"></div>
                                                @endif
                                                <a
                                                    href="{{ route('client.manage.show', $booking->booking_reference) }}"
                                                    class="manage-trip-btn"
                                                >
                                                    Manage trip
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center text-secondary  py-3">
                                        No active ticket records remain on this itinerary.
                                    </div>
                                @endforelse
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
