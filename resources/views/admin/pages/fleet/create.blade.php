<div class="modal fade" id="addfleetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 720px;">
        <div class="modal-content border-secondary-subtle shadow-lg overflow-hidden rounded-2 bg-white border">
            <form action="{{ route('admin.fleet.store') }}" method="POST" class="m-0">
                @csrf
                <div class="d-flex flex-column flex-md-row">
        
                    <div class="p-4 bg-dark text-light border-end border-secondary d-flex flex-column justify-content-between font-monospace" style="width: 100%; max-width: 250px; min-width: 230px; background-color: #0d1117 !important;">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom border-secondary">
                                <i class="bi bi-cpu-fill text-primary fs-5"></i>
                                <span class="fw-bold tracking-wider text-uppercase" style="font-size: 0.75rem; color: #c9d1d9;">REG_INTERFACE</span>
                            </div>
                            <h5 class="fw-bold text-white mb-2 tracking-tight text-uppercase" style="font-size: 0.85rem; letter-spacing: 0.02em;">Asset Matrix Registry</h5>
                            <p class="text-muted mb-0" style="font-size: 0.7rem; line-height: 1.5; color: #8b949e !important;">
                                Initialize a physical tail profile within core line operations. All entries must align with certified airframe structural type classifications and maximum layout of accommodation (LOPA) boundaries.
                            </p>
                        </div>
                        
                        <div class="pt-3 border-top border-secondary d-none d-md-block">
                            <span class="d-block text-uppercase text-muted fw-bold tracking-widest mb-1.5" style="font-size: 0.58rem; color: #8b949e !important;">Systemic Integrity Link</span>
                            <div class="d-flex align-items-center gap-2 text-success" style="font-size: 0.7rem;">
                                <span class="spinner-grow spinner-grow-sm text-success" style="width: 6px; height: 6px;" role="status"></span>
                                <span class="fw-bold">[SYS_LINK_SECURE]</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between bg-white">
       
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-light-subtle">
                            <span class="text-uppercase text-secondary font-monospace fw-bold tracking-wider" style="font-size: 0.68rem;">Data Input Constraints</span>
                            <button type="button" class="btn-close shadow-none p-1 font-monospace" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.6rem;"></button>
                        </div>

                        <div class="d-flex flex-column gap-3 mb-4">
                    
                            <div class="p-3 bg-light rounded-1 border border-light-subtle">
                                <div class="row g-2">
                                    <div class="col-12 col-sm-5">
                                        <label class="form-label text-secondary font-monospace text-uppercase fw-bold mb-1" style="font-size: 0.68rem;">Registration Tail-Sign</label>
                                        <input type="text" name="tail_number" required placeholder="N737AA" class="form-control form-control-sm text-uppercase font-monospace border-secondary-subtle rounded-1 bg-white py-1.5 shadow-xs" style="font-size: 0.775rem; letter-spacing: 0.05em;">
                                    </div>
                                    <div class="col-12 col-sm-7">
                                        <label class="form-label text-secondary font-monospace text-uppercase fw-bold mb-1" style="font-size: 0.68rem;">Airframe Model Engine Profile</label>
                                        <input type="text" name="model" required placeholder="BOEING 737-MAX 8" class="form-control form-control-sm text-uppercase font-monospace border-secondary-subtle rounded-1 bg-white py-1.5 shadow-xs" style="font-size: 0.775rem;">
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 bg-light rounded-1 border border-light-subtle">
                                <div class="row g-2">
                                    <div class="col-12 col-sm-6">
                                        <label class="form-label text-secondary font-monospace text-uppercase fw-bold mb-1" style="font-size: 0.68rem;">Hull Payload Ceiling</label>
                                        <div class="input-group input-group-sm shadow-xs rounded-1 overflow-hidden">
                                            <input type="number" name="total_capacity" required min="1" max="1000" placeholder="180" class="form-control font-monospace border-secondary-subtle bg-white py-1.5" style="font-size: 0.775rem;">
                                            <span class="input-group-text bg-dark text-light border-secondary font-monospace px-2.5 text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.05em;">MAX_PAX</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <label class="form-label text-secondary font-monospace text-uppercase fw-bold mb-1" style="font-size: 0.68rem;">Operational Allocation Status</label>
                                        <select name="status" class="form-select form-select-sm font-monospace border-secondary-subtle rounded-1 bg-white py-1.5 shadow-xs text-uppercase fw-bold text-dark" style="font-size: 0.75rem;">
                                            <option value="active" class="fw-bold">[SYS_ACTIVE] ACTIVE SERVICE</option>
                                            <option value="maintenance" class="fw-bold text-danger">[SYS_AOG] LINE MAINTENANCE</option>
                                            <option value="retired" class="fw-bold text-muted">[SYS_RETIRED] DECOMMISSIONED</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="d-flex gap-2 justify-content-end border-top border-light-subtle pt-3 font-monospace">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3 fw-bold text-uppercase rounded-1 tracking-wide" style="font-size: 0.7rem;" data-bs-dismiss="modal">Abort</button>
                            <button type="submit" class="btn btn-dark btn-sm px-4 fw-bold text-uppercase rounded-1 tracking-wide shadow-xs" style="font-size: 0.7rem;">
                                <i class="bi bi-save-fill me-1"></i> Commit Node Matrix
                            </button>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.border-secondary-subtle { border-color: #d0d7de !important; }
input:focus, select:focus {
    border-color: #212529 !important;
    box-shadow: 0 0 0 1px #212529 !important;
}
</style>