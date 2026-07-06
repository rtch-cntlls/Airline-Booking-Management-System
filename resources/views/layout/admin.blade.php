<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Terminal Control Console — Skyline Operations</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('style/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('style/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('style/admin/analytics.css') }}">
    <link rel="stylesheet" href="{{ asset('style/admin/dispatch.css') }}">
    <link rel="stylesheet" href="{{ asset('style/admin/route.css') }}">
    <link rel="stylesheet" href="{{ asset('style/admin/station.css') }}">
    <link rel="stylesheet" href="{{ asset('style/admin/fleet.css') }}">
    <link rel="stylesheet" href="{{ asset('style/admin/seats.css') }}">
    <link rel="stylesheet" href="{{ asset('style/admin/reservation.css') }}">
</head>
<body>

    <aside class="app-sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Skyline Logo">
            <div>
                <div class="text-dark" style="font-size: 0.9rem; letter-spacing: -0.02em;">
                    <span class="fw-bold">SKYLINE</span>
                    <span class="small text-uppercase text-danger fw-bold">console</span></div>
                <div class="text-muted" style="font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.05em;">Admin dashboard</div>
            </div>
        </div>
        
        <div class="app-sidebar-scroll-body">
            <div class="sidebar-group-label">DATA_INSIGHTS</div>
            <a class="sidebar-nav-link {{ request()->routeIs('admin.dashboard.analytics') ? 'active' : '' }}" href="{{ route('admin.dashboard.analytics') }}"><i class="bi bi-graph-up"></i> Revenue Analytics</a>
            <a class="sidebar-nav-link {{ request()->routeIs('admin.dashboard.performance') ? 'active' : '' }}" href="{{ route('admin.dashboard.performance') }}"><i class="bi bi-activity"></i> Network Status</a>

            <div class="sidebar-group-label">FLIGHT_OPERATIONS</div>
            <a class="sidebar-nav-link {{ request()->routeIs('admin.dispatch.*') ? 'active' : '' }}" href="{{ route('admin.dispatch.index') }}"><i class="bi bi-clock-history"></i> Dispatch & Scheduling</a>
            <a class="sidebar-nav-link {{ request()->routeIs('admin.routing.*') ? 'active' : '' }}" href="{{ route('admin.routing.index') }}"><i class="bi bi-signpost-split"></i> Route Engineering</a>
            <a class="sidebar-nav-link {{ request()->routeIs('admin.station.*') ? 'active' : '' }}" href="{{ route('admin.station.index') }}"><i class="bi bi-hdd-network"></i> Station Directory</a>

            <div class="sidebar-group-label">ASSET_CONTROL</div>
            <a class="sidebar-nav-link {{ request()->routeIs('admin.fleet.*') ? 'active' : '' }}" href="{{ route('admin.fleet.index') }}"><i class="bi bi-airplane"></i> Fleet Inventory</a>
            <a class="sidebar-nav-link {{ request()->routeIs('admin.seats.*') ? 'active' : '' }}" href="{{ route('admin.seats.index') }}"><i class="bi bi-layout-three-columns"></i> Cabin Config</a>

            <div class="sidebar-group-label">COMMERCIAL_DESK</div>
            <a class="sidebar-nav-link {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}" href="{{ route('admin.booking.index') }}"><i class="bi bi-receipt"></i> Reservation Log</a>
            <a class="sidebar-nav-link {{ request()->routeIs('admin.pricing.*') ? 'active' : '' }}" href="{{ route('admin.pricing.index') }}"><i class="bi bi-sliders2"></i> Fare Matrix</a>
            <a class="sidebar-nav-link {{ request()->routeIs('admin.promos.index') ? 'active' : '' }}" href="{{ route('admin.promos.index') }}"><i class="bi bi-tags-fill"></i> Campaign Incentives</a>

            <div class="sidebar-group-label">SYSTEM_CORE</div>
            <a class="sidebar-nav-link" href="#"><i class="bi bi-shield-lock"></i> Access Control</a>
            <a class="sidebar-nav-link" href="#"><i class="bi bi-gear"></i> System Settings</a>
        </div>

        <div class="p-3 border-top">
            <a href="#" class="sidebar-nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-power"></i> TERMINATE_SESSION
            </a>
            <form id="logout-form" action="#" method="POST" class="d-none">@csrf</form>
        </div>
    </aside>

    <div class="app-main-container">
        <header class="navbar navbar-expand-lg bg-white border-bottom px-4 py-3 shadow-sm sticky-top">
            <div class="container-fluid">
                <div class="d-flex align-items-center">
                    <span class="text-muted small fw-bold text-uppercase">Administrator</span>
                    <span class="ms-2 badge bg-dark">PANEL</span>
                </div>
    
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm btn-light position-relative">
                        <i class="bi bi-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                    </button>
                    
                    <div class="vr"></div>
                    
                    <div class="d-flex align-items-center">
                        <div class="text-end me-3 d-none d-md-block">
                            <div class="small fw-bold text-dark">System Admin</div>
                            <div class="x-small text-muted" style="font-size: 0.7rem;">ID: 8829-X</div>
                        </div>
                        <img src="{{ asset('images/logo.png') }}" class="rounded-circle border" width="35" height="35" alt="Profile">
                    </div>
                </div>
            </div>
        </header>
    
        <main class="p-4 bg-light">
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>