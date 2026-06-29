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