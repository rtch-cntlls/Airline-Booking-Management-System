@extends('layout.client')

@section('title', 'Skyline Airways | Online Check-In Gateway')

@section('content')
@include('components.toast')
<main class="container mt-5">
    <div class="row justify-content-center g-4">
        
        <div class="col-md-5 col-lg-4">
            <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white">
                <div class="text-start mb-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-1 rounded-pill small text-uppercase tracking-wider">Web Passport Gateway</span>
                    <h4 class="fw-bold text-dark tracking-tight">Online Check-In</h4>
                    <p class="text-muted small">Access boarding parameters 24 hours prior to scheduled gate departures.</p>
                </div>

                @if($errors->has('checkin_error'))
                    <div class="alert alert-danger border-0 rounded-3 small mb-4">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $errors->first('checkin_error') }}
                    </div>
                @endif

                <form action="{{ route('client.checkin.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Booking Reference (PNR)</label>
                        <input type="text" name="pnr" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark tracking-widest text-uppercase fw-bold" placeholder="EX: SK7Y9P" value="{{ old('pnr') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Passenger Last Name</label>
                        <input type="text" name="last_name" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark" placeholder="Doe" value="{{ old('last_name') }}" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 rounded-pill py-2.5 fw-medium shadow-sm">
                        Retrieve Manifest <i class="fa-solid fa-arrow-right ms-2 small"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-7 col-lg-6">
            @if(session('activeCheckIn'))
                @php $booking = session('activeCheckIn'); @endphp
                
                @foreach($booking->tickets as $ticket)
                    <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4 bg-white">
                        <div class="bg-dark p-4 text-white d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="fa-solid fa-passport fa-lg me-3 text-white-50"></i>
                                <div>
                                    <h6 class="fw-bold mb-0 text-uppercase tracking-wider" style="font-size: 0.8rem; opacity: 0.7;">Digital Boarding Pass</h6>
                                    <span class="small text-white-50">PNR: <strong class="text-white">{{ $booking->booking_reference }}</strong></span>
                                </div>
                            </div>
                            <span class="badge bg-success text-uppercase px-3 py-1.5 rounded-pill small fw-bold">Ready to Board</span>
                        </div>

                        <div class="p-4 p-md-5">
                            <div class="row align-items-center text-center text-md-start mb-4">
                                <div class="col-md-4">
                                    <h2 class="fw-black text-dark mb-0">{{ $ticket->flight->route->departureAirport->iata_code }}</h2>
                                    <span class="text-muted small d-block text-truncate">{{ $ticket->flight->route->departureAirport->city }}</span>
                                </div>
                                <div class="col-md-4 my-2 my-md-0 text-center">
                                    <span class="badge bg-light text-dark text-uppercase small px-2 py-1 mb-1 fw-bold">{{ $ticket->flight->flight_number }}</span>
                                    <div class="position-relative border-top w-100"><i class="fa-solid fa-plane position-absolute top-50 start-50 translate-middle text-muted opacity-40 bg-white px-2"></i></div>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <h2 class="fw-black text-dark mb-0">{{ $ticket->flight->route->arrivalAirport->iata_code }}</h2>
                                    <span class="text-muted small d-block text-truncate">{{ $ticket->flight->route->arrivalAirport->city }}</span>
                                </div>
                            </div>

                            <hr class="opacity-10 my-4">

                            <div class="row g-3">
                                <div class="col-6 col-sm-4">
                                    <span class="text-muted small d-block text-uppercase tracking-wider fw-semibold" style="font-size: 0.65rem;">Passenger</span>
                                    <strong class="text-dark text-truncate d-block">{{ $ticket->passenger_first_name }} {{ $ticket->passenger_last_name }}</strong>
                                </div>
                                <div class="col-6 col-sm-4">
                                    <span class="text-muted small d-block text-uppercase tracking-wider fw-semibold" style="font-size: 0.65rem;">Passport Identification</span>
                                    <strong class="text-dark text-uppercase d-block">{{ $ticket->passenger_passport_number ?? 'Verified Online' }}</strong>
                                </div>
                                <div class="col-6 col-sm-4">
                                    <span class="text-muted small d-block text-uppercase tracking-wider fw-semibold" style="font-size: 0.65rem;">Seat Allocation</span>
                                    <strong class="text-primary text-uppercase d-block"><i class="fa-solid fa-chair me-1 small"></i> {{ $ticket->seat->seat_number }} ({{ ucfirst($ticket->seat->class) }})</strong>
                                </div>
                                <div class="col-6 col-sm-4 mt-3">
                                    <span class="text-muted small d-block text-uppercase tracking-wider fw-semibold" style="font-size: 0.65rem;">Departure Date</span>
                                    <strong class="text-dark d-block">{{ \Carbon\Carbon::parse($ticket->flight->departure_time)->format('M d, Y') }}</strong>
                                </div>
                                <div class="col-6 col-sm-4 mt-3">
                                    <span class="text-muted small d-block text-uppercase tracking-wider fw-semibold" style="font-size: 0.65rem;">Boarding Call Time</span>
                                    <strong class="text-dark d-block">{{ \Carbon\Carbon::parse($ticket->flight->departure_time)->subMinutes(45)->format('H:i') }} LT</strong>
                                </div>
                                <div class="col-6 col-sm-4 mt-3">
                                    <span class="text-muted small d-block text-uppercase tracking-wider fw-semibold" style="font-size: 0.65rem;">Equipment Model</span>
                                    <strong class="text-secondary small d-block text-truncate">{{ $ticket->flight->airplane->model }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="bg-light px-4 py-3 border-top d-flex justify-content-between align-items-center">
                            <span class="text-muted opacity-50 small font-monospace tracking-widest" style="font-size: 0.7rem;">*{{ $ticket->id }}-SKYLINE-TICKET*</span>
                            <button onclick="window.print();" class="btn btn-outline-dark btn-sm rounded-pill px-3 py-1 fw-medium" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-print me-1"></i> Print / Save PDF
                            </button>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="card border-2 border-dashed border-secondary border-opacity-25 p-5 text-center rounded-4 h-100 d-flex flex-column justify-content-center align-items-center bg-transparent min-height-350">
                    <div class="py-5">
                        <div class="bg-white rounded-circle shadow-sm p-3 d-inline-block mb-3 border">
                            <i class="fa-solid fa-qrcode fa-2x text-muted opacity-40"></i>
                        </div>
                        <h5 class="text-secondary fw-semibold">No Boarding Session Dispatched</h5>
                        <p class="text-muted small mx-auto mb-0" style="max-width: 280px;">Validate your global itinerary database credentials to print official airport gateway documentations.</p>
                    </div>
                </div>
            @endif
        </div>

    </div>
</main>
@endsection