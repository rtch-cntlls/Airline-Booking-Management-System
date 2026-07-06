@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 overflow-hidden position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(rgba(255, 255, 255, 0.319), rgba(255,255,255,0.9)), url('{{ asset('images/bg-image.avif') }}'); background-size: cover; background-position: center; z-index: 0;">
        </div>
    
        <div class="card-body position-relative" style="z-index: 1;">
            <div class="d-flex justify-content-between align-items-center mb-4">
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
    @include('components.alert')
    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
            <h2 class="h6 fw-bold text-dark mb-0">Node Allocation Registry Matrix</h2>
            <p class="text-muted mb-0 small" style="font-size: 0.75rem;">Real-time inventory of global gateway nodes and network timezone alignment.</p>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr class="text-uppercase" style="font-size: 0.7rem;">
                        <th style="width: 15%;"><a href="?s_sort=iata_code&s_dir={{ request('s_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">IATA / Node</a></th>
                        <th style="width: 35%;"><a href="?s_sort=name&s_dir={{ request('s_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Station Metric Name</a></th>
                        <th style="width: 25%;"><a href="?s_sort=city&s_dir={{ request('s_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">Geographic Matrix</a></th>
                        <th style="width: 15%;"><a href="?s_sort=timezone&s_dir={{ request('s_dir') == 'asc' ? 'desc' : 'asc' }}" class="text-decoration-none text-muted">UTC Systemic Zone</a></th>
                        <th style="width: 10%;" class="text-end text-muted">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($station as $airport)
                    <tr>
                        <td>
                            <span class="fw-bold bg-dark text-white px-2 py-0 rounded font-monospace" style="font-size: 0.725rem;">{{ strtoupper($airport->iata_code) }}</span>
                        </td>
                        <td>
                            <div class="text-dark fw-semibold" style="font-size: 0.8rem;">{{ $airport->name }}</div>
                        </td>
                        <td>
                            <div class="text-dark" style="font-size: 0.75rem;">{{ $airport->city }}, <span class="text-muted">{{ $airport->country }}</span></div>
                        </td>
                        <td>
                            <div class="text-muted font-monospace" style="font-size: 0.75rem;">
                                <i class="bi bi-clock-history me-1"></i>{{ $airport->timezone }}
                            </div>
                        </td>
                        <td class="text-end">
                            <button onclick="openEditModal({{ json_encode($airport) }})" class="btn btn-sm btn-outline-secondary border-0 p-1"><i class="bi bi-pencil-square"></i></button>
                            <form action="{{ route('admin.station.destroy', $airport->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Purge node?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger border-0 p-1"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted small">No active nodes registered in the system.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            
            <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
                {{ $station->links('pagination::bootstrap-5') }}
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


