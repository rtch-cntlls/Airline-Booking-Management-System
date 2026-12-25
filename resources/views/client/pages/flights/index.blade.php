@extends('layout.client')

@section('title', 'All Flights — Skyline Airways')

@section('content')
<section class="flights-page container py-5">

    {{-- Header --}}
    <div class="flights-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 pb-3">
        <div>
            <p class="section-label mb-1">Network Schedule</p>
            <h1 class="page-heading mb-1">All Available Flights</h1>
            <p class="section-subtext mb-0">
                Browse all upcoming scheduled departures across our network.
            </p>
        </div>

        <span class="flight-count-badge">
            {{ number_format($flights->total()) }} {{ $flights->total() === 1 ? 'flight' : 'flights' }} available
        </span>
    </div>

    {{-- Filters --}}
    <form action="{{ route('client.flights.index') }}" method="GET" class="flights-filter-bar mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-sm-6 col-lg-3">
                <label for="filterOrigin" class="filter-label">From</label>
                <select id="filterOrigin" name="departure_airport_id" class="form-select filter-input">
                    <option value="">All origins</option>
                    @foreach($airports as $airport)
                        <option
                            value="{{ $airport->id }}"
                            @selected((int) ($filters['departure_airport_id'] ?? 0) === (int) $airport->id)
                        >
                            {{ $airport->city }} ({{ strtoupper($airport->iata_code) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <label for="filterDestination" class="filter-label">To</label>
                <select id="filterDestination" name="arrival_airport_id" class="form-select filter-input">
                    <option value="">All destinations</option>
                    @foreach($airports as $airport)
                        <option
                            value="{{ $airport->id }}"
                            @selected((int) ($filters['arrival_airport_id'] ?? 0) === (int) $airport->id)
                        >
                            {{ $airport->city }} ({{ strtoupper($airport->iata_code) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-sm-6 col-lg-2">
                <label for="filterDate" class="filter-label">Date</label>
                <input
                    type="date"
                    id="filterDate"
                    name="departure_date"
                    min="{{ now()->format('Y-m-d') }}"
                    value="{{ $filters['departure_date'] ?? '' }}"
                    class="form-control filter-input"
                >
            </div>

            <div class="col-12 col-sm-6 col-lg-2">
                <label for="filterClass" class="filter-label">Cabin</label>
                <select id="filterClass" name="class" class="form-select filter-input">
                    <option value="economy" @selected(($filters['class'] ?? 'economy') === 'economy')>Economy</option>
                    <option value="business" @selected(($filters['class'] ?? '') === 'business')>Business</option>
                    <option value="first" @selected(($filters['class'] ?? '') === 'first')>First</option>
                </select>
            </div>

            <div class="col-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="filter-submit-btn flex-grow-1">Apply</button>
                <a href="{{ route('client.flights.index') }}" class="filter-reset-btn" aria-label="Clear filters">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Flights Grid --}}
    @if($flights->isEmpty())
        <div class="empty-flights text-center">
            <div class="empty-icon mx-auto mb-3" aria-hidden="true">
                <i class="bi bi-airplane"></i>
            </div>
            <h2 class="empty-heading mb-1">No matching flights found</h2>
            <p class="empty-text mb-3">
                Try clearing your filters or selecting another departure date.
            </p>
            <a href="{{ route('client.flights.index') }}" class="select-flight-btn">
                View all flights
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($flights as $flight)
                @php
                    $route = $flight->route;
                    $origin = $route?->departureAirport;
                    $destination = $route?->arrivalAirport;

                    $departureAt = \Carbon\Carbon::parse($flight->departure_time);
                    $arrivalAt = $flight->arrival_time ? \Carbon\Carbon::parse($flight->arrival_time) : null;
                    $crossesDay = $arrivalAt && ! $arrivalAt->isSameDay($departureAt);

                    $durationMin = (int) ($route?->estimated_duration_minutes ?? 0);
                    $durationLabel = $durationMin > 0
                        ? intdiv($durationMin, 60) . 'h ' . ($durationMin % 60) . 'm'
                        : 'Direct';

                    $daysOut = max(0, (int) now()->startOfDay()->diffInDays($departureAt->copy()->startOfDay(), false));
                    $leadLabel = match (true) {
                        $daysOut === 0 => 'Departs today',
                        $daysOut === 1 => 'Departs tomorrow',
                        $daysOut <= 14 => "In {$daysOut} days · tight window",
                        default        => "In {$daysOut} days",
                    };

                    $selectedClass = $filters['class'] ?? 'economy';
                    $classMultiplier = (float) ($route?->classPrices?->firstWhere('class', $selectedClass)?->multiplier ?? 1.00);
                    $displayFare = (float) ($route?->base_price ?? 0) * $classMultiplier;

                    $bookingQuery = http_build_query([
                        'departure_airport_id' => $route?->departure_airport_id,
                        'arrival_airport_id'   => $route?->arrival_airport_id,
                        'departure_date'       => $departureAt->format('Y-m-d'),
                        'class'                => $selectedClass,
                    ]);
                @endphp

                <div class="col-lg-4 col-md-6">
                    <article class="flight-card h-100 d-flex flex-column">
                        <div class="flight-card-header d-flex justify-content-between align-items-start gap-2">
                            <div class="min-w-0">
                                <div class="route-cities text-truncate">
                                    {{ $origin?->city ?? 'Origin' }}
                                    <span class="city-divider" aria-hidden="true">/</span>
                                    {{ $destination?->city ?? 'Destination' }}
                                </div>
                                <div class="aircraft-info">
                                    {{ $flight->airplane?->model ?? 'Assigned aircraft' }}
                                    <span class="info-dot" aria-hidden="true">&middot;</span>
                                    {{ $leadLabel }}
                                </div>
                            </div>
                            <span class="flight-number flex-shrink-0">
                                {{ strtoupper($flight->flight_number) }}
                            </span>
                        </div>

                        <div class="flight-schedule my-3">
                            <div class="airport-stop">
                                <span class="stop-time">{{ $departureAt->format('H:i') }}</span>
                                <span class="stop-code">{{ strtoupper($origin?->iata_code ?? '---') }}</span>
                            </div>

                            <div class="flight-duration flex-grow-1 px-2" aria-label="Flight duration {{ $durationLabel }}">
                                <span class="duration-label">{{ $durationLabel }}</span>
                                <div class="route-line">
                                    <span class="route-dot"></span>
                                    <span class="route-track"></span>
                                    <span class="route-dot"></span>
                                </div>
                                <span class="stop-type">Non-stop</span>
                            </div>

                            <div class="airport-stop text-end">
                                <span class="stop-time">
                                    {{ $arrivalAt ? $arrivalAt->format('H:i') : '--:--' }}
                                    @if($crossesDay)
                                        <sup class="next-day">+1d</sup>
                                    @endif
                                </span>
                                <span class="stop-code">{{ strtoupper($destination?->iata_code ?? '---') }}</span>
                            </div>
                        </div>

                        <div class="flight-meta d-flex justify-content-between align-items-center mb-3">
                            <span>{{ $departureAt->format('D, M j, Y') }}</span>
                            <span>{{ ucfirst($selectedClass) }}</span>
                        </div>

                        <div class="flight-card-footer mt-auto pt-3 d-flex align-items-end justify-content-between gap-3">
                            <div>
                                <span class="price-label d-block">Base fare</span>
                                <span class="price-amount">₱{{ number_format($displayFare, 2) }}</span>
                            </div>

                            <a href="{{ route('client.flights.search') . '?' . $bookingQuery }}" class="select-flight-btn">
                                Select flight
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        @if($flights->hasPages())
            <div class="card-footer px-3 pt-5">
                {{ $flights->links('pagination::bootstrap-5') }}
            </div>
        @endif
    @endif

</section>
@endsection
