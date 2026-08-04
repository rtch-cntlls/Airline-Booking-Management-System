<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Skyline Airways | Premium Air Travel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Syncopate:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./style/landing.css">
    <link rel="stylesheet" href="../style/search.css">
    <link rel="stylesheet" href="../style/login.css">
    <link rel="stylesheet" href="../style/layout.css">
</head>
<body>  
  <nav class="navbar navbar-expand-xl sticky-top enterprise-nav py-2.5" id="main-nav">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center me-4 pe-lg-2" href="{{ route('client.home') }}">
        <img src="../../images/logo.png" alt="Skyline Logo" width="28" height="28" class="me-2.5">
        <div class="d-flex flex-column">
          <span class="brand-title leading-none">SKYLINE</span>
          <span class="brand-descriptor">Premium Aviation</span>
        </div>
      </a>
      <button class="navbar-toggler border-0 p-1 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#enterpriseNavOffcanvas" aria-controls="enterpriseNavOffcanvas" aria-label="Toggle navigation">
        <i class="bi bi-list fs-2 text-dark"></i>
      </button>
      <div class="collapse navbar-collapse d-none d-xl-flex justify-content-center" id="clientNav">
        <ul class="navbar-nav align-items-center gap-lg-1">
          <li class="nav-item dropdown">
            <a class="nav-category-link dropdown-toggle d-flex align-items-center gap-1.5" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span>Book & Manage</span>
              <i class="bi bi-chevron-down opacity-50" style="font-size: 0.7rem;"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-mega" style="min-width: 580px;">
              <div class="row g-2">
                <div class="col-6">
                  <a class="mega-menu-item" href="{{ route('client.home') }}">
                    <i class="bi bi-ticket-perforated item-icon"></i>
                    <div>
                      <div class="item-title">Book a Flight</div>
                      <div class="item-desc">Search direct routes and reserved seating</div>
                    </div>
                  </a>
                  <a class="mega-menu-item" href="{{ route('client.checkin') }}">
                    <i class="bi bi-pass item-icon"></i>
                    <div>
                      <div class="item-title">Online Check-In</div>
                      <div class="item-desc">Issue boarding passes and luggage tags</div>
                    </div>
                  </a>
                </div>
                <div class="col-6">
                  <a class="mega-menu-item" href="{{ route('client.manage.index') }}">
                    <i class="bi bi-calendar-event item-icon"></i>
                    <div>
                      <div class="item-title">My Trips</div>
                      <div class="item-desc">Modify itineraries, seats, and upgrades</div>
                    </div>
                  </a>
                  <a class="mega-menu-item" href="{{ route('client.flight_status') }}">
                    <i class="bi bi-clock-history item-icon"></i>
                    <div>
                      <div class="item-title text-primary">Flight Status</div>
                      <div class="item-desc">Real-time radar tracking and gate updates</div>
                    </div>
                  </a>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-category-link dropdown-toggle d-flex align-items-center gap-1.5" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span>Experience</span>
              <i class="bi bi-chevron-down opacity-50" style="font-size: 0.7rem;"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-mega" style="min-width: 580px;">
              <div class="row g-2">
                <div class="col-6">
                  <a class="mega-menu-item" href="{{ route('client.experience.cabins') }}">
                    <i class="bi bi-grid-3x3-gap item-icon"></i>
                    <div>
                      <div class="item-title">Cabin Classes & Seats</div>
                      <div class="item-desc">First, Executive, and Main Cabin specs</div>
                    </div>
                  </a>
                  <a class="mega-menu-item" href="{{ route('client.experience.dining') }}">
                    <i class="bi bi-cup-hot item-icon"></i>
                    <div>
                      <div class="item-title">Onboard Dining</div>
                      <div class="item-desc">Chef-curated menus and beverage selection</div>
                    </div>
                  </a>
                </div>
                <div class="col-6">
                  <a class="mega-menu-item" href="{{ route('client.experience.lounges') }}">
                    <i class="bi bi-buildings item-icon"></i>
                    <div>
                      <div class="item-title">Skyline Lounges</div>
                      <div class="item-desc">Private terminal access and amenities</div>
                    </div>
                  </a>
                  <a class="mega-menu-item" href="{{ route('client.experience.baggage') }}">
                    <i class="bi bi-luggage item-icon"></i>
                    <div>
                      <div class="item-title">Baggage Standards</div>
                      <div class="item-desc">Allowances, excess rules, and tracking</div>
                    </div>
                  </a>
                </div>
              </div>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-category-link" href="{{ route('client.flight_status') }}">
              Travel Information
            </a>
          </li>
  
        </ul>
      </div>
      <div class="d-none d-xl-flex align-items-center gap-2">
  
        @guest
          <a href="{{ route('login') }}" class="nav-utility-link me-1">Sign In</a>
          <a href="{{ route('client.home') }}" class="btn-nav-primary">
            Book Flight
          </a>
        @endguest
  
        @auth
          <div class="dropdown">
            <button class="btn user-profile-chip shadow-none text-start" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-semibold text-uppercase" style="width: 28px; height: 28px; font-size: 0.75rem;">
                {{ substr(Auth::user()->name, 0, 2) }}
              </div>
              <span class="fw-semibold text-dark small leading-none pe-1">{{ explode(' ', trim(Auth::user()->name))[0] }}</span>
              <i class="bi bi-chevron-down text-secondary" style="font-size: 0.65rem;"></i>
            </button>
  
            <div class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-4 mt-2" style="min-width: 240px; border: 1px solid var(--nav-border) !important;">
              <div class="px-3 py-2 bg-light rounded-3 mb-1">
                <span class="d-block text-uppercase fw-bold text-secondary" style="font-size: 0.625rem; letter-spacing: 0.08em;">Privilege Member</span>
                <span class="fw-semibold text-dark small d-block text-truncate">{{ Auth::user()->name }}</span>
              </div>
              <a class="dropdown-item py-2 px-3 small rounded-2 fw-medium d-flex align-items-center gap-2" href="{{ route('client.manage.index') }}">
                <i class="bi bi-journal-text text-secondary"></i> My Active Bookings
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
  <div class="offcanvas offcanvas-end offcanvas-enterprise" tabindex="-1" id="enterpriseNavOffcanvas" aria-labelledby="enterpriseNavOffcanvasLabel">
    <div class="offcanvas-header border-bottom py-3">
      <div class="d-flex align-items-center gap-2" id="enterpriseNavOffcanvasLabel">
        <img src="../../images/logo.png" alt="Skyline" width="24" height="24">
        <span class="brand-title">SKYLINE</span>
      </div>
      <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    
    <div class="offcanvas-body d-flex flex-column justify-content-between p-4">
      <div>
        @auth
          <div class="p-3 bg-light rounded-4 mb-4 border">
            <div class="d-flex align-items-center gap-3">
              <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; font-size: 0.85rem;">
                {{ substr(Auth::user()->name, 0, 2) }}
              </div>
              <div class="overflow-hidden">
                <div class="fw-bold text-dark text-truncate">{{ Auth::user()->name }}</div>
                <div class="small text-secondary">Privilege Member</div>
              </div>
            </div>
          </div>
        @endauth
        <div class="accordion accordion-flush" id="mobileNavAccordion">
          <div class="accordion-item border-0 border-bottom">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed shadow-none bg-transparent px-0 py-3 fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#mobileBook">
                Book & Manage
              </button>
            </h2>
            <div id="mobileBook" class="accordion-collapse collapse" data-bs-parent="#mobileNavAccordion">
              <div class="accordion-body px-0 pt-0 pb-3 d-flex flex-column gap-2.5">
                <a href="{{ route('client.home') }}" class="text-decoration-none text-secondary small fw-medium">Book a Flight</a>
                <a href="{{ route('client.checkin') }}" class="text-decoration-none text-secondary small fw-medium">Online Check-In</a>
                <a href="{{ route('client.manage.index') }}" class="text-decoration-none text-secondary small fw-medium">My Trips / Modify Flight</a>
                <a href="{{ route('client.flight_status') }}" class="text-decoration-none text-primary small fw-semibold">Real-Time Flight Status</a>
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
              <div class="accordion-body px-0 pt-0 pb-3 d-flex flex-column gap-2.5">
                <a href="{{ route('client.experience.cabins') }}" class="text-decoration-none text-secondary small fw-medium">Cabin Classes & Seats</a>
                <a href="{{ route('client.experience.dining') }}" class="text-decoration-none text-secondary small fw-medium">Onboard Dining</a>
                <a href="{{ route('client.experience.lounges') }}" class="text-decoration-none text-secondary small fw-medium">Skyline Lounges</a>
                <a href="{{ route('client.experience.baggage') }}" class="text-decoration-none text-secondary small fw-medium">Baggage Allowances</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="pt-4 border-top">
        @guest
          <a href="{{ route('client.home') }}" class="btn btn-nav-primary w-100 text-center py-2.5 mb-2.5">Book Flight</a>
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

    @yield('content')
    <footer class="enterprise-footer pt-5 pb-4 mt-5 border-top border-white border-opacity-10">
        <div class="container py-3">
            <div class="row align-items-center justify-content-between g-4">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="../../images/logo.png" alt="Skyline Airways Logo" width="28" height="28" class="img-fluid">
                        <span class="fs-5 fw-semibold text-white tracking-tight" style="letter-spacing: -0.02em;">SKYLINE AIRWAYS</span>
                        <span class="badge bg-white bg-opacity-10 text-white-50 border border-white border-opacity-10 fw-normal rounded-pill px-2.5 py-1 ms-1" style="font-size: 0.7rem;">ENTERPRISE</span>
                    </div>
                    <p class="fs-6 text-secondary mb-0 fw-normal pe-lg-5" style="max-width: 580px; line-height: 1.6;">
                        Skyline Airways provides high-frequency corporate transport and global aviation logistics. Built upon transparent flight operations, continuous safety auditing, and uncompromising schedule integrity.
                    </p>
                </div>
        
                <div class="col-lg-5 col-xl-4 text-lg-end">
                    <div class="trust-strip text-start text-lg-end d-inline-block w-100">
                        <div class="d-flex align-items-center justify-content-lg-end gap-2 text-white mb-1">
                            <i class="bi bi-shield-check text-primary"></i>
                            <span class="fw-medium small text-white">FAA Part 121 Certificated Carrier</span>
                        </div>
                        <p class="small text-secondary mb-0" style="font-size: 0.8125rem;">
                        Global operational authorization • ICAO Technical Standard compliant
                        </p>
                    </div>
                </div>
            </div>
        <hr class="footer-divider">
        <div class="row g-4 g-lg-5">
            <div class="col-6 col-md-3">
                <h3 class="footer-nav-label mb-3.5">Book & Travel</h3>
                <ul class="list-unstyled d-flex flex-column gap-2.5 mb-0">
                    <li><a href="#" class="footer-link">Book Flight</a></li>
                    <li><a href="#" class="footer-link">Corporate Programs</a></li>
                    <li><a href="#" class="footer-link">Route Network</a></li>
                    <li><a href="#" class="footer-link">Charters & Logistics</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h3 class="footer-nav-label mb-3.5">Flight Information</h3>
                <ul class="list-unstyled d-flex flex-column gap-2.5 mb-0">
                    <li><a href="#" class="footer-link">Flight Status</a></li>
                    <li><a href="#" class="footer-link">Check-in</a></li>
                    <li><a href="#" class="footer-link">Manage Booking</a></li>
                    <li><a href="#" class="footer-link">Baggage Allowances</a></li>
                    <li><a href="#" class="footer-link">Travel Policies</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h3 class="footer-nav-label mb-3.5">Customer Support</h3>
                <ul class="list-unstyled d-flex flex-column gap-2.5 mb-0">
                    <li><a href="#" class="footer-link">Help Center</a></li>
                    <li><a href="#" class="footer-link">Contact Desk</a></li>
                    <li><a href="#" class="footer-link">Special Assistance</a></li>
                    <li><a href="#" class="footer-link">Disruption Guarantees</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h3 class="footer-nav-label mb-3.5">Company</h3>
                <ul class="list-unstyled d-flex flex-column gap-2.5 mb-0">
                    <li><a href="#" class="footer-link">About Skyline</a></li>
                    <li><a href="#" class="footer-link">Safety Standards</a></li>
                    <li><a href="#" class="footer-link">Investor Relations</a></li>
                    <li><a href="#" class="footer-link">Careers</a></li>
                    <li><a href="#" class="footer-link">Newsroom</a></li>
                </ul>
            </div>
    
        </div>
        <hr class="footer-divider-sm">
        <div class="row align-items-center gy-3">
            <div class="col-lg-5 order-2 order-lg-1">
                <p class="small text-secondary mb-0" style="font-size: 0.8125rem;">
                    &copy; 2026 Skyline Airways Corp. All rights reserved. Operating under Federal Aviation Administration regulations.
                </p>
            </div>
            <div class="col-lg-7 order-1 order-lg-2">
                <div class="d-flex flex-wrap align-items-center justify-content-start justify-content-lg-end gap-3">
                    <div class="d-flex align-items-center gap-1.5">
                        <i class="bi bi-globe text-secondary small"></i>
                        <select class="utility-selector" aria-label="Select Language">
                            <option selected>English (US)</option>
                            <option>English (UK)</option>
                            <option>Español</option>
                            <option>Français</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2 ms-lg-2">
                    <a href="#" class="social-icon-btn" aria-label="LinkedIn">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="#" class="social-icon-btn" aria-label="X (Twitter)">
                        <i class="bi bi-tiktok"></i>
                    </a>
                    <a href="#" class="social-icon-btn" aria-label="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                    </div>
        
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-3 gap-md-4" style="font-size: 0.775rem;">
                    <a href="#" class="text-secondary text-decoration-none hover-white">Privacy Policy</a>
                    <a href="#" class="text-secondary text-decoration-none hover-white">Terms of Carriage</a>
                    <a href="#" class="text-secondary text-decoration-none hover-white">Accessibility Commitment</a>
                    <a href="#" class="text-secondary text-decoration-none hover-white">Cookie Preferences</a>
                    <a href="#" class="text-secondary text-decoration-none hover-white">Customer Service Plan</a>
                </div>
            </div>
        </div>
    
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const nodes = document.querySelectorAll(".reveal-node");
            
            const pipelineObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("revealed");
                        pipelineObserver.unobserve(entry.target);
                    }
                });
            }, {
                root: null,
                threshold: 0.05,
                rootMargin: "0px 0px -40px 0px"
            });

            nodes.forEach(node => pipelineObserver.observe(node));

            document.getElementById('main-nav')?.classList.add('revealed');
        });
    </script>
    @yield('scripts')
</body>
</html>