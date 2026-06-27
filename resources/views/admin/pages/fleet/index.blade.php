@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-4 mb-4 gap-3">
        <div>
            <h1 class="h5 fw-semibold text-dark mb-1">Fleet Operations</h1>
            <p class="text-secondary small mb-0" style="font-size: 0.825rem;">Manage physical aircraft assets, configuration profiles, and operational availability statuses.</p>
        </div>
        <div>
            <button type="button" class="btn btn-dark btn-sm rounded-2 px-3 fw-medium" style="font-size: 0.8rem; letter-spacing: 0.01em;" data-bs-toggle="modal" data-bs-target="#addfleetModal">
                <i class="bi bi-plus-lg me-1.5"></i> Register Aircraft
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 border border-success-subtle bg-success-subtle text-success-emphasis rounded-2 small mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error') || $errors->any())
        <div class="p-3 border border-danger-subtle bg-danger-subtle text-danger-emphasis rounded-2 small mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') ?? 'Operational exception detected. Please check form validation constraints.' }}
        </div>
    @endif

    <div class="mb-4">
        <form action="{{ route('admin.fleet.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Filter by tail registration or manufacturing model..." class="form-control form-control-sm border-start-0 ps-0 text-sm" style="font-size: 0.825rem;">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select form-select-sm text-sm" style="font-size: 0.825rem;">
                    <option value="">All Deployment Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active Service</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance / AOG</option>
                    <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>Decommissioned</option>
                </select>
            </div>
            <div class="col-6 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary btn-sm px-3 fw-medium" style="font-size: 0.8rem;">Apply Filter</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.fleet.index') }}" class="btn btn-link text-secondary text-decoration-none small align-self-center px-1" style="font-size: 0.8rem;">Clear Filters</a>
                @endif
            </div>
        </form>
    </div>

    <div class="border border-light-subtle rounded-3 overflow-hidden bg-white shadow-sm mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.825rem;">
                <thead class="bg-light border-bottom border-light-subtle text-uppercase tracking-wider text-secondary" style="font-size: 0.725rem; font-weight: 600;">
                    <tr>
                        <th style="width: 20%; padding: 12px 16px;">Tail Registration</th>
                        <th style="width: 35%; padding: 12px 16px;">Aircraft Profile / Model</th>
                        <th style="width: 20%; padding: 12px 16px;">Certified Capacity</th>
                        <th style="width: 15%; padding: 12px 16px;">Status</th>
                        <th style="width: 10%; padding: 12px 16px;" class="text-end">Management</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light">
                    @forelse($fleet as $plane)
                        <tr>
                            <td style="padding: 14px 16px;">
                                <span class="font-monospace fw-semibold bg-light text-dark px-2 py-1 rounded border border-light-subtle" style="font-size: 0.775rem;">
                                    {{ $plane->tail_number }}
                                </span>
                            </td>
                            <td class="text-dark fw-medium" style="padding: 14px 16px;">{{ $plane->model }}</td>
                            <td class="text-secondary" style="padding: 14px 16px;">{{ number_format($plane->total_capacity) }} pax capacity</td>
                            <td style="padding: 14px 16px;">
                                @if($plane->status === 'active')
                                    <div class="d-inline-flex align-items-center gap-2 px-2 py-0.5 rounded-pill bg-success-subtle text-success-emphasis fw-medium" style="font-size: 0.75rem;">
                                        <span class="p-1 bg-success rounded-circle"></span> Active
                                    </div>
                                @elseif($plane->status === 'maintenance')
                                    <div class="d-inline-flex align-items-center gap-2 px-2 py-0.5 rounded-pill bg-warning-subtle text-warning-emphasis fw-medium" style="font-size: 0.75rem;">
                                        <span class="p-1 bg-warning rounded-circle"></span> Maintenance
                                    </div>
                                @else
                                    <div class="d-inline-flex align-items-center gap-2 px-2 py-0.5 rounded-pill bg-secondary-subtle text-secondary-emphasis fw-medium" style="font-size: 0.75rem;">
                                        <span class="p-1 bg-secondary rounded-circle"></span> Decommissioned
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 14px 16px;">
                                <div class="d-flex justify-content-end align-items-center gap-2">
                                    <button onclick="openEditModal({{ json_encode($plane) }})" class="btn btn-link p-0 text-secondary hover-text-dark text-decoration-none font-medium" style="font-size: 0.775rem;">Modify</button>
                                    <span class="text-light-subtle">|</span>
                                    <form action="{{ route('admin.fleet.destroy', $plane->id) }}" method="POST" onsubmit="return confirm('Confirm permanent deletion of this asset record? All associated systemic allocations will be severed.');" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 text-danger text-decoration-none" style="font-size: 0.775rem;">Purge</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary style-italic" style="font-size: 0.8rem;">
                                <i class="bi bi-inbox fs-4 d-block mb-2 text-muted"></i>
                                No active records matched current fleet evaluation parameters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-top border-light-subtle p-3 bg-light-subtle d-flex justify-content-between align-items-center" style="font-size: 0.75rem;">
            <div class="text-secondary">
                Showing inventory metrics for total compiled records.
            </div>
            <div>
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