@extends('layout.client')

@section('title', 'Skyline Airways | Real-Time Flight Tracker')

@section('content')
<main class="container mt-3">
    <div class="row mb-2 text-center">
        <div class="col-lg-6 mx-auto">
            <span class="badge bg-dark bg-opacity-10 text-dark mb-2 px-3 py-1 rounded-pill small text-uppercase tracking-wider">Live Operations Hub</span>
            <h2 class="fw-bold text-dark tracking-tight">Flight Status & Radar Tracking</h2>
            <p class="text-muted small">Verify actual runway timelines, delays, and tail assignments across our global travel network.</p>
        </div>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-lg-4">
            <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white position-sticky" style="top: 2rem;">
                <h5 class="fw-bold text-dark mb-3">Locate Flight</h5>
                
                <form action="{{ route('client.flight_status') }}" method="GET">
                    <div class="mb-4">
                        <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Flight Serial Designator</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 text-muted"><i class="fa-solid fa-plane-up"></i></span>
                            <input type="text" name="flight_number" class="form-control bg-light border-0 px-3 py-2 text-dark fw-bold tracking-wider text-uppercase" placeholder="e.g., SK-204" value="{{ request('flight_number') }}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 rounded-pill py-2.5 fw-medium shadow-sm transition-all">
                        Query Global Infrastructure <i class="fa-solid fa-magnifying-glass ms-1 small"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            @if(request()->has('flight_number'))
                @if($flightData)
                    <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white h-100 d-flex flex-column justify-content-between">
                    
                        <div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-4 gap-2">
                                <div>
                                    <h4 class="fw-bold mb-0 text-dark tracking-tight">Flight {{ $flightData->flight_number }}</h4>
                                    <p class="text-muted small mb-0">Equipment Assignment: <strong class="text-secondary">{{ $flightData->airplane->model }} (Tail #{{ $flightData->airplane->tail_number }})</strong></p>
                                </div>
                                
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

                        <div class="my-auto py-4">
                            <div class="row align-items-center text-center">
           
                                <div class="col-md-4 text-md-start">
                                    <span class="text-primary fw-bold text-uppercase small tracking-wider">Departure</span>
                                    <h1 class="fw-black my-1 text-dark tracking-tighter" style="font-size: 3rem;">{{ $flightData->route->departureAirport->iata_code }}</h1>
                                    <h6 class="fw-bold mb-0 text-dark text-truncate">{{ $flightData->route->departureAirport->city }}</h6>
                                    <span class="text-muted small text-truncate d-block">{{ $flightData->route->departureAirport->name }}</span>
                                    <div class="mt-3 bg-light p-2 rounded-3">
                                        <span class="text-muted d-block small">Scheduled Time</span>
                                        <strong class="text-dark small">{{ \Carbon\Carbon::parse($flightData->departure_time)->format('M d, H:i') }}</strong>
                                    </div>
                                </div>

                                <div class="col-md-4 my-4 my-md-0 position-relative">
                                    <span class="text-muted small d-block mb-2 fw-medium">{{ $flightData->route->estimated_duration_minutes }} Min Flight Time</span>
                                    
                                    <div class="progress overflow-visible bg-light rounded-pill mb-2" style="height: 6px;">
                                        @php
                                            $percent = 0;
                                            if($flightData->status === 'Landed') $percent = 100;
                                            elseif(in_array($flightData->status, ['Departed', 'Boarding'])) $percent = 55;
                                        @endphp
                                        <div class="progress-bar bg-dark rounded-pill position-relative overflow-visible" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                                            <i class="fa-solid fa-plane position-absolute top-50 end-0 translate-middle-y bg-white text-dark p-1 rounded-circle shadow-sm border" style="font-size: 0.75rem; margin-right: -8px; z-index: 2;"></i>
                                        </div>
                                    </div>
                                    <span class="text-muted small tracking-tight d-block opacity-75">{{ $flightData->route->distance_miles }} Great-Circle Miles</span>
                                </div>

                                <div class="col-md-4 text-md-end">
                                    <span class="text-success fw-bold text-uppercase small tracking-wider">Destination</span>
                                    <h1 class="fw-black my-1 text-dark tracking-tighter" style="font-size: 3rem;">{{ $flightData->route->arrivalAirport->iata_code }}</h1>
                                    <h6 class="fw-bold mb-0 text-dark text-truncate">{{ $flightData->route->arrivalAirport->city }}</h6>
                                    <span class="text-muted small text-truncate d-block">{{ $flightData->route->arrivalAirport->name }}</span>
                                    <div class="mt-3 bg-light p-2 rounded-3">
                                        <span class="text-muted d-block small">Expected Arrival</span>
                                        <strong class="text-dark small">{{ \Carbon\Carbon::parse($flightData->arrival_time)->format('M d, H:i') }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="border-top pt-3 mt-4">
                            <div class="d-flex justify-content-between align-items-center text-muted small">
                                <span><i class="fa-solid fa-earth-americas me-1 text-secondary"></i> Timelines reflect local airport facility clocks ({{ $flightData->route->departureAirport->timezone }}).</span>
                                <span class="d-none d-sm-inline">Updated seconds ago</span>
                            </div>
                        </div>

                    </div>
                @else

                    <div class="card border-0 p-5 text-center rounded-4 shadow-sm bg-white h-100 d-flex flex-column justify-content-center align-items-center">
                        <div class="py-4">
                            <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-circle d-inline-block mb-3">
                                <i class="fa-solid fa-triangle-exclamation fa-2x"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Flight Signature Unresolved</h5>
                            <p class="text-muted small mx-auto mb-0" style="max-width: 380px;">We were unable to locate an active flight matching "**{{ strtoupper(request('flight_number')) }}**" in our scheduling matrix. Please verify the code and re-submit.</p>
                        </div>
                    </div>
                @endif
            @else

                <div class="card border-2 border-dashed border-secondary border-opacity-25 p-5 text-center rounded-4 h-100 d-flex flex-column justify-content-center align-items-center bg-transparent">
                    <div class="py-5">
                        <i class="fa-solid fa-satellite-dish fa-3x text-secondary opacity-25 mb-3"></i>
                        <h5 class="text-secondary fw-semibold">Awaiting Fleet Tracking Request</h5>
                        <p class="text-muted small mx-auto mb-0" style="max-width: 300px;">Provide a specific airline code to access current live transponder monitoring feeds.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection