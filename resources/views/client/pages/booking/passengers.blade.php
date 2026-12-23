@extends('layout.client')
@section('title', 'Skyline Airways | Passenger Details')
@section('content')
@include('components.toast')
<main class="container my-5">
    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-4 shadow-sm small mb-4">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white">
                <div class="mb-4">
                    <span class="text-uppercase text-primary fw-bold small tracking-wider">Step 1 of 2</span>
                    <h3 class="fw-bold text-dark mt-1">Passenger Details</h3>
                    <p class="text-muted small">Please enter your information exactly as it appears on your travel documents.</p>
                </div>

                <form action="{{ route('client.booking.seats') }}" method="POST" onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                    @csrf
                    <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                    <input type="hidden" name="class" value="{{ $class }}">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold text-uppercase">First Name</label>
                            <input type="text" name="passenger_first_name"
                                   class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark"
                                   value="{{ old('passenger_first_name', $user->first_name ?? '') }}" placeholder="Given name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold text-uppercase">Last Name</label>
                            <input type="text" name="passenger_last_name"
                                   class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark"
                                   value="{{ old('passenger_last_name', $user->last_name ?? '') }}" placeholder="Family name" required>
                        </div>
                        <div class="col-12 mt-3">
                            <label class="form-label text-secondary small fw-bold text-uppercase">Passport Number</label>
                            <input type="text" name="passenger_passport_number"
                                   class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark text-uppercase"
                                   value="{{ old('passenger_passport_number', $user->passport_number ?? '') }}" placeholder="Enter passport ID" minlength="4" maxlength="20" pattern="[A-Za-z0-9-]+" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 rounded-pill py-3 mt-5 fw-medium">
                        Continue to Seat Selection <i class="fa-solid fa-arrow-right ms-2"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 p-4 rounded-4 shadow-sm bg-white position-sticky" style="top: 2rem;">
                <h5 class="fw-bold text-dark mb-4">Booking Summary</h5>

                <div class="bg-light p-3 rounded-3 mb-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Flight</span>
                        <strong class="text-dark">{{ $flight->flight_number }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Route</span>
                        <span class="text-dark fw-medium">{{ $flight->route?->departureAirport?->iata_code ?? '---' }} to {{ $flight->route?->arrivalAirport?->iata_code ?? '---' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Date</span>
                        <span class="text-dark fw-medium">{{ $flight->departure_time?->format('M d, Y') ?? 'TBD' }}</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center border-top pt-3">
                    <span class="text-muted small">Total Price</span>
                    <h4 class="fw-bold text-dark mb-0">₱{{ number_format((float) $finalPrice, 2) }}</h4>
                </div>
                <div class="mt-2">
                    <span class="badge bg-primary bg-opacity-10 text-primary small">{{ ucfirst($class) }} Class</span>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
