<div class="modal fade" id="createRouteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm rounded-2 overflow-hidden">
            <div class="modal-header bg-dark text-white px-4 py-2.5 d-flex justify-content-between align-items-center">
                <h5 class="modal-title font-monospace fw-bold text-uppercase d-flex align-items-center gap-2" style="font-size: 0.8rem; letter-spacing: 0.05em;">
                    <i class="bi bi-diagram-3-fill text-secondary"></i> Air Network Sector Mapping Engine
                </h5>
                <span class="text-xs text-muted font-monospace d-none d-sm-inline">SYS_REGISTRY_MODE // ATOM_V2</span>
            </div>

            <form action="{{ route('admin.routing.store') }}" method="POST" id="sectorMappingForm">
                @csrf
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-md-6 border-end border-secondary-subtle p-4 bg-white">
                            <span class="text-uppercase fw-bold text-muted d-block font-monospace mb-3" style="font-size: 0.65rem; letter-spacing: 0.08em;">
                                [01] Sector Node Coordinates
                            </span>
                            
                            <div class="mb-4">
                                <label class="form-label text-xs fw-bold text-dark text-uppercase font-monospace mb-1.5">Origin Node (DEP)</label>
                                <div class="d-flex flex-wrap gap-1.5 node-selector-grid">
                                    @foreach($airports as $ap)
                                        <input type="radio" class="btn-check" name="departure_airport_id" id="dep_{{ $ap->id }}" value="{{ $ap->id }}" required>
                                        <label class="btn btn-sm btn-outline-dark font-monospace text-xs px-2.5 py-1 text-uppercase fw-bold" for="dep_{{ $ap->id }}">
                                            {{ $ap->iata_code }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="mb-0">
                                <label class="form-label text-xs fw-bold text-dark text-uppercase font-monospace mb-1.5">Destination Node (ARR)</label>
                                <div class="d-flex flex-wrap gap-1.5 node-selector-grid">
                                    @foreach($airports as $ap)
                                        <input type="radio" class="btn-check" name="arrival_airport_id" id="arr_{{ $ap->id }}" value="{{ $ap->id }}" required>
                                        <label class="btn btn-sm btn-outline-dark font-monospace text-xs px-2.5 py-1 text-uppercase fw-bold" for="arr_{{ $ap->id }}">
                                            {{ $ap->iata_code }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 p-4 bg-light">
                            <span class="text-uppercase fw-bold text-muted d-block font-monospace mb-3" style="font-size: 0.65rem; letter-spacing: 0.08em;">
                                [02] Flight Specification Parameters
                            </span>
                            
                            <div class="mb-3">
                                <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Baseline Economic Yield</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-dark text-light border-dark font-monospace fw-bold text-xs">PHP ₱</span>
                                    <input type="number" name="base_price" step="0.01" class="form-control border-light-subtle font-monospace text-end fw-bold" placeholder="0.00" required>
                                </div>
                                <div class="text-muted font-monospace mt-1" style="font-size: 0.65rem;">Static rate framework baseline before dynamic indexation adjustment rules.</div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="text-xs fw-bold text-secondary text-uppercase d-block mb-1">Sector Distance</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="distance_miles" class="form-control border-light-subtle font-monospace text-end" placeholder="0" required>
                                        <span class="input-group-text bg-white font-monospace text-muted text-xs" style="font-size:0.65rem;">nm</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="text-xs fw-bold text-secondary text-uppercase d-block mb-1">Target Block Time</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="estimated_duration_minutes" class="form-control border-light-subtle font-monospace text-end" placeholder="0" required>
                                        <span class="input-group-text bg-white font-monospace text-muted text-xs" style="font-size:0.65rem;">mins</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 p-3 bg-white border rounded border-secondary-subtle font-monospace">
                                <span class="text-dark d-block mb-1 fw-bold text-xs text-uppercase">[LOGISTICAL_VERIFICATION]</span>
                                <p class="mb-0 text-muted small" style="font-size: 0.7rem; line-height: 1.4;">Upon execution, sector endpoints become global assets across scheduling engines, availability matrix tables, and dynamic revenue configurations.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer bg-white px-4 py-2.5 border-top border-light-subtle d-flex justify-content-between align-items-center">
                    <button type="button" class="btn btn-sm btn-link text-secondary font-monospace text-decoration-none text-xs text-uppercase fw-bold" data-bs-dismiss="modal">[ESC] ABORT</button>
                    <button type="submit" class="btn btn-dark btn-sm px-4 font-monospace text-uppercase fw-bold text-xs tracking-wide shadow-xs py-2">
                        <i class="bi bi-terminal-plus me-1.5 text-secondary"></i> Commit Sector to Core Network [F10]
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.text-xs { font-size: 0.725rem !important; }
.shadow-sm { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1) !important; }
.node-selector-grid label {
    border-color: #dee2e6;
    color: #212529;
    font-size: 0.68rem !important;
    letter-spacing: 0.05em;
    min-width: 52px;
    text-align: center;
}
.node-selector-grid .btn-check:checked + label {
    background-color: #212529 !important;
    border-color: #212529 !important;
    color: #ffffff !important;
}
.node-selector-grid label:hover {
    background-color: #f8f9fa;
    border-color: #212529;
}
</style>