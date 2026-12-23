@extends('layout.client')

@section('title', 'Skyline Airways | My Trips')

@section('content')
@include('components.toast')

<div class="banner bg-dark text-white py-5 position-relative overflow-hidden">
    <div class="container my-lg-3 position-relative z-1 text-center">
        <h1 class="display-5 fw-bold text-white tracking-tight mb-2">Your Global Itineraries</h1>
        <p class="text-white-50 mx-auto mb-0" style="max-width: 520px;">Manage premium reservations, verify flight schedules, and review your travel itineraries across our global network.</p>
    </div>
</div>

<main class="container my-5 py-3">
    <div class="row">
        <div class="col-xl-10 mx-auto">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-5 gap-3">
                <div>
                    <h2 class="h4 fw-bold text-dark mb-1">Active Bookings</h2>
                    <p class="text-muted small mb-0">All confirmed and active passenger manifests tied to your account.</p>
                </div>
                <a href="{{ route('client.home') }}" class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold shadow-sm">
                    Book New Journey <i class="bi bi-plus-lg ms-1"></i>
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-4 p-3 shadow-sm small mb-4 d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-success fs-5 me-2"></i> <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->has('error'))
                <div class="alert alert-danger border-0 rounded-4 p-3 shadow-sm small mb-4 d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-5 me-2"></i> <span>{{ $errors->first('error') }}</span>
                </div>
            @endif

            @if($trips->isEmpty())
                <div class="border rounded-4 p-5 text-center bg-white shadow-sm" style="min-height: 380px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                    <i class="bi bi-luggage fs-2"></i>
                    <h6 class="fw-bold text-dark mb-1">No Active Manifests Found</h6>
                    <p class="text-secondary small mx-auto mb-4" style="max-width: 380px;">You don't have any upcoming flight vectors registered to your Privilege Club identity profile at this moment.</p>
                    <a href="{{ route('client.home') }}" class="btn btn-outline-dark btn-sm rounded-pill px-4 py-2 fw-semibold">Explore Destinations</a>
                </div>
            @else
                @foreach($trips as $booking)
                    <div class="border rounded-4 shadow-sm bg-white mb-4 overflow-hidden">
                        <div class="bg-light px-4 py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-4">
                                <div>
                                    <span class="text-muted text-uppercase tracking-wider fw-semibold d-block" style="font-size: 0.65rem;">Booking Reference</span>
                                    <strong class="text-dark font-monospace text-uppercase" style="letter-spacing: 1px;">{{ $booking->booking_reference }}</strong>
                                </div>
                                <div class="border-start ps-4">
                                    <span class="text-muted text-uppercase tracking-wider fw-semibold d-block" style="font-size: 0.65rem;">Total Value</span>
                                    <strong class="text-dark font-monospace">₱{{ number_format((float) $booking->total_price, 2) }}</strong>
                                </div>
                            </div>
                            <div>
                                @php
                                    $statusBadge = match($booking->status) {
                                        'confirmed' => 'bg-success text-success border-success',
                                        'pending' => 'bg-warning text-dark border-warning',
                                        'refunded' => 'bg-secondary text-secondary border-secondary',
                                        default => 'bg-danger text-danger border-danger'
                                    };
                                @endphp
                                <span class="badge {{ $statusBadge }} bg-opacity-10 px-3 py-1.5 rounded-pill fs-xs text-uppercase fw-bold border border-opacity-25">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 p-md-5">
                            @forelse($booking->tickets as $ticket)
                                @php
                                    $flight = $ticket->flight;
                                    $route = $flight?->route;
                                    $duration = (int) ($route?->estimated_duration_minutes ?? 0);
                                @endphp
                                <div class="row align-items-center g-4 {{ !$loop->last ? 'border-bottom pb-4 mb-4' : '' }}">
                                    <div class="col-6 col-md-3">
                                        <span class="text-muted fs-xs text-uppercase tracking-wider fw-semibold">Origin</span>
                                        <div class="display-6 fw-bold text-dark my-1">{{ $route?->departureAirport?->iata_code ?? '---' }}</div>
                                        <h6 class="fw-bold text-dark text-truncate mb-1">{{ $route?->departureAirport?->city ?? 'Unknown' }}</h6>
                                        <span class="text-muted fs-xs d-block">{{ $flight?->departure_time?->format('M d, Y') ?? 'TBD' }}</span>
                                        <span class="badge bg-light text-dark font-monospace px-2 py-1 rounded fs-xs mt-2 border">Dep: {{ $flight?->departure_time?->format('h:i A') ?? '--:--' }}</span>
                                    </div>

                                    <div class="col-12 col-md-4 my-2 my-md-0 text-center">
                                        <span class="text-muted fs-xs d-block mb-2 font-monospace">Flight {{ $flight?->flight_number ?? 'N/A' }}</span>
                                        <div class="position-relative my-2">
                                            <div class="border-top border-secondary border-opacity-25 w-100"></div>
                                            <i class="bi bi-airplane position-absolute top-50 start-50 translate-middle text-muted bg-white px-2 fs-sm"></i>
                                        </div>
                                        <span class="text-muted fs-xs d-block">{{ intdiv($duration, 60) }}h {{ $duration % 60 }}m Non-stop</span>
                                    </div>

                                    <div class="col-6 col-md-3 text-md-end">
                                        <span class="text-muted fs-xs text-uppercase tracking-wider fw-semibold">Destination</span>
                                        <div class="display-6 fw-bold text-dark my-1">{{ $route?->arrivalAirport?->iata_code ?? '---' }}</div>
                                        <h6 class="fw-bold text-dark text-truncate mb-1">{{ $route?->arrivalAirport?->city ?? 'Unknown' }}</h6>
                                        <span class="text-muted fs-xs d-block">{{ $flight?->arrival_time?->format('M d, Y') ?? 'TBD' }}</span>
                                        <span class="badge bg-light text-dark font-monospace px-2 py-1 rounded fs-xs mt-2 border">Arr: {{ $flight?->arrival_time?->format('h:i A') ?? '--:--' }}</span>
                                    </div>

                                    <div class="col-12 col-md-2 text-md-end border-top border-md-top-0 pt-3 pt-md-0">
                                        <span class="text-muted fs-xs text-uppercase tracking-wider fw-semibold d-block mb-1">Passenger</span>
                                        <span class="fw-bold text-dark text-truncate d-block fs-sm mb-3">{{ $ticket->passenger_first_name }} {{ $ticket->passenger_last_name }}</span>
                                        <a href="{{ route('client.manage.show', $booking->booking_reference) }}" class="btn btn-outline-dark btn-sm rounded-pill px-3 w-100 text-nowrap fw-semibold fs-xs py-1.5">
                                            Manage Trip
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted small py-3">
                                    No active ticket records remain on this itinerary.
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</main>
@endsection
