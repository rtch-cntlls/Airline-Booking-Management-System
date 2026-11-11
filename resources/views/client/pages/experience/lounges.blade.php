@extends('layout.client')

@section('title', 'Skyline Airways | Ground Sanctuary Networks')

@section('content')
<section class="banner bg-black border-bottom py-5">
    <div class="container my-lg-3">
        <div class="row align-items-end g-4">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold text-white tracking-tight mb-3">Our Premium Lounges</h1>
                <p class="text-white-50 mb-0 max-w-prose">
                    Escape the transient hum of terminal paths inside our architectural sanctuaries. Designed for privacy, relaxation, and wellness before your departure flight parameters.
                </p>
            </div>
        </div>
    </div>
</section>

<main class="container my-5 py-2">
    <div class="row g-4">
        @php
        $lounges = [
            [
                'name' => 'The Horizon Hub',
                'airport' => 'MNL',
                'terminal' => 'Terminal 3 Gateway',
                'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1000&q=80',
                'tag' => 'Primary Gateway Hub',
                'desc' => 'An expansive sanctuary featuring high-speed connectivity pods, quiet relaxation suites, and a fully catered pre-flight buffet matrix.',
                'access' => 'First, Business Class, or Elite Platinum Members'
            ],
            [
                'name' => 'The Sakura Retreat',
                'airport' => 'NRT',
                'terminal' => 'Terminal 2 Satellite',
                'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1000&q=80',
                'tag' => 'Asian Operations',
                'desc' => 'Inspired by traditional Japanese minimalist architecture, complete with craft mixology bars, private shower suites, and soundproof rooms.',
                'access' => 'First, Business Class, or OneWorld Emerald Elite'
            ],
            [
                'name' => 'The Peak Oasis',
                'airport' => 'LAX',
                'terminal' => 'Tom Bradley International Deck',
                'image' => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1000&q=80',
                'tag' => 'Transpacific Lounge',
                'desc' => 'Offering panoramic runway observation views, dedicated wellness treatment rooms, and exclusive a la carte dining spaces.',
                'access' => 'Exclusive to First Class & Horizon Club Members Only'
            ]
        ];
        @endphp

        @foreach($lounges as $lounge)
        <div class="col-lg-4 col-md-6">
            <div class="h-100 border rounded-4 overflow-hidden bg-white d-flex flex-column justify-content-between">
                <div>
                    <div class="position-relative" style="height: 260px; background-color: #f1f5f9;">
                        <img src="{{ $lounge['image'] }}" class="w-100 h-100 object-fit-cover" alt="{{ $lounge['name'] }} Architectural Space">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 text-white px-3 py-1.5 rounded-pill fs-xs fw-medium">{{ $lounge['tag'] }}</span>
                        </div>
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-dark text-info px-2.5 py-1.5 rounded-pill font-monospace fs-xs border border-white border-opacity-10">{{ $lounge['airport'] }}</span>
                        </div>
                    </div>
                    <div class="p-4 pb-0">
                        <span class="text-uppercase fs-xs fw-bold text-dark tracking-wider d-block mb-1">{{ $lounge['terminal'] }}</span>
                        <h2 class="h4 fw-bold text-dark mb-3">{{ $lounge['name'] }}</h2>
                        <p class="text-secondary small mb-0" style="line-height: 1.6;">
                            {{ $lounge['desc'] }}
                        </p>
                    </div>
                </div>
                <div class="p-4">
                    <div class="d-flex align-items-center gap-2 text-muted fs-xs pt-3 border-top">
                        <i class="bi bi-id-card text-dark"></i>
                        <span><strong>Access Policy:</strong> {{ $lounge['access'] }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</main>
@endsection