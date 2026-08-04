<section class="container py-5 my-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 pb-3 border-bottom border-light reveal-node">
        <div class="mb-3 mb-md-0">
            <span class="section-subtitle">Curated Selection</span>
            <h2 class="section-title">Recommended Journeys</h2>
            <p class="section-description">Direct routes structured with real-time synchronization.</p>
        </div>
        <div>
            <a href="/flights/search" class="view-all-link">
                View All Flights 
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right transition-transform" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                </svg>
            </a>
        </div>
    </div>

    <div class="row g-4">
        @if($recommendedFlights->isEmpty())
            <div class="col-12 reveal-node stagger-1">
                <div class="card border border-light shadow-2xs p-5 text-center bg-white rounded-4 py-5">
                    <div class="mx-auto mb-3 text-muted opacity-40">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" class="bi bi-airplane" viewBox="0 0 24 24">
                            <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.5 1c-.2.4 0 .9.4 1.1L9 12l-2 3H4.5l-1 1 3 2 2 3 1-1V17l3-2 3.2 5.4c.2.4.7.6 1.1.4l1-.5c.4-.2.6-.6.5-1.1z"/>
                        </svg>
                    </div>
                    <h5 class="empty-title">No journeys available</h5>
                    <p class="empty-description">There are no active curated journeys available at the moment. Please check back later.</p>
                </div>
            </div>
        @else
            @foreach($recommendedFlights as $index => $flight)
                <div class="col-lg-4 col-md-6 reveal-node {{ 'stagger-' . (($index % 3) + 1) }}">
                    <div class="card border border-light shadow-2xs h-100 overflow-hidden position-relative rounded-4 bg-white transition-all hover-lift">
                        
                        <div class="card-body p-4 d-flex flex-column justify-content-between h-100">
                            <div>
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <span class="card-destination-label">Destination</span>
                                        <h3 class="card-destination-title">{{ $flight->route->arrivalAirport->city }}</h3>
                                    </div>
                                    <span class="badge bg-light text-dark fw-medium border border-light px-2.5 py-1 rounded-pill flight-number-badge">
                                        {{ $flight->flight_number }}
                                    </span>
                                </div>

                                <p class="card-origin-text">From {{ $flight->route->departureAirport->city }}</p>
                                <div class="bg-subtle-grey p-3.5 rounded-3 mb-4 border border-light-subtle">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="text-start">
                                            <span class="airport-code">{{ $flight->route->departureAirport->iata_code }}</span>
                                            <span class="airport-label">Departure</span>
                                        </div>
                                        <div class="text-center flex-grow-1 px-3">
                                            <span class="duration-text">
                                                {{ floor($flight->route->estimated_duration_minutes / 60) }}h {{ $flight->route->estimated_duration_minutes % 60 }}m
                                            </span>
                                            <div class="position-relative d-flex align-items-center justify-content-center">
                                                <div class="w-100 border-top border-secondary opacity-25"></div>
                                                <div class="position-absolute bg-subtle-grey px-1 text-muted dot-icon-wrap">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="currentColor" class="bi bi-dot" viewBox="0 0 16 16"><path d="M8 9.5a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3z"/></svg>
                                                </div>
                                            </div>
                                            <span class="route-type-text">Non-stop</span>
                                        </div>
                                        <div class="text-end">
                                            <span class="airport-code">{{ $flight->route->arrivalAirport->iata_code }}</span>
                                            <span class="airport-label">Arrival</span>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap gap-1.5 pt-2 border-top border-light-subtle">
                                        <span class="badge bg-white text-secondary border border-light fw-normal px-2 py-1 rounded-2 info-chip">
                                            {{ \Carbon\Carbon::parse($flight->departure_time)->format('M d, g:i A') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pt-2 mt-auto border-top border-light">
                                <div>
                                    <span class="price-starting-label">Starting from</span>
                                    <span class="price-value">₱{{ number_format($flight->route->base_price, 2) }}</span>
                                </div>
                                <a href="/flights/search?departure_airport_id={{ $flight->route->departure_airport_id }}&arrival_airport_id={{ $flight->route->arrival_airport_id }}&departure_date={{ \Carbon\Carbon::parse($flight->departure_time)->format('Y-m-d') }}&class=economy" class="btn btn-dark px-4 py-2 rounded-pill fw-medium text-white transition-all shadow-2xs hover-glow select-flight-btn">
                                    Select Flight
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</section>