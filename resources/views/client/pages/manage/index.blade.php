@extends('layout.client')
@section('title', 'Skyline Airways | My Trips')
@section('content')
@include('components.toast')
<main class="container mt-5">
    <div class="row">
        <div class="col-xl-10 mx-auto">
            
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-5 gap-3">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-1 rounded-pill small text-uppercase tracking-wider">Passenger Control Terminal</span>
                    <h2 class="fw-bold text-dark tracking-tight mb-1">Your Global Itineraries</h2>
                    <p class="text-muted small mb-0">Manage premium reservations, verify terminal timings, and modify your cabin seating profiles.</p>
                </div>
                <a href="{{ route('client.home') }}" class="btn btn-dark btn-sm rounded-pill px-4 py-2 fw-medium shadow-sm">
                    Book New Journey <i class="fa-solid fa-plus ms-1 small"></i>
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 rounded-4 p-3 shadow-sm small mb-4">
                    <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                </div>
            @endif

            @if($trips->isEmpty())
                <div class="card border-0 p-5 text-center rounded-4 shadow-sm bg-white">
                    <div class="py-5">
                        <div class="bg-light p-3 rounded-circle d-inline-block mb-3" style="width: 80px; height: 80px; line-height: 50px;">
                            <i class="fa-solid fa-suitcase-rolling fa-2x text-muted opacity-50"></i>
                        </div>
                        <h5 class="fw-bold text-dark">No Active Manifests Found</h5>
                        <p class="text-muted small mx-auto mb-4" style="max-width: 420px;">You don't have any upcoming flight vectors registered to your Privilege Club identity profile at this moment.</p>
                        <a href="{{ route('client.home') }}" class="btn btn-outline-dark btn-sm rounded-pill px-4">Explore Destinations</a>
                    </div>
                </div>
            @else
                @foreach($trips as $booking)
                    <div class="card border-0 rounded-4 shadow-sm bg-white mb-4 overflow-hidden">
                        
                        <div class="bg-light px-4 py-3 border-bottom border-secondary border-opacity-10 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <span class="text-muted text-uppercase tracking-wider fw-bold d-block" style="font-size: 0.65rem;">Booking Reference</span>
                                    <strong class="text-dark font-monospace text-uppercase" style="letter-spacing: 1px;">{{ $booking->booking_reference }}</strong>
                                </div>
                                <div class="border-start ps-3">
                                    <span class="text-muted text-uppercase tracking-wider fw-bold d-block" style="font-size: 0.65rem;">Total Value</span>
                                    <strong class="text-dark">₱{{ number_format($booking->total_price, 2) }}</strong>
                                </div>
                            </div>
                            <div>
                                <span class="badge 
                                    @if($booking->status == 'confirmed') bg-success 
                                    @elseif($booking->status == 'pending') bg-warning 
                                    @else bg-danger 
                                    @endif 
                                    bg-opacity-10 text-{{ $booking->status == 'confirmed' ? 'success' : ($booking->status == 'pending' ? 'warning' : 'danger') }} 
                                    px-3 py-1.5 border border-opacity-10 rounded-pill small text-uppercase fw-bold">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 p-md-5">
                            @foreach($booking->tickets as $ticket)
                                <div class="row align-items-center g-4 {{ !$loop->last ? 'border-bottom pb-4 mb-4' : '' }}">
                                    
                                    <div class="col-6 col-md-3">
                                        <span class="text-muted small text-uppercase tracking-wider fw-semibold">Origin</span>
                                        <h3 class="fw-black text-dark mb-0 tracking-tight mt-1">{{ $ticket->flight->route->departureAirport->iata_code }}</h3>
                                        <h6 class="fw-bold text-dark text-truncate mb-0 mt-1">{{ $ticket->flight->route->departureAirport->city }}</h6>
                                        <span class="text-muted small d-block text-truncate">{{ \Carbon\Carbon::parse($ticket->flight->departure_time)->format('M d, Y') }}</span>
                                        <span class="badge bg-dark bg-opacity-5 text-white font-monospace px-2 py-1 rounded small mt-2 d-inline-block">{{ \Carbon\Carbon::parse($ticket->flight->departure_time)->format('h:i A') }} LT</span>
                                    </div>

                                    <div class="col-12 col-md-4 my-3 my-md-0 order-3 order-md-2 text-center">
                                        <span class="text-muted small d-block mb-1 font-monospace">Flight {{ $ticket->flight->flight_number }}</span>
                                        <div class="position-relative my-3">
                                            <div class="border-top border-secondary border-opacity-20 w-100"></div>
                                            <i class="fa-solid fa-plane position-absolute top-50 start-50 translate-middle text-muted opacity-50 bg-white px-3" style="font-size: 0.9rem;"></i>
                                        </div>
                                        <span class="text-muted small d-block opacity-75">{{ $ticket->flight->route->estimated_duration_minutes }} Mins Non-stop</span>
                                    </div>

                                    <div class="col-6 col-md-3 order-2 order-md-3 text-md-end">
                                        <span class="text-muted small text-uppercase tracking-wider fw-semibold">Destination</span>
                                        <h3 class="fw-black text-dark mb-0 tracking-tight mt-1">{{ $ticket->flight->route->arrivalAirport->iata_code }}</h3>
                                        <h6 class="fw-bold text-dark text-truncate mb-0 mt-1">{{ $ticket->flight->route->arrivalAirport->city }}</h6>
                                        <span class="text-muted small d-block text-truncate">{{ \Carbon\Carbon::parse($ticket->flight->arrival_time)->format('M d, Y') }}</span>
                                        <span class="badge bg-dark bg-opacity-5 text-white font-monospace px-2 py-1 rounded small mt-2 d-inline-block">{{ \Carbon\Carbon::parse($ticket->flight->arrival_time)->format('h:i A') }} LT</span>
                                    </div>

                                    <div class="col-12 col-md-2 order-4 text-md-end border-top border-md-top-0 pt-3 pt-md-0">
                                        <span class="text-muted small d-block text-uppercase tracking-wider fw-bold mb-1" style="font-size: 0.6rem;">Passenger Pass</span>
                                        <span class="fw-bold text-dark text-truncate d-block small mb-3">{{ $ticket->passenger_first_name }} {{ $ticket->passenger_last_name }}</span>
                                        <a href="{{ route('client.manage.show', $booking->booking_reference) }}" class="btn btn-outline-dark btn-sm rounded-pill px-3 w-100 text-nowrap fw-medium py-1">
                                            Manage Trip
                                        </a>
                                    </div>

                                </div>
                            @endforeach
                        </div>

                    </div>
                @endforeach
            @endif

        </div>
    </div>
</main>
@endsection