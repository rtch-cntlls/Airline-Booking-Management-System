@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center pb-4 mb-4 border-bottom border-secondary-subtle gap-3">
        <div>
            <a href="{{ route('admin.seats.index') }}" class="text-decoration-none text-muted d-inline-flex align-items-center gap-1 mb-2" style="font-size: 0.75rem; letter-spacing: 0.02em;">
                <i class="bi bi-arrow-left-short fs-6"></i> RETURN TO MASTER FLEET REGISTRY
            </a>
            <h5 class=" fw-bolder text-dark mb-1 tracking-tight">
                <i class="bi bi-cpu-fill text-primary me-2"></i>LOPA Configuration Terminal: 
                <span class="text-primary font-monospace">{{ strtoupper($airplane->tail_number) }}</span>
            </h5>
            <p class="text-secondary mb-0" style="font-size: 0.85rem; max-width: 600px;">
                Execute structural cell-mapping, cabin service zoning, and bookable inventory assignments.
            </p>
        </div>
    
        <div class="d-flex align-items-center gap-3 bg-white px-4 py-2 rounded-2 border shadow-sm">
            <div class="text-end">
                <div class="text-muted text-uppercase fw-bold" style="font-size: 0.6rem; letter-spacing: 0.05em;">Hull Capacity Limit</div>
                <div class="fw-bold text-dark" style="font-size: 0.95rem;">{{ number_format($airplane->total_capacity) }} PAX</div>
            </div>
            <div class="vr text-secondary opacity-25"></div>
            <div class="text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                MODEL: {{ strtoupper($airplane->model) }}
            </div>
        </div>
    </div>

    @if(!$groupedSeats->isEmpty())
    <div class="row g-3 mb-4">
        @foreach($summaryCards as $card)
        <div class="col-12 col-md-6 col-xl">
            <div class="card border-0 shadow-sm rounded-2 p-3 h-100 d-flex flex-column">
        
                <span class="text-muted text-uppercase fw-bold d-block mb-1" style="font-size: 0.65rem;">{{ $card['title'] }}</span>
    
                @if($card['type'] === 'utilization')
                    <div class="d-flex align-items-baseline gap-2 mt-auto">
                        <h3 class="h4 fw-bold mb-0 text-dark">{{ $card['value'] }}</h3>
                        <span class="text-muted" style="font-size: 0.8rem;">/ {{ $card['max'] }} Slots</span>
                    </div>
                    <div class="progress mt-2 rounded-1" style="height: 5px;">
                        <div class="progress-bar {{ $card['is_compliant'] ? 'bg-dark' : 'bg-danger' }}" style="width: {{ $card['pct'] }}%"></div>
                    </div>
    
                @elseif($card['type'] === 'zone')
                    <div class="mt-auto border-start border-4 {{ $card['border'] }} ps-2">
                        <h3 class="h4 fw-bold mb-0 text-dark">{{ sprintf('%02d', $card['value']) }} 
                            <span class="text-muted fw-normal" style="font-size: 0.75rem;">PAX</span>
                        </h3>
                    </div>
    
                @elseif($card['type'] === 'telemetry')
                    <div class="mt-auto d-flex align-items-center justify-content-between">
                        <h3 class="h4 fw-bold mb-0 {{ $card['ready'] ? 'text-success' : 'text-muted' }}">
                            {{ sprintf('%03d', $card['value']) }}
                        </h3>
                        <span class="badge {{ $card['ready'] ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-light text-muted border' }} px-2 py-1 rounded text-xs">
                            {{ $card['ready'] ? 'SYS_READY' : 'STAGED' }}
                        </span>
                    </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-2 overflow-hidden">
                <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center" style="background-color: #14205c;">
                    <h2 class="h6 fw-bold mb-0 text-uppercase text-white" style="font-size: 0.75rem; letter-spacing: 0.08em;">
                        <i class="bi bi-grid-3x3-gap me-2 opacity-75"></i>LOPA Linear Grid Modeler
                    </h2>
                </div>
            
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('admin.seats.generate', $airplane->id) }}" method="POST" id="cabinGeneratorForm">
                        @csrf
                        
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem; letter-spacing: 0.05em;">Total Linear Rows</label>
                                <input type="number" name="rows" id="inputRows" class="form-control form-control-sm border-2 border-light rounded-1" required min="1" max="60" placeholder="00">
                            </div>
                            <div class="col-6">
                                <label class="d-block text-muted fw-bold text-uppercase mb-1" style="font-size: 0.6rem; letter-spacing: 0.05em;">Abreast Layout</label>
                                <select name="columns" id="inputColumns" class="form-select form-select-sm border-2 border-light rounded-1" required>
                                    <option value="D" data-count="4">4-Abreast (A-D)</option>
                                    <option value="F" data-count="6" selected>6-Abreast (A-F)</option>
                                    <option value="H" data-count="8">8-Abreast (A-H)</option>
                                </select>
                            </div>
                        </div>
            
                        <div class="bg-light p-3 rounded-2 border mb-4">
                            <div class="d-flex align-items-center text-dark fw-bold text-uppercase mb-3" style="font-size: 0.65rem; letter-spacing: 0.05em;">
                                <i class="bi bi-layers text-primary me-2"></i> Cabin Zoning Configuration
                            </div>
                            
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="d-block text-muted mb-1" style="font-size: 0.65rem;">Zone Alpha (F)</label>
                                    <input type="number" name="class_mapping[first]" class="form-control form-control-sm border-light rounded-1" placeholder="Row Limit">
                                </div>
                                <div class="col-6">
                                    <label class="d-block text-muted mb-1" style="font-size: 0.65rem;">Zone Bravo (J)</label>
                                    <input type="number" name="class_mapping[business]" class="form-control form-control-sm border-light rounded-1" placeholder="Row Limit">
                                </div>
                            </div>
                        </div>
            
                        <div id="liveTelemetryAlert" class="bg-dark text-white p-3 rounded-2 mb-4 d-none">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-uppercase text-muted" style="font-size: 0.6rem;">Computed Payload Nodes:</span>
                                <span class="font-monospace fw-bold" id="calcSeats">000</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-uppercase text-muted" style="font-size: 0.6rem;">Compliance Status:</span>
                                <span class="font-monospace fw-bold text-success" id="calcStatus">VALID_READY</span>
                            </div>
                        </div>
            
                        <button type="submit" class="btn text-white w-100 fw-bold text-uppercase py-2 shadow-sm" style="background-color: #14205c; font-size: 0.75rem; letter-spacing: 0.05em;" onclick="return confirm('Warning: Proceeding will overwrite existing cabin registry.');">
                            <i class="bi bi-cloud-upload me-2"></i> Commit LOPA Blueprint
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-2 overflow-hidden">
                <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center" style="background-color: #14205c;">
                    <h2 class="h6 fw-bold mb-0 text-uppercase text-white" style="font-size: 0.75rem; letter-spacing: 0.08em;">
                        <i class="bi bi-grid-fill me-2 opacity-75"></i>LOPA Spatial Matrix: {{ strtoupper($airplane->tail_number) }}
                    </h2>
                    @if(!$groupedSeats->isEmpty())
                        <span class="badge bg-white text-dark" style="font-size: 0.6rem; --bs-bg-opacity: 0.2;">LIVE_TELEMETRY_ACTIVE</span>
                    @endif
                </div>
            
                <div class="card-body p-4 bg-white">
                    @if($groupedSeats->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-cpu fs-1 mb-3 opacity-25"></i>
                            <h6 class="text-uppercase fw-bold" style="font-size: 0.7rem;">[LOPA_MAP_MISSING]</h6>
                            <p class="small" style="font-size: 0.8rem;">Initialize geometry engine thresholds to generate maps.</p>
                        </div>
                    @else
                        <div class="d-flex flex-wrap justify-content-center gap-3 mb-4 p-3 bg-light rounded-1" style="font-size: 0.65rem;">
                            <div class="d-flex align-items-center gap-2"><span class="bg-danger rounded-1 shadow-sm" style="width: 12px; height: 12px;"></span> [F] FIRST</div>
                            <div class="d-flex align-items-center gap-2"><span class="bg-warning rounded-1 shadow-sm" style="width: 12px; height: 12px;"></span> [J] BUSINESS</div>
                            <div class="d-flex align-items-center gap-2"><span class="bg-primary rounded-1 shadow-sm" style="width: 12px; height: 12px;"></span> [Y] ECONOMY</div>
                            <div class="d-flex align-items-center gap-2 border-start ps-3"><span class="border border-2 border-secondary rounded-1" style="width: 12px; height: 12px;"></span> [VOID] RESTRAINED</div>
                        </div>
            
                        <div class="border p-5 shadow-inner bg-light rounded-2 overflow-auto" style="max-height: 600px;">
                            <div class="text-center text-muted fw-bold mb-4" style="font-size: 0.6rem; letter-spacing: 0.25em;">
                                <i class="bi bi-arrow-up"></i> COCKPIT BULKHEAD
                            </div>
                            
                            <div class="d-flex flex-column align-items-center gap-2">
                                @foreach($groupedSeats as $rowNum => $rowSeats)
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-muted fw-bold font-monospace" style="width: 40px; font-size: 0.8rem;">{{ sprintf('%02d', $rowNum) }}</span>
                                        
                                        @foreach($rowSeats->sortBy('column_letter') as $seat)
                                            @php
                                                $baseClass = "btn btn-sm d-flex align-items-center justify-content-center fw-bold rounded-1 border-0 shadow-sm";
                                                $isFirst = $seat->class === 'first';
                                                $isBiz = $seat->class === 'business';
                                                $isEcon = $seat->class === 'economy';

                                                $bgColor = $isFirst ? 'bg-danger text-white' : ($isBiz ? 'bg-warning text-dark' : 'bg-primary text-white');
                                                if (!$seat->is_active) $bgColor = 'bg-transparent border border-2 border-secondary text-secondary';
                                            @endphp
            
                                            @if($loop->iteration == (($loop->count / 2) + 1))
                                                <div class="px-3 text-muted" style="font-size: 0.6rem; letter-spacing: 0.1em;">AISLE</div>
                                            @endif
            
                                            <button type="button" 
                                                onclick="toggleSeatActive('{{ $airplane->id }}', '{{ $seat->id }}', this)"
                                                class="{{ $baseClass }} {{ $bgColor }}"
                                                style="width: 42px; height: 42px; font-size: 0.75rem;"
                                                data-bs-toggle="tooltip" data-bs-html="true"
                                                title="NODE: {{ $seat->seat_number }}<br>CLASS: {{ strtoupper($seat->class) }}">
                                                {{ $seat->column_letter }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="text-center text-muted fw-bold mt-5" style="font-size: 0.6rem; letter-spacing: 0.25em;">
                                AFT BULKHEAD <i class="bi bi-arrow-down"></i>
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
                telemetryAlert.className = "p-2 rounded border border-danger bg-danger-subtle text-danger-emphasis text-xs mb-4 shadow-xs";
            } else {
                calcStatusSpan.innerText = "VALID_COMPLIANT";
                telemetryAlert.className = "p-2 rounded border border-success bg-success-subtle text-xs mb-4 shadow-xs";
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