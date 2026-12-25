<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Skyline Airways | Premium Domestic & International Flights')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('style/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('style/login.css') }}">
    <link rel="stylesheet" href="{{ asset('style/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('style/flight/flight-page.css') }}">
    <link rel="stylesheet" href="{{ asset('style/flight/flights.css') }}">
    <link rel="stylesheet" href="{{ asset('style/flight/search.css') }}">
    <link rel="stylesheet" href="{{ asset('style/client/passenger.css') }}">
    <link rel="stylesheet" href="{{ asset('style/seat-selection.css') }}">
    <link rel="stylesheet" href="{{ asset('style/itinerary-show.css') }}">
    <link rel="stylesheet" href="{{ asset('style/trips.css') }}">

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">

    <div class="top-announcement-bar py-2 px-3 text-white">
        <div class="container d-flex align-items-center justify-content-between fs-xs">
            <div class="d-none d-md-flex align-items-center gap-2 text-white">
                <span class="badge bg-light text-dark fw-bold px-2 py-1">ADVISORY</span>
                <span class="fw-medium">Double Mabuhay miles applicable on all Manila and Cebu international sectors.</span>
            </div>
            <div class="d-flex align-items-center gap-3 ms-auto">
                <a href="{{ route('client.flight_status') }}" class="text-white text-decoration-none fw-medium"><i class="bi bi-radar me-1"></i> Flight Radar</a>
                <span class="text-white-50">|</span>
                <a href="#" class="text-white text-decoration-none fw-medium"><i class="bi bi-headset me-1"></i> Support Desk</a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-xl sticky-top enterprise-nav bg-white" id="main-nav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-1 py-0 text-decoration-none" href="{{ route('client.home') }}">
                <div>
                    <img src="{{ asset('images/logo.png') }}" alt="Skyline Logo" width="40" height="38" class="me-2">
                </div>
                <div class="d-flex flex-column">
                    <span class="brand-title">SKYLINE</span>
                    <span class="brand-descriptor">AIRWAYS</span>
                </div>
            </a>

            <button class="navbar-toggler border-0 p-2 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#enterpriseNavOffcanvas" aria-controls="enterpriseNavOffcanvas" aria-label="Toggle navigation">
                <i class="bi bi-list fs-2 text-dark"></i>
            </button>

            <div class="collapse navbar-collapse d-none d-xl-flex justify-content-center" id="clientNav">
                <ul class="navbar-nav align-items-center gap-2">

                    <li class="nav-item dropdown position-static">
                        <a class="nav-category-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span>Book &amp; Manage</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-mega w-100 start-0 border-0 shadow-lg mt-0">
                            <div class="container">
                                <div class="row g-4 py-3">
                                    <div class="col-4">
                                        <div class="mega-header text-uppercase text-secondary fw-bold mb-3">Flight Operations</div>
                                        <a class="mega-menu-item mb-2" href="{{ route('client.home') }}">
                                            <div class="d-flex align-items-center justify-content-center"><i class="bi bi-search"></i></div>
                                            <div>
                                                <div class="item-title">Search Flights</div>
                                                <div class="item-desc">Browse domestic and international destinations</div>
                                            </div>
                                        </a>
                                        <a class="mega-menu-item" href="{{ route('client.manage.index') }}">
                                            <div class="d-flex align-items-center justify-content-center"><i class="bi bi-journal-bookmark"></i></div>
                                            <div>
                                                <div class="item-title">Manage Booking</div>
                                                <div class="item-desc">Modify itineraries, seats, and add baggage</div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-4">
                                        <div class="mega-header text-uppercase text-secondary fw-bold mb-3">Passenger Services</div>
                                        <a class="mega-menu-item mb-2" href="{{ route('client.checkin') }}">
                                            <div class="d-flex align-items-center justify-content-center"><i class="bi bi-qr-code-scan"></i></div>
                                            <div>
                                                <div class="item-title">Online Check-In</div>
                                                <div class="item-desc">Retrieve boarding passes and digital tags</div>
                                            </div>
                                        </a>
                                        <a class="mega-menu-item" href="{{ route('client.flight_status') }}">
                                            <div class="d-flex align-items-center justify-content-center"><i class="bi bi-clock-history"></i></div>
                                            <div>
                                                <div class="item-title">Flight Status</div>
                                                <div class="item-desc">Real-time gate and departure schedules</div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-4">
                                        <div class="mega-banner rounded-4 p-4 text-white d-flex flex-column justify-content-between">
                                            <div>
                                                <span class="badge bg-white text-dark fw-bold rounded-pill mb-2 px-3 py-1">Sky Club</span>
                                                <h6 class="fw-bold mb-1 text-white">Priority Boarding &amp; Lounge Access</h6>
                                                <p class="fs-sm opacity-90 mb-0 text-white">Upgrade your travel tier for seamless priority privileges across all airports.</p>
                                            </div>
                                            <a href="#" class="btn btn-sm btn-light rounded-pill align-self-start mt-3 fw-semibold px-4">Explore Tiers</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item dropdown position-static">
                        <a class="nav-category-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span>Travel Experience</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-mega w-100 start-0 border-0 shadow-lg mt-0">
                            <div class="container">
                                <div class="row g-4 py-3">
                                    <div class="col-3">
                                        <div class="mega-header text-uppercase text-secondary fw-bold mb-3">Cabin Classes</div>
                                        <a class="mega-menu-item" href="{{ route('client.experience.cabins') }}">
                                            <div class="d-flex align-items-center justify-content-center"><i class="bi bi-door-open"></i></div>
                                            <div>
                                                <div class="item-title">Cabin Options</div>
                                                <div class="item-desc">Business, Premium, &amp; Economy</div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-3">
                                        <div class="mega-header text-uppercase text-secondary fw-bold mb-3">In-Flight</div>
                                        <a class="mega-menu-item" href="{{ route('client.experience.dining') }}">
                                            <div class="d-flex align-items-center justify-content-center"><i class="bi bi-cup-hot"></i></div>
                                            <div>
                                                <div class="item-title">Onboard Dining</div>
                                                <div class="item-desc">Chef-curated regional meals</div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-3">
                                        <div class="mega-header text-uppercase text-secondary fw-bold mb-3">Airport</div>
                                        <a class="mega-menu-item" href="{{ route('client.experience.lounges') }}">
                                            <div class="d-flex align-items-center justify-content-center"><i class="bi bi-buildings"></i></div>
                                            <div>
                                                <div class="item-title">Skyline Lounges</div>
                                                <div class="item-desc">Private terminal hospitality</div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-3">
                                        <div class="mega-header text-uppercase text-secondary fw-bold mb-3">Luggage</div>
                                        <a class="mega-menu-item" href="{{ route('client.experience.baggage') }}">
                                            <div class="d-flex align-items-center justify-content-center"><i class="bi bi-suitcase-lg"></i></div>
                                            <div>
                                                <div class="item-title">Baggage Guidelines</div>
                                                <div class="item-desc">Allowances &amp; excess rates</div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-category-link" href="{{ route('client.flight_status') }}">
                            Destinations &amp; Deals
                        </a>
                    </li>
                </ul>
            </div>

            <div class="d-none d-xl-flex align-items-center gap-3">
                @guest
                    <a href="{{ route('login') }}" class="nav-utility-link">Sign In</a>
                    <a href="{{ route('client.home') }}" class="btn-nav-action">
                        Book Flight <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @endguest

                @auth
                    <div class="dropdown">
                        <button class="btn user-profile-chip shadow-none text-start d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar-circle d-flex align-items-center justify-content-center text-white fw-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                            <span class="fw-semibold text-dark small">{{ explode(' ', trim(Auth::user()->name))[0] }}</span>
                            <i class="bi bi-chevron-down text-secondary fs-xs"></i>
                        </button>

                        <div class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-4 mt-2">
                            <div class="px-3 py-2 bg-light rounded-3 mb-2">
                                <span class="d-block text-uppercase fw-bold text-muted fs-xs">Signed in as</span>
                                <span class="fw-bold text-dark small d-block text-truncate">{{ Auth::user()->name }}</span>
                            </div>
                            <a class="dropdown-item py-2 px-3 small rounded-2 fw-medium d-flex align-items-center gap-2" href="{{ route('client.manage.index') }}">
                                <i class="bi bi-ticket-detailed text-primary"></i> My Bookings
                            </a>
                            <div class="dropdown-divider my-1 opacity-50"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 px-3 small rounded-2 text-danger fw-semibold d-flex align-items-center gap-2">
                                    <i class="bi bi-box-arrow-right"></i> Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <div class="offcanvas offcanvas-end offcanvas-enterprise bg-white" tabindex="-1" id="enterpriseNavOffcanvas" aria-labelledby="enterpriseNavOffcanvasLabel">
        <div class="offcanvas-header border-bottom py-3 px-4">
            <div class="d-flex align-items-center gap-2" id="enterpriseNavOffcanvasLabel">
                <div class="brand-logo-wrapper d-flex align-items-center justify-content-center text-white">
                    <i class="bi bi-airplane-fill fs-5"></i>
                </div>
                <span class="brand-title">SKYLINE</span>
            </div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body d-flex flex-column justify-content-between p-4">
            <div>
                @auth
                    <div class="p-3 bg-light rounded-4 mb-4 border">
                        <div class="d-flex align-items-center gap-3">
                            <div class="user-avatar-circle d-flex align-items-center justify-content-center text-white fw-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                            <div class="overflow-hidden">
                                <div class="fw-bold text-dark text-truncate">{{ Auth::user()->name }}</div>
                                <div class="small text-muted fs-xs">Privilege Member</div>
                            </div>
                        </div>
                    </div>
                @endauth

                <div class="accordion accordion-flush" id="mobileNavAccordion">
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed shadow-none bg-transparent px-0 py-3 fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#mobileBook">
                                Book &amp; Manage
                            </button>
                        </h2>
                        <div id="mobileBook" class="accordion-collapse collapse" data-bs-parent="#mobileNavAccordion">
                            <div class="accordion-body px-0 pt-0 pb-3 d-flex flex-column gap-3">
                                <a href="{{ route('client.home') }}" class="mobile-sub-link"><i class="bi bi-search me-2 text-dark"></i>Book a Flight</a>
                                <a href="{{ route('client.checkin') }}" class="mobile-sub-link"><i class="bi bi-qr-code-scan me-2 text-dark"></i>Online Check-In</a>
                                <a href="{{ route('client.manage.index') }}" class="mobile-sub-link"><i class="bi bi-journal-bookmark me-2 text-dark"></i>My Trips / Modify Booking</a>
                                <a href="{{ route('client.flight_status') }}" class="mobile-sub-link"><i class="bi bi-clock-history me-2 text-dark"></i>Flight Status</a>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed shadow-none bg-transparent px-0 py-3 fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#mobileExperience">
                                Experience
                            </button>
                        </h2>
                        <div id="mobileExperience" class="accordion-collapse collapse" data-bs-parent="#mobileNavAccordion">
                            <div class="accordion-body px-0 pt-0 pb-3 d-flex flex-column gap-3">
                                <a href="{{ route('client.experience.cabins') }}" class="mobile-sub-link"><i class="bi bi-door-open me-2 text-dark"></i>Cabin Classes</a>
                                <a href="{{ route('client.experience.dining') }}" class="mobile-sub-link"><i class="bi bi-cup-hot me-2 text-dark"></i>In-Flight Dining</a>
                                <a href="{{ route('client.experience.lounges') }}" class="mobile-sub-link"><i class="bi bi-buildings me-2 text-dark"></i>Skyline Lounges</a>
                                <a href="{{ route('client.experience.baggage') }}" class="mobile-sub-link"><i class="bi bi-suitcase-lg me-2 text-dark"></i>Baggage Allowances</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-top">
                @guest
                    <a href="{{ route('client.home') }}" class="btn btn-dark w-100 rounded-pill py-2.5 mb-2 fw-semibold shadow-sm">Book Flight</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100 rounded-pill py-2.5 small fw-semibold">Sign In</a>
                @endguest

                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger w-100 rounded-pill py-2.5 small fw-semibold">Sign Out</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="enterprise-footer pt-5 pb-4 mt-auto">
        <div class="container">
            <div class="row align-items-center justify-content-between g-4 pb-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div>
                            <img src="{{ asset('images/logo.png') }}" alt="Skyline Logo" width="40" height="38" class="me-2">
                        </div>
                        <span class="fs-4 fw-bold text-white tracking-tight brand-font">SKYLINE AIRWAYS</span>
                    </div>
                    <p class="fs-sm text-white-50 mb-0">
                        Connecting the Philippine islands and international destinations with modern fleet safety standards, reliable scheduling, and warm hospitality.
                    </p>
                </div>
            </div>

            <hr class="footer-divider">

            <div class="row g-4 mb-4">
                <div class="col-6 col-md-3">
                    <h6 class="footer-nav-label text-white">Book &amp; Plan</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 fs-sm">
                        <li><a href="#" class="footer-link">Flight Schedules</a></li>
                        <li><a href="#" class="footer-link">Domestic Routes</a></li>
                        <li><a href="#" class="footer-link">Group Travel</a></li>
                        <li><a href="#" class="footer-link">Cargo Logistics</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-3">
                    <h6 class="footer-nav-label text-white">Flight Services</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 fs-sm">
                        <li><a href="#" class="footer-link">Online Check-in</a></li>
                        <li><a href="#" class="footer-link">Flight Status</a></li>
                        <li><a href="#" class="footer-link">Seat Selection</a></li>
                        <li><a href="#" class="footer-link">Excess Baggage</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-3">
                    <h6 class="footer-nav-label text-white">Help &amp; Support</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 fs-sm">
                        <li><a href="#" class="footer-link">Customer Help Desk</a></li>
                        <li><a href="#" class="footer-link">Refund &amp; Change Policy</a></li>
                        <li><a href="#" class="footer-link">Special Assistance</a></li>
                        <li><a href="#" class="footer-link">Travel Advisory</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-3">
                    <h6 class="footer-nav-label text-white">About Skyline</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 fs-sm">
                        <li><a href="#" class="footer-link">Company Overview</a></li>
                        <li><a href="#" class="footer-link">Fleet Information</a></li>
                        <li><a href="#" class="footer-link">Careers</a></li>
                        <li><a href="#" class="footer-link">Press &amp; Media</a></li>
                    </ul>
                </div>
            </div>

            <hr class="footer-divider-sm">

            <div class="row align-items-center gy-3 fs-xs text-white-50">
                <div class="col-lg-6">
                    &copy; 2026 Skyline Airways Philippines Inc. All rights reserved.
                </div>
                <div class="col-lg-6 text-lg-end">
                    <div class="d-flex flex-wrap align-items-center justify-content-start justify-content-lg-end gap-3">
                        <a href="#" class="footer-link-subtle">Privacy Policy</a>
                        <a href="#" class="footer-link-subtle">Terms of Conditions</a>
                        <a href="#" class="footer-link-subtle">Conditions of Carriage</a>
                        <div class="d-flex gap-2 ms-2">
                            <a href="#" class="social-btn d-flex align-items-center justify-content-center text-white"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="social-btn d-flex align-items-center justify-content-center text-white"><i class="bi bi-twitter-x"></i></a>
                            <a href="#" class="social-btn d-flex align-items-center justify-content-center text-white"><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const nodes = document.querySelectorAll(".reveal-node");
            if (!nodes.length || !("IntersectionObserver" in window)) return;

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("revealed");
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.05,
                rootMargin: "0px 0px -40px 0px"
            });

            nodes.forEach((node) => observer.observe(node));
        });
    </script>
    @yield('scripts')
    @stack('scripts')
</body>
</html>
