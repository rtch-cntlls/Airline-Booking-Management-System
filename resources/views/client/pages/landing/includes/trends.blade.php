<section class="destination-section-space position-relative py-5">
    <div class="container py-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-5">
            <div>
                <span class="text-primary text-uppercase fw-bold fs-xs tracking-wider">Destination Guides</span>
                <h2 class="display-6 fw-bold mt-1 mb-0">Explore Featured Cities</h2>
            </div>
            <p class="text-muted mb-0 mt-3 mt-md-0" style="max-width: 380px;">Discover curated travel insights, local highlights, and inspiration for your next getaway.</p>
        </div>

        <div class="row g-4">
            @php
                $destinations = [
                    [
                        'id' => 'paris',
                        'city' => 'Paris',
                        'country' => 'France',
                        'code' => 'CDG',
                        'tag' => 'Art & Culture',
                        'desc' => 'Timeless architecture, world-class gastronomy, and iconic cultural landmarks.',
                        'img' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=800&q=80',
                        'guide' => [
                            'overview' => 'Paris, France’s capital, is a major European city and a global center for art, fashion, gastronomy, and culture. Its 19th-century cityscape is crisscrossed by wide boulevards and the River Seine.',
                            'attractions' => 'Eiffel Tower, Louvre Museum, Musée d’Orsay, Notre-Dame Cathedral, and the historic Montmartre district.',
                            'food' => 'Indulge in authentic croissants at local boulangeries, traditional French onion soup, fresh baguettes, and fine dining at historic bistros.',
                            'tips' => 'The best way to explore the city is on foot or via the efficient Métro system. Purchase museum passes in advance to skip long lines.'
                        ]
                    ],
                    [
                        'id' => 'tokyo',
                        'city' => 'Tokyo',
                        'country' => 'Japan',
                        'code' => 'HND',
                        'tag' => 'Tradition & Future',
                        'desc' => 'A seamless blend of ancient temples and ultra-modern neon-lit skylines.',
                        'img' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=800&q=80',
                        'guide' => [
                            'overview' => 'Tokyo, Japan’s busy capital, mixes ultramodern and the traditional, from neon-lit skyscrapers to historic temples.',
                            'attractions' => 'Senso-ji Temple in Asakusa, the bustling Shibuya Crossing, Tokyo Skytree, and the peaceful Meiji Shrine.',
                            'food' => 'Savor world-class sushi at Toyosu Market, steaming bowls of ramen in Shinjuku, and fresh tempura across local eateries.',
                            'tips' => 'Get a Suica or Pasmo IC card for seamless travel on trains and buses. Always carry a small amount of cash for smaller shops.'
                        ]
                    ],
                    [
                        'id' => 'newyork',
                        'city' => 'New York',
                        'country' => 'USA',
                        'code' => 'JFK',
                        'tag' => 'Urban Energy',
                        'desc' => 'The vibrant metropolis known for world-famous dining, arts, and iconic architecture.',
                        'img' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?auto=format&fit=crop&w=800&q=80',
                        'guide' => [
                            'overview' => 'New York City comprises 5 boroughs sitting where the Hudson River meets the Atlantic Ocean. At its core is Manhattan, a densely populated borough that’s among the world’s major commercial, financial and cultural centers.',
                            'attractions' => 'Central Park, Times Square, the Empire State Building, Broadway theaters, and the Metropolitan Museum of Art.',
                            'food' => 'Grab a classic New York-style slice of pizza, a warm bagel with schmear, and explore diverse culinary treats in Queens and Brooklyn.',
                            'tips' => 'Use the 24/7 Subway system for fast transit across boroughs. Comfortable walking shoes are essential.'
                        ]
                    ],
                    [
                        'id' => 'singapore',
                        'city' => 'Singapore',
                        'country' => 'Singapore',
                        'code' => 'SIN',
                        'tag' => 'Garden Metropolis',
                        'desc' => 'A stunning waterfront destination famous for cleanliness, parks, and diverse food culture.',
                        'img' => 'https://images.unsplash.com/photo-1525625293386-3f8f99389edd?auto=format&fit=crop&w=800&q=80',
                        'guide' => [
                            'overview' => 'Singapore is a vibrant island city-state off southern Malaysia, known for its tropical climate, multicultural community, and futuristic skyline.',
                            'attractions' => 'Marina Bay Sands, Gardens by the Bay, Sentosa Island, and the historic neighborhoods of Chinatown and Little India.',
                            'food' => 'Experience authentic Hawker Centre culture featuring Hainanese chicken rice, laksa, and chili crab.',
                            'tips' => 'The Mass Rapid Transit (MRT) system is extremely clean, affordable, and connects to almost all major attractions.'
                        ]
                    ],
                    [
                        'id' => 'dubai',
                        'city' => 'Dubai',
                        'country' => 'UAE',
                        'code' => 'DXB',
                        'tag' => 'Luxury & Adventure',
                        'desc' => 'Where futuristic architectural wonders meet traditional Arabian heritage.',
                        'img' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?auto=format&fit=crop&w=800&q=80',
                        'guide' => [
                            'overview' => 'Dubai is a global hub in the United Arab Emirates renowned for luxury shopping, ultramodern architecture, and a lively nightlife scene.',
                            'attractions' => 'Burj Khalifa, the Dubai Mall, Palm Jumeirah, and historic Dubai Creek.',
                            'food' => 'Taste traditional Emirati dishes like Machboos, along with incredible Middle Eastern grilled specialties and international fine dining.',
                            'tips' => 'Dress modestly when visiting cultural and religious sites. Taxis and the driverless Dubai Metro are ideal for getting around.'
                        ]
                    ],
                    [
                        'id' => 'london',
                        'city' => 'London',
                        'country' => 'United Kingdom',
                        'code' => 'LHR',
                        'tag' => 'Royal Heritage',
                        'desc' => 'Historic royal palaces, world-class museums, and lively neighborhood streets.',
                        'img' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?auto=format&fit=crop&w=800&q=80',
                        'guide' => [
                            'overview' => 'London, the capital of England and the United Kingdom, is a 21st-century city with history stretching back to Roman times.',
                            'attractions' => 'The Tower of London, British Museum, Buckingham Palace, the Houses of Parliament, and the London Eye.',
                            'food' => 'Enjoy classic British pub food, afternoon tea in historic hotels, and vibrant global cuisine at Borough Market.',
                            'tips' => 'Most major public museums and galleries offer free permanent admission. Use contactless payment or an Oyster card for public transit.'
                        ]
                    ]
                ];
            @endphp

            @foreach($destinations as $dest)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="destination-section-dest-card h-100 d-flex flex-column justify-content-between p-3">
                        <div>
                            <div class="destination-section-dest-img-wrap position-relative mb-3 overflow-hidden rounded-4" style="height: 240px;">
                                <img src="{{ $dest['img'] }}" class="w-100 h-100 object-fit-cover destination-section-dest-img" alt="{{ $dest['city'] }}">
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge bg-dark bg-opacity-75 text-white px-3 py-1.5 rounded-pill fs-xs fw-medium border border-white border-opacity-10">{{ $dest['tag'] }}</span>
                                </div>
                                <div class="position-absolute top-0 end-0 m-3">
                                    <span class="badge bg-dark text-info px-2.5 py-1.5 rounded-pill font-monospace fs-xs border border-white border-opacity-10">{{ $dest['code'] }}</span>
                                </div>
                            </div>

                            <div class="px-1">
                                <h4 class="fw-bold text-dark mb-1">{{ $dest['city'] }}, <span class="text-muted fw-normal fs-6">{{ $dest['country'] }}</span></h4>
                                <p class="text-muted small mb-3" style="line-height: 1.5;">{{ $dest['desc'] }}</p>
                            </div>
                        </div>

                        <div class="px-1 pt-2 border-top d-flex align-items-center justify-content-between">
                            <button type="button" class="btn btn-link p-0 text-decoration-none fw-semibold fs-sm d-inline-flex align-items-center gap-1 destination-section-dest-link border-0 bg-transparent" data-bs-toggle="modal" data-bs-target="#guideModal{{ $dest['id'] }}">
                                Read Travel Guide <i class="bi bi-arrow-right"></i>
                            </button>
                            <span class="text-muted fs-xs">2 min read</span>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="guideModal{{ $dest['id'] }}" tabindex="-1" aria-labelledby="guideModalLabel{{ $dest['id'] }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 rounded-4 shadow-lg">
                            <div class="modal-header border-0 pb-0 pt-4 px-4">
                                <div>
                                    <h3 class="modal-title fw-bold text-dark" id="guideModalLabel{{ $dest['id'] }}">Travel Guide: {{ $dest['city'] }}</h3>
                                    <p class="text-muted small mb-0">{{ $dest['country'] }} ({{ $dest['code'] }})</p>
                                </div>
                                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body px-4 py-4">
                                <div class="mb-4 rounded-4 overflow-hidden" style="height: 220px;">
                                    <img src="{{ $dest['img'] }}" class="w-100 h-100 object-fit-cover" alt="{{ $dest['city'] }}">
                                </div>

                                <div class="mb-4">
                                    <h5 class="fw-bold text-dark fs-6 mb-2"><i class="bi bi-info-circle me-2"></i>Destination Overview</h5>
                                    <p class="text-secondary small mb-0" style="line-height: 1.6;">{{ $dest['guide']['overview'] }}</p>
                                </div>

                                <div class="mb-4">
                                    <h5 class="fw-bold text-dark fs-6 mb-2"><i class="bi bi-star me-2"></i>Top Attractions</h5>
                                    <p class="text-secondary small mb-0" style="line-height: 1.6;">{{ $dest['guide']['attractions'] }}</p>
                                </div>

                                <div class="mb-4">
                                    <h5 class="fw-bold text-dark fs-6 mb-2"><i class="bi bi-cup-hot me-2"></i>Local Cuisine & Dining</h5>
                                    <p class="text-secondary small mb-0" style="line-height: 1.6;">{{ $dest['guide']['food'] }}</p>
                                </div>

                                <div>
                                    <h5 class="fw-bold text-dark fs-6 mb-2"><i class="bi bi-lightbulb me-2"></i>Traveler Tips</h5>
                                    <p class="text-secondary small mb-0" style="line-height: 1.6;">{{ $dest['guide']['tips'] }}</p>
                                </div>
                            </div>
                            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                                <button type="button" class="btn small fw-semibold" data-bs-dismiss="modal">Close Guide</button>
                                <a href="{{ route('client.home') }}" class="btn btn-dark rounded-pill px-4 py-2 small fw-semibold">Book Flight to {{ $dest['city'] }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>