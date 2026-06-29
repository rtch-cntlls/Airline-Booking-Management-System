@extends('layout.client')
@section('title', 'Skyline Airways | Secure Checkout - Passenger Details')
@section('content')
<main class="container my-5 py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white">
                <span class="text-uppercase tracking-wider font-monospace text-muted small d-block mb-1">Step 1 of 2</span>
                <h3 class="fw-bold text-dark tracking-tight mb-4">Passenger Information</h3>
                
                <form action="{{ route('client.booking.seats') }}" method="POST">
                    @csrf
                    <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                    <input type="hidden" name="class" value="{{ $class }}">
                    <input type="hidden" name="final_price" value="{{ $finalPrice }}">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Given First Name</label>
                            <input type="text" name="passenger_first_name" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark fw-medium" placeholder="As it appears on your passport" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Family Last Name</label>
                            <input type="text" name="passenger_last_name" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark fw-medium" placeholder="As it appears on your passport" required>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Passport Identification Number</label>
                            <input type="text" name="passenger_passport_number" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark font-monospace text-uppercase" placeholder="e.g., P1234567A" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 rounded-pill py-2.5 mt-5 fw-medium">
                        Proceed to Seat Map Configuration <i class="fa-solid fa-chevron-right ms-1 small"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 p-4 rounded-4 shadow-sm bg-white position-sticky" style="top: 2rem;">
                <h5 class="fw-bold text-dark mb-3">Trip Summary</h5>
                <div class="bg-light p-3 rounded-3 mb-3">
                    <span class="badge bg-dark bg-opacity-10 text-dark rounded-pill mb-2 small text-uppercase">{{ $class }} Class</span>
                    <strong class="d-block text-dark font-monospace">{{ $flight->flight_number }}</strong>
                    <div class="d-flex justify-content-between align-items-center mt-2 small text-dark fw-medium">
                        <span>{{ $flight->route->departureAirport->iata_code }} &rarr; {{ $flight->route->arrivalAirport->iata_code }}</span>
                        <span class="text-muted fw-normal">{{ \Carbon\Carbon::parse($flight->departure_time)->format('M d, H:i') }}</span>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                    <span class="text-muted small">All-Inclusive Total:</span>
                    <h4 class="fw-black text-dark mb-0">₱{{ number_format($finalPrice, 2) }}</h4>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection