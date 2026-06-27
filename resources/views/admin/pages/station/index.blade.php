@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-4 mb-4 gap-3">
        <div>
            <h1 class="h5 fw-semibold text-dark mb-1">Airport Hubs</h1>
            <p class="text-secondary small mb-0" style="font-size: 0.825rem;">Manage global destination stations, local timezones, and terminal codes.</p>
        </div>
        <div>
            <button type="button" class="btn btn-dark btn-sm rounded-2 px-3 fw-medium" style="font-size: 0.8rem; letter-spacing: 0.01em;" data-bs-toggle="modal" data-bs-target="#addAirportModal">
                <i class="bi bi-plus-lg me-1.5"></i> Register New Hub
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
        <form action="{{ route('admin.station.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by IATA code, name, city..." class="form-control form-control-sm border-start-0 ps-0 text-sm" style="font-size: 0.825rem;">
                </div>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary btn-sm px-3 fw-medium" style="font-size: 0.8rem;">Apply Filter</button>
                @if(request('search'))
                    <a href="{{ route('admin.station.index') }}" class="btn btn-link text-secondary text-decoration-none small align-self-center px-1" style="font-size: 0.8rem;">Clear Filters</a>
                @endif
            </div>
        </form>
    </div>

    <div class="border border-light-subtle rounded-3 overflow-hidden bg-white shadow-sm mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.825rem;">
                <thead class="bg-light border-bottom border-light-subtle text-uppercase tracking-wider text-secondary" style="font-size: 0.725rem; font-weight: 600;">
                    <tr>
                        <th style="width: 15%; padding: 12px 16px;">IATA Code</th>
                        <th style="width: 35%; padding: 12px 16px;">Airport Name</th>
                        <th style="width: 25%; padding: 12px 16px;">Location</th>
                        <th style="width: 15%; padding: 12px 16px;">Timezone Identification</th>
                        <th style="width: 10%; padding: 12px 16px;" class="text-end">Management</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light">
                    @forelse($station as $airport)
                        <tr>
                            <td style="padding: 14px 16px;">
                                <span class="font-monospace fw-semibold bg-light text-primary px-2 py-1 rounded border border-light-subtle" style="font-size: 0.775rem; letter-spacing: 0.05em;">
                                    {{ $airport->iata_code }}
                                </span>
                            </td>
                            <td class="text-dark fw-medium" style="padding: 14px 16px;">{{ $airport->name }}</td>
                            <td class="text-secondary" style="padding: 14px 16px;">{{ $airport->city }}, {{ $airport->country }}</td>
                            <td class="font-monospace text-muted" style="padding: 14px 16px; font-size: 0.775rem;">{{ $airport->timezone }}</td>
                            <td style="padding: 14px 16px;">
                                <div class="d-flex justify-content-end align-items-center gap-2">
                                    <button onclick="openEditModal({{ json_encode($airport) }})" class="btn btn-link p-0 text-secondary hover-text-dark text-decoration-none font-medium" style="font-size: 0.775rem;">Modify</button>
                                    <span class="text-light-subtle">|</span>
                                    <form action="{{ route('admin.station.destroy', $airport->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this airport hub from operational schedules?');" class="m-0">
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
                                No registered airport hubs match criteria parameters.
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
                {{ $station->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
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