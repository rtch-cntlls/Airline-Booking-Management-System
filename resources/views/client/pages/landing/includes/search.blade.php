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
                <form action="{{ route('client.flights.search') }}" method="GET">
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