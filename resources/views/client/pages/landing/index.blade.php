@extends('layout.client')

@section('title', 'Skyline Airways | Premium Global Routes')

@section('content')
<section class="position-relative min-vh-100 d-flex align-items-center pt-5 overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(circle at 50% 20%, #0d3b66 0%, #030712 70%); z-index: -2;"></div>
    <div class="position-absolute top-0 start-50 translate-middle-x w-100 h-100 opacity-30" style="background-image: url('https://images.unsplash.com/photo-1506012787146-f92b2d7d6d96?auto=format&fit=crop&w=2000&q=80'); background-size: cover; background-position: center; filter: grayscale(100%) contrast(120%); mix-blend-mode: overlay; z-index: -1;"></div>

    <div class="container position-relative" style="z-index: 2; padding-top: 80px; padding-bottom: 60px;">
        <div class="row align-items-center g-5">
            
            <div class="col-lg-6">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill mb-4" style="background: rgba(56, 189, 248, 0.08); border: 1px solid rgba(56, 189, 248, 0.2);">
                    <span class="spinner-grow spinner-grow-sm text-info" role="status"></span>
                    <span class="text-info fw-semibold fs-7 text-uppercase tracking-wider" style="font-size: 0.75rem; letter-spacing: 0.1em;">Next-Gen Flight Infrastructure</span>
                </div>

                <h1 class="display-hero mb-4">
                    Travel Beyond <br><span class="text-gradient-accent">Expectations.</span>
                </h1>

                <p class="fs-5 text-secondary mb-5 pe-lg-4" style="max-width: 520px; font-weight: 400; line-height: 1.6;">
                    Uncompromising flight performance structures built seamlessly around your itinerary. Experience precision aviation refined.
                </p>

                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <a href="#booking-engine" class="btn btn-sky-primary d-inline-flex align-items-center gap-2">
                        Book Journey <i class="fa-solid fa-arrow-right fs-7"></i>
                    </a>
                    <a href="#live-tracker" class="btn btn-outline-light rounded-pill px-4 py-3 fw-semibold border-opacity-25 d-inline-flex align-items-center gap-2" style="border-color: rgba(255,255,255,0.2);">
                        <i class="fa-solid fa-radar text-info"></i> Track Flight
                    </a>
                </div>
            </div>

            <div class="col-lg-6" id="booking-engine">
                <div class="sky-glass-card p-4 p-md-5 position-relative">
                    
                    @if(session('error'))
                        <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-20 text-danger d-flex align-items-center rounded-3 mb-4" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-3 fs-5"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif

                    <ul class="nav nav-pills sky-nav-pills mb-4 gap-2 border-bottom border-white border-opacity-10 pb-3" id="engineTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="flights-tab" data-bs-toggle="tab" data-bs-target="#flights-panel" type="button">
                                <i class="fa-solid fa-plane-departure me-2"></i>Book Route
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="tracker-tab" data-bs-toggle="tab" data-bs-target="#tracker-panel" type="button">
                                <i class="fa-solid fa-crosshairs me-2"></i>Live Status
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content" id="engineTabsContent">
                        
                        <div class="tab-pane fade show active" id="flights-panel" role="tabpanel">
                            <form action="{{ route('client.flights.search') }}" method="GET">
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label text-uppercase fs-8 text-secondary fw-bold" style="letter-spacing: 0.05em;">Origin</label>
                                        <select name="departure_airport_id" class="form-select sky-field" required>
                                            <option value="" disabled selected>Leaving from...</option>
                                            @foreach($airports as $airport)
                                                <option value="{{ $airport->id }}">{{ $airport->city }} ({{ $airport->iata_code }})</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label text-uppercase fs-8 text-secondary fw-bold" style="letter-spacing: 0.05em;">Destination</label>
                                        <select name="arrival_airport_id" class="form-select sky-field" required>
                                            <option value="" disabled selected>Going to...</option>
                                            @foreach($airports as $airport)
                                                <option value="{{ $airport->id }}">{{ $airport->city }} ({{ $airport->iata_code }})</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label text-uppercase fs-8 text-secondary fw-bold" style="letter-spacing: 0.05em;">Departure Date</label>
                                        <input type="date" name="departure_date" class="form-control sky-field" min="{{ date('Y-m-d') }}" required>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label text-uppercase fs-8 text-secondary fw-bold" style="letter-spacing: 0.05em;">Cabin Experience</label>
                                        <select name="class" class="form-select sky-field">
                                            <option value="economy" selected>Economy Class</option>
                                            <option value="business">Business Suite</option>
                                            <option value="first">First Executive</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mt-4 pt-2 d-flex align-items-center justify-content-between flex-wrap gap-3">
                                    <span class="text-secondary small d-flex align-items-center gap-2">
                                        <i class="fa-solid fa-shield-halved text-info"></i> Dynamic rate optimization active
                                    </span>
                                    <button type="submit" class="btn btn-sky-primary px-4 py-2.5 w-100 w-sm-auto">
                                        Search Routes <i class="fa-solid fa-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="tracker-panel" role="tabpanel">
                            <form action="{{ route('client.track') }}" method="POST" id="status-tracker-form">
                                @csrf
                                <div class="mb-4">
                                    <label class="form-label text-uppercase fs-8 text-secondary fw-bold" style="letter-spacing: 0.05em;">Flight Ident / Tracking Number</label>
                                    <div class="input-group">
                                        <input type="text" name="flight_number" class="form-control sky-field text-uppercase" placeholder="e.g. SK102" value="{{ old('flight_number') }}" required>
                                        <button type="submit" class="btn btn-sky-primary px-4">
                                            <i class="fa-solid fa-magnifying-glass"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>

                            @if(session('tracked_flight'))
                                @php $tracked = session('tracked_flight'); @endphp
                                <div class="p-3 rounded-4 border border-white border-opacity-10" style="background: rgba(255, 255, 255, 0.02);">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <span class="text-secondary fs-8 text-uppercase">Flight Ident</span>
                                            <h5 class="fw-bold text-white mb-0">{{ $tracked->flight_number }}</h5>
                                        </div>
                                        <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-30 rounded-pill px-3 py-2">
                                            {{ $tracked->status }}
                                        </span>
                                    </div>
                                    <div class="row align-items-center text-center g-0">
                                        <div class="col-5">
                                            <h3 class="fw-bold text-white mb-0">{{ $tracked->route->departureAirport->iata_code }}</h3>
                                            <p class="text-secondary small mb-1">{{ $tracked->route->departureAirport->city }}</p>
                                            <span class="badge bg-white bg-opacity-10 text-light fw-normal">{{ \Carbon\Carbon::parse($tracked->departure_time)->format('g:i A') }}</span>
                                        </div>
                                        <div class="col-2 text-info">
                                            <i class="fa-solid fa-plane fs-5"></i>
                                        </div>
                                        <div class="col-5">
                                            <h3 class="fw-bold text-white mb-0">{{ $tracked->route->arrivalAirport->iata_code }}</h3>
                                            <p class="text-secondary small mb-1">{{ $tracked->route->arrivalAirport->city }}</p>
                                            <span class="badge bg-white bg-opacity-10 text-light fw-normal">{{ \Carbon\Carbon::parse($tracked->arrival_time)->format('g:i A') }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@include('client.pages.landing.includes.flight')
@include('client.pages.landing.includes.trends')
@include('client.pages.landing.includes.about')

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

    document.addEventListener("scroll", function() {
        const parallaxBg = document.getElementById("parallax-bg");
        if (parallaxBg) {
            let offset = window.pageYOffset;
            parallaxBg.style.transform = `translateY(${offset * 0.4}px)`;
        }
    }, { passive: true });
</script>
@endsection