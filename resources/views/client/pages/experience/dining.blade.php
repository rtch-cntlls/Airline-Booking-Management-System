@extends('layout.client')

@section('title', 'Skyline Airways | Onboard Culinary')

@section('content')
<div class="bg-dark text-white py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #111111 0%, #222222 100%);">
    <div class="container my-4 position-relative z-1">
        <div class="row">
            <div class="col-lg-7">
                <span class="badge bg-white bg-opacity-10 text-white mb-3 px-3 py-1.5 rounded-pill small text-uppercase tracking-wider">High-Altitude Gastronomy</span>
                <h1 class="fw-black text-white tracking-tight display-5 mb-3">Skyline Culinary Theater</h1>
                <p class="text-white-50 leading-relaxed mb-0">Curated high-altitude dining tailored to balance your palate perfectly against pressure changes and humidity shifts in flight.</p>
            </div>
        </div>
    </div>
</div>

<main class="container my-5 py-4">
    <div class="row g-4 match-height">
        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="position-relative overflow-hidden" style="height: 280px;">
                        <img src="https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcRuhu_7qQtrA2QIRP-RDcd0Ua793Dpwe6rNRsp1EaVeLdKf1JFHeMwIaE1caluvoanfn_tZIkzzstI_FYw" class="w-100 h-100 object-fit-cover" alt="Premium cabin in-flight multi-course dining plate presentation">
                    </div>
                    <div class="p-4 p-md-5 pb-0">
                        <span class="font-monospace text-uppercase small text-muted tracking-widest fw-bold">Bespoke Ordering</span>
                        <h3 class="fw-bold text-dark mt-1 mb-3">A La Carte Dining Anytime</h3>
                        <p class="text-muted small leading-relaxed mb-0">Exclusive to our First and Business Class configurations. Fine dining redefined design your own meal schedule from an extensive multi-course menu structured by award-winning global chefs whenever the desire strikes.</p>
                    </div>
                </div>
                <div class="p-4 p-md-5 pt-0 mt-4">
                    <hr class="my-4 opacity-10">
                    <span class="text-secondary small font-monospace fw-bold text-uppercase d-flex align-items-center">
                        <i class="fa-solid fa-wine-glass me-2 text-dark opacity-50"></i>Includes Master Sommelier Wine Pairings
                    </span>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="position-relative overflow-hidden" style="height: 280px;">
                        <img src="https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcSjX3rII1Xd9YtGgYuI-R40kCIlPgbwBDkQR6j75UZLQpLljnIBTtEgWCcK9_Ddt5SmzK1WTpNpl_-QhBg" class="w-100 h-100 object-fit-cover" alt="Curated fresh pasta dish served onboard fine dining airline routes">
                    </div>
                    <div class="p-4 p-md-5 pb-0">
                        <span class="font-monospace text-uppercase small text-muted tracking-widest fw-bold">Global Sourcing</span>
                        <h3 class="fw-bold text-dark mt-1 mb-3">Locally Sourced Provenance</h3>
                        <p class="text-muted small leading-relaxed mb-0">Our seasonal menus map dynamically to your arrival destination. By working close with farming heritages at our network nodes, we introduce fresh regional herbs, sustainable protein assets, and organic farm-to-table configurations.</p>
                    </div>
                </div>
                <div class="p-4 p-md-5 pt-0 mt-4">
                    <hr class="my-4 opacity-10">
                    <span class="text-secondary small font-monospace fw-bold text-uppercase d-flex align-items-center">
                        <i class="fa-solid fa-leaf me-2 text-dark opacity-50"></i>Dietary & Allergen Accommodations Available
                    </span>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection