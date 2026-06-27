<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - SkyBook</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('style/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('style/custom.css') }}">
</head>
<body>

    <div class="app-wrapper">
        
        <aside class="app-sidebar">
            <a href="{{ route('admin.dashboard') }}" class="app-sidebar-brand text-decoration-none">
                <img src="{{ asset('images/logo.png') }}" alt="SkyBook Logo" width="22" class="me-2">
                <span class="fs-5 text-dark fw-bold">SkyBook <span class="fw-light text-muted fs-6">Console</span></span>
            </a>
            
            <div class="app-sidebar-scroll-body">
                
                <div class="sidebar-group-label">Data & Insights</div>
                <div class="sidebar-nav-list mb-3">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.dashboard.financial') ? 'active' : '' }}" href="">
                        <i class="bi bi-graph-up-arrow"></i> Revenue Analytics
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.dashboard.performance') ? 'active' : '' }}" href="">
                        <i class="bi bi-bezier2"></i> Network Performance
                    </a>
                </div>
        
                <div class="sidebar-group-label">Flight Operations</div>
                <div class="sidebar-nav-list mb-3">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.flights.*') ? 'active' : '' }}" href="">
                        <i class="bi bi-calendar3"></i> Dispatch & Scheduling
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.routes.*') ? 'active' : '' }}" href="">
                        <i class="bi bi-signpost-2"></i> Route Engineering
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.station.index') ? 'active' : '' }}" href="{{ route('admin.station.index') }}">
                        <i class="bi bi-globe-americas"></i> Hub & Station Directory
                    </a>
                </div>

                <div class="sidebar-group-label">Asset Management</div>
                <div class="sidebar-nav-list mb-3">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.fleet.index') ? 'active' : '' }}" href="{{ route('admin.fleet.index') }}">
                        <i class="bi bi-airplane-engines"></i> Fleet Inventory
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.seats.*') ? 'active' : '' }}" href="">
                        <i class="bi bi-layout-three-columns"></i> Cabin Configurations
                    </a>
                </div>

                <div class="sidebar-group-label">Commercial & Revenue</div>
                <div class="sidebar-nav-list mb-3">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.booking.index') ? 'active' : '' }}" href="{{ route('admin.booking.index') }}">
                        <i class="bi bi-passport"></i> Reservation Log
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.pricing.index') ? 'active' : '' }}" href="{{ route('admin.pricing.index') }}">
                        <i class="bi bi-sliders"></i> Dynamic Fare Matrix
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.promos.index') ? 'active' : '' }}" href="{{ route('admin.promos.index') }}">
                        <i class="bi bi-percent"></i> Campaign Incentives
                    </a>
                </div>
        
                <div class="sidebar-group-label">System Settings</div>
                <div class="sidebar-nav-list mb-2">
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}" href="">
                        <i class="bi bi-people"></i> User Directory
                    </a>
                    <a class="sidebar-nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="">
                        <i class="bi bi-fingerprint"></i> Access Control (RBAC)
                    </a>
                </div>
            </div>
        
            <div class="app-sidebar-footer">
                <a href="" class="sidebar-nav-link text-danger text-decoration-none d-flex align-items-center gap-2">
                    <i class="bi bi-box-arrow-left"></i> Terminate Session
                </a>
            </div>
        </aside>

        <div class="app-main-container">
            
            <header class="app-topbar d-flex align-items-center justify-content-between">
                <div>
                    <span class="topbar-view-heading text-dark fw-semibold fs-6">Operations Control Center</span>
                </div>
                
                <div class="d-flex align-items-center gap-3"> 
                    <a class="d-flex align-items-center text-decoration-none gap-2 ps-3 border-start" href="" style="border-color: var(--border) !important;">
                        <div class="text-end d-none d-sm-block">
                            <span class="d-block text-dark fw-semibold fs-7" style="line-height: 1.1;">Staff Account</span>
                            <span class="text-muted fs-8">Flight Ops Officer</span>
                        </div>
                        <img id="profilePreview" src="{{ asset('images/logo.png') }}" alt="User Profile" class="rounded-circle border" width="32" height="32" style="object-fit: cover;">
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