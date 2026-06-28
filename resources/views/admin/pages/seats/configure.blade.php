@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center pb-3 mb-4 border-bottom border-secondary-subtle gap-3">
        <div>
            <a href="{{ route('admin.seats.index') }}" class="text-decoration-none text-secondary d-inline-flex align-items-center gap-1 small mb-1 fw-medium hover-text-dark">
                <i class="bi bi-arrow-left-short fs-5"></i> Return to Master Fleet Registry
            </a>
            <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 tracking-tight">
                <i class="bi bi-cpu-fill text-secondary"></i>
                LOPA Configuration Terminal: <span class="fw-mono text-primary bg-light px-2 py-0.5 rounded border border-light-subtle" style="font-size: 0.9rem;">{{ $airplane->tail_number }}</span>
            </h1>
            <p class="text-secondary mb-0 small" style="font-size: 0.825rem;">Execute structural cell-mapping layouts, cabin service class zoning, and airframe bookable inventory assignments.</p>
        </div>
        <div class="d-flex align-items-center gap-3 bg-white px-3 py-2 rounded-2 border border-light-subtle shadow-xs">
            <div class="text-end">
                <span class="d-block text-muted text-uppercase tracking-widest fw-bold" style="font-size: 0.6rem;">Hull Structural Maximum</span>
                <span class="fw-mono fw-bold text-dark h6 mb-0">{{ number_format($airplane->total_capacity) }} Pax Limit</span>
            </div>
            <span class="badge bg-dark-subtle text-dark border border-dark-subtle font-monospace px-2.5 py-1.5 rounded text-xs">TYPE: {{ strtoupper($airplane->model) }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 border border-success-subtle bg-success-subtle text-success-emphasis rounded-2 small mb-4 font-monospace" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> [SYS_OK]: {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-3 border border-danger-subtle bg-danger-subtle text-danger-emphasis rounded-2 small mb-4 font-monospace" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> [SYS_ERR]: {{ session('error') }}
        </div>
    @endif

    @if(!$groupedSeats->isEmpty())
        <div class="row g-3 mb-4">
            @php
                $flatSeats = $airplane->seats;
                $firstCount = $flatSeats->where('class', 'first')->count();
                $bizCount = $flatSeats->where('class', 'business')->count();
                $econCount = $flatSeats->where('class', 'economy')->count();
                $activeCount = $flatSeats->where('is_active', true)->count();
                $totalMapped = $flatSeats->count();
                $utilizationPct = ($totalMapped / $airplane->total_capacity) * 100;
                $isCompliant = $totalMapped <= $airplane->total_capacity;
            @endphp
            <div class="col-6 col-xl-3">
                <div class="card border-light-subtle bg-white shadow-xs rounded-2 p-3 h-100">
                    <span class="text-muted text-uppercase tracking-wider d-block mb-1 font-monospace" style="font-size: 0.65rem; font-weight: 700;">Inventory Utilization Matrix</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h3 class="h4 fw-bold mb-0 text-dark font-monospace">{{ $totalMapped }}</h3>
                        <span class="text-muted font-monospace" style="font-size: 0.8rem;">/ {{ $airplane->total_capacity }} Slots Allocated</span>
                    </div>
                    <div class="progress mt-2 rounded-1" style="height: 5px;">
                        <div class="progress-bar {{ $isCompliant ? 'bg-dark' : 'bg-danger' }}" role="progressbar" style="width: {{ $utilizationPct }}%"></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-2">
                <div class="card border-start border-4 border-danger border-top-light border-end-light border-bottom-light bg-white shadow-xs rounded-2 p-3">
                    <span class="text-muted text-uppercase tracking-wider d-block mb-1 font-monospace" style="font-size: 0.65rem; font-weight: 700;">Zone A: First Class</span>
                    <h3 class="h4 fw-bold mb-0 text-dark font-monospace">{{ sprintf('%02d', $firstCount) }} <span class="text-muted fw-normal font-sans" style="font-size: 0.75rem;">PAX</span></h3>
                </div>
            </div>
            <div class="col-6 col-xl-2">
                <div class="card border-start border-4 border-warning border-top-light border-end-light border-bottom-light bg-white shadow-xs rounded-2 p-3">
                    <span class="text-muted text-uppercase tracking-wider d-block mb-1 font-monospace" style="font-size: 0.65rem; font-weight: 700;">Zone B: Business Class</span>
                    <h3 class="h4 fw-bold mb-0 text-dark font-monospace">{{ sprintf('%02d', $bizCount) }} <span class="text-muted fw-normal font-sans" style="font-size: 0.75rem;">PAX</span></h3>
                </div>
            </div>
            <div class="col-6 col-xl-2">
                <div class="card border-start border-4 border-primary border-top-light border-end-light border-bottom-light bg-white shadow-xs rounded-2 p-3">
                    <span class="text-muted text-uppercase tracking-wider d-block mb-1 font-monospace" style="font-size: 0.65rem; font-weight: 700;">Zone C: Economy Class</span>
                    <h3 class="h4 fw-bold mb-0 text-dark font-monospace">{{ sprintf('%03d', $econCount) }} <span class="text-muted fw-normal font-sans" style="font-size: 0.75rem;">PAX</span></h3>
                </div>
            </div>
            <div class="col-12 col-xl-3">
                <div class="card border-light-subtle bg-white shadow-xs rounded-2 p-3 h-100 d-flex flex-row align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase tracking-wider d-block mb-1 font-monospace" style="font-size: 0.65rem; font-weight: 700;">Active Airframe Telemetry</span>
                        <h3 class="h4 fw-bold mb-0 font-monospace {{ $activeCount > 0 ? 'text-success' : 'text-muted' }}">{{ sprintf('%03d', $activeCount) }} <span class="text-muted fw-normal font-sans" style="font-size: 0.75rem;">Bookable Nodes</span></h3>
                    </div>
                    <span class="badge {{ $activeCount > 0 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-light text-muted border' }} px-2 py-1 rounded font-monospace text-xs">
                        {{ $activeCount > 0 ? 'SYS_READY' : 'STAGED_BLANK' }}
                    </span>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="card border-light-subtle shadow-sm bg-white rounded-2 overflow-hidden">
                <div class="card-header bg-dark text-white py-2.5 px-4 d-flex justify-content-between align-items-center">
                    <h2 class="h7 fw-bold mb-0 font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                        <i class="bi bi-terminal-fill me-1.5 text-secondary"></i> Linear Grid Modeler
                    </h2>
                    <span class="text-xs text-muted font-monospace">v2.4.6</span>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.seats.generate', $airplane->id) }}" method="POST" id="cabinGeneratorForm">
                        @csrf
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Total Linear Rows</label>
                                <input type="number" name="rows" id="inputRows" class="form-control form-control-sm border-light-subtle font-monospace rounded-1" required min="1" max="60" placeholder="Max 60">
                            </div>
                            <div class="col-6">
                                <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Abreast Layout</label>
                                <select name="columns" id="inputColumns" class="form-select form-select-sm border-light-subtle font-monospace rounded-1" required>
                                    <option value="D" data-count="4">4-Abreast (A-D)</option>
                                    <option value="F" data-count="6" selected>6-Abreast (A-F)</option>
                                    <option value="H" data-count="8">8-Abreast (A-H)</option>
                                </select>
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded border border-light-subtle mb-4">
                            <span class="d-flex align-items-center gap-1 fw-bold text-dark text-uppercase font-monospace mb-2" style="font-size: 0.725rem; letter-spacing: 0.02em;">
                                <i class="bi bi-bezier2 text-secondary"></i> Cabin Zoning Parameter Thresholds
                            </span>
                            <div class="mb-2.5">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label text-xs text-secondary mb-0">Zone Alpha (First Class) Termination Row</label>
                                    <span class="text-muted font-monospace" style="font-size: 0.65rem;">Starts Row 01</span>
                                </div>
                                <input type="number" name="class_mapping[first]" class="form-control form-control-sm border-light-subtle font-monospace rounded-1" placeholder="e.g., 04">
                            </div>
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label text-xs text-secondary mb-0">Zone Bravo (Business Class) Termination Row</label>
                                    <span class="text-muted font-monospace" style="font-size: 0.65rem;">Post-Zone Alpha</span>
                                </div>
                                <input type="number" name="class_mapping[business]" class="form-control form-control-sm border-light-subtle font-monospace rounded-1" placeholder="e.g., 10">
                            </div>
                        </div>

                        <div id="liveTelemetryAlert" class="p-2.5 rounded border border-secondary bg-dark text-light text-xs mb-4 font-monospace d-none">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>COMPUTED PAYLOAD NODES:</span>
                                <span class="fw-bold" id="calcSeats">000</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1 pt-1 border-top border-secondary">
                                <span>STATUS FRAMEWORK STATUS:</span>
                                <span class="fw-bold" id="calcStatus">VALID_COMPLIANT</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark btn-sm w-100 fw-bold font-monospace text-uppercase shadow-xs py-2" style="font-size: 0.75rem; letter-spacing: 0.05em;" onclick="return confirm('CRITICAL OPERATION: Overwriting cabin layouts resets all historical system distributions assigned to this hull asset. Proceed?');">
                            [F8] Overwrite & Commit LOPA Blueprint
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card border-light-subtle shadow-sm bg-white rounded-2 overflow-hidden">
                <div class="card-header bg-light border-bottom border-light-subtle d-flex justify-content-between align-items-center py-2.5 px-4">
                    <h2 class="h6 fw-bold text-dark mb-0 font-monospace text-uppercase d-flex align-items-center gap-1.5" style="font-size: 0.75rem;">
                        <i class="bi bi-gpu-card text-secondary me-2"></i> Airframe Spatial Matrix Visualization (LOPA)
                    </h2>
                    @if(!$groupedSeats->isEmpty())
                        <span class="text-muted font-monospace" style="font-size: 0.68rem;">TERMINAL MODE: INTERACTIVE</span>
                    @endif
                </div>
                <div class="card-body p-4">
                    @if($groupedSeats->isEmpty())
                        <div class="text-center py-5 my-3 text-secondary font-monospace">
                            <div class="mb-3 mx-auto rounded-0 bg-light d-flex align-items-center justify-content-center border" style="width: 50px; height: 50px;">
                                <i class="bi bi-slash-square text-muted fs-4"></i>
                            </div>
                            <h4 class="h6 fw-bold text-dark mb-1 text-uppercase">[LOPA_MAP_MISSING]</h4>
                            <p class="text-muted small mb-0 max-w-sm mx-auto" style="max-width: 320px;">No physical cell configuration exists inside systemic allocations. Initialize geometry engine thresholds to generate maps.</p>
                        </div>
                    @else
                        <div class="d-flex flex-wrap justify-content-center gap-4 mb-4 border-bottom pb-3 font-monospace" style="font-size: 0.68rem; font-weight: 600;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-block bg-danger border border-danger shadow-xs" style="width: 10px; height: 10px;"></span>
                                <span class="text-uppercase text-secondary">[F] FIRST CLASS</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-block bg-warning border border-warning shadow-xs" style="width: 10px; height: 10px;"></span>
                                <span class="text-uppercase text-secondary">[J] BUSINESS CLASS</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="d-inline-block bg-primary border border-primary shadow-xs" style="width: 10px; height: 10px;"></span>
                                <span class="text-uppercase text-secondary">[Y] ECONOMY CLASS</span>
                            </div>
                            <div class="d-flex align-items-center gap-2 border-start ps-4 border-secondary-subtle">
                                <span class="d-inline-block bg-secondary-subtle border border-secondary border-dashed" style="width: 10px; height: 10px;"></span>
                                <span class="text-uppercase text-muted">[VOID] RESTRAINED NODE</span>
                            </div>
                        </div>

                        <div class="border p-4 shadow-inner overflow-auto mx-auto" style="max-height: 520px; border-radius: 24px 24px 8px 8px;">
                            <div class="text-center text-uppercase text-muted tracking-widest fw-bold mb-4 border-bottom border-secondary pb-2 mx-auto font-monospace" style="max-width: 380px; font-size: 0.65rem; letter-spacing: 0.2em;">
                                <i class="bi bi-chevron-bar-up small"></i> FORWARD AVIONICS BULKHEAD / COCKPIT <i class="bi bi-chevron-bar-up small"></i>
                            </div>
                            
                            <div class="d-flex flex-column align-items-center gap-1.5">
                                @foreach($groupedSeats as $rowNum => $rowSeats)
                                    <div class="d-flex align-items-center gap-1 py-1 px-3 rounded row-matrix-strip">
                                        <span class="fw-bold text-muted font-monospace pe-3 text-center text-xs border-end border-secondary me-2" style="width: 36px; font-size: 0.725rem;">{{ sprintf('%02d', $rowNum) }}</span>
                                        
                                        @foreach($rowSeats->sortBy('column_letter') as $seat)
                                            @php
                                                $classStyle = $seat->class === 'first' 
                                                    ? 'bg-danger text-white border-danger' 
                                                    : ($seat->class === 'business' ? 'bg-warning text-dark border-warning' : 'bg-primary text-white border-primary');
                                                $opacity = $seat->is_active ? '' : 'opacity-10 bg-transparent border-secondary text-muted border-dashed shadow-none';
                                            @endphp

                                            @if($loop->iteration == (($loop->count / 2) + 1))
                                                <span class="px-3 text-muted text-uppercase font-monospace text-center d-flex align-items-center justify-content-center border-start border-end border-secondary-subtle text-xs mx-1 h-100 fw-bold" style="font-size:0.6rem; letter-spacing: 0.1em; color:#444d56 !important;">AISLE</span>
                                            @endif

                                            <button 
                                                type="button"
                                                onclick="toggleSeatActive('{{ $airplane->id }}', '{{ $seat->id }}', this)"
                                                class="btn btn-sm p-0 d-flex align-items-center justify-content-center font-monospace fw-bold rounded-1 transition-all border {{ $classStyle }} {{ $opacity }}"
                                                style="width: 34px; height: 32px; font-size: 0.7rem; transition: all 0.12s ease-in-out;" 
                                                data-bs-toggle="tooltip"
                                                data-bs-html="true"
                                                title="NODE: <b>{{ $seat->seat_number }}</b><br>CLASS: {{ strtoupper($seat->class) }}<br>STATUS: {{ $seat->is_active ? 'ACTIVE' : 'RESTRAINED' }}">
                                                {{ $seat->column_letter }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.75rem !important; }
.transition-all { transition: all 0.1s cubic-bezier(0.4, 0, 0.2, 1); }
.row-matrix-strip:hover { background-color: rgba(255, 255, 255, 0.02); }
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #0d1117; }
::-webkit-scrollbar-thumb { background: #21262d; border-radius: 3px; }
::-webkit-scrollbar-thumb:hover { background: #30363d; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputRows = document.getElementById('inputRows');
    const inputColumns = document.getElementById('inputColumns');
    const telemetryAlert = document.getElementById('liveTelemetryAlert');
    const calcSeatsSpan = document.getElementById('calcSeats');
    const calcStatusSpan = document.getElementById('calcStatus');
    const hullLimit = parseInt("{{ $airplane->total_capacity }}");

    function calculateMetrics() {
        const rows = parseInt(inputRows.value) || 0;
        const selectedOpt = inputColumns.options[inputColumns.selectedIndex];
        const abreastCount = parseInt(selectedOpt.getAttribute('data-count')) || 0;
        
        if (rows > 0 && abreastCount > 0) {
            const calculatedTotal = rows * abreastCount;
            calcSeatsSpan.innerText = String(calculatedTotal).padStart(3, '0');
            telemetryAlert.classList.remove('d-none');
            
            if (calculatedTotal > hullLimit) {
                calcStatusSpan.innerText = "OVERCAPACITY_CRITICAL_ERR";
                telemetryAlert.className = "p-2.5 rounded border border-danger bg-danger-subtle text-danger-emphasis text-xs mb-4 font-monospace shadow-xs";
            } else {
                calcStatusSpan.innerText = "VALID_COMPLIANT";
                telemetryAlert.className = "p-2.5 rounded border border-success bg-success-subtle text-success-emphasis text-xs mb-4 font-monospace shadow-xs";
            }
        } else {
            telemetryAlert.classList.add('d-none');
        }
    }

    if(inputRows && inputColumns) {
        inputRows.addEventListener('input', calculateMetrics);
        inputColumns.addEventListener('change', calculateMetrics);
    }
    
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
});

function toggleSeatActive(airplaneId, seatId, buttonElement) {
    buttonElement.style.transform = "scale(0.88)";
    fetch(`/admin/seats/${airplaneId}/toggle/${seatId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(res => res.json())
    .then(data => {
        buttonElement.style.transform = "none";
        if(data.success) {
            if(data.is_active) {
                buttonElement.classList.remove('opacity-10', 'bg-transparent', 'border-secondary', 'text-muted', 'border-dashed', 'shadow-none');
            } else {
                buttonElement.classList.add('opacity-10', 'bg-transparent', 'border-secondary', 'text-muted', 'border-dashed', 'shadow-none');
            }
        }
    })
    .catch(err => {
        buttonElement.style.transform = "none";
        console.error('[SYS_CRIT_EXCEPTION]: Hardware state synchronization disconnected.', err);
    });
}
</script>
@endsection