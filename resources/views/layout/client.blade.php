<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Skyline Airways | Premium Air Travel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Syncopate:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./style/landing.css">
    <link rel="stylesheet" href="../style/search.css">
    <link rel="stylesheet" href="../style/login.css">
    <style>
        :root {
            --sapphire-dark: #0f172a;
            --accent-blue: #2563eb;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            overflow-x: hidden;
        }
        .navbar-brand-lux {
            font-family: 'Syncopate', sans-serif;
            letter-spacing: 4px;
            font-size: 1.25rem;
        }
        .bg-lux-gradient {
            background: linear-gradient(135deg, #090d16 0%, #0f172a 100%);
        }

        .reveal-node {
            opacity: 0;
            transform: translateY(35px);
            will-change: transform, opacity;
            transition: opacity 1s cubic-bezier(0.16, 1, 0.3, 1), transform 1s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-node.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        .stagger-1 { transition-delay: 100ms; }
        .stagger-2 { transition-delay: 200ms; }
        .stagger-3 { transition-delay: 300ms; }
    </style>
    @yield('styles')
</head>
<body>
    <nav class="navbar navbar-expand-xl navbar-dark bg-lux-gradient sticky-top py-3 border-bottom border-secondary border-opacity-10" id="main-nav">
        <div class="container">
            <a class="navbar-brand navbar-brand-lux fw-bold text-white d-flex align-items-center" href="{{ route('client.home') }}">
                <img src="../../images/logo.png" alt="logo" width="30" class="me-2">
                <span class="tracking-widest">SKYLINE</span>
            </a>
    
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#clientNav" aria-controls="clientNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
    
            <div class="collapse navbar-collapse" id="clientNav">

                <ul class="navbar-nav me-auto mb-2 mb-xl-0 ms-xl-5 gap-xl-2">

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle px-3 text-white fw-medium d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-plane-departure me-2 small opacity-70"></i> Book & Manage
                        </a>
                        <ul class="dropdown-menu border-0 shadow-lg mt-xl-2 rounded-3">
                            <li><a class="dropdown-item py-2 small fw-medium" href="{{ route('client.home') }}"><i class="fa-solid fa-ticket me-2 opacity-50"></i> Book a Flight</a></li>
                            <li><a class="dropdown-item py-2 small" href="{{ route('client.checkin') }}"><i class="fa-solid fa-passport me-2 opacity-50"></i> Online Check-In</a></li>
                            <li><a class="dropdown-item py-2 small" href="{{ route('client.manage.index') }}"><i class="fa-solid fa-pen-to-square me-2 opacity-50"></i> My Trips / Modify Flight</a></li>
                            <li><hr class="dropdown-divider opacity-10"></li>
                            <li><a class="dropdown-item py-2 small text-primary fw-medium" href="{{ route('client.flight_status') }}"><i class="fa-solid fa-clock me-2"></i> Real-Time Flight Status</a></li>
                        </ul>
                    </li>
    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle px-3 text-white-50 d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Experience
                        </a>
                        <ul class="dropdown-menu border-0 shadow-lg mt-xl-2 rounded-3">
                            <li><a class="dropdown-item py-2 small fw-medium" href="{{ route('client.experience.cabins') }}"><i class="fa-solid fa-couch me-2 opacity-50"></i> Cabin Classes & Seats</a></li>
                            <li><a class="dropdown-item py-2 small" href="{{ route('client.experience.dining') }}"><i class="fa-solid fa-utensils me-2 opacity-50"></i> Onboard Dining & Menus</a></li>
                            <li><a class="dropdown-item py-2 small" href="{{ route('client.experience.lounges') }}"><i class="fa-solid fa-bell-concierge me-2 opacity-50"></i> Skyline Premium Lounges</a></li>
                            <li><hr class="dropdown-divider opacity-10"></li>
                            <li><a class="dropdown-item py-2 small" href="{{ route('client.experience.baggage') }}"><i class="fa-solid fa-suitcase-rolling me-2 opacity-50"></i> Baggage Allowances & Fees</a></li>
                        </ul>
                    </li>
                </ul>
    
                <div class="d-flex align-items-center gap-3 mt-3 mt-xl-0 border-top border-secondary border-opacity-10 pt-3 pt-xl-0">
                    @guest
                        <a href="{{ route('login') }}" class="text-white-50 text-decoration-none small fw-medium hover-white px-2 py-1">Sign In</a>
                        <a href="{{ route('register') }}" class="btn btn-white bg-white text-dark px-4 rounded-pill fw-medium btn-sm shadow-sm transition-all hover-lift">Join Privilege Club</a>
                    @endguest
                
                    @auth

                        <div class="dropdown">
                            <button class="btn btn-link text-decoration-none dropdown-toggle text-white d-flex align-items-center gap-2 p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="avatar-circle-sm bg-primary bg-opacity-20 text-primary border border-primary border-opacity-20 rounded-circle d-flex align-items-center justify-content-center fw-bold text-uppercase" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                    {{ substr(Auth::user()->name, 0, 2) }}
                                </div>
                                <span class="small fw-medium d-none d-sm-inline">Hi, {{ explode(' ', trim(Auth::user()->name))[0] }}</span>
                            </button>
                            
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 rounded-3" style="min-width: 240px;">
                                <li class="px-3 py-2 bg-light rounded-top-3">
                                    <div class="text-muted text-uppercase tracking-wider fw-bold" style="font-size: 0.65rem;">Privilege Account</div>
                                    <div class="fw-bold text-dark text-truncate small">{{ Auth::user()->name }}</div>
                                </li>
                                <li><hr class="dropdown-divider m-0 opacity-10"></li>
                                <li><a class="dropdown-item py-2 small" href="{{ route('client.manage.index')}}"><i class="fa-solid fa-plane me-2 opacity-50"></i> My Active Bookings</a></li>
                                <li><hr class="dropdown-divider opacity-10"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="px-3 py-1">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger w-100 btn-sm rounded-pill py-1.5 text-uppercase tracking-wider fw-bold" style="font-size:0.65rem;">
                                            Log Out <i class="fa-solid fa-arrow-right-from-bracket ms-1"></i>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="bg-lux-gradient text-white pt-5 pb-4 mt-5 border-top border-secondary border-opacity-10 reveal-node">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <h5 class="navbar-brand-lux text-white mb-3">
                        <img src="../../images/logo.png" alt="logo" width="30" class="">
                        SKYLINE</h5>
                    <p class="text-white-50 small pe-md-4">Providing premium dynamic aviation experiences worldwide. Engineered with performance security and micro-fine database structural fidelity.</p>
                </div>
                <div class="col-6 col-md-3 ms-auto">
                    <h6 class="text-uppercase fw-bold text-white small tracking-wider mb-3">Book & Manage</h6>
                    <ul class="list-unstyled small text-white-50">
                        <li class="mb-2"><a href="#" class="text-reset text-decoration-none hover-white">Flight Search</a></li>
                        <li class="mb-2"><a href="#" class="text-reset text-decoration-none hover-white">Travel Requirements</a></li>
                        <li class="mb-2"><a href="#" class="text-reset text-decoration-none hover-white">Baggage Regulations</a></li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary border-opacity-20 my-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between text-white-50 small">
                <p>&copy; {{ date('Y') }} Skyline Airways Corp. All rights reserved.</p>
                <div class="d-flex gap-3">
                    <a href="#" class="text-white-50"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="text-white-50"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="text-white-50"><i class="fa-brands fa-linkedin"></i></a>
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