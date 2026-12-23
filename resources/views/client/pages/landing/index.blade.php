@extends('layout.client')

@section('title', 'Skyline Airways | Premium Global Routes')

@section('content')
<section class="landing-page-hero-viewport position-relative d-flex flex-column justify-content-between overflow-hidden">
    <div class="landing-page-hero-bg-media"></div>
    <div class="container position-relative pt-5 mt-lg-4 mb-5" style="z-index: 2;">
        <div class="row">
            <div class="col-lg-8 col-xl-7 mt-5">
                <h1 class="landing-page-hero-title text-white fw-bold mb-3">
                    Your Journey, Simplified.
                    <span class="landing-page-hero-title-accent">Fly Across the Globe.</span>
                </h1>

                <p class="landing-page-hero-subtitle text-white mb-0">
                    Book direct domestic and international flights with reliable schedules, transparent fares, and exceptional comfort.
                </p>
            </div>
        </div>
    </div>

    <div class="container position-relative pb-5 mt-5" style="z-index: 3;">
        <div class="landing-page-booking-matrix-card p-4">

            @if(session('error'))
                <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-20 text-danger d-flex align-items-center rounded-3 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            <div class="d-flex align-items-center justify-content-between border-bottom border-white border-opacity-10 pb-3 mb-4 flex-wrap gap-3">
                <ul class="nav nav-pills landing-page-matrix-pills gap-2" id="landingPageEngineTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="landing-page-flights-tab" data-bs-toggle="tab" data-bs-target="#landing-page-flights-panel" type="button">
                            <i class="bi bi-ticket-perforated me-2"></i>Book Flight
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="landing-page-tracker-tab" data-bs-toggle="tab" data-bs-target="#landing-page-tracker-panel" type="button">
                            <i class="bi bi-radar me-2"></i>Flight Status
                        </button>
                    </li>
                </ul>
            </div>

            <div class="tab-content" id="landingPageEngineTabsContent">

                <div class="tab-pane fade show active" id="landing-page-flights-panel" role="tabpanel">
                    <form action="{{ route('client.flights.search') }}" method="GET">
                        <div class="row g-3 align-items-end">

                            <div class="col-12 col-md-6 col-lg-3">
                                <label class="form-label text-white-50 fs-xs text-uppercase fw-bold mb-2">From</label>
                                <div class="input-group">
                                    <span class="input-group-text landing-page-field-icon-addon"><i class="bi bi-geo-alt"></i></span>
                                    <select name="departure_airport_id" class="form-select landing-page-matrix-field" required>
                                        <option value="" disabled {{ old('departure_airport_id') ? '' : 'selected' }}>Origin City</option>
                                        @foreach($airports as $airport)
                                            <option value="{{ $airport->id }}" {{ (int) old('departure_airport_id') === (int) $airport->id ? 'selected' : '' }}>
                                                {{ $airport->city }} ({{ $airport->iata_code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-3">
                                <label class="form-label text-white-50 fs-xs text-uppercase fw-bold mb-2">To</label>
                                <div class="input-group">
                                    <span class="input-group-text landing-page-field-icon-addon"><i class="bi bi-pin-map"></i></span>
                                    <select name="arrival_airport_id" class="form-select landing-page-matrix-field" required>
                                        <option value="" disabled {{ old('arrival_airport_id') ? '' : 'selected' }}>Destination City</option>
                                        @foreach($airports as $airport)
                                            <option value="{{ $airport->id }}" {{ (int) old('arrival_airport_id') === (int) $airport->id ? 'selected' : '' }}>
                                                {{ $airport->city }} ({{ $airport->iata_code }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-2">
                                <label class="form-label text-white-50 fs-xs text-uppercase fw-bold mb-2">Departure</label>
                                <input type="date" name="departure_date" class="form-control landing-page-matrix-field" min="{{ now()->format('Y-m-d') }}" value="{{ old('departure_date') }}" required>
                            </div>

                            <div class="col-12 col-md-6 col-lg-2">
                                <label class="form-label text-white-50 fs-xs text-uppercase fw-bold mb-2">Cabin Class</label>
                                <select name="class" class="form-select landing-page-matrix-field" required>
                                    <option value="economy" {{ old('class', 'economy') === 'economy' ? 'selected' : '' }}>Economy</option>
                                    <option value="business" {{ old('class') === 'business' ? 'selected' : '' }}>Business</option>
                                    <option value="first" {{ old('class') === 'first' ? 'selected' : '' }}>First Class</option>
                                </select>
                            </div>

                            <div class="col-12 col-lg-2">
                                <button type="submit" class="btn landing-page-btn-matrix-submit w-100 py-2.5">
                                    Find Flights <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

                <div class="tab-pane fade" id="landing-page-tracker-panel" role="tabpanel">
                    <form action="{{ route('client.track') }}" method="POST" id="landing-page-status-tracker-form">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-12 col-md-8 col-lg-9">
                                <label class="form-label text-white-50 fs-xs text-uppercase fw-bold mb-2">Flight Number</label>
                                <div class="input-group">
                                    <span class="input-group-text landing-page-field-icon-addon"><i class="bi bi-search"></i></span>
                                    <input
                                        type="text"
                                        name="flight_number"
                                        class="form-control landing-page-matrix-field text-uppercase"
                                        placeholder="e.g. SK102"
                                        value="{{ old('flight_number') }}"
                                        minlength="3"
                                        maxlength="10"
                                        pattern="[A-Za-z0-9]+"
                                        required
                                    >
                                </div>
                                @error('flight_number')
                                    <div class="text-warning fs-xs mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 col-md-4 col-lg-3">
                                <button type="submit" class="btn landing-page-btn-matrix-submit w-100 py-2.5">
                                    Track Flight <i class="bi bi-crosshair ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    @if(session('tracked_flight'))
                        @php $tracked = session('tracked_flight'); @endphp
                        <div class="p-3 rounded-3 border border-white border-opacity-10 bg-white bg-opacity-10 mt-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-white-50 fs-xs">Flight Number: <strong class="text-white">{{ $tracked['flight_number'] }}</strong></span>
                                <span class="badge bg-info text-dark rounded-pill px-3">{{ $tracked['status'] }}</span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between text-white text-center">
                                <div>
                                    <div class="fs-4 fw-bold">{{ $tracked['departure_iata'] }}</div>
                                    <div class="fs-xs text-white-50">{{ $tracked['departure_city'] }}</div>
                                </div>
                                <i class="bi bi-arrow-right text-info fs-4"></i>
                                <div>
                                    <div class="fs-4 fw-bold">{{ $tracked['arrival_iata'] }}</div>
                                    <div class="fs-xs text-white-50">{{ $tracked['arrival_city'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endif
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
    @if(session('tracked_flight') || $errors->has('flight_number'))
        document.addEventListener("DOMContentLoaded", function() {
            var trackerTab = document.querySelector('#landing-page-tracker-tab');
            if (trackerTab) {
                bootstrap.Tab.getInstance(trackerTab)?.show() || new bootstrap.Tab(trackerTab).show();
            }
        });
    @endif
</script>
@endsection
