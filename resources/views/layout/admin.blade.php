<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Skyline Operations')</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('style/admin/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('style/admin/analytics.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/revenue-chart.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/performance.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/dispatch.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/routing.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/station.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/fleet.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/seats.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/seats-configure.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/booking.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/booking-show.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/pricing.css') }}">
     <link rel="stylesheet" href="{{ asset('style/admin/promos.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('styles')
</head>
<body class="admin-layout">

    <div class="drawer-backdrop d-lg-none" id="drawerBackdrop" onclick="toggleDrawer(false)"></div>

    <aside class="sidebar" id="sidebar" aria-label="Admin Navigation">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard.analytics') }}" class="brand">
                <span class="brand-mark">
                    <img src="{{ asset('images/logo.png') }}" alt="Skyline">
                </span>
                <span>
                    <strong>SKYLINE AIRWAYS</strong>
                    <small>Admin Panel</small>
                </span>
            </a>
            <button type="button" class="icon-btn icon-btn-dark d-lg-none" onclick="toggleDrawer(false)" aria-label="Close navigation">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-label">Insights</div>
            <a class="nav-link {{ request()->routeIs('admin.dashboard.analytics') ? 'active' : '' }}" href="{{ route('admin.dashboard.analytics') }}">
                <i class="bi bi-bar-chart-line"></i><span>Overview Analytics</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.dashboard.performance') ? 'active' : '' }}" href="{{ route('admin.dashboard.performance') }}">
                <i class="bi bi-diagram-3"></i><span>Network Performance</span>
            </a>

            <div class="nav-label">Flights</div>
            <a class="nav-link {{ request()->routeIs('admin.dispatch.*') ? 'active' : '' }}" href="{{ route('admin.dispatch.index') }}">
                <i class="bi bi-send"></i><span>Flight Dispatch &amp; Schedule</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.routing.*') ? 'active' : '' }}" href="{{ route('admin.routing.index') }}">
                <i class="bi bi-signpost-2"></i><span>Route Management</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.station.*') ? 'active' : '' }}" href="{{ route('admin.station.index') }}">
                <i class="bi bi-geo-alt"></i><span>Airport Stations</span>
            </a>

            <div class="nav-label">Fleet</div>
            <a class="nav-link {{ request()->routeIs('admin.fleet.*') ? 'active' : '' }}" href="{{ route('admin.fleet.index') }}">
                <i class="bi bi-airplane"></i><span>Aircraft Fleet</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.seats.*') ? 'active' : '' }}" href="{{ route('admin.seats.index') }}">
                <i class="bi bi-grid-3x3-gap"></i><span>Cabin &amp; Seat Maps</span>
            </a>

            <div class="nav-label">Commercial</div>
            <a class="nav-link {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}" href="{{ route('admin.booking.index') }}">
                <i class="bi bi-ticket-detailed"></i><span>Passenger Bookings</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.pricing.*') ? 'active' : '' }}" href="{{ route('admin.pricing.index') }}">
                <i class="bi bi-sliders"></i><span>Fare Pricing Rules</span>
            </a>
            <a class="nav-link {{ request()->routeIs('admin.promos.index') ? 'active' : '' }}" href="{{ route('admin.promos.index') }}">
                <i class="bi bi-percent"></i><span>Promo Codes &amp; Deals</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="brand-mark">
                    <img src="{{ asset('images/logo.png') }}" alt="Admin avatar">
                </div>
                <div class="min-w-0">
                    <div class="user-name">{{ auth()->user()->name ?? 'System Admin' }}</div>
                    <div class="user-email">{{ auth()->user()->email ?? '' }}</div>
                </div>
            </div>
            <button type="button" class="logout-btn" onclick="document.getElementById('admin-logout-form').submit();" title="Sign out">
                <i class="bi bi-box-arrow-right"></i>
            </button>
            <form id="admin-logout-form" action="{{ route('admin.logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </aside>

    <div class="page-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3 min-w-0">
                <button type="button" class="icon-btn border-0 d-lg-none" onclick="toggleDrawer(true)" aria-label="Open navigation">
                    <i class="bi bi-list"></i>
                </button>
                <div class="breadcrumb-trail text-truncate">
                    <span>Skyline</span>
                    <i class="bi bi-chevron-right"></i>
                    <strong>@yield('page_title', 'Console')</strong>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                @hasSection('topbar_actions')
                    @yield('topbar_actions')
                @endif

                <div class="dropdown">
                    <button type="button" class="header-profile-btn border-0 px-2" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset('images/logo.png') }}" alt="Admin profile">
                        <span class="d-none d-md-flex flex-column text-start lh-sm">
                            <strong class="profile-name">{{ auth()->user()->name ?? 'System Admin' }}</strong>
                            <small class="profile-role">Administrator</small>
                        </span>
                        <i class="bi bi-chevron-down small text-secondary d-none d-md-inline"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end header-dropdown">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-semibold small text-dark">{{ auth()->user()->name ?? 'System Admin' }}</div>
                            <div class="text-secondary" style="font-size: 12px;">{{ auth()->user()->email ?? 'admin@skyline.local' }}</div>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('client.home') }}" target="_blank" rel="noopener">
                                <i class="bi bi-box-arrow-up-right me-2 text-secondary"></i>Open Client Site
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <button type="button" class="dropdown-item py-2 text-danger" onclick="document.getElementById('admin-logout-form').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="page-main">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        function toggleDrawer(open) {
            document.getElementById('sidebar')?.classList.toggle('open', open);
            document.getElementById('drawerBackdrop')?.classList.toggle('open', open);
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') toggleDrawer(false);
        });
    </script>
    @stack('scripts')
</body>
</html>
