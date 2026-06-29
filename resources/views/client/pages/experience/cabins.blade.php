@extends('layout.client')

@section('title', 'Skyline Airways | Fleet & Cabin Architecture')

@section('content')
<div class="bg-dark text-white py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #111111 0%, #222222 100%);">
    <div class="container my-4 position-relative z-1">
        <div class="row">
            <div class="col-lg-7">
                <span class="badge bg-white bg-opacity-10 text-white mb-3 px-3 py-1 rounded-pill small text-uppercase tracking-wider">The Fleet Experience</span>
                <h1 class="fw-black text-white tracking-tight display-5 mb-3">Cabin Configuration & Comfort Engineering</h1>
                <p class="text-white-50 leading-relaxed mb-0">Experience precision travel. From our high-density carbon composite airframes to tailored seating layouts, discover our premium hardware specifications below.</p>
            </div>
        </div>
    </div>
</div>

<main class="container my-5 py-4">
    <h3 class="fw-bold text-dark tracking-tight mb-4 text-uppercase tracking-wider small opacity-70">Signature Travel Tiers</h3>
    <div class="row g-4 mb-5">
        @foreach($cabinSpecs as $key => $spec)
        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm bg-white p-4 h-100 d-flex flex-column justify-content-between position-relative overflow-hidden">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="font-monospace text-uppercase small tracking-widest text-secondary fw-bold">{{ $key }} class</span>
                        <span class="badge bg-light text-dark font-monospace rounded-pill px-2 py-1 small">
                            {{ number_format($classMultipliers[$key] ?? ($key == 'first' ? 20 : ($key == 'business' ? 1.80 : 1.00)), 2) }}x Fare Base
                        </span>
                    </div>

                    <h4 class="fw-bold text-dark tracking-tight mb-1">{{ $spec['marketing_name'] }}</h4>
                    <p class="text-muted small font-monospace mb-4">{{ $spec['pitch'] }} | {{ $spec['configuration'] }}</p>
   
                    <ul class="list-unstyled mb-4">
                        @foreach($spec['highlights'] as $highlight)
                        <li class="d-flex align-items-center mb-2 text-dark small fw-medium">
                            <i class="fa-solid fa-circle-check text-dark opacity-25 me-2" style="font-size: 0.7rem;"></i>
                            {{ $highlight }}
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="pt-3 border-top bg-light mx-n4 mb-n4 p-4 rounded-bottom-4">
                    <div class="d-flex justify-content-between align-items-center text-muted small">
                        <span><i class="fa-solid fa-gift me-1 opacity-50"></i>{{ $spec['amenity'] }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h4 class="fw-bold text-dark tracking-tight mb-1"><i class="fa-solid fa-microchip me-2 opacity-25"></i>Active Fleet Hardware Log</h4>
                <p class="text-muted small mb-0">Live cross-sections pulled straight from operational seat allocation rules map.</p>
            </div>
            <span class="badge bg-light text-secondary px-3 py-2 rounded-pill font-monospace small border">Dynamic Real-Time Sync</span>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead>
                    <tr class="table-light rounded-3 text-uppercase font-monospace text-muted" style="font-size: 0.75rem; letter-spacing: 0px;">
                        <th class="ps-4 py-3">Aircraft Model Equipment</th>
                        <th class="py-3">First Class Cap</th>
                        <th class="py-3">Business Cap</th>
                        <th class="py-3">Economy Cap</th>
                        <th class="py-3 text-center">Total Verified Frame Capacity</th>
                        <th class="text-end pe-4 py-3">Airworthiness Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fleetModels as $aircraft)
                    <tr class="border-bottom border-light">
                        <td class="ps-4 py-3">
                            <strong class="text-dark d-block">{{ $aircraft->model }}</strong>
                            <span class="text-muted font-monospace small">Tail Register: {{ $aircraft->tail_number }}</span>
                        </td>
                        <td class="text-dark font-monospace fw-medium">{{ $aircraft->first_seats_count }} Seats</td>
                        <td class="text-dark font-monospace fw-medium">{{ $aircraft->business_seats_count }} Seats</td>
                        <td class="text-dark font-monospace fw-medium">{{ $aircraft->economy_seats_count }} Seats</td>
                        <td class="text-center py-3">
                            <span class="bg-light text-dark font-monospace px-3 py-1 rounded-3 fw-bold border small">
                                {{ $aircraft->total_capacity }} Total PAX
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <span class="d-inline-flex align-items-center small text-uppercase fw-bold font-monospace text-success bg-success bg-opacity-10 px-2 py-1 rounded-pill" style="font-size: 0.7rem; border: 1px solid rgba(25, 135, 84, 0.15);">
                                <span class="p-1 bg-success rounded-circle me-1 animate-pulse" style="width: 6px; height: 6px;"></span> Active
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5 small bg-light rounded-4">
                            <i class="fa-solid fa-database d-block mb-2 opacity-30 fa-lg"></i>
                            No operational aircraft models detected inside database tables. Connect seed parameters to test live matrix tracking.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</main>

<style>
    .animate-pulse {
        animation: pulse-glow 2s infinite ease-in-out;
    }
    @keyframes pulse-glow {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }
</style>
@endsection