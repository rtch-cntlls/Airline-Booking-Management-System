@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3 mb-4 border-bottom border-secondary-subtle gap-3">
        <div>
            <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 tracking-tight">
                <i class="bi bi-airplane-engines-fill text-secondary"></i>
                Airframe Registry & Fleet Matrix
            </h1>
            <p class="text-secondary mb-0 small" style="font-size: 0.825rem;">Monitor certified line-operation vectors, dispatch availability telemetry, and core structural asset payloads.</p>
        </div>
        <div>
            <button type="button" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold rounded-1 px-3 tracking-wide text-xs py-2 shadow-xs" data-bs-toggle="modal" data-bs-target="#addfleetModal">
                <i class="bi bi-plus-square-fill me-1.5 text-secondary"></i> [F2] Commission New Airframe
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
            <i class="bi bi-exclamation-triangle-fill me-2"></i> [SYS_ALERT]: {{ session('error') ?? 'Validation constraint fault tripped during transaction execution.' }}
        </div>
    @endif

    <div class="mb-3 p-3 bg-light border border-light-subtle rounded-2">
        <form action="{{ route('admin.fleet.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted font-monospace text-xs"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="QUERY PARAMETERS (TAIL REGISTRATION OR FRAME FAMILY)..." class="form-control form-control-sm border-start-0 ps-0 text-xs font-monospace text-uppercase" style="letter-spacing: 0.02em;">
                </div>
            </div>
            <div class="col-12 col-md-3">
                <select name="status" class="form-select form-select-sm font-monospace text-xs rounded-1 border-light-subtle">
                    <option value="">ALL FLIGHT LINE STATUSES</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>[LINE_ACTIVE] SERVICE ALLOCATION</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>[AOG_MAINTENANCE] GROUNDED NODE</option>
                    <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>[DISMANTLED] DECOMMISSIONED PROFILE</option>
                </select>
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-secondary btn-sm px-3 font-monospace text-uppercase fw-bold text-xs">Filter</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.fleet.index') }}" class="btn btn-link text-secondary text-decoration-none font-monospace text-uppercase text-xs align-self-center px-1">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                    <tr>
                        <th style="width: 20%; padding: 10px 16px;">TAIL REGISTRATION CODE</th>
                        <th style="width: 30%; padding: 10px 16px;">AIRFRAME PROFILE / MODEL</th>
                        <th style="width: 20%; padding: 10px 16px;" class="text-center">CERTIFIED CAPACITY THRESHOLD</th>
                        <th style="width: 15%; padding: 10px 16px;" class="text-center">OPERATIONAL STATE</th>
                        <th style="width: 15%; padding: 10px 16px;" class="text-end">SYSTEM CONTROL</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-dark">
                    @forelse($fleet as $plane)
                        <tr class="fleet-row">
                            <td style="padding: 12px 16px;">
                                <span class="fw-bold bg-light text-dark px-2 py-1 rounded border border-secondary border-opacity-25 shadow-inner" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                    {{ strtoupper($plane->tail_number) }}
                                </span>
                            </td>
                            <td style="padding: 12px 16px;" class="fw-bold text-dark text-uppercase">
                                {{ $plane->model }}
                            </td>
                            <td style="padding: 12px 16px;" class="text-center text-secondary fw-semibold">
                                {{ sprintf('%03d', $plane->total_capacity) }} MAX_PAX_LIMIT
                            </td>
                            <td style="padding: 12px 16px;" class="text-center">
                                @if($plane->status === 'active')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded text-xs fw-bold">
                                        <span class="spinner-grow spinner-grow-sm text-success me-1" style="width:5px; height:5px; vertical-align: middle;"></span> LINE_ACTIVE
                                    </span>
                                @elseif($plane->status === 'maintenance')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 rounded text-xs fw-bold">
                                        ● AOG_MAINTENANCE
                                    </span>
                                @else
                                    <span class="badge bg-light text-muted border border-secondary border-opacity-25 px-2 py-1 rounded text-xs fw-bold">
                                        ■ DISMANTLED
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 12px 16px;">
                                <div class="d-flex justify-content-end align-items-center gap-2">
                                    <button onclick="openEditModal({{ json_encode($plane) }})" class="btn btn-link p-0 text-primary text-uppercase fw-bold text-decoration-none" style="font-size: 0.68rem;">[CONFIG]</button>
                                    <span class="text-secondary opacity-20">|</span>
                                    <form action="{{ route('admin.fleet.destroy', $plane->id) }}" method="POST" onsubmit="return confirm('CRITICAL: Executing a profile purge completely erases this airframe record from active tracking lines. This action cannot be reversed. Confirm data wipe?');" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 text-danger text-uppercase fw-bold text-decoration-none" style="font-size: 0.68rem;">[WIPE]</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted text-uppercase font-monospace text-xs" style="background-color: #fafafa;">
                                <i class="bi bi-slash-square d-block mb-2 text-secondary fs-4"></i>
                                [REGISTRY_QUERY_EMPTY]: No asset metrics matched current operational parameters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-top border-light-subtle p-3 bg-light d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3" style="font-size: 0.7rem; font-weight: 500;">
            <div class="text-secondary text-uppercase font-monospace text-xs">
                SYS_METRIC_TRACKER: COMPILED RECORD ASSETS GENERATED SMOOTHLY.
            </div>
            <div class="font-sans text-xs">
                {{ $fleet->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

@include('admin.pages.fleet.create')
@include('admin.pages.fleet.edit')

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.725rem !important; }
.fleet-row:hover { background-color: rgba(0, 0, 0, 0.015) !important; }
.font-sans { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; }

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: #ccc; border-radius: 2px; }
::-webkit-scrollbar-thumb:hover { background: #999; }
</style>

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