@extends('layout.client')

@section('title', 'Skyline Airways | Premium Global Routes')

@section('content')
<section class="premium-hero-box d-flex align-items-center pt-5 pb-5 text-white">
    <div class="premium-hero-backdrop"></div>
    <div class="container hero-text-contain text-center text-lg-start">
        <div class="row pb-5 mb-5 justify-content-center justify-content-lg-start">
            <div class="col-lg-8 col-xl-7 reveal-node">
                <span class="badge bg-light bg-opacity-10 text-info mb-3 px-3 py-2 rounded-pill fw-semibold text-uppercase tracking-wider small" style="letter-spacing: 1.5px;">Aviation Refined</span>
                <h1 class="display-2 fw-bold mb-3 tracking-tight text-white" style="font-weight: 800;">Experience travel without friction.</h1>
                <p class="lead text-white-50 fs-5 mb-0">Uncompromising flight performance structures built seamlessly around your itinerary.</p>
            </div>
        </div>
    </div>
</section>

<section class="container mb-5">
    <div class="glass-search-pod p-4 p-md-5 reveal-node stagger-1">
        
        @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center rounded-3 mb-4"><i class="fa-solid fa-circle-exclamation me-3 fs-4"></i> {{ session('error') }}</div>
        @endif

        <ul class="nav nav-tabs premium-nav-tabs border-bottom mb-4" id="engineTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="flights-tab" data-bs-toggle="tab" data-bs-target="#flights-panel" type="button">
                    <i class="fa-solid fa-plane me-2 small"></i>Book Flights
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="tracker-tab" data-bs-toggle="tab" data-bs-target="#tracker-panel" type="button">
                    <i class="fa-solid fa-radar me-2 small"></i>Flight Status
                </button>
            </li>
        </ul>

        <div class="tab-content" id="engineTabsContent">
            <div class="tab-pane fade show active" id="flights-panel" role="tabpanel">
                <form action="/flights/search" method="GET">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Origin</label>
                            <select name="departure_airport_id" class="form-select form-select-lg bg-light border-0 px-3 fs-6 rounded-3 text-dark" required>
                                <option value="" disabled selected>Leaving from...</option>
                                @foreach($airports as $airport)
                                    <option value="{{ $airport->id }}">{{ $airport->city }} ({{ $airport->iata_code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Destination</label>
                            <select name="arrival_airport_id" class="form-select form-select-lg bg-light border-0 px-3 fs-6 rounded-3 text-dark" required>
                                <option value="" disabled selected>Going to...</option>
                                @foreach($airports as $airport)
                                    <option value="{{ $airport->id }}">{{ $airport->city }} ({{ $airport->iata_code }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Departure</label>
                            <input type="date" name="departure_date" class="form-control form-select-lg bg-light border-0 px-3 fs-6 rounded-3 text-dark" min="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Cabin Class</label>
                            <select name="class" class="form-select form-select-lg bg-light border-0 px-3 fs-6 rounded-3 text-dark">
                                <option value="economy" selected>Economy Class</option>
                                <option value="business">Business Class</option>
                                <option value="first">First Class</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <div class="text-muted small"><i class="fa-solid fa-circle-info text-primary me-1"></i> Rates auto-adjust transparently based on remaining inventory parameters.</div>
                        <button type="submit" class="btn btn-dark btn-lg px-5 rounded-pill fw-medium w-100 w-md-auto shadow-sm">
                            Search Routes <i class="fa-solid fa-arrow-right ms-2 small"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="tab-pane fade" id="tracker-panel" role="tabpanel">
                <form action="{{ route('client.track') }}" method="POST" id="status-tracker-form">
                    @csrf
                    <div class="row g-3 align-items-end mb-4">
                        <div class="col-md-8">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Flight Tracking Number</label>
                            <input type="text" name="flight_number" class="form-control form-control-lg bg-light border-0 px-3 rounded-3 text-dark" placeholder="e.g., PR102" value="{{ old('flight_number') }}" required style="text-transform: uppercase;">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-secondary btn-lg w-100 rounded-pill"><i class="fa-solid fa-magnifying-glass-location me-2 small"></i>Locate Flight</button>
                        </div>
                    </div>
                </form>

                @if(session('tracked_flight'))
                    @php $tracked = session('tracked_flight'); @endphp
                    <div class="card border-0 bg-light p-4 rounded-4 mt-4 shadow-sm">
                        <div class="row align-items-center">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <span class="text-secondary text-uppercase small d-block">Ident</span>
                                <h4 class="fw-bold text-dark mb-0">{{ $tracked->flight_number }}</h4>
                                <span class="badge mt-2 fs-6 bg-dark text-white fw-medium rounded-pill px-3">
                                    {{ $tracked->status }}
                                </span>
                            </div>
                            <div class="col-md-8">
                                <div class="row text-center position-relative">
                                    <div class="col-5">
                                        <h2 class="fw-bold mb-0 text-dark">{{ $tracked->route->departureAirport->iata_code }}</h2>
                                        <p class="text-muted small mb-1">{{ $tracked->route->departureAirport->city }}</p>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ \Carbon\Carbon::parse($tracked->departure_time)->format('g:i A') }}</span>
                                    </div>
                                    <div class="col-2 my-auto text-muted">
                                        <i class="fa-solid fa-plane text-dark px-2"></i>
                                    </div>
                                    <div class="col-5">
                                        <h2 class="fw-bold mb-0 text-dark">{{ $tracked->route->arrivalAirport->iata_code }}</h2>
                                        <p class="text-muted small mb-1">{{ $tracked->route->arrivalAirport->city }}</p>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ \Carbon\Carbon::parse($tracked->arrival_time)->format('g:i A') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<section class="container mb-5">
    <div class="d-flex justify-content-between align-items-end mb-4 reveal-node">
        <div>
            <h2 class="fw-bold tracking-tight mb-1">Recommended Curated Journeys</h2>
            <p class="text-muted mb-0">Direct routes leaving soon structured with real-time currency synchronization.</p>
        </div>
    </div>

    <div class="row g-4">
        @if($recommendedFlights->isEmpty())
            <div class="col-12 reveal-node stagger-1">
                <div class="card border-0 shadow-sm p-5 text-center bg-white rounded-4">
                    <p class="text-muted mb-0">No active curated journeys available at the moment.</p>
                </div>
            </div>
        @else
            @foreach($recommendedFlights as $index => $flight)
                <div class="col-lg-4 col-md-6 reveal-node {{ 'stagger-' . (($index % 3) + 1) }}">
                    <div class="card border-0 lux-card h-100 overflow-hidden position-relative">
                        
                        <span class="position-absolute top-0 end-0 bg-dark text-white text-uppercase px-3 py-1 small fw-medium" style="border-bottom-left-radius: 12px; font-size: 0.75rem; letter-spacing: 0.5px;">
                            {{ $flight->flight_number }}
                        </span>

                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div class="mb-3">
                                <span class="text-secondary small fw-bold text-uppercase tracking-wider" style="font-size: 0.7rem;">Upcoming Dynamic Offer</span>
                                <h4 class="fw-bold text-dark mt-1 mb-0">{{ $flight->route->arrivalAirport->city }}</h4>
                                <p class="text-muted small mb-0">From {{ $flight->route->departureAirport->city }}</p>
                            </div>

                            <div class="bg-light p-3 rounded-4 mb-4 border border-light">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold text-dark fs-5">{{ $flight->route->departureAirport->iata_code }}</span>
                                    <div class="text-center flex-grow-1 px-2">
                                        <hr class="m-0 text-muted opacity-20">
                                    </div>
                                    <span class="fw-bold text-dark fs-5">{{ $flight->route->arrivalAirport->iata_code }}</span>
                                </div>
                                <div class="d-flex justify-content-between text-muted small" style="font-size: 0.8rem;">
                                    <span>{{ \Carbon\Carbon::parse($flight->departure_time)->format('M d, g:i A') }}</span>
                                    <span>{{ floor($flight->route->estimated_duration_minutes / 60) }}h {{ $flight->route->estimated_duration_minutes % 60 }}m</span>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div>
                                    <span class="text-secondary small d-block" style="font-size: 0.75rem;">One-way starting at</span>
                                    <span class="fw-bold text-dark fs-4">₱{{ number_format($flight->route->base_price, 2) }}</span>
                                </div>
                                <a href="/flights/search?departure_airport_id={{ $flight->route->departure_airport_id }}&arrival_airport_id={{ $flight->route->arrival_airport_id }}&departure_date={{ \Carbon\Carbon::parse($flight->departure_time)->format('Y-m-d') }}&class=economy" class="btn btn-outline-dark px-4 rounded-pill fw-medium btn-sm">
                                    Reserve
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</section>

<section class="container pt-4 mb-5">
    <div class="mb-4 reveal-node">
        <h2 class="fw-bold tracking-tight mb-1">Trending Escape Hubs</h2>
        <p class="text-muted mb-0">Popular high-density flight operations from our fleet inventory maps.</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6 col-lg-4 reveal-node stagger-1">
            <div class="card border-0 lux-card h-100 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Paris" style="height: 200px; object-fit: cover; filter: brightness(95%);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">Paris, France</h5>
                    <p class="text-muted small mb-3">Direct connection avenues optimized weekly.</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary small">Fares from</span>
                        <span class="fw-bold text-dark fs-5">₱14,250.00</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal-node stagger-2">
            <div class="card border-0 lux-card h-100 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Tokyo" style="height: 200px; object-fit: cover; filter: brightness(95%);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">Tokyo, Japan</h5>
                    <p class="text-muted small mb-3">Widebody fleet cabin configurations operational.</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary small">Fares from</span>
                        <span class="fw-bold text-dark fs-5">₱33,600.00</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4 reveal-node stagger-3">
            <div class="card border-0 lux-card h-100 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="New York" style="height: 200px; object-fit: cover; filter: brightness(95%);">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">New York, USA</h5>
                    <p class="text-muted small mb-3">Hourly connection flights with active pricing protection.</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary small">Fares from</span>
                        <span class="fw-bold text-dark fs-5">₱10,800.00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    @if(session('tracked_flight'))
        document.addEventListener("DOMContentLoaded", function() {
            var trackerTab = document.querySelector('#tracker-tab');
            if (trackerTab) {
                bootstrap.Tab.getInstance(trackerTab)?.show() || new bootstrap.Tab(trackerTab).show();
            }
        });
    @endif
</script>
@endsection