<section class="flight-section container py-5 my-3" aria-labelledby="recommended-flights-heading">
    <div class="section-header d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 pb-3 reveal-node">
        <div>
            <p class="section-label mb-1">Network Schedule</p>
            <h2 id="recommended-flights-heading" class="section-heading mb-1">Recommended Journeys</h2>
            <p class="section-subtext mb-0">
                Upcoming non-stop departures with aircraft assignments and Economy base fares.
            </p>
        </div>

       <a href="{{ route('client.flights.index') }}" class="view-all-link">
            <span>All flights</span>
            <i class="bi bi-arrow-right arrow-icon" aria-hidden="true"></i>
        </a>
    </div>

    @if($recommendedFlights->isEmpty())
        <div class="empty-flights text-center reveal-node stagger-1">
            <div class="empty-icon mx-auto mb-3" aria-hidden="true">
                <i class="bi bi-airplane"></i>
            </div>
            <h3 class="empty-heading mb-1">No scheduled departures in this window</h3>
            <p class="empty-text mb-0">
                Try searching a specific date or airport pair to check later inventory.
            </p>
        </div>
    @else
        <div class="row g-4">
            @foreach($recommendedFlights as $index => $flight)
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

                    $economyMultiplier = (float) ($route?->classPrices?->firstWhere('class', 'economy')?->multiplier ?? 1.00);
                    $economyBaseFare = (float) ($route?->base_price ?? 0) * $economyMultiplier;

                    $bookingQuery = http_build_query([
                        'departure_airport_id' => $route?->departure_airport_id,
                        'arrival_airport_id'   => $route?->arrival_airport_id,
                        'departure_date'       => $departureAt->format('Y-m-d'),
                        'class'                => 'economy',
                    ]);
                @endphp

                <div class="col-lg-4 col-md-6 reveal-node {{ 'stagger-' . (($index % 3) + 1) }}">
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
                            <span>Economy</span>
                        </div>

                        <div class="flight-card-footer mt-auto pt-3 d-flex align-items-end justify-content-between gap-3">
                            <div>
                                <span class="price-label d-block">Base fare</span>
                                <span class="price-amount">₱{{ number_format($economyBaseFare, 2) }}</span>
                            </div>

                            <a href="{{ route('client.flights.search') . '?' . $bookingQuery }}" class="select-flight-btn">
                                Select flight
                            </a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif
</section>
