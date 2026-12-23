@extends('layout.client')

@section('title', 'Skyline Airways | Real-Time Flight Tracker')

@section('content')
<div class="banner bg-dark text-white py-5 position-relative overflow-hidden">
    <div class="container my-lg-4 position-relative z-1 text-center">
        <h1 class="display-5 fw-bold text-white tracking-tight mb-3">Check Flight Status</h1>
        <p class="text-white-50 mx-auto mb-4" style="max-width: 540px;">Track any Skyline Airways flight in real-time. Enter your flight number below to view schedule updates, gate details, and progress.</p>

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <form action="{{ route('client.flight_status') }}" method="GET" class="flight-status-search-form bg-white p-2 rounded-pill shadow-lg d-flex align-items-center">
                    <div class="input-group border-0">
                        <span class="input-group-text bg-transparent border-0 ps-3 text-muted"><i class="bi bi-search"></i></span>
                        <input
                            type="text"
                            name="flight_number"
                            class="form-control form-control-sm border-0 shadow-none text-dark fw-bold text-uppercase py-2"
                            placeholder="Enter flight number (e.g. SK204)"
                            value="{{ request('flight_number') }}"
                            minlength="3"
                            maxlength="10"
                            pattern="[A-Za-z0-9]+"
                            required
                        >
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-semibold text-nowrap">
                        Track Flight
                    </button>
                </form>

                @error('flight_number')
                    <div class="text-warning small mt-2">{{ $message }}</div>
                @enderror
                @error('status_error')
                    <div class="text-warning small mt-2">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>

<main class="container my-5 py-3">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            @if(request()->filled('flight_number'))
                @if($flightData)
                    @php
                        $route = $flightData->route;
                        $duration = (int) ($route?->estimated_duration_minutes ?? 0);
                    @endphp
                    <div class="border rounded-4 p-4 p-md-5 bg-white shadow-sm">
                        <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-4 mb-4 gap-3">
                            <div>
                                <span class="text-uppercase fs-xs fw-bold text-primary tracking-wider d-block mb-1">Flight Number</span>
                                <h2 class="h3 fw-bold text-dark mb-0">Flight {{ $flightData->flight_number }}</h2>
                            </div>
                            <div class="text-md-end">
                                <span class="text-uppercase fs-xs fw-bold text-muted tracking-wider d-block mb-1">Aircraft Assigned</span>
                                <span class="fw-semibold text-dark fs-sm">{{ $flightData->airplane?->model ?? 'TBD' }} ({{ $flightData->airplane?->tail_number ?? 'N/A' }})</span>
                            </div>
                            <div>
                                @php
                                    $statusClasses = [
                                        'Scheduled' => 'bg-secondary text-secondary',
                                        'Delayed' => 'bg-danger text-danger',
                                        'Boarding' => 'bg-warning text-dark',
                                        'Departed' => 'bg-primary text-primary',
                                        'Landed' => 'bg-success text-success',
                                        'Cancelled' => 'bg-dark text-dark'
                                    ];
                                    $currentClass = $statusClasses[$flightData->status] ?? 'bg-secondary text-secondary';
                                @endphp
                                <span class="badge {{ $currentClass }} bg-opacity-10 px-3 py-2 rounded-pill small text-uppercase fw-bold border">{{ $flightData->status }}</span>
                            </div>
                        </div>

                        <div class="row align-items-center g-4 py-3">
                            <div class="col-md-5">
                                <div class="bg-light p-4 rounded-4 h-100">
                                    <span class="text-uppercase fs-xs fw-bold text-primary d-block mb-1">Departure</span>
                                    <div class="display-4 fw-bold text-dark mb-1">{{ $route?->departureAirport?->iata_code ?? '---' }}</div>
                                    <h5 class="fw-bold text-dark mb-1">{{ $route?->departureAirport?->city ?? 'Unknown' }}</h5>
                                    <p class="text-muted fs-xs mb-3">{{ $route?->departureAirport?->name ?? '' }}</p>
                                    <div class="border-top pt-3">
                                        <span class="text-muted fs-xs d-block">Scheduled Time</span>
                                        <strong class="text-dark fs-sm">{{ $flightData->departure_time?->format('M d, Y - H:i') ?? 'TBD' }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2 text-center py-3 py-md-0">
                                <div class="flight-status-plane-icon bg-light text-dark p-3 rounded-circle d-inline-block shadow-sm mb-2">
                                    <i class="bi bi-airplane fs-4"></i>
                                </div>
                                <span class="text-muted fs-xs d-block font-monospace">{{ intdiv($duration, 60) }}h {{ $duration % 60 }}m</span>
                                <span class="text-muted fs-xs d-block">{{ number_format((int) ($route?->distance_miles ?? 0)) }} Miles</span>
                            </div>

                            <div class="col-md-5">
                                <div class="bg-light p-4 rounded-4 h-100">
                                    <span class="text-uppercase fs-xs fw-bold text-success d-block mb-1">Arrival</span>
                                    <div class="display-4 fw-bold text-dark mb-1">{{ $route?->arrivalAirport?->iata_code ?? '---' }}</div>
                                    <h5 class="fw-bold text-dark mb-1">{{ $route?->arrivalAirport?->city ?? 'Unknown' }}</h5>
                                    <p class="text-muted fs-xs mb-3">{{ $route?->arrivalAirport?->name ?? '' }}</p>
                                    <div class="border-top pt-3">
                                        <span class="text-muted fs-xs d-block">Expected Arrival</span>
                                        <strong class="text-dark fs-sm">{{ $flightData->arrival_time?->format('M d, Y - H:i') ?? 'TBD' }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="border-top pt-4 mt-4 d-flex justify-content-between align-items-center text-muted fs-xs">
                            <span><i class="bi bi-clock me-1"></i> Times shown in local airport timezones.</span>
                            <span class="fw-semibold text-success">Live Tracking Active</span>
                        </div>
                    </div>
                @else
                    <div class="border rounded-4 p-5 text-center bg-white shadow-sm">
                        <i class="bi bi-exclamation-triangle fs-3"></i>
                        <h6 class="fw-bold text-dark mb-2">Flight Not Found</h6>
                        <p class="text-secondary small mx-auto mb-0" style="max-width: 380px;">We couldn't find any active flight record matching "<strong>{{ strtoupper(request('flight_number')) }}</strong>". Please double-check your flight number and try again.</p>
                    </div>
                @endif
            @else
                <div class="border border-dashed p-5 text-center rounded-4 bg-white shadow-sm">
                    <i class="bi bi-radar fs-2"></i>
                    <h6 class="fw-bold text-dark mb-1">Ready to Track</h6>
                    <p class="text-secondary small mx-auto mb-0" style="max-width: 320px;">Use the search bar above to look up any flight schedule and status instantly.</p>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection
