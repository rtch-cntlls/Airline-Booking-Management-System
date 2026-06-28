@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3 mb-4 border-bottom border-secondary-subtle gap-3">
        <div>
            <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 tracking-tight">
                <i class="bi bi-calendar-event text-secondary"></i> Central Dispatch & Operational Timetable
            </h1>
            <p class="text-secondary mb-0 small" style="font-size: 0.825rem;">Fleet utilization matrix, sector path tracking assignments, and individual flight capacity safety checks.</p>
        </div>
        <div>
            <button type="button" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold rounded-1 px-3 tracking-wide text-xs py-2 shadow-xs" data-bs-toggle="modal" data-bs-target="#scheduleFlightModal">
                <i class="bi bi-plus-square-fill me-1.5 text-secondary"></i> [F2] Schedule Sector Flight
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
            <i class="bi bi-exclamation-triangle-fill me-2"></i> [SYS_ERR]: {{ session('error') ?? 'Validation exception encountered during flight telemetry compilation.' }}
        </div>
    @endif

    <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                    <tr>
                        <th style="width: 12%; padding: 10px 16px;">FLIGHT REF</th>
                        <th style="width: 18%; padding: 10px 16px;">ROUTE SECTOR</th>
                        <th style="width: 25%; padding: 10px 16px;">ASSIGNED AIRFRAME ASSET</th>
                        <th style="width: 15%; padding: 10px 16px;">DEPARTURE (UTC)</th>
                        <th style="width: 15%; padding: 10px 16px;">ARRIVAL (UTC)</th>
                        <th style="width: 10%; padding: 10px 16px;">STATUS STREAM</th>
                        <th style="width: 5%; padding: 10px 16px;" class="text-end">ACTION</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-dark">
                    @forelse($flights as $flight)
                        @php
                            $statusColors = [
                                'Scheduled' => 'text-primary bg-primary-subtle',
                                'Delayed'   => 'text-warning bg-warning-subtle',
                                'Boarding'  => 'text-info bg-info-subtle',
                                'Departed'  => 'text-success bg-success-subtle',
                                'Landed'    => 'text-dark bg-light',
                                'Cancelled' => 'text-danger bg-danger-subtle'
                            ];
                            $currColor = $statusColors[$flight->status] ?? 'bg-light text-dark';
                        @endphp
                        <tr class="dispatch-row">
                            <td style="padding: 12px 16px;">
                                <span class="fw-bold text-primary tracking-wide" style="font-size: 0.75rem;">
                                    {{ strtoupper($flight->flight_number) }}
                                </span>
                            </td>
                            <td style="padding: 12px 16px;" class="fw-bold font-sans text-dark">
                                <span class="px-1.5 py-0.5 border rounded bg-light border-secondary border-opacity-25">{{ $flight->route->departureAirport->iata_code }}</span> 
                                <i class="bi bi-arrow-right mx-1 text-muted small"></i> 
                                <span class="px-1.5 py-0.5 border rounded bg-light border-secondary border-opacity-25">{{ $flight->route->arrivalAirport->iata_code }}</span>
                            </td>
                            <td style="padding: 12px 16px;" class="font-sans text-secondary">
                                <span class="badge bg-light text-dark border font-monospace px-2 py-1 fw-semibold">
                                    {{ strtoupper($flight->airplane->model) }} <span class="text-muted fw-normal">[{{ $flight->airplane->tail_number }}]</span>
                                </span>
                            </td>
                            <td style="padding: 12px 16px;" class="text-dark">
                                {{ $flight->departure_time->format('Y-m-d H:i') }}
                            </td>
                            <td style="padding: 12px 16px;" class="text-dark">
                                {{ $flight->arrival_time->format('Y-m-d H:i') }}
                            </td>
                            <td style="padding: 12px 16px;">
                                <form action="{{ route('admin.dispatch.status', $flight->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="form-select form-select-sm font-monospace fw-bold border border-secondary border-opacity-25 px-2 py-0.5 rounded-1 text-uppercase {{ $currColor }}" style="font-size: 0.68rem; width: 120px; cursor: pointer;">
                                        @foreach(['Scheduled', 'Delayed', 'Boarding', 'Departed', 'Landed', 'Cancelled'] as $status)
                                            <option value="{{ $status }}" {{ $flight->status === $status ? 'selected' : '' }} class="bg-white text-dark fw-normal">[{{ strtoupper($status) }}]</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td style="padding: 12px 16px;">
                                <div class="d-flex justify-content-end align-items-center">
                                    <form action="{{ route('admin.dispatch.destroy', $flight->id) }}" method="POST" onsubmit="return confirm('CRITICAL WARNING: Purging this flight tracking record instantly resets all systemic check-ins, manifesting matrices, and passenger load records. Continue?');" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 text-danger text-uppercase fw-bold text-decoration-none" style="font-size: 0.68rem;">[PURGE]</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted text-uppercase font-monospace text-xs" style="background-color: #fafafa;">
                                <i class="bi bi-slash-square d-block mb-2 text-secondary fs-4"></i>
                                [NO_ACTIVE_SCHEDULES]: No live sectors mapped in the current dispatch system cycle.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-top border-light-subtle p-3 bg-light d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3" style="font-size: 0.7rem; font-weight: 500;">
            <div class="text-secondary text-uppercase font-monospace text-xs">
                DATASTREAM TELEMETRY STATUS: LINK_STABLE (ACTIVE_SECTORS: {{ count($flights) }})
            </div>
            @if(method_exists($flights, 'links'))
                <div class="font-sans text-xs">
                    {{ $flights->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="scheduleFlightModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.dispatch.store') }}" method="POST" class="modal-content border border-secondary rounded-1 shadow-sm">
            @csrf
            <div class="modal-header border-bottom bg-dark text-white py-2.5 px-3">
                <h5 class="modal-title fw-bold font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                    <i class="bi bi-terminal-fill text-secondary me-1.5"></i> Initialize Sector Allocation Matrix
                </h5>
                <button type="button" class="btn-close btn-close-white" style="font-size: 0.65rem;" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex flex-column gap-3 p-4">
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1 font-monospace">Flight Operational Reference</label>
                    <input type="text" name="flight_number" class="form-control form-control-sm text-uppercase font-monospace rounded-1 border-light-subtle" placeholder="e.g., SB101" required style="letter-spacing: 0.02em;">
                </div>
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1 font-monospace">Engineered Route Sector Sector Vector</label>
                    <select name="route_id" class="form-select form-select-sm font-monospace text-xs rounded-1 border-light-subtle text-uppercase" required style="cursor: pointer;">
                        <option value="" class="text-muted">-- SELECT SECTOR NODE --</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}">
                                {{ $route->departureAirport->iata_code }} &rarr; {{ $route->arrivalAirport->iata_code }} [{{ strtoupper($route->departureAirport->city) }} &rarr; {{ strtoupper($route->arrivalAirport->city) }}]
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1 font-monospace">Airframe Machinery Allocation</label>
                    <select name="airplane_id" class="form-select form-select-sm font-monospace text-xs rounded-1 border-light-subtle text-uppercase" required style="cursor: pointer;">
                        <option value="" class="text-muted">-- DECLARE HULL ASSET --</option>
                        @foreach($airplanes as $airplane)
                            <option value="{{ $airplane->id }}">{{ strtoupper($airplane->model) }} [{{ $airplane->tail_number }}] — PAYLOAD LIMIT: {{ $airplane->total_capacity }} PAX</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1 font-monospace">Departure Chrono (UTC)</label>
                        <input type="datetime-local" name="departure_time" class="form-control form-control-sm font-monospace rounded-1 border-light-subtle text-xs" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1 font-monospace">Arrival Chrono (UTC)</label>
                        <input type="datetime-local" name="arrival_time" class="form-control form-control-sm font-monospace rounded-1 border-light-subtle text-xs" required>
                    </div>
                </div>
                <input type="hidden" name="status" value="Scheduled">
            </div>
            <div class="modal-footer border-top bg-light py-2 px-3">
                <button type="button" class="btn btn-secondary btn-sm font-monospace text-uppercase fw-bold text-xs px-3" data-bs-dismiss="modal">Abort</button>
                <button type="submit" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold text-xs px-3">[F10] Commit To Track</button>
            </div>
        </form>
    </div>
</div>

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.725rem !important; }
.dispatch-row:hover { background-color: rgba(0, 0, 0, 0.015) !important; }
.font-sans { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; }

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: #ccc; border-radius: 2px; }
::-webkit-scrollbar-thumb:hover { background: #999; }
</style>
@endsection