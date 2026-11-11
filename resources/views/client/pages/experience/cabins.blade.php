@extends('layout.client')

@section('title', 'Skyline Airways | Fleet & Cabin Specifications')

@section('content')
<section class="banner bg-black border-bottom py-5">
    <div class="container my-lg-3">
        <div class="row align-items-end g-4">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold text-white tracking-tight mb-3">Cabin Classes & Aircraft Fleet</h1>
                <p class="text-white-50 mb-0">
                    Explore our cabin seating options, in-flight amenities, and active aircraft specifications operating across domestic and international routes.
                </p>
            </div>
        </div>
    </div>
</section>

<main class="container my-5 py-2">
    <div class="mb-5 pb-lg-4">
        <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
            <div>
                <h2 class="h4 fw-bold text-dark mb-1">Cabin Classes</h2>
                <p class="text-muted small mb-0">Seating layouts, seat pitch, and complimentary onboard services.</p>
            </div>
            <span class="fs-xs text-muted fw-mono">3 Service Tiers</span>
        </div>

        <div class="row g-4">
            @foreach($cabinSpecs as $key => $spec)
            <div class="col-lg-4">
                <div class="h-100 border rounded-4 p-4 d-flex flex-column justify-content-between bg-white">
                    <div>
                        <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                            <span class="text-uppercase fs-xs fw-bold text-dark tracking-wider">{{ $key }} Class</span>
                            <span class="badge bg-light text-dark border rounded-pill px-2.5 py-1">
                                {{ number_format($classMultipliers[$key] ?? ($key == 'first' ? 2.00 : ($key == 'business' ? 1.50 : 1.00)), 2) }}x Base Fare
                            </span>
                        </div>

                        <h3 class="h5 fw-bold text-dark mb-1">{{ $spec['marketing_name'] }}</h3>
                        <div class="text-muted fs-xs mb-4">
                            <span>Pitch: {{ $spec['pitch'] }}</span> • <span>Layout: {{ $spec['configuration'] }}</span>
                        </div>

                        <ul class="list-unstyled mb-4">
                            @foreach($spec['highlights'] as $highlight)
                            <li class="d-flex align-items-start mb-2 fs-sm text-dark">
                                <i class="bi bi-check2 text-dark me-2 mt-1 fs-xs"></i>
                                <span>{{ $highlight }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="pt-3 border-top mt-auto">
                        <div class="d-flex align-items-center gap-2 text-muted fs-xs">
                            <i class="bi bi-gift text-dark"></i>
                            <span><strong>Complimentary:</strong> {{ $spec['amenity'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</main>
@endsection