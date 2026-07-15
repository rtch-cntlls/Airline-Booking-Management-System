@extends('layout.client')
@section('title', 'Skyline Airways | Rebook Flight Segment')
@section('content')
@include('components.toast')
<main class="container my-5 py-4">
    <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white">
        <h4 class="fw-bold text-dark mb-2">Reschedule Flight Segment Datetime</h4>
        <p class="text-muted small border-bottom pb-3 mb-4">Select an alternate available departure window operation below for code reference <strong>{{ $booking->booking_reference }}</strong>.</p>
        
        <div class="alert alert-warning border-0 rounded-3 small p-3 mb-4 text-dark bg-warning bg-opacity-10">
            <i class="fa-solid fa-circle-info me-1"></i> Changing operational flight dates automatically re-allocates a random equivalent class seat node on the alternate frame. You can modify your seat coordinates manually after completion.
        </div>

        <form action="{{ route('client.manage.date.update', $booking->booking_reference) }}" method="POST">
            @csrf
            <div class="row g-3 mb-4">
                @forelse($alternativeFlights as $altFlight)
                    <div class="col-12">
                        <div class="p-3 border rounded-3 bg-light d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <input type="radio" name="new_flight_id" value="{{ $altFlight->id }}" id="flight_{{ $altFlight->id }}" class="form-check-input me-2" required>
                                <label for="flight_{{ $altFlight->id }}" class="fw-bold text-dark font-monospace">{{ $altFlight->flight_number }}</label>
                                <span class="text-muted small ms-2">Departing: {{ \Carbon\Carbon::parse($altFlight->departure_time)->format('h:i A - M d, Y') }}</span>
                            </div>
                            <span class="badge bg-dark rounded-pill py-1.5 px-3 small">Available Operational Node</span>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="p-4 text-center text-muted small bg-light rounded-3 border border-dashed">
                            No alternate schedule segments discovered matching this route definition indexes.
                        </div>
                    </div>
                @endforelse
            </div>

            <button type="submit" class="btn btn-dark rounded-pill px-4 py-2" {{ $alternativeFlights->isEmpty() ? 'disabled' : '' }}>Process Trip Schedule Change</button>
            <a href="{{ route('client.manage.show', $booking->booking_reference) }}" class="btn btn-light border rounded-pill px-4 py-2">Go Back</a>
        </form>
    </div>
</main>
@endsection