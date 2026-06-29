@extends('layout.client')

@section('title', 'Skyline Airways | Book a Premium Journey')

@section('content')
<main class="container my-5 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 reveal-node">
            <!-- Search Interface Panel -->
            <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white overflow-hidden position-relative">
                <!-- Premium Background Accent Glow -->
                <div class="position-absolute top-0 end-0 bg-primary bg-opacity-10 rounded-circle" style="width: 250px; height: 250px; margin-top: -100px; margin-right: -100px; filter: blur(50px); pointer-events: none;"></div>

                <div class="mb-4 position-relative">
                    <span class="badge bg-dark bg-opacity-10 text-dark mb-2 px-3 py-1 rounded-pill small text-uppercase tracking-wider">Global Routing Infrastructure</span>
                    <h3 class="fw-bold text-dark tracking-tight">Book Your Skyline Journey</h3>
                    <p class="text-muted small mb-0">Configure real-time premium itineraries, boutique cabin tiers, and structural distance pricing.</p>
                </div>

                <form action="{{ route('client.booking.search_results') }}" method="GET">
                    <!-- Flight Type Switches -->
                    <div class="d-flex gap-4 mb-4 border-bottom pb-3 border-light">
                        <div class="form-check custom-radio-toggle">
                            <input class="form-check-input accent-dark" type="radio" name="flight_type" id="roundTrip" value="round" checked onclick="toggleReturnDate(true)">
                            <label class="form-check-label text-dark small fw-bold text-uppercase tracking-wider" for="roundTrip">Round Trip</label>
                        </div>
                        <div class="form-check custom-radio-toggle">
                            <input class="form-check-input accent-dark" type="radio" name="flight_type" id="oneWay" value="one" onclick="toggleReturnDate(false)">
                            <label class="form-check-label text-dark small fw-bold text-uppercase tracking-wider" for="oneWay">One Way</label>
                        </div>
                    </div>

                    <!-- Origin / Destination Fields (Using real airport data attributes) -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Origin Hub</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted px-3"><i class="fa-solid fa-plane-departure fs-6"></i></span>
                                <select name="departure_airport_id" class="form-select bg-light border-0 py-2 text-dark fw-medium" required>
                                    <option value="" disabled selected>Select origin terminal...</option>
                                    @foreach($airports as $airport)
                                        <option value="{{ $airport->id }}">
                                            {{ $airport->city }} ({{ $airport->iata_code }}) — {{ $airport->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Destination Hub</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted px-3"><i class="fa-solid fa-plane-arrival fs-6"></i></span>
                                <select name="arrival_airport_id" class="form-select bg-light border-0 py-2 text-dark fw-medium" required>
                                    <option value="" disabled selected>Where to?</option>
                                    @foreach($airports as $airport)
                                        <option value="{{ $airport->id }}">
                                            {{ $airport->city }} ({{ $airport->iata_code }}) — {{ $airport->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Dates & Passenger Config Matrices -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6 col-md-4">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Departure Date</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted"><i class="fa-regular fa-calendar-days"></i></span>
                                <input type="date" name="departure_date" min="{{ date('Y-m-to') }}" class="form-control bg-light border-0 py-2 text-dark fw-medium" required>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4" id="returnDateContainer">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Return Date</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted"><i class="fa-regular fa-calendar-days"></i></span>
                                <input type="date" name="return_date" id="return_date" class="form-control bg-light border-0 py-2 text-dark fw-medium" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Travel Class Tier</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted"><i class="fa-solid fa-crown"></i></span>
                                <select name="cabin_class" class="form-select bg-light border-0 py-2 text-dark fw-semibold text-uppercase tracking-wide">
                                    <option value="economy" selected>Economy Class</option>
                                    <option value="business">Business Suite</option>
                                    <option value="first">First Class Luxury</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Promo & Secondary Matrix Layer -->
                    <div class="row g-3 mb-4 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Privilege Promo Code</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted"><i class="fa-solid fa-tags small"></i></span>
                                <input type="text" name="promo_code" class="form-control bg-light border-0 py-2 text-dark text-uppercase tracking-wider" placeholder="e.g., SKY2026">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Passenger Count</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 text-muted"><i class="fa-solid fa-users small"></i></span>
                                <input type="number" name="passenger_count" min="1" max="9" value="1" class="form-control bg-light border-0 py-2 text-dark fw-bold" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-bold shadow-sm text-uppercase tracking-wider transition-all">
                                Search Availabilities <i class="fa-solid fa-arrow-right ms-2 small"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
    function toggleReturnDate(show) {
        const container = document.getElementById('returnDateContainer');
        const input = document.getElementById('return_date');
        if (show) {
            container.style.opacity = '1';
            container.style.pointerEvents = 'auto';
            input.setAttribute('required', 'required');
        } else {
            container.style.opacity = '0.3';
            container.style.pointerEvents = 'none';
            input.removeAttribute('required');
            input.value = '';
        }
    }
</script>
@endsection