@extends('layout.client')

@section('title', 'Skyline Airways | Passenger Details')

@section('content')
@include('components.toast')

@php
    $originCode = strtoupper($flight->route?->departureAirport?->iata_code ?? '---');
    $destinationCode = strtoupper($flight->route?->arrivalAirport?->iata_code ?? '---');
    $departureLabel = $flight->departure_time?->format('M d, Y') ?? 'TBD';
    $cabinLabel = ucfirst((string) $class) . ' Class';

    $fullName = trim((string) ($user?->name ?? ''));
    $nameParts = $fullName !== '' ? preg_split('/\s+/', $fullName, 2) : [];
    $firstName = $passengerName['first_name'] ?? trim((string) ($user?->first_name ?? ($nameParts[0] ?? '')));
    $lastName = $passengerName['last_name'] ?? trim((string) ($user?->last_name ?? ($nameParts[1] ?? '')));
@endphp

<div class="container py-5">
    @if($errors->any())
        <div class="alert alert-danger small mb-4" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="border-bottom pb-3 mb-4">
                        <div class="text-uppercase text-secondary small fw-semibold mb-1">Step 1 of 2</div>
                        <h1 class="h4 fw-bold text-dark mb-1">Passenger Details</h1>
                        <p class="text-secondary small mb-0">
                            Passenger name is loaded from your account. Enter your passport number as it appears on your travel document.
                        </p>
                    </div>

                    <form action="{{ route('client.booking.seats') }}" method="POST" data-passenger-form>
                        @csrf
                        <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                        <input type="hidden" name="class" value="{{ $class }}">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <span class="form-label small fw-semibold text-secondary d-block">First Name</span>
                                <div class="form-control bg-light border-0 py-2 px-3 text-dark">
                                    {{ $firstName !== '' ? $firstName : '—' }}
                                </div>
                                @error('passenger_first_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <span class="form-label small fw-semibold text-secondary d-block">Last Name</span>
                                <div class="form-control bg-light border-0 py-2 px-3 text-dark">
                                    {{ $lastName !== '' ? $lastName : '—' }}
                                </div>
                                @error('passenger_last_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="passengerPassportNumber" class="form-label small fw-semibold text-secondary">Passport Number</label>
                                <input
                                    type="text"
                                    id="passengerPassportNumber"
                                    name="passenger_passport_number"
                                    class="form-control bg-light border-0 py-2 px-3 text-uppercase @error('passenger_passport_number') is-invalid @enderror"
                                    value="{{ old('passenger_passport_number', $user->passport_number ?? '') }}"
                                    placeholder="Enter passport ID"
                                    minlength="4"
                                    maxlength="20"
                                    pattern="[A-Za-z0-9-]+"
                                    required
                                >
                                <div class="form-text">Letters, numbers, and hyphens only (4–20 characters).</div>
                                @error('passenger_passport_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 rounded-pill py-3 mt-4 fw-semibold">
                            Continue to Seat Selection <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 sticky-lg-top">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h2 class="h6 fw-bold text-dark mb-0">Booking Summary</h2>
                        <span class="badge text-bg-light border text-dark">{{ $cabinLabel }}</span>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-4">
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-secondary">Flight</span>
                            <strong class="text-dark">{{ strtoupper($flight->flight_number) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-secondary">Route</span>
                            <span class="fw-medium text-dark">{{ $originCode }} &rarr; {{ $destinationCode }}</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span class="text-secondary">Departure</span>
                            <span class="fw-medium text-dark">{{ $departureLabel }}</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-baseline border-top pt-3">
                        <span class="text-secondary small">Estimated total</span>
                        <span class="h4 fw-bold text-dark mb-0">₱{{ number_format((float) $finalPrice, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('scripts/client/passenger-details.js') }}" defer></script>
@endpush
@endsection
