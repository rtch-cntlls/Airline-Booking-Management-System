@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">

    <div class="card border-0 overflow-hidden position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(rgba(255, 255, 255, 0.319), rgba(255,255,255,0.9)), url('{{ asset('images/bg-image.avif') }}'); background-size: cover; background-position: center; z-index: 0;">
        </div>
    
        <div class="card-body position-relative" style="z-index: 1;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="card-title fw-bold mb-1 text-dark">Fleet Inventory & Airframe Status</h5>
                    <p class="text-muted small mb-0">
                        Monitor airframe operational status, schedule maintenance intervals.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-custom1 btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#addfleetModal">
                        <i class="bi bi-plus-lg me-2"></i>Commission New Airframe
                    </button>
                    <button type="button" class="btn btn-dark btn-sm px-3 py-2">
                        <i class="bi bi-download me-1"></i> Export Fleet Registry
                    </button>
                </div>
            </div>
            
            @include('admin.pages.fleet.card')
            
        </div>
    </div>
    <div class="py-3">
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
    @include('components.alert')
    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
            <h2 class="h6 fw-bold text-dark mb-0">Registered Airframe Assets Matrix</h2>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Fleet technical specifications, occupancy metrics, and operational readiness.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr class="text-uppercase text-muted" style="font-size: 0.7rem;">
                        <th class="ps-3"><a href="?p_sort=tail_number&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Registration</a></th>
                        <th><a href="?p_sort=model&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Airframe Specs</a></th>
                        <th class="text-center"><a href="?p_sort=total_capacity&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Capacity</a></th>
                        <th><a href="?p_sort=status&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Status</a></th>
                        <th>Last Maintenance</th>
                        <th class="text-end pe-3">Operations</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fleet as $plane)
                        <tr>
                            <td class="ps-3">
                                <span class="fw-bold bg-dark text-white px-2 py-1 rounded font-monospace" style="font-size: 0.75rem;">
                                    {{ strtoupper($plane->tail_number) }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark" style="font-size: 0.85rem;">{{ $plane->model }}</div>
                                <div class="text-muted font-monospace" style="font-size: 0.65rem;">ID: #{{ str_pad($plane->id, 4, '0', STR_PAD_LEFT) }}</div>
                            </td>
                            <td class="text-center">
                                <div class="fw-bold text-dark font-monospace">{{ $plane->total_capacity }}</div>
                                <div class="text-muted" style="font-size: 0.65rem;">PAX SEATS</div>
                            </td>
                            <td>
                                @php
                                    $statusStyles = [
                                        'active' => 'bg-success-subtle text-success border-success-subtle',
                                        'maintenance' => 'bg-warning-subtle text-warning border-warning-subtle',
                                        'retired' => 'bg-secondary-subtle text-secondary border-secondary-subtle'
                                    ];
                                @endphp
                                <span class="badge border px-2 py-1 rounded-pill {{ $statusStyles[$plane->status] ?? 'bg-light' }}" style="font-size: 0.7rem;">
                                    {{ strtoupper($plane->status) }}
                                </span>
                            </td>
                            <td class="text-muted font-monospace" style="font-size: 0.75rem;">
                                {{ $plane->updated_at->format('Y-m-d') }}
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-flex justify-content-end gap-2">
                                    <button onclick="openEditModal({{ json_encode($plane) }})" class="btn btn-sm btn-primary rounded-2 py-1 px-3 shadow-sm" style="font-size: 0.7rem;">
                                        <i class="bi bi-sliders me-1"></i>EDIT
                                    </button>
                                    <form action="{{ route('admin.fleet.destroy', $plane->id) }}" method="POST" onsubmit="return confirm('Confirm permanent purge of this asset?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger rounded-2 py-1 px-3 shadow-sm" style="font-size: 0.7rem;">
                                            <i class="bi bi-trash3 me-1"></i>DELETE
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-airplane-engines fs-2 d-block mb-2 opacity-50"></i> No registered airframes in database.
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

