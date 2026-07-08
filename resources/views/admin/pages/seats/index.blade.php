@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    
    <div class="card border-0 overflow-hidden position-relative mb-3">
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(rgba(255, 255, 255, 0.319), rgba(255,255,255,0.9)), url('{{ asset('images/bg-image.avif') }}'); background-size: cover; background-position: center; z-index: 0;">
        </div>
    
        <div class="card-body position-relative" style="z-index: 1;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="card-title fw-bold mb-1 text-dark">Cabin Configuration & Seating Matrix</h5>
                    <p class="text-muted small mb-0">
                        Manage seating layouts, verify capacity thresholds, and ensure cabin compliance.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-dark btn-sm px-3 py-2">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Layout Config
                    </button>
                </div>
            </div>
            
            @include('admin.pages.seats.card')
            
        </div>
    </div>

    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
            <h2 class="h6 fw-bold text-dark mb-0">Corporate Airframe Fleet Distribution Ledger</h2>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Status of cabin configurations, capacity limits, and node allocation.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr class="text-uppercase text-muted" style="font-size: 0.7rem;">
                        <th class="ps-3" style="width: 15%;">
                            <a href="?p_sort=tail_number&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Tail Registry</a>
                        </th>
                        <th style="width: 25%;">
                            <a href="?p_sort=model&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Model & Profile</a>
                        </th>
                        <th style="width: 15%;">
                            <a href="?p_sort=total_capacity&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Max Capacity</a>
                        </th>
                        <th style="width: 30%;">Systemic Allocation Node Map</th>
                        <th class="text-end pe-3" style="width: 15%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fleet as $plane)
                        @php 
                            $hasConfig = $plane->seats_count > 0;
                            $compliancePct = $hasConfig ? min(($plane->seats_count / $plane->total_capacity) * 100, 100) : 0;
                        @endphp
                        <tr>
                            <td class="ps-3">
                                <span class="fw-bold bg-dark text-white px-2 py-1 rounded font-monospace" style="font-size: 0.75rem;">
                                    {{ strtoupper($plane->tail_number) }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $plane->model }}</div>
                                <span class="badge border {{ $hasConfig ? 'bg-success-subtle text-success border-success-subtle' : 'bg-danger-subtle text-danger border-danger-subtle' }}" style="font-size: 0.6rem;">
                                    {{ $hasConfig ? 'ACTIVE_NODE' : 'UNMAPPED_NODE' }}
                                </span>
                            </td>
                            <td class="font-monospace fw-bold text-dark">{{ number_format($plane->total_capacity) }} <span class="text-muted fw-normal small">PAX</span></td>
                            <td class="pe-3">
                                <div class="d-flex justify-content-between align-items-center mb-1 font-monospace" style="font-size: 0.7rem;">
                                    <span>{{ $plane->seats_count }} / {{ $plane->total_capacity }}</span>
                                    <span class="fw-bold {{ $compliancePct < 100 ? 'text-warning' : 'text-success' }}">
                                        {{ number_format($compliancePct, 0) }}%
                                    </span>
                                </div>
                                <div class="progress rounded-pill bg-light" style="height: 6px;">
                                    <div class="progress-bar {{ !$hasConfig ? 'bg-danger' : ($compliancePct < 100 ? 'bg-warning' : 'bg-success') }} rounded-pill" 
                                         style="width: {{ $compliancePct ?: 5 }}%"></div>
                                </div>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.seats.configure', $plane->id) }}" 
                                    class="btn btn-sm rounded-2 py-1 px-3 shadow-sm {{ $hasConfig ? 'btn-primary' : 'btn-danger' }} font-monospace shadow-sm" 
                                   style="font-size: 0.75rem; padding: 2px 12px;">
                                    {{ $hasConfig ? 'MODIFY' : 'INITIALIZE' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center justify-content-center text-muted">
                                    <i class="bi bi-airplane-engines fs-1 mb-2 opacity-50"></i>
                                    <h6 class="fw-bold text-secondary">No Fleet Data</h6>
                                    <p class="small mb-0">There are no airframes currently registered in the ledger.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $fleet->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection