<section class="section-space position-relative">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-5">
            <div>
                <span class="text-info text-uppercase fw-bold fs-8 tracking-wider">Curated Global Routes</span>
                <h2 class="display-6 fw-bold text-white mt-1 mb-0">Trending Destinations</h2>
            </div>
            <p class="text-secondary mb-0 mt-3 mt-md-0" style="max-width: 360px;">Optimized non-stop trajectories carefully engineered for premium comfort.</p>
        </div>

        <div class="row g-4">
            @php
                $destinations = [
                    ['city' => 'Paris', 'country' => 'France', 'code' => 'CDG', 'price' => '₱14,250.00', 'time' => '11h 20m', 'img' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=800&q=80'],
                    ['city' => 'Tokyo', 'country' => 'Japan', 'code' => 'HND', 'price' => '₱33,600.00', 'time' => '4h 15m', 'img' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=800&q=80'],
                    ['city' => 'New York', 'country' => 'USA', 'code' => 'JFK', 'price' => '₱10,800.00', 'time' => '14h 50m', 'img' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?auto=format&fit=crop&w=800&q=80'],
                    ['city' => 'Singapore', 'country' => 'Singapore', 'code' => 'SIN', 'price' => '₱18,900.00', 'time' => '3h 40m', 'img' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?auto=format&fit=crop&w=800&q=80'],
                    ['city' => 'Dubai', 'country' => 'UAE', 'code' => 'DXB', 'price' => '₱27,450.00', 'time' => '9h 10m', 'img' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=800&q=80'],
                    ['city' => 'London', 'country' => 'United Kingdom', 'code' => 'LHR', 'price' => '₱38,200.00', 'time' => '13h 05m', 'img' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=800&q=80']
                ];
            @endphp

            @foreach($destinations as $dest)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="sky-glass-card sky-card-hover p-3 h-100 d-flex flex-column justify-content-between">
                        <div class="img-zoom-container position-relative mb-3" style="height: 220px;">
                            <img src="{{ $dest['img'] }}" class="w-100 h-100 object-fit-cover" alt="{{ $dest['city'] }}">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-black bg-opacity-60 backdrop-blur text-white px-3 py-2 rounded-pill font-monospace border border-white border-opacity-10">{{ $dest['code'] }}</span>
                            </div>
                        </div>

                        <div class="px-2 pb-2">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="fw-bold text-white mb-0">{{ $dest['city'] }}</h5>
                                    <span class="text-secondary fs-7">{{ $dest['country'] }}</span>
                                </div>
                                <span class="text-secondary fs-8"><i class="fa-regular fa-clock me-1"></i>{{ $dest['time'] }}</span>
                            </div>
                            
                            <hr class="border-white border-opacity-10 my-3">

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-secondary small">Fares starting from</span>
                                <span class="fw-bold text-info fs-5">{{ $dest['price'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>