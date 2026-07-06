@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="position-relative overflow-hidden rounded-4 p-4 border border-slate-200 dispatch-hero-banner">
        <div class="position-absolute top-0 end-0 opacity-10 translate-middle-y translate-middle-x dispatch-hero-icon">
            <i class="bi bi-airplane-engines-fill"></i>
        </div>
        <div class="row align-items-center g-3 position-relative z-1">
            <div class="col-12 col-md-8 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 text-uppercase font-monospace tracking-widest px-2 py-1 real-time-badge">
                        Asset Registry Terminal
                    </span>
                </div>
                <h1 class="h3 fw-bold text-white mb-1 tracking-tight">Airframe Registry & Fleet Matrix</h1>
                <p class="text-slate-400 mb-0 small font-sans opacity-90">Monitor certified line-operation vectors, dispatch availability telemetry, and core structural asset payloads.</p>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <button type="button" class="btn btn-action-glow btn-sm font-sans fw-semibold rounded-3 px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addfleetModal">
                    <i class="bi bi-plus-lg me-2"></i>Commission New Airframe
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-modern-success d-flex align-items-center p-3 mb-4 mt-3 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase alert-title-tracking">System Confirmation</strong>
                <div class="small font-sans mt-0">{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="alert alert-modern-danger d-flex align-items-center p-3 mb-4 mt-3 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase alert-title-tracking">Execution Error</strong>
                <div class="small font-sans mt-0">{{ session('error') ?? 'Validation constraint fault tripped during transaction execution.' }}</div>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="row g-3 mb-4 mt-3">
        @foreach($summaryCards as $card)
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card rounded-4 border-0 shadow-sm h-100 bg-white overflow-hidden position-relative" 
                 style="border-bottom: 4px solid {{ $card['color'] }} !important;">
                
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-uppercase fw-bold tracking-widest text-muted" style="font-size: 0.65rem; letter-spacing: 0.05em;">
                                {{ $card['title'] }}
                            </span>
                        </div>
                        <span class="badge rounded-pill" 
                              style="background-color: {{ $card['color'] }}1a; color: {{ $card['color'] }}; font-size: 0.6rem;">
                            {{ $card['badge'] }}
                        </span>
                    </div>
    
                    <div class="d-flex align-items-baseline justify-content-between">
                        <h3 class="h3 fw-bolder mb-0" style="color: #1e293b;">
                            {{ sprintf('%02d', $card['value']) }}
                        </h3>
                        
                        <span class="px-2 py-1 rounded-2 small fw-bold {{ $card['growth'] >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}" 
                              style="font-size: 0.75rem;">
                            <i class="bi {{ $card['growth'] >= 0 ? 'bi-graph-up-arrow' : 'bi-graph-down-arrow' }} me-1"></i>
                            {{ number_format(abs($card['growth']), 1) }}%
                        </span>
                    </div>
                    
                    <p class="text-muted mt-2 mb-0" style="font-size: 0.65rem;">vs. previous week</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mb-4">
        <form action="{{ route('admin.fleet.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-slate-400">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by IATA code, city, or name..." class="form-control border-start-0 ps-0 font-sans text-dark">
                </div>
            </div>
    
            <div class="col-12 col-md-3">
                <select name="status" class="form-select font-sans rounded-3 border-slate-200 text-slate-700 py-2">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active Service</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Grounded Maintenance</option>
                    <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>Decommissioned</option>
                </select>
            </div>
    
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-dark btn-sm px-4 py-2 rounded-3 fw-semibold font-sans">Filter Parameters</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.fleet.index') }}" class="btn btn-slate-light btn-sm px-3 py-2 rounded-3 fw-semibold font-sans d-inline-flex align-items-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card border-slate-200 rounded-4 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-slate-100 py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div class="header-indicator-pill-dark rounded-pill"></div>
                <h2 class="h6 fw-bold text-slate-900 mb-0 font-sans">Registered Airframe Assets Matrix</h2>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 core-sector-table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 20%;">Tail Registration</th>
                        <th scope="col" style="width: 30%;">Airframe Profile / Model</th>
                        <th scope="col" class="text-center" style="width: 20%;">Capacity Threshold</th>
                        <th scope="col" class="text-center" style="width: 15%;">Operational State</th>
                        <th scope="col" class="text-end" style="width: 15%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fleet as $plane)
                        <tr>
                            <td>
                                <span class="fw-bold bg-slate-900 text-white px-2 py-1 rounded-2 font-monospace tracking-wider shadow-sm table-cell-ref">
                                    {{ strtoupper($plane->tail_number) }}
                                </span>
                            </td>
                            <td>
                                <span class="text-slate-800 fw-semibold font-sans table-cell-asset-model">
                                    {{ $plane->model }}
                                </span>
                            </td>
                            <td class="text-center font-monospace text-slate-700 fw-semibold">
                                {{ sprintf('%03d', $plane->total_capacity) }} <span class="text-slate-400 small font-sans fw-normal ms-0">PAX</span>
                            </td>
                            <td class="text-center">
                                @if($plane->status === 'active')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill text-xs fw-semibold">
                                        <span class="spinner-grow spinner-grow-sm text-success me-1 animate-spinner-glow" style="width:5px; height:5px; vertical-align: middle;"></span> Live Service
                                    </span>
                                @elseif($plane->status === 'maintenance')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 rounded-pill text-xs fw-semibold">
                                        ● Grounded Maintenance
                                    </span>
                                @else
                                    <span class="badge bg-slate-100 text-slate-400 border border-slate-200 px-2 py-1 rounded-pill text-xs fw-semibold">
                                        ■ Decommissioned
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end align-items-center gap-1">
                                    <button onclick="openEditModal({{ json_encode($plane) }})" class="btn btn-action-edit px-2 py-1 rounded-2 d-inline-flex align-items-center justify-content-center" title="Modify Config">
                                        <i class="bi bi-sliders"></i>
                                    </button>
                                    <form action="{{ route('admin.fleet.destroy', $plane->id) }}" method="POST" onsubmit="return confirm('CRITICAL: Executing a profile purge completely erases this airframe record from active tracking lines. This action cannot be reversed. Confirm data wipe?');" class="m-0">
                                        @csrf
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
                                    <span class="fw-semibold text-slate-600 d-block mb-1 font-sans">No Airframes Found</span>
                                    <span class="small text-slate-400 font-sans">No dynamic tail registration units matched your query parameters.</span>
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
                METRIC COMPLIANCE STATUS: OPERATIONAL <span class="text-slate-300">|</span> UNITES SYNCED: {{ count($fleet) }}
            </div>
            <div class="custom-pagination-wrapper">
                {{ $fleet->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

@include('admin.pages.fleet.create')
@include('admin.pages.fleet.edit')

<script>
    function openEditModal(fleet) {
        document.getElementById('editForm').action = `/admin/fleet/${fleet.id}`;
        document.getElementById('edit_tail_number').value = fleet.tail_number;
        document.getElementById('edit_model').value = fleet.model;
        document.getElementById('edit_total_capacity').value = fleet.total_capacity;
        document.getElementById('edit_status').value = fleet.status;
        
        const editModal = new bootstrap.Modal(document.getElementById('editfleetModal'));
        editModal.show();
    }
</script>
@endsection