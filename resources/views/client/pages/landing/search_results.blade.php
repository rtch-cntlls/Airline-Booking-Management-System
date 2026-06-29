@extends('layout.client')
@section('title', 'Skyline Airways | Search Results')
@section('content')
<header class="results-hero-box text-white mb-5">
    <div class="container reveal-node">
        <span class="badge bg-light bg-opacity-10 text-info mb-2 px-3 py-1 rounded-pill small text-uppercase tracking-wider">Available Inventory</span>
        <h2 class="fw-bold tracking-tight mb-1">Select Your Departing Flight</h2>
        <p class="text-white-50 mb-0 small">
            <i class="fa-solid fa-calendar-days me-1 text-info opacity-70"></i> 
            {{ \Carbon\Carbon::parse($searchParams['departure_date'])->format('F d, Y') }} 
            &nbsp;|&nbsp; Class: <span class="text-capitalize text-white fw-medium">{{ $searchParams['class'] }}</span>
        </p>
    </div>
</header>

<main class="container mb-5">
    <div class="row g-4">
        
        <aside class="col-lg-4">
            <div class="card border-0 p-4 rounded-4 shadow-sm bg-white sticky-sidebar-pod reveal-node stagger-1">
                <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-sliders me-2 text-secondary"></i>Modify Criteria</h5>
                <hr class="text-muted opacity-20 mt-0 mb-4">
                
                <form action="{{ route('client.flights.search') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Origin</label>
                        <select name="departure_airport_id" class="form-select bg-light border-0 px-3 py-2 rounded-3 text-dark" required>
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" {{ $airport->id == $searchParams['departure_airport_id'] ? 'selected' : '' }}>
                                    {{ $airport->city }} ({{ $airport->iata_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Destination</label>
                        <select name="arrival_airport_id" class="form-select bg-light border-0 px-3 py-2 rounded-3 text-dark" required>
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" {{ $airport->id == $searchParams['arrival_airport_id'] ? 'selected' : '' }}>
                                    {{ $airport->city }} ({{ $airport->iata_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Departure Date</label>
                        <input type="date" name="departure_date" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark" min="{{ date('Y-m-d') }}" value="{{ $searchParams['departure_date'] }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Cabin Class</label>
                        <select name="class" class="form-select bg-light border-0 px-3 py-2 rounded-3 text-dark">
                            <option value="economy" {{ $searchParams['class'] == 'economy' ? 'selected' : '' }}>Economy Class</option>
                            <option value="business" {{ $searchParams['class'] == 'business' ? 'selected' : '' }}>Business Class</option>
                            <option value="first" {{ $searchParams['class'] == 'first' ? 'selected' : '' }}>First Class</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-medium shadow-sm">
                        Update Search <i class="fa-solid fa-arrows-rotate ms-2 small"></i>
                    </button>
                </form>
            </div>
        </aside>

        <section class="col-lg-8">
            @if($flights->isEmpty())
                <div class="card border-0 p-5 text-center bg-white rounded-4 shadow-sm reveal-node stagger-2">
                    <div class="py-4">
                        <i class="fa-solid fa-plane-slash display-4 text-secondary opacity-30 mb-3"></i>
                        <h4 class="fw-bold text-dark">No Scheduled Routes Found</h4>
                        <p class="text-muted small mx-auto mb-4" style="max-width: 420px;">We don't have active departures mapping this specific destination on the requested date. Try adjusting your parameters or checking adjacent calendar windows.</p>
                        <a href="{{ route('client.home') }}" class="btn btn-outline-dark btn-sm rounded-pill px-4">Return Home</a>
                    </div>
                </div>
            @else
                <div class="d-flex justify-content-between align-items-center mb-3 reveal-node stagger-2">
                    <span class="text-muted small fw-medium">{{ $flights->count() }} itinerary options found</span>
                </div>

                @foreach($flights as $index => $flight)
                    <div class="card border-0 lux-search-item-card p-4 mb-3 reveal-node {{ 'stagger-' . (($index % 3) + 1) }}">
                        <div class="row align-items-center g-3">
                            
                            <div class="col-md-3 text-center text-md-start border-end-md">
                                <span class="text-primary small fw-bold text-uppercase tracking-wider d-block" style="font-size: 0.75rem;">Skyline Airways</span>
                                <h5 class="fw-bold text-dark mb-1 mt-1">{{ $flight->flight_number }}</h5>
                                <span class="text-muted small"><i class="fa-solid fa-jet-fighter me-1"></i> {{ $flight->airplane->model ?? 'Aircraft fleet' }}</span>
                            </div>

                            <div class="col-md-6">
                                <div class="row text-center align-items-center">
                                    <div class="col-4">
                                        <div class="airport-pill mx-auto mb-1">{{ $flight->route->departureAirport->iata_code }}</div>
                                        <h4 class="fw-bold text-dark mb-0" style="font-size: 1.35rem;">{{ \Carbon\Carbon::parse($flight->departure_time)->format('g:i A') }}</h4>
                                        <span class="text-muted small text-truncate d-block">{{ $flight->route->departureAirport->city }}</span>
                                    </div>
                                    
                                    <div class="col-4 timeline-dot-connector px-0">
                                        <span class="text-muted small d-block mb-1" style="font-size: 0.75rem;">
                                            {{ floor($flight->route->estimated_duration_minutes / 60) }}h {{ $flight->route->estimated_duration_minutes % 60 }}m
                                        </span>
                                        <i class="fa-solid fa-plane timeline-plane-icon"></i>
                                        <span class="text-secondary small d-block mt-1" style="font-size: 0.7rem; font-weight: 500; letter-spacing: 0.3px;">Nonstop</span>
                                    </div>

                                    <div class="col-4">
                                        <div class="airport-pill mx-auto mb-1">{{ $flight->route->arrivalAirport->iata_code }}</div>
                                        <h4 class="fw-bold text-dark mb-0" style="font-size: 1.35rem;">{{ \Carbon\Carbon::parse($flight->arrival_time)->format('g:i A') }}</h4>
                                        <span class="text-muted small text-truncate d-block">{{ $flight->route->arrivalAirport->city }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 text-center text-md-end">
                                <span class="text-secondary small d-block" style="font-size: 0.75rem;">All-inclusive from</span>
                                <h3 class="fw-extrabold text-dark my-1">
                                    ₱{{ number_format($flight->route->base_price * ($searchParams['class'] === 'first' ? 2.5 : ($searchParams['class'] === 'business' ? 1.75 : 1.0)), 2) }}
                                </h3>
                                
                                <form action="{{ route('client.booking.passengers') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                                    <input type="hidden" name="class" value="{{ $searchParams['class'] }}">
                                    <button type="submit" class="btn btn-dark btn-sm w-100 rounded-pill mt-2 py-2 fw-medium">
                                        Select Flight <i class="fa-solid fa-chevron-right ms-1 small"></i>
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                @endforeach
            @endif
        </section>

    </div>
</main>
@endsection