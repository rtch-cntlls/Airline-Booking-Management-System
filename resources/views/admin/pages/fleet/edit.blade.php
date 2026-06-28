<div class="modal fade" id="editfleetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 720px;">
        <div class="modal-content border border-secondary shadow-lg overflow-hidden rounded-2 bg-white">
            <form id="editForm" method="POST" class="m-0">
                @csrf
                @method('PUT')
                <div class="d-flex flex-column flex-md-row">
                    
                    <div class="p-4 bg-dark text-light border-end border-secondary d-flex flex-column justify-content-between" style="width: 100%; max-width: 250px; min-width: 230px;">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-shield-exclamation text-warning fs-5"></i>
                                <span class="font-monospace fw-bold text-uppercase tracking-wider text-muted" style="font-size: 0.65rem;">Security Clearances</span>
                            </div>
                            <h5 class="fw-bold text-white mb-2 font-monospace text-uppercase tracking-tight" style="font-size: 0.85rem;">Hull Override Matrix</h5>
                            <p class="text-secondary mb-0 font-monospace" style="font-size: 0.7rem; line-height: 1.5; color: #8b949e !important;">
                                ATTENTION: Committing changes to dynamic hull registries modifies dependent schedule instances, live flight dispatch weights, and active LOPA node structures across active networks instantly.
                            </p>
                        </div>
                        
                        <div class="pt-4 border-top border-secondary d-none d-md-block font-monospace">
                            <span class="d-block text-uppercase text-muted fw-bold tracking-widest mb-2" style="font-size: 0.6rem;">OPERATIONAL LOG</span>
                            <div class="d-flex flex-column gap-1.5 text-secondary" style="font-size: 0.65rem;">
                                <div class="d-flex align-items-center gap-1.5 text-warning">
                                    <span class="p-1 bg-warning rounded-circle animate-pulse"></span>
                                    <span>[LIVE_IMPACT_WARNING]</span>
                                </div>
                                <div class="text-muted">ID: AUTH_NODE_SECURE</div>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between bg-white">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-uppercase text-muted font-monospace fw-bold tracking-widest" style="font-size: 0.65rem;">[TERMINAL::ASSET_RECONFIG_FIELD]</span>
                            <button type="button" class="btn-close shadow-none p-1" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.65rem;"></button>
                        </div>

                        <div class="d-flex flex-column gap-3 mb-4">
                    
                            <div class="p-3 bg-light rounded border border-light-subtle">
                                <span class="d-block text-uppercase text-muted font-monospace fw-bold mb-2" style="font-size: 0.6rem; letter-spacing: 0.05em;"><i class="bi bi-upc-scan"></i> Airframe Telemetry Identifiers</span>
                                <div class="row g-2">
                                    <div class="col-12 col-sm-5">
                                        <label class="form-label text-secondary font-monospace fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tail Registration</label>
                                        <input type="text" name="tail_number" id="edit_tail_number" required class="form-control form-control-sm text-uppercase font-monospace border-light-subtle shadow-none bg-white py-1.5 rounded-1" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                    </div>
                                    <div class="col-12 col-sm-7">
                                        <label class="form-label text-secondary font-monospace fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">IATA/ICAO Airframe Model Class</label>
                                        <input type="text" name="model" id="edit_model" required class="form-control form-control-sm text-uppercase font-monospace border-light-subtle shadow-none bg-white py-1.5 rounded-1" style="font-size: 0.75rem;">
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 bg-light rounded border border-light-subtle">
                                <span class="d-block text-uppercase text-muted font-monospace fw-bold mb-2" style="font-size: 0.6rem; letter-spacing: 0.05em;"><i class="bi bi-capslock-fill"></i> Capacity & Deployment parameters</span>
                                <div class="row g-2">
                                    <div class="col-12 col-sm-6">
                                        <label class="form-label text-secondary font-monospace fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Certified Hull Payload Limit</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="total_capacity" id="edit_total_capacity" required min="1" max="1000" class="form-control font-monospace border-light-subtle shadow-none bg-white py-1.5 rounded-start-1" style="font-size: 0.75rem;">
                                            <span class="input-group-text bg-white border-light-subtle text-muted font-monospace px-2" style="font-size: 0.68rem;">MAX PAX</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <label class="form-label text-secondary font-monospace fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Line Operations Status</label>
                                        <select name="status" id="edit_status" class="form-select form-select-sm font-monospace border-light-subtle shadow-none bg-white py-1.5 rounded-1" style="font-size: 0.75rem;">
                                            <option value="active">Active Service [SYS_OK]</option>
                                            <option value="maintenance">Maintenance / AOG [STAGED]</option>
                                            <option value="retired">Decommissioned [RESTRICTED]</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="d-flex gap-2 justify-content-end border-top border-light-subtle pt-3">
                            <button type="button" class="btn btn-link link-secondary text-decoration-none font-monospace text-uppercase fw-bold btn-sm px-3" style="font-size: 0.7rem; letter-spacing: 0.05em;" data-bs-dismiss="modal">Abort</button>
                            <button type="submit" class="btn btn-dark btn-sm px-4 font-monospace text-uppercase fw-bold rounded-1 shadow-xs" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                                [F10] Commit Parameter Override
                            </button>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
@keyframes pulseGlow {
    0% { opacity: 0.3; transform: scale(0.95); }
    50% { opacity: 1; transform: scale(1.05); }
    100% { opacity: 0.3; transform: scale(0.95); }
}
.animate-pulse {
    animation: pulseGlow 2s infinite ease-in-out;
    box-shadow: 0 0 8px #ffc107;
}
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
</style>