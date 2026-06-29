@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="position-relative overflow-hidden rounded-4 p-4 border border-slate-200 station-hero-banner">
        <div class="position-absolute top-0 end-0 opacity-10 translate-middle-y translate-middle-x station-hero-icon">
            <i class="bi bi-broadcast"></i>
        </div>
        <div class="row align-items-center g-3 position-relative z-1">
            <div class="col-12 col-md-8 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 text-uppercase font-monospace tracking-widest px-2 py-1 real-time-badge">
                        Global Infrastructure Matrix
                    </span>
                    <span class="text-slate-400 small font-monospace">v3.1_Live</span>
                </div>
                <h1 class="h3 fw-bold text-white mb-1 tracking-tight">Global Station Node Registry</h1>
                <p class="text-slate-400 mb-0 small font-sans opacity-90">Provision routing nodes, coordinate systemic timezones, and audit operational station identifiers across global frameworks.</p>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <button type="button" class="btn btn-action-glow btn-sm font-sans fw-semibold rounded-3 px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addAirportModal">
                    <i class="bi bi-plus-lg me-2"></i>Register Station Node
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-modern-success d-flex align-items-center p-3 mb-4 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase alert-title-tracking">System Confirmation</strong>
                <div class="small font-sans mt-1">{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="alert alert-modern-danger d-flex align-items-center p-3 mb-4 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase alert-title-tracking">Execution Error</strong>
                <div class="small font-sans mt-1">
                    {{ session('error') ?? 'Validation exception encountered during station payload validation.' }}
                </div>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="py-4">
        <form action="{{ route('admin.station.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-slate-400"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by IATA code, city, or name..." class="form-control border-start-0 ps-0 font-sans text-dark">
                </div>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm px-4 py-2 rounded-3 fw-semibold font-sans">Filter Parameters</button>
                @if(request('search'))
                    <a href="{{ route('admin.station.index') }}" class="btn btn-slate-light btn-sm px-3 py-2 rounded-3 fw-semibold font-sans d-inline-flex align-items-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card border-slate-200 rounded-4 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-slate-100 py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div class="header-indicator-pill-dark rounded-pill"></div>
                <h2 class="h6 fw-bold text-slate-900 mb-0 font-sans">Node Allocation Registry Matrix</h2>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 core-sector-table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 15%;">IATA / Node</th>
                        <th scope="col" style="width: 35%;">Station Metric Name</th>
                        <th scope="col" style="width: 25%;">Geographic Matrix</th>
                        <th scope="col" style="width: 15%;">UTC Systemic Zone</th>
                        <th scope="col" style="width: 10%;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($station as $airport)
                        <tr>
                            <td>
                                <span class="fw-bold bg-slate-900 text-white px-2 py-1 rounded-2 font-monospace tracking-wider shadow-sm table-cell-ref">
                                    {{ strtoupper($airport->iata_code) }}
                                </span>
                            </td>
                            <td>
                                <div class="text-slate-900 fw-semibold table-cell-station-name">
                                    {{ $airport->name }}
                                </div>
                            </td>
                            <td>
                                <div class="font-sans text-slate-700 table-cell-geo">
                                    <span class="fw-medium">{{ $airport->city }}</span>, <span class="text-slate-400 small">{{ $airport->country }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="text-slate-500 font-monospace table-cell-timezone text-nowrap">
                                    <i class="bi bi-clock-history text-slate-300 me-1"></i>{{ $airport->timezone }}
                                </div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end align-items-center gap-1">
                                    <button onclick="openEditModal({{ json_encode($airport) }})" class="btn btn-action-edit px-2 py-1 rounded-2 d-inline-flex align-items-center justify-content-center" title="Edit Station">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('admin.station.destroy', $airport->id) }}" method="POST" onsubmit="return confirm('CRITICAL WARNING: Purging this routing node removes all legacy dependencies across active schedules. Proceed?');" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-action-delete px-2 py-1 rounded-2 d-inline-flex align-items-center justify-content-center" title="Purge Record">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted bg-slate-50 bg-opacity-40">
                                <div class="py-4">
                                    <i class="bi bi-cone-striped text-slate-300 fs-1 d-block mb-3"></i>
                                    <span class="fw-semibold text-slate-600 d-block mb-1 font-sans">No Stations Found</span>
                                    <span class="small text-slate-400 font-sans">No active global airport coordinates match your specific localized query.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-slate-50 border-top border-slate-100 p-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-2 text-slate-400 font-monospace dashboard-footer-text">
                <span class="position-relative d-flex" style="width: 6px; height: 6px;">
                    <span class="relative inline-flex rounded-full bg-success" style="width: 6px; height: 6px;"></span>
                </span>
                DATASTREAM ACCESS STATUS: SYSTEM_OK <span class="text-slate-300">|</span> NODE_COUNT: {{ $station->total() }}
            </div>
            @if(method_exists($station, 'links'))
                <div class="custom-pagination-wrapper font-sans">
                    {{ $station->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>

@include('admin.pages.station.create')
@include('admin.pages.station.edit')

<script>
    function openEditModal(airport) {
        document.getElementById('editForm').action = `/admin/pages/station/${airport.id}`;
        
        document.getElementById('edit_iata_code').value = airport.iata_code;
        document.getElementById('edit_name').value = airport.name;
        document.getElementById('edit_city').value = airport.city;
        document.getElementById('edit_country').value = airport.country;
        document.getElementById('edit_timezone').value = airport.timezone;
        
        const editModal = new bootstrap.Modal(document.getElementById('editAirportModal'));
        editModal.show();
    }
</script>
@endsection