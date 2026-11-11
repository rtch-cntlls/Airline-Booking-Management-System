@extends('layout.client')

@section('title', 'Skyline Airways | Online Check-In Gateway')

@section('content')
@include('components.toast')

<div class="banner bg-dark text-white py-5 position-relative overflow-hidden">
    <div class="container my-lg-3 position-relative z-1 text-center">
        <h1 class="display-5 fw-bold text-white tracking-tight mb-2">Online Check-In</h1>
        <p class="text-white-50 mx-auto mb-0" style="max-width: 500px;">Access your digital boarding pass and check in 24 hours prior to your scheduled flight departure.</p>
    </div>
</div>

<main class="container my-5 py-3">
    <div class="row justify-content-center g-4">
        <div class="col-md-5 col-lg-4">
            <div class="border-0 p-4 p-md-4 rounded-4 shadow-sm bg-white h-100">
                <div class="mb-4">
                    <h2 class="h5 fw-bold text-dark mb-1">Retrieve Booking</h2>
                    <p class="text-muted small mb-0">Provide your reference code and last name.</p>
                </div>

                @if($errors->has('checkin_error'))
                    <div class="alert alert-danger border-0 rounded-3 small mb-4 py-2 px-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first('checkin_error') }}
                    </div>
                @endif

                <form action="{{ route('client.checkin.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-uppercase fs-xs fw-bold text-secondary">Booking Reference (PNR)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 text-muted px-3"><i class="bi bi-ticket-perforated"></i></span>
                            <input type="text" name="pnr" class="form-control bg-light border-0 px-3 py-2 text-dark fw-bold text-uppercase tracking-widest" placeholder="e.g. SK7Y9P" value="{{ old('pnr') }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-uppercase fs-xs fw-bold text-secondary">Passenger Last Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0 text-muted px-3"><i class="bi bi-person"></i></span>
                            <input type="text" name="last_name" class="form-control bg-light border-0 px-3 py-2 text-dark" placeholder="e.g. Doe" value="{{ old('last_name') }}" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill py-2 fw-semibold shadow-sm">
                        Retrieve Manifest <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-7 col-lg-7">
            @if(session('activeCheckIn'))
                @php $booking = session('activeCheckIn'); @endphp
                
                @foreach($booking->tickets as $ticket)
                    <div class="border rounded-4 shadow-sm overflow-hidden mb-4 bg-white">
                        <div class="bg-dark p-4 text-white d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-badge fs-4 text-white-50 me-3"></i>
                                <div>
                                    <span class="text-uppercase fs-xs text-white-50 fw-semibold tracking-wider d-block">Digital Boarding Pass</span>
                                    <span class="small text-white-50">PNR: <strong class="text-white font-monospace">{{ $booking->booking_reference }}</strong></span>
                                </div>
                            </div>
                            <span class="badge bg-success bg-opacity-20 text-success border border-success border-opacity-25 px-3 py-1 rounded-pill fs-xs text-uppercase fw-bold">Ready to Board</span>
                        </div>

                        <div class="p-4 p-md-4">
                            <div class="row align-items-center text-center text-md-start mb-4">
                                <div class="col-md-4">
                                    <span class="display-6 fw-bold text-dark mb-0">{{ $ticket->flight->route->departureAirport->iata_code }}</span>
                                    <span class="text-muted fs-xs d-block text-truncate">{{ $ticket->flight->route->departureAirport->city }}</span>
                                </div>
                                <div class="col-md-4 my-2 my-md-0 text-center">
                                    <span class="badge bg-light text-dark text-uppercase fs-xs px-2 py-1 mb-1 fw-bold border">{{ $ticket->flight->flight_number }}</span>
                                    <div class="position-relative border-top w-100"><i class="bi bi-airplane position-absolute top-50 start-50 translate-middle text-muted bg-white px-2 fs-sm"></i></div>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <span class="display-6 fw-bold text-dark mb-0">{{ $ticket->flight->route->arrivalAirport->iata_code }}</span>
                                    <span class="text-muted fs-xs d-block text-truncate">{{ $ticket->flight->route->arrivalAirport->city }}</span>
                                </div>
                            </div>

                            <hr class="opacity-10 my-4">

                            <div class="row g-3">
                                <div class="col-6 col-sm-4">
                                    <span class="text-muted fs-xs text-uppercase tracking-wider fw-semibold d-block">Passenger</span>
                                    <strong class="text-dark fs-sm text-truncate d-block">{{ $ticket->passenger_first_name }} {{ $ticket->passenger_last_name }}</strong>
                                </div>
                                <div class="col-6 col-sm-4">
                                    <span class="text-muted fs-xs text-uppercase tracking-wider fw-semibold d-block">ID / Passport</span>
                                    <strong class="text-dark fs-sm text-uppercase d-block font-monospace">{{ $ticket->passenger_passport_number ?? 'Verified Online' }}</strong>
                                </div>
                                <div class="col-6 col-sm-4">
                                    <span class="text-muted fs-xs text-uppercase tracking-wider fw-semibold d-block">Seat Allocation</span>
                                    <strong class="text-primary fs-sm text-uppercase d-block"><i class="bi bi-grid-3x3-gap me-1"></i> {{ $ticket->seat->seat_number }} ({{ ucfirst($ticket->seat->class) }})</strong>
                                </div>
                                <div class="col-6 col-sm-4 mt-3">
                                    <span class="text-muted fs-xs text-uppercase tracking-wider fw-semibold d-block">Departure Date</span>
                                    <strong class="text-dark fs-sm d-block">{{ \Carbon\Carbon::parse($ticket->flight->departure_time)->format('M d, Y') }}</strong>
                                </div>
                                <div class="col-6 col-sm-4 mt-3">
                                    <span class="text-muted fs-xs text-uppercase tracking-wider fw-semibold d-block">Boarding Time</span>
                                    <strong class="text-dark fs-sm d-block">{{ \Carbon\Carbon::parse($ticket->flight->departure_time)->subMinutes(45)->format('H:i') }} LT</strong>
                                </div>
                                <div class="col-6 col-sm-4 mt-3">
                                    <span class="text-muted fs-xs text-uppercase tracking-wider fw-semibold d-block">Aircraft Model</span>
                                    <strong class="text-secondary fs-sm d-block text-truncate">{{ $ticket->flight->airplane->model }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="bg-light px-4 py-3 border-top d-flex justify-content-between align-items-center">
                            <span class="text-muted fs-xs font-monospace">Ticket ID: #{{ $ticket->id }}</span>
                            <button onclick="window.print();" class="btn btn-outline-dark btn-sm rounded-pill px-3 py-1 fw-semibold fs-xs">
                                <i class="bi bi-printer me-1"></i> Print / Save PDF
                            </button>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="border border-dashed p-5 text-center rounded-4 h-100 d-flex flex-column justify-content-center align-items-center bg-white shadow-sm" style="min-height: 380px;">
                    <i class="bi bi-qr-code-scan fs-2"></i>
                    <h6 class="fw-bold text-dark mb-1">No Boarding Session Dispatched</h6>
                    <p class="text-secondary small mx-auto mb-0" style="max-width: 300px;">Enter your booking credentials on the left panel to generate your digital boarding pass.</p>
                </div>
            @endif
        </div>
    </div>
</main>
@endsection