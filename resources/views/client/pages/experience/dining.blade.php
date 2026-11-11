@extends('layout.client')

@section('title', 'Skyline Airways | Onboard Culinary Experience')

@section('content')
<section class="banner bg-black border-bottom py-5">
    <div class="container my-lg-3">
        <div class="row align-items-end g-4">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold text-white tracking-tight mb-3">Onboard Dining Experience</h1>
                <p class="text-white-50 mb-0 max-w-prose">
                    Enjoy chef-curated menus crafted specifically for high-altitude dining, balancing flavors and textures to ensure exceptional taste throughout your flight.
                </p>
            </div>
        </div>
    </div>
</section>

<main class="container my-5 py-2">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="h-100 border rounded-4 overflow-hidden bg-white d-flex flex-column justify-content-between">
                <div>
                    <div class="position-relative" style="height: 260px; background-color: #f1f5f9;">
                        <img src="https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1000&q=80" class="w-100 h-100 object-fit-cover" alt="Multi-course premium dining plate presentation">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 text-white px-3 py-1.5 rounded-pill fs-xs fw-medium">First & Business Class</span>
                        </div>
                    </div>
                    <div class="p-4 p-md-5 pb-0">
                        <span class="text-uppercase fs-xs fw-bold text-dark tracking-wider d-block mb-1">Flexible Scheduling</span>
                        <h2 class="h4 fw-bold text-dark mb-3">A La Carte Dining Anytime</h2>
                        <p class="text-secondary small mb-0" style="line-height: 1.6;">
                            Tailor your meal times to your personal schedule. Choose from an extensive multi-course menu designed by international culinary experts whenever you wish to dine during your journey.
                        </p>
                    </div>
                </div>
                <div class="p-4">
                    <div class="d-flex align-items-center gap-2 text-muted fs-xs pt-3 border-top">
                        <i class="bi bi-cup-straw text-dark"></i>
                        <span>Includes sommelier-selected wine and beverage pairings.</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="h-100 border rounded-4 overflow-hidden bg-white d-flex flex-column justify-content-between">
                <div>
                    <div class="position-relative" style="height: 260px; background-color: #f1f5f9;">
                        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1000&q=80" class="w-100 h-100 object-fit-cover" alt="Fresh gourmet culinary dish">
                        <div class="position-absolute top-0 start-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 text-white px-3 py-1.5 rounded-pill fs-xs fw-medium">Global Sourcing</span>
                        </div>
                    </div>
                    <div class="p-4 p-md-5 pb-0">
                        <span class="text-uppercase fs-xs fw-bold text-dark tracking-wider d-block mb-1">Farm-to-Sky</span>
                        <h2 class="h4 fw-bold text-dark mb-3">Locally Sourced Ingredients</h2>
                        <p class="text-secondary small mb-0" style="line-height: 1.6;">
                            Our seasonal menus feature fresh ingredients sourced directly from trusted regional producers along our flight network, ensuring peak flavor, sustainability, and authentic local taste.
                        </p>
                    </div>
                </div>
                <div class="p-4">
                    <div class="d-flex align-items-center gap-2 text-muted fs-xs pt-3 border-top">
                        <i class="bi bi-check2-circle text-dark"></i>
                        <span>Special dietary and allergen meals available upon request during booking.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection