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

    <div class="app-wrapper">
        
        <aside class="app-sidebar">
            <a href="{{ route('admin.dashboard.analytics') }}" class="app-sidebar-brand text-decoration-none">
                <img src="{{ asset('images/logo.png') }}" alt="Skyline System Engine" width="20" class="me-2 filter-dark">
                <span class="fs-6 text-dark font-monospace fw-bold tracking-tight">SKYLINE <span class="text-secondary fw-normal">CONSOLE</span></span>
            </a>
            
            <div class="app-sidebar-scroll-body">
                
                <div class="sidebar-group-label">[DATA_INSIGHTS_ENGINE]</div>
                <div class="sidebar-nav-list mb-3">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.dashboard.analytics') ? 'active' : '' }}" href="{{ route('admin.dashboard.analytics') }}">
                        <i class="bi bi-terminal-dash"></i>
                        <span class="nav-text-block">REVENUE ANALYTICS <span class="ms-auto text-xs opacity-50 font-monospace">[REV_ANL]</span></span>
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.dashboard.performance') ? 'active' : '' }}" href="{{ route('admin.dashboard.performance') }}">
                        <i class="bi bi-activity"></i>
                        <span class="nav-text-block">NETWORK PERFORMANCE <span class="ms-auto text-xs opacity-50 font-monospace">[NET_PRF]</span></span>
                    </a>
                </div>
        
                <div class="sidebar-group-label">[FLIGHT_OPERATIONS_DESK]</div>
                <div class="sidebar-nav-list mb-3">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.dispatch.index') ? 'active' : '' }}" href="{{ route('admin.dispatch.index') }}">
                        <i class="bi bi-clock-history"></i>
                        <span class="nav-text-block">DISPATCH & SCHEDULING <span class="ms-auto text-xs opacity-50 font-monospace">[DISP]</span></span>
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.routing.index') ? 'active' : '' }}" href="{{ route('admin.routing.index') }}">
                        <i class="bi bi-signpost-split-fill"></i>
                        <span class="nav-text-block">ROUTE ENGINEERING <span class="ms-auto text-xs opacity-50 font-monospace">[ROUT]</span></span>
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.station.index') ? 'active' : '' }}" href="{{ route('admin.station.index') }}">
                        <i class="bi bi-hdd-network-fill"></i>
                        <span class="nav-text-block">HUB & STATION DIRECTORY <span class="ms-auto text-xs opacity-50 font-monospace">[STN]</span></span>
                    </a>
                </div>

                <div class="sidebar-group-label">[AIRFRAME_ASSET_CONTROL]</div>
                <div class="sidebar-nav-list mb-3">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.fleet.index') ? 'active' : '' }}" href="{{ route('admin.fleet.index') }}">
                        <i class="bi bi-airplane-fill"></i>
                        <span class="nav-text-block">FLEET INVENTORY <span class="ms-auto text-xs opacity-50 font-monospace">[FLT]</span></span>
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.seats.index') ? 'active' : '' }}" href="{{ route('admin.seats.index') }}">
                        <i class="bi bi-layout-three-columns"></i>
                        <span class="nav-text-block">CABIN CONFIGURATIONS <span class="ms-auto text-xs opacity-50 font-monospace">[LOPA]</span></span>
                    </a>
                </div>

                <div class="sidebar-group-label">[COMMERCIAL_REVENUE_DESK]</div>
                <div class="sidebar-nav-list mb-3">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.booking.index') ? 'active' : '' }}" href="{{ route('admin.booking.index') }}">
                        <i class="bi bi-receipt-cutoff"></i>
                        <span class="nav-text-block">RESERVATION LOG <span class="ms-auto text-xs opacity-50 font-monospace">[RES]</span></span>
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.pricing.index') ? 'active' : '' }}" href="{{ route('admin.pricing.index') }}">
                        <i class="bi bi-sliders2"></i>
                        <span class="nav-text-block">DYNAMIC FARE MATRIX <span class="ms-auto text-xs opacity-50 font-monospace">[PRC]</span></span>
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.promos.index') ? 'active' : '' }}" href="{{ route('admin.promos.index') }}">
                        <i class="bi bi-tags-fill"></i>
                        <span class="nav-text-block">CAMPAIGN INCENTIVES <span class="ms-auto text-xs opacity-50 font-monospace">[PROM]</span></span>
                    </a>
                </div>
        
                <div class="sidebar-group-label">[SYSTEM_CORE_SETTINGS]</div>
                <div class="sidebar-nav-list mb-2">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}" href="">
                        <i class="bi bi-shield-lock-fill"></i>
                        <span class="nav-text-block">USER DIRECTORY <span class="ms-auto text-xs opacity-50 font-monospace">[USR]</span></span>
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="">
                        <i class="bi bi-fingerprint"></i>
                        <span class="nav-text-block">ACCESS CONTROL (RBAC) <span class="ms-auto text-xs opacity-50 font-monospace">[SEC]</span></span>
                    </a>
                </div>
            </div>
        
            <div class="app-sidebar-footer">
                <a href="" class="sidebar-nav-link text-danger text-decoration-none d-flex align-items-center gap-2 py-2">
                    <i class="bi bi-power text-danger"></i>
                    <span class="font-monospace text-uppercase tracking-wider fw-bold text-xs">[TERMINATE_SESSION]</span>
                </a>
            </div>
        </aside>

        <div class="app-main-container">
            
            <header class="app-topbar d-flex align-items-center justify-content-between px-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="spinner-grow text-success" style="width: 7px; height: 7px;" role="status"></span>
                    <span class="topbar-view-heading text-dark font-monospace text-uppercase fw-bold text-xs" style="letter-spacing: 0.05em;">MASTER CONTROLLER // CORE_NODE_ONLINE</span>
                </div>
                
                <div class="d-flex align-items-center gap-3"> 
                    <a class="d-flex align-items-center text-decoration-none gap-2 ps-3 border-start" href="" style="border-color: #e4e4e7 !important; height: 32px;">
                        <div class="text-end d-none d-sm-block">
                            <span class="d-block text-dark font-monospace fw-bold text-uppercase" style="line-height: 1.1; font-size: 0.7rem;">OPS_OFFICER_LOG</span>
                            <span class="text-muted font-sans text-uppercase text-xxs" style="font-size: 0.6rem; font-weight: 600;">FLIGHT DESIGN DEPT</span>
                        </div>
                        <img id="profilePreview" src="{{ asset('images/logo.png') }}" alt="Terminal Operator" class="rounded-0 border border-secondary border-opacity-20 bg-light p-0.5" width="26" height="26" style="object-fit: cover;">
                    </a> 
                </div>
            </header>
     
            <main class="app-content-body">
                @yield('content')
            </main> 
                 
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>