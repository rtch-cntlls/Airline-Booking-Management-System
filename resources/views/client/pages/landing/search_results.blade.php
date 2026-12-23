@extends('layout.client')

@section('title', 'Skyline Airways | Flight Search Results')

@section('content')
<div class="search-results-hero bg-dark text-white py-4 border-bottom">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h1 class="h3 fw-bold text-white mb-0">Select Your Outbound Flight</h1>
            </div>
            <div class="d-flex align-items-center gap-3 text-dark fs-sm bg-white px-3 py-2 rounded-pill border border-white border-opacity-10">
                <span><i class="bi bi-calendar3 text-dark me-1"></i> {{ \Carbon\Carbon::parse($searchParams['departure_date'])->format('M d, Y') }}</span>
                <span class="opacity-25">|</span>
                <span class="text-capitalize"><i class="bi bi-person-workspace text-dark me-1"></i> {{ $searchParams['class'] }} Class</span>
            </div>
        </div>
    </div>
</div>

<main class="container py-5">
    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-3 small mb-4 py-2 px-3">
            {{ session('error') }}
        </div>
    @endif

    <div class="row g-4">
        <aside class="col-lg-4 col-xl-3">
            <div class="border rounded-4 p-4 bg-white shadow-sm position-sticky" style="top: 2rem;">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                    <h2 class="h6 fw-bold text-dark mb-0"><i class="bi bi-sliders me-2 text-primary"></i>Modify Search</h2>
                    <span class="fs-xs text-muted">Real-time</span>
                </div>

                <form action="{{ route('client.flights.search') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label text-uppercase fs-xs fw-bold text-secondary">Origin Airport</label>
                        <select name="departure_airport_id" class="form-select bg-light border-0 text-dark fs-sm" required>
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" {{ (int) $airport->id === (int) $searchParams['departure_airport_id'] ? 'selected' : '' }}>
                                    {{ $airport->city }} ({{ $airport->iata_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-uppercase fs-xs fw-bold text-secondary">Destination Airport</label>
                        <select name="arrival_airport_id" class="form-select bg-light border-0 text-dark fs-sm" required>
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" {{ (int) $airport->id === (int) $searchParams['arrival_airport_id'] ? 'selected' : '' }}>
                                    {{ $airport->city }} ({{ $airport->iata_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-uppercase fs-xs fw-bold text-secondary">Travel Date</label>
                        <input type="date" name="departure_date" class="form-control bg-light border-0 text-dark fs-sm" min="{{ now()->format('Y-m-d') }}" value="{{ $searchParams['departure_date'] }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-uppercase fs-xs fw-bold text-secondary">Cabin Class</label>
                        <select name="class" class="form-select bg-light border-0 text-dark fs-sm" required>
                            <option value="economy" {{ $searchParams['class'] === 'economy' ? 'selected' : '' }}>Economy</option>
                            <option value="business" {{ $searchParams['class'] === 'business' ? 'selected' : '' }}>Business</option>
                            <option value="first" {{ $searchParams['class'] === 'first' ? 'selected' : '' }}>First Class</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2.5 fw-semibold fs-sm shadow-sm">
                        Update Results <i class="bi bi-arrow-repeat ms-1"></i>
                    </button>
                </form>
            </div>
        </aside>

        <section class="col-lg-8 col-xl-9">
            @if($flights->isEmpty())
                <div class="border rounded-4 p-5 text-center bg-white shadow-sm">
                    <i class="bi bi-airplane fs-5"></i>
                    <h6 class="fw-bold text-dark mb-2">No Flights Available</h6>
                    <p class="text-secondary small mx-auto mb-4" style="max-width: 400px;">We couldn't find any active flights matching your selected origin, destination, or date. Please modify your search criteria.</p>
                    <a href="{{ route('client.home') }}" class="btn btn-outline-dark rounded-pill px-4 py-2 fs-sm fw-semibold">Back to Home</a>
                </div>
            @else
                <div class="d-flex align-items-center justify-content-between mb-3 px-1">
                    <span class="fs-sm text-muted">Showing <strong>{{ $flights->count() }}</strong> direct flight options</span>
                    <span class="badge bg-light text-dark border font-monospace fs-xs">PHP Fare Transparency</span>
                </div>

                <div class="d-flex flex-column gap-3">
                    @foreach($flights as $flight)
                        @php
                            $classPrice = $flight->route?->classPrices?->firstWhere('class', $searchParams['class']);
                            $fallbackMultiplier = match ($searchParams['class']) {
                                'first' => 2.5,
                                'business' => 1.75,
                                default => 1.0,
                            };
                            $multiplier = $classPrice ? (float) $classPrice->multiplier : $fallbackMultiplier;
                            $displayFare = (float) ($flight->route?->base_price ?? 0) * $multiplier;
                            $durationMinutes = (int) ($flight->route?->estimated_duration_minutes ?? 0);
                        @endphp

                        <div class="search-result-card border rounded-4 p-4 bg-white shadow-sm transition-all">
                            <div class="row align-items-center g-4">
                                <div class="col-md-3 border-end-md">
                                    <span class="text-uppercase fs-xs fw-bold text-primary tracking-wider d-block mb-1">Skyline Airways</span>
                                    <h3 class="h5 fw-bold text-dark mb-1">{{ $flight->flight_number }}</h3>
                                    <span class="text-muted fs-xs d-block"><i class="bi bi-airplane me-1"></i> {{ $flight->airplane?->model ?? 'Boeing 787' }}</span>
                                </div>

                                <div class="col-md-6">
                                    <div class="row text-center align-items-center g-2">
                                        <div class="col-4">
                                            <div class="fw-bold text-dark fs-2 mb-0">{{ $flight->route?->departureAirport?->iata_code ?? '---' }}</div>
                                            <div class="fw-semibold text-dark fs-sm">{{ $flight->departure_time?->format('g:i A') }}</div>
                                            <span class="text-muted fs-xs d-block text-truncate">{{ $flight->route?->departureAirport?->city ?? 'Unknown' }}</span>
                                        </div>

                                        <div class="col-4">
                                            <span class="text-muted fs-xs d-block mb-1 font-monospace">
                                                {{ intdiv($durationMinutes, 60) }}h {{ $durationMinutes % 60 }}m
                                            </span>
                                            <div class="position-relative border-top my-1">
                                                <i class="bi bi-airplane position-absolute top-50 start-50 translate-middle text-primary bg-white px-2 fs-xs"></i>
                                            </div>
                                            <span class="badge bg-success bg-opacity-10 text-success fs-xs border border-success border-opacity-20 rounded-pill px-2 py-0.5">Non-stop</span>
                                        </div>

                                        <div class="col-4">
                                            <div class="fw-bold text-dark fs-2 mb-0">{{ $flight->route?->arrivalAirport?->iata_code ?? '---' }}</div>
                                            <div class="fw-semibold text-dark fs-sm">{{ $flight->arrival_time?->format('g:i A') }}</div>
                                            <span class="text-muted fs-xs d-block text-truncate">{{ $flight->route?->arrivalAirport?->city ?? 'Unknown' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3 text-center text-md-end">
                                    <span class="text-muted fs-xs d-block">Price per passenger</span>
                                    <div class="h4 fw-bold text-dark my-1">
                                        ₱{{ number_format($displayFare, 2) }}
                                    </div>

                                    <form action="{{ route('client.booking.passengers') }}" method="POST" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                                        @csrf
                                        <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                                        <input type="hidden" name="class" value="{{ $searchParams['class'] }}">
                                        <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 mt-2 fw-semibold fs-sm">
                                            Select Seat <i class="bi bi-chevron-right ms-1 fs-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</main>
@endsection
