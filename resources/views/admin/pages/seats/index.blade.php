@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="position-relative overflow-hidden rounded-4 mb-4 p-4 border border-slate-200 fleet-hero-banner">
        <div class="position-absolute top-0 end-0 opacity-10 translate-middle-y translate-middle-x fleet-hero-icon">
            <i class="bi bi-grid-3x3-gap-fill"></i>
        </div>
        <div class="row align-items-center g-3 position-relative z-1">
            <div class="col-12 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 text-uppercase font-monospace tracking-widest px-2 py-1 real-time-badge">
                        Airframe Node Registry
                    </span>
                    <span class="position-relative d-flex align-items-center gap-1 ms-2 text-slate-400 small font-monospace">
                        <span class="relative inline-flex rounded-full bg-success live-node-pulse"></span>
                        ACTIVE_OPERATIONS
                    </span>
                </div>
                <h1 class="h3 fw-bold text-white mb-1 tracking-tight">LOPA Fleet Allocation Matrix</h1>
                <p class="text-slate-400 mb-0 small font-sans opacity-90">Authorized master directory for airframe structural configurations, physical passenger accommodation layouts, and layout seating charts.</p>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-slate-200 rounded-3 shadow-sm bg-white">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-uppercase fw-semibold text-slate-400 tracking-wider font-monospace d-block mb-1" style="font-size: 0.7rem;">Total Assets Managed</span>
                        <h3 class="h3 fw-bold text-slate-900 mb-0 font-monospace tracking-tight">{{ sprintf('%02d', count($fleet)) }}</h3>
                    </div>
                    <div class="bg-slate-50 text-slate-500 rounded-3 p-2 border border-slate-100">
                        <i class="bi bi-airplane fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="card border-slate-200 rounded-3 shadow-sm bg-white">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-uppercase fw-semibold text-slate-400 tracking-wider font-monospace d-block mb-1" style="font-size: 0.7rem;">Mapped Configurations</span>
                        <h3 class="h3 fw-bold text-success mb-0 font-monospace tracking-tight">
                            {{ sprintf('%02d', $fleet->filter(fn($p) => $p->seats_count > 0)->count()) }}
                        </h3>
                    </div>
                    <div class="bg-success-subtle bg-opacity-20 text-success rounded-3 p-2 border border-success-subtle border-opacity-30">
                        <i class="bi bi-check-circle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-4">
            <div class="card border-slate-200 rounded-3 shadow-sm bg-white">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-uppercase fw-semibold text-slate-400 tracking-wider font-monospace d-block mb-1" style="font-size: 0.7rem;">Pending Initialization</span>
                        <h3 class="h3 fw-bold text-danger mb-0 font-monospace tracking-tight">
                            {{ sprintf('%02d', $fleet->filter(fn($p) => $p->seats_count == 0)->count()) }}
                        </h3>
                    </div>
                    <div class="bg-danger-subtle bg-opacity-20 text-danger rounded-3 p-2 border border-danger-subtle border-opacity-30">
                        <i class="bi bi-exclamation-triangle fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-slate-200 rounded-4 shadow-sm overflow-hidden bg-white">
        <div class="card-header bg-white border-bottom border-slate-100 py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div class="header-indicator-pill-dark rounded-pill"></div>
                <h2 class="h6 fw-bold text-slate-900 mb-0 font-sans">Corporate Airframe Fleet Distribution Ledger</h2>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 fleet-sector-table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 15%;">Tail Registry No.</th>
                        <th scope="col" style="width: 25%;">Model & Profile Classification</th>
                        <th scope="col" style="width: 20%;">Structural Capacity Limit</th>
                        <th scope="col" style="width: 25%;">Systemic Allocation Node Map</th>
                        <th scope="col" style="width: 15%;" class="text-end">Task Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fleet as $plane)
                        @php
                            $hasConfig = $plane->seats_count > 0;
                            $compliancePct = $hasConfig ? min(($plane->seats_count / $plane->total_capacity) * 100, 100) : 0;
                        @endphp
                        <tr>
                            <td>
                                <span class="fw-bold bg-slate-900 text-white px-2 py-1 rounded-2 font-monospace tracking-wider shadow-sm d-inline-block text-xs">
                                    {{ strtoupper($plane->tail_number) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-slate-50 border border-slate-100 p-2 rounded-2 text-slate-500">
                                        <i class="bi bi-layers-half"></i>
                                    </div>
                                    <div>
                                        <span class="text-slate-800 fw-bold d-block text-uppercase font-monospace mb-0" style="font-size: 0.825rem; letter-spacing: 0.02em;">{{ $plane->model }}</span>
                                        <span class="badge {{ $hasConfig ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }} font-monospace rounded-pill" style="font-size: 0.625rem; font-weight: 600; padding: 0.15rem 0rem;">
                                            {{ $hasConfig ? 'ACTIVE_MAP' : 'UNMAPPED_NODE' }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="font-monospace text-slate-700 fw-semibold">
                                    <i class="bi bi-people text-slate-400 me-1"></i> {{ number_format($plane->total_capacity) }} <span class="text-slate-400 font-sans fw-normal ms-0 small">PAX</span>
                                </div>
                            </td>
                            <td>
                                <div class="pe-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1 font-monospace text-slate-500" style="font-size: 0.7rem;">
                                        <span>Allocated: {{ number_format($plane->seats_count) }} Nodes</span>
                                        <span class="fw-bold {{ $compliancePct >= 100 ? 'text-dark' : 'text-slate-400' }}">{{ number_format($compliancePct, 0) }}%</span>
                                    </div>
                                    <div class="progress rounded-pill bg-slate-100" style="height: 5px;">
                                        <div class="progress-bar {{ !$hasConfig ? 'bg-danger' : ($compliancePct > 100 ? 'bg-warning' : 'bg-slate-900') }} rounded-pill" role="progressbar" style="width: {{ $compliancePct ?: 5 }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.seats.configure', $plane->id) }}" class="btn {{ $hasConfig ? 'btn-action-modify' : 'btn-action-initiate' }} px-3 py-1 rounded-2 font-monospace tracking-wide d-inline-flex align-items-center gap-1" style="font-size: 0.725rem; font-weight: 600;">
                                    <i class="bi {{ $hasConfig ? 'bi-sliders' : 'bi-plus-circle' }}"></i>
                                    {{ $hasConfig ? 'Modify LOPA' : 'Initialize' }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection