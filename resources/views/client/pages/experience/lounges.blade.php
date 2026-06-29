@extends('layout.client')

@section('title', 'Skyline Airways | Ground Sanctuary Networks')

@section('content')
<div class="bg-dark text-white py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #16161a 0%, #232329 100%);">
    <div class="container my-4 position-relative z-1">
        <div class="row">
            <div class="col-lg-7">
                <span class="badge bg-white bg-opacity-10 text-white mb-3 px-3 py-1 rounded-pill small text-uppercase tracking-wider">Ground Architecture</span>
                <h1 class="fw-black text-white tracking-tight display-5 mb-3">Our Premium Lounges</h1>
                <p class="text-white-50 leading-relaxed mb-0">Escape the transient hum of terminal paths inside our architectural sanctuaries. Designed for privacy, relaxation, and wellness before your departure flight parameters.</p>
            </div>
        </div>
    </div>
</div>

<main class="container my-5 py-4">
    <div class="row g-4 mb-5">
        @php
        $lounges = [
            [
                'name' => 'The Horizon Hub',
                'airport' => 'MNL',
                'terminal' => 'Terminal 3 Gateway',
                'image' => 'https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcT-xMtELF7KHcHwsCPtufYcHYpdjZ4P40ID4gpt7cF5vCRl69e3__9H8uD2UEkDMLZAKWolIhmT0aqo1TA',
                'amenities' => ['Private Relaxation Suites', 'Pre-Flight Buffet Matrix', 'High-Speed Work Pods'],
                'access' => 'First, Business Class, or Elite Platinum Members'
            ],
            [
                'name' => 'The Sakura Retreat',
                'airport' => 'NRT',
                'terminal' => 'Terminal 2 Satellite',
                'image' => 'https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcRCDE5KF3wZtPJ1S2s87bJvVHQ4ljMQ81i9Qo-LwqWsTmQrQ3XB2qhtmjz_H2vEl-7GW6yhevBAOK6n6vo',
                'amenities' => ['Authentic Japanese Spa', 'Craft Mixology Lounge', 'Showers & Soundproof Rooms'],
                'access' => 'First, Business Class, or OneWorld Emerald Elite'
            ],
            [
                'name' => 'The Peak Oasis',
                'airport' => 'LAX',
                'terminal' => 'Tom Bradley International Deck',
                'image' => 'https://encrypted-tbn3.gstatic.com/licensed-image?q=tbn:ANd9GcQ2DktkLsYWM9SBpkCxwSMOu8TUBQTomrTo0Xnj8RwDDPwOCDawomYqmLi7AUZT9OnRfQiIU1evKFWnBD0',
                'amenities' => ['A La Carte Dining Room', 'Panoramic Runway Observation View', 'Wellness Treatment Rooms'],
                'access' => 'Exclusive to First Class & Horizon Club Members Only'
            ]
        ];
        @endphp

        @foreach($lounges as $lounge)
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="position-relative overflow-hidden" style="height: 220px;">
                        <img src="{{ $lounge['image'] }}" class="w-100 h-100 object-fit-cover" alt="{{ $lounge['name'] }} Architectural Space">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-dark bg-opacity-70 text-white backdrop-blur rounded-pill font-monospace py-1 px-3 small border border-white border-opacity-10">
                                {{ $lounge['airport'] }} &bull; {{ $lounge['terminal'] }}
                            </span>
                        </div>
                    </div>

                    <div class="p-4">
                        <h4 class="fw-bold text-dark tracking-tight mb-3">{{ $lounge['name'] }}</h4>
                        
                        <ul class="list-unstyled mb-0">
                            @foreach($lounge['amenities'] as $amenity)
                            <li class="d-flex align-items-center mb-2 text-muted small fw-medium">
                                <i class="fa-solid fa-circle text-dark opacity-20 me-2" style="font-size: 0.4rem;"></i>
                                {{ $amenity }}
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="pt-3 border-top bg-light mx-n4 mb-n4 p-4 rounded-bottom-4">
                    <div class="d-flex align-items-start text-secondary font-monospace" style="font-size: 0.75rem;">
                        <i class="fa-solid fa-id-card mt-0 me-2 text-dark opacity-40"></i>
                        <div>
                            <span class="text-uppercase tracking-wider d-block opacity-50 mb-0">Credential Policy</span>
                            <strong class="text-dark">{{ $lounge['access'] }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</main>

<style>
    .backdrop-blur {
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }
</style>
@endsection