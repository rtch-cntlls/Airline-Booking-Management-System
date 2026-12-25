@extends('layout.client')

@section('title', 'Skyline Airways | Flight Search Results')

@section('content')
@php
    $departureDate = \Carbon\Carbon::parse($searchParams['departure_date']);
    $cabinLabel = match ($searchParams['class']) {
        'first'    => 'First Class',
        'business' => 'Business Class',
        default    => 'Economy Class',
    };
@endphp

<header class="search-header">
    <div class="container py-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <p class="search-eyebrow mb-1">Outbound Selection</p>
                <h1 class="search-title mb-0">Select Your Outbound Flight</h1>
            </div>

            <div class="search-summary">
                <span>
                    <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                    {{ $departureDate->format('M d, Y') }}
                </span>
                <span class="summary-divider" aria-hidden="true">/</span>
                <span>
                    <i class="bi bi-person-workspace me-1" aria-hidden="true"></i>
                    {{ $cabinLabel }}
                </span>
            </div>
        </div>
    </div>
</header>

<main class="search-page container py-5">
    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-3 small mb-4 py-2 px-3" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="row g-4 align-items-start">
        <aside class="col-lg-4 col-xl-3">
            <div class="filter-panel">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 filter-panel-header">
                    <h2 class="filter-heading mb-0">Modify Search</h2>
                    <span class="live-indicator">Live fares</span>
                </div>

                <form action="{{ route('client.flights.search') }}" method="GET" class="d-flex flex-column gap-3">
                    <div>
                        <label for="searchOriginAirport" class="filter-label">Origin Airport</label>
                        <select id="searchOriginAirport" name="departure_airport_id" class="form-select filter-control" required>
                            @foreach($airports as $airport)
                                <option
                                    value="{{ $airport->id }}"
                                    @selected((int) $airport->id === (int) $searchParams['departure_airport_id'])
                                >
                                    {{ $airport->city }} ({{ strtoupper($airport->iata_code) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="searchDestinationAirport" class="filter-label">Destination Airport</label>
                        <select id="searchDestinationAirport" name="arrival_airport_id" class="form-select filter-control" required>
                            @foreach($airports as $airport)
                                <option
                                    value="{{ $airport->id }}"
                                    @selected((int) $airport->id === (int) $searchParams['arrival_airport_id'])
                                >
                                    {{ $airport->city }} ({{ strtoupper($airport->iata_code) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="searchDepartureDate" class="filter-label">Travel Date</label>
                        <input
                            type="date"
                            id="searchDepartureDate"
                            name="departure_date"
                            class="form-control filter-control"
                            min="{{ now()->format('Y-m-d') }}"
                            value="{{ $searchParams['departure_date'] }}"
                            required
                        >
                    </div>

                    <div>
                        <label for="searchCabinClass" class="filter-label">Cabin Class</label>
                        <select id="searchCabinClass" name="class" class="form-select filter-control" required>
                            <option value="economy" @selected($searchParams['class'] === 'economy')>Economy</option>
                            <option value="business" @selected($searchParams['class'] === 'business')>Business</option>
                            <option value="first" @selected($searchParams['class'] === 'first')>First Class</option>
                        </select>
                    </div>

                    <button type="submit" class="filter-apply-btn mt-1">
                        Update results
                    </button>
                </form>
            </div>
        </aside>

        <section class="col-lg-8 col-xl-9" aria-label="Available flights">
            @if($flights->isEmpty())
                <div class="empty-results text-center">
                    <div class="empty-icon mx-auto mb-3" aria-hidden="true">
                        <i class="bi bi-airplane"></i>
                    </div>
                    <h2 class="empty-title mb-1">No flights available</h2>
                    <p class="empty-copy mx-auto mb-4">
                        No scheduled departures matched your route or date. Try adjusting your search filters.
                    </p>
                    <a href="{{ route('client.home') }}" class="secondary-action-btn">
                        Back to home
                    </a>
                </div>
            @else
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 px-1">
                    <span class="results-count">
                        Showing <strong>{{ $flights->count() }}</strong> direct {{ \Illuminate\Support\Str::plural('flight', $flights->count()) }}
                    </span>
                    <span class="fare-note">Base tariffs in PHP before checkout adjustments</span>
                </div>

                <div class="d-flex flex-column gap-3">
                    @foreach($flights as $flight)
                        @php
                            $route = $flight->route;
                            $origin = $route?->departureAirport;
                            $destination = $route?->arrivalAirport;

                            $classPrice = $route?->classPrices?->firstWhere('class', $searchParams['class']);
                            $fallbackMultiplier = match ($searchParams['class']) {
                                'first'    => 2.5,
                                'business' => 1.75,
                                default    => 1.0,
                            };
                            $multiplier = $classPrice ? (float) $classPrice->multiplier : $fallbackMultiplier;
                            $displayFare = (float) ($route?->base_price ?? 0) * $multiplier;

                            $durationMinutes = (int) ($route?->estimated_duration_minutes ?? 0);
                            $durationLabel = $durationMinutes > 0
                                ? intdiv($durationMinutes, 60) . 'h ' . ($durationMinutes % 60) . 'm'
                                : 'Direct';

                            $departureAt = $flight->departure_time;
                            $arrivalAt = $flight->arrival_time;
                            $crossesDay = $departureAt && $arrivalAt && ! $arrivalAt->isSameDay($departureAt);
                        @endphp

                        <article class="flight-result-card">
                            <div class="row align-items-center g-4">
                                <div class="col-md-3 flight-carrier">
                                    <span class="carrier-name">Skyline Airways</span>
                                    <h3 class="flight-code mb-1">{{ strtoupper($flight->flight_number) }}</h3>
                                    <span class="aircraft-model">
                                        <i class="bi bi-airplane me-1" aria-hidden="true"></i>
                                        {{ $flight->airplane?->model ?? 'Airbus A320' }}
                                    </span>
                                </div>

                                <div class="col-md-6">
                                    <div class="leg-grid">
                                        <div class="leg-endpoint">
                                            <div class="leg-code">{{ strtoupper($origin?->iata_code ?? '---') }}</div>
                                            <div class="leg-time">{{ $departureAt?->format('g:i A') ?? '--:--' }}</div>
                                            <div class="leg-city text-truncate">{{ $origin?->city ?? 'Unknown' }}</div>
                                        </div>

                                        <div class="leg-track" aria-label="Flight duration {{ $durationLabel }}">
                                            <span class="leg-duration">{{ $durationLabel }}</span>
                                            <div class="leg-line">
                                                <span class="leg-dot"></span>
                                                <span class="leg-bar"></span>
                                                <i class="bi bi-airplane-fill leg-plane" aria-hidden="true"></i>
                                                <span class="leg-bar"></span>
                                                <span class="leg-dot"></span>
                                            </div>
                                            <span class="leg-status">Non-stop</span>
                                        </div>

                                        <div class="leg-endpoint leg-endpoint--end">
                                            <div class="leg-code">{{ strtoupper($destination?->iata_code ?? '---') }}</div>
                                            <div class="leg-time">
                                                {{ $arrivalAt?->format('g:i A') ?? '--:--' }}
                                                @if($crossesDay)
                                                    <sup class="day-offset">+1d</sup>
                                                @endif
                                            </div>
                                            <div class="leg-city text-truncate">{{ $destination?->city ?? 'Unknown' }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3 flight-booking">
                                    <span class="fare-caption">Per passenger · {{ $cabinLabel }}</span>
                                    <div class="fare-price">₱{{ number_format($displayFare, 2) }}</div>

                                    <form action="{{ route('client.booking.passengers') }}" method="POST" data-select-flight-form>
                                        @csrf
                                        <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                                        <input type="hidden" name="class" value="{{ $searchParams['class'] }}">
                                        <button type="submit" class="select-seat-btn">
                                            <span>Select seat</span>
                                            <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</main>
@push('scripts')
    <script src="{{ asset('scripts/client/search-results.js') }}" defer></script>
@endpush
@endsection
