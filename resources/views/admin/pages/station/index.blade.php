@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3 mb-4 border-bottom border-secondary-subtle gap-3">
        <div>
            <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 tracking-tight">
                <i class="bi bi-broadcast text-secondary"></i> Global Station Node Registry
            </h1>
            <p class="text-secondary mb-0 small" style="font-size: 0.825rem;">Provision routing nodes, coordinate systemic timezones, and audit operational station identifiers (IATA / ICAO frameworks).</p>
        </div>
        <div>
            <button type="button" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold rounded-1 px-3 tracking-wide text-xs py-2 shadow-xs" data-bs-toggle="modal" data-bs-target="#addAirportModal">
                <i class="bi bi-plus-square-fill me-1.5 text-secondary"></i> [F2] Register Station Node
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 border border-success-subtle bg-success-subtle text-success-emphasis rounded-1 font-monospace text-xs mb-4 shadow-xs" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> [SYS_OK]: {{ session('success') }}
        </div>
    @endif
    @if(session('error') || $errors->any())
        <div class="p-3 border border-danger-subtle bg-danger-subtle text-danger-emphasis rounded-1 font-monospace text-xs mb-4 shadow-xs" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> [SYS_ERR]: {{ session('error') ?? 'Validation exception encountered during station payload validation.' }}
        </div>
    @endif

    <div class="py-4">
        <form action="{{ route('admin.station.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted font-monospace text-xs"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="QUERY PARAMETERS (IATA, CITY, OR IDENTIFIER)..." class="form-control form-control-sm border-start-0 ps-0 text-xs font-monospace text-uppercase" style="letter-spacing: 0.02em;">
                </div>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm px-3 font-monospace text-uppercase fw-bold text-xs">Filter</button>
                @if(request('search'))
                    <a href="{{ route('admin.station.index') }}" class="btn btn-link text-secondary text-decoration-none font-monospace text-uppercase text-xs align-self-center px-1">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                    <tr>
                        <th style="width: 15%; padding: 10px 16px;">IATA / NODE</th>
                        <th style="width: 35%; padding: 10px 16px;">STATION METRIC NAME</th>
                        <th style="width: 25%; padding: 10px 16px;">GEOGRAPHIC MATRIX</th>
                        <th style="width: 15%; padding: 10px 16px;">UTC SYSTEMIC ZONE</th>
                        <th style="width: 10%; padding: 10px 16px;" class="text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-dark">
                    @forelse($station as $airport)
                        <tr class="station-row">
                            <td style="padding: 12px 16px;">
                                <span class="fw-bold bg-light text-dark px-2 py-1 rounded border border-secondary border-opacity-25 shadow-inner" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                    {{ strtoupper($airport->iata_code) }}
                                </span>
                            </td>
                            <td style="padding: 12px 16px;" class="font-sans text-dark fw-bold">
                                {{ $airport->name }}
                            </td>
                            <td style="padding: 12px 16px;" class="font-sans text-secondary text-uppercase">
                                {{ $airport->city }}, <span class="text-muted fw-normal">{{ $airport->country }}</span>
                            </td>
                            <td style="padding: 12px 16px;" class="text-muted">
                                {{ $airport->timezone }}
                            </td>
                            <td style="padding: 12px 16px;">
                                <div class="d-flex justify-content-end align-items-center gap-2">
                                    <button onclick="openEditModal({{ json_encode($airport) }})" class="btn btn-link p-0 text-primary text-uppercase fw-bold text-decoration-none" style="font-size: 0.68rem;">[EDIT]</button>
                                    <span class="text-secondary opacity-20">|</span>
                                    <form action="{{ route('admin.station.destroy', $airport->id) }}" method="POST" onsubmit="return confirm('CRITICAL WARNING: Purging this routing node removes all legacy dependencies across active schedules. Proceed?');" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 text-danger text-uppercase fw-bold text-decoration-none" style="font-size: 0.68rem;">[PURGE]</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted text-uppercase font-monospace text-xs" style="background-color: #fafafa;">
                                <i class="bi bi-slash-square d-block mb-2 text-secondary fs-4"></i>
                                [NO_RECORDS_FOUND]: Filter parameters match zero initialized station entities.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-top border-light-subtle p-3 bg-light d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3" style="font-size: 0.7rem; font-weight: 500;">
            <div class="text-secondary text-uppercase font-monospace text-xs">
                DATASTREAM ACCESS STATUS: SYSTEM_OK (NODE_COUNT: {{ $station->total() }})
            </div>
            <div class="font-sans text-xs">
                {{ $station->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

@include('admin.pages.station.create')
@include('admin.pages.station.edit')

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.725rem !important; }
.station-row:hover { background-color: rgba(0, 0, 0, 0.015) !important; }
.font-sans { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; }

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: #ccc; border-radius: 2px; }
::-webkit-scrollbar-thumb:hover { background: #999; }
</style>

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