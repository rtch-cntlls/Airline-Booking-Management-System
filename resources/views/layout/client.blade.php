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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Syncopate:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./style/landing.css">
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


    <nav class="navbar navbar-expand-lg navbar-dark bg-lux-gradient sticky-top py-3 border-bottom border-secondary border-opacity-10 reveal-node" id="main-nav">
        <div class="container">
            <a class="navbar-brand navbar-brand-lux fw-bold text-white d-flex align-items-center" href="{{ route('client.home') }}">
                <i class="fa-solid fa-wind text-info me-2 small"></i>SKYLINE
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#clientNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="clientNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-5">
                    <li class="nav-item"><a class="nav-link px-3 text-white fw-medium" href="#"><i class="fa-solid fa-plane-departure me-1 small opacity-70"></i> Book</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-white-50" href="#status-tracker">Flight Status</a></li>
                    <li class="nav-item"><a class="nav-link px-3 text-white-50" href="#">Exclusives</a></li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-light dropdown-toggle px-4 rounded-pill btn-sm" type="button" data-bs-toggle="dropdown">
                                <i class="fa-regular fa-circle-user me-2"></i>{{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2">
                                <li><a class="dropdown-item py-2" href="/dashboard"><i class="fa-solid fa-gauge me-2 text-muted"></i> My Trips</a></li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form action="/logout" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger py-2"><i class="fa-solid fa-sign-out me-2"></i> Log Out</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="/login" class="text-white-50 text-decoration-none me-2 small fw-medium hover-white">Sign In</a>
                        <a href="/register" class="btn btn-white bg-white text-dark px-4 rounded-pill fw-medium btn-sm shadow-sm">Join Privilege Club</a>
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
                    <h5 class="navbar-brand-lux text-white mb-3"><i class="fa-solid fa-wind me-2 text-info"></i>SKYLINE</h5>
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