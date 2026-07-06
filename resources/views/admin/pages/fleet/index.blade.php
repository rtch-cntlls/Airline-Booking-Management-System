@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">

    <div class="card border-0 overflow-hidden position-relative mb-4">
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(rgba(255, 255, 255, 0.319), rgba(255,255,255,0.9)), url('{{ asset('images/bg-image.avif') }}'); background-size: cover; background-position: center; z-index: 0;">
        </div>
    
        <div class="card-body position-relative" style="z-index: 1;">
            <div class="d-flex justify-content-between align-items-center mb-4">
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

    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
            <h2 class="h6 fw-bold text-dark mb-0">Registered Airframe Assets Matrix</h2>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Real-time breakdown of fleet registration and operational status.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr class="text-uppercase" style="font-size: 0.7rem;">
                        @foreach(['tail_number' => 'Tail Registration', 'model' => 'Airframe Model', 'total_capacity' => 'Capacity', 'status' => 'Status'] as $field => $label)
                            <th style="width: {{ $loop->first ? '25%' : '20%' }};">
                                <a href="?p_sort={{ $field }}&p_dir={{ request('p_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">
                                    {{ $label }}
                                </a>
                            </th>
                        @endforeach
                        <th class="text-end" style="width: 15%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fleet as $plane)
                        <tr>
                            <td>
                                <span class="fw-bold bg-dark text-white px-2 py-1 rounded font-monospace" style="font-size: 0.75rem;">
                                    {{ strtoupper($plane->tail_number) }}
                                </span>
                            </td>
                            <td class="text-dark fw-semibold" style="font-size: 0.85rem;">{{ $plane->model }}</td>
                            <td class="font-monospace text-muted">{{ sprintf('%03d', $plane->total_capacity) }} <span class="small">PAX</span></td>
                            <td>
                                @if($plane->status === 'active')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill" style="font-size: 0.7rem;">● Live Service</span>
                                @elseif($plane->status === 'maintenance')
                                    <span class="badge bg-warning-subtle text-warning border-warning-subtle px-2 py-1 rounded-pill" style="font-size: 0.7rem;">● Grounded</span>
                                @else
                                    <span class="badge bg-light text-muted border px-2 py-1 rounded-pill" style="font-size: 0.7rem;">■ Decommissioned</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-1">
                                    <button onclick="openEditModal({{ json_encode($plane) }})" class="btn btn-sm btn-light"><i class="bi bi-sliders"></i></button>
                                    <form action="{{ route('admin.fleet.destroy', $plane->id) }}" method="POST" onsubmit="return confirm('Confirm purge?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light text-danger"><i class="bi bi-trash3"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-5 text-muted">No airframes found.</td></tr>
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

