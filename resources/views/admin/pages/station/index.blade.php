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
                    <h5 class="card-title fw-bold mb-1 text-dark">Route Engineering & Corridor Management</h5>
                    <p class="text-muted small mb-0">
                        Define new flight paths, configure dynamic pricing, and manage network-wide connectivity.
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-custom1 btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#addAirportModal">
                        <i class="bi bi-plus-lg me-2"></i>Register Station Node
                    </button>
                    <button type="button" class="btn btn-dark btn-sm px-3 py-2">
                        <i class="bi bi-download me-1"></i> Export Registry
                    </button>
                </div>
            </div>
            
            @include('admin.pages.station.card')
            
        </div>
    </div>
    <div class="py-3">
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
    @include('components.alert')
    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
            <h2 class="h6 fw-bold text-dark mb-0">Node Allocation Registry Matrix</h2>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Comprehensive inventory of global gateway nodes, geographic positioning, and sync status.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr class="text-uppercase text-muted" style="font-size: 0.7rem;">
                        <th class="ps-3"><a href="?s_sort=id&s_dir={{ request('s_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Node ID</a></th>
                        <th><a href="?s_sort=iata_code&s_dir={{ request('s_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">IATA / CODE</a></th>
                        <th><a href="?s_sort=name&s_dir={{ request('s_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Station Metric Name</a></th>
                        <th><a href="?s_sort=city&s_dir={{ request('s_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Geographic Vector</a></th>
                        <th><a href="?s_sort=timezone&s_dir={{ request('s_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">System Timezone</a></th>
                        <th>Registered</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($station as $airport)
                    <tr>
                        <td class="ps-3 font-monospace text-muted" style="font-size: 0.7rem;">#{{ str_pad($airport->id, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <span class="fw-bold bg-dark text-white px-2 py-1 rounded font-monospace" style="font-size: 0.75rem;">{{ strtoupper($airport->iata_code) }}</span>
                        </td>
                        <td>
                            <div class="text-dark fw-bold" style="font-size: 0.85rem;">{{ $airport->name }}</div>
                        </td>
                        <td>
                            <div class="text-dark" style="font-size: 0.8rem;">{{ $airport->city }}</div>
                            <div class="text-muted" style="font-size: 0.7rem;">{{ $airport->country }}</div>
                        </td>
                        <td>
                            <div class="text-muted font-monospace" style="font-size: 0.75rem;">
                                <i class="bi bi-clock-history me-1"></i>{{ $airport->timezone }}
                            </div>
                        </td>
                        <td class="text-muted font-monospace" style="font-size: 0.7rem;">
                            {{ $airport->created_at->format('Y-m-d') }}
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-flex justify-content-end gap-2">
                                <button onclick="openEditModal({{ json_encode($airport) }})" 
                                    class="btn btn-sm btn-primary rounded-2 py-1 px-3 shadow-sm" style="font-size: 0.7rem;">
                                    <i class="bi bi-sliders me-1"></i>EDIT
                                </button>
                                <form action="{{ route('admin.station.destroy', $airport->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Purge this network node?');">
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
                        <td colspan="7" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bi bi-radar d-block fs-3 mb-2 opacity-50"></i>
                                <span class="small">No active nodes registered in the system.</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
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