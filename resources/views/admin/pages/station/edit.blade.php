<div class="modal fade" id="editAirportModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-2 overflow-hidden bg-white">
            <div class="row g-0">
                
                <div class="col-md-4 bg-dark text-light p-4 d-flex flex-column justify-content-between border-end border-secondary">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <i class="bi bi-shield-lock-fill text-warning fs-5"></i>
                            <span class="font-monospace fw-bold text-muted text-uppercase tracking-widest" style="font-size: 0.65rem; letter-spacing: 0.12em;">Security Context</span>
                        </div>
                        <h5 class="fw-bold font-monospace text-uppercase text-light mb-2" style="font-size: 0.85rem; letter-spacing: 0.02em;">[NODE_MUTATION_ENG]</h5>
                        <p class="text-secondary font-monospace small mb-0" style="font-size: 0.725rem; line-height: 1.5; color: #8b949e !important;">
                            Altering localized master settings forcing immediate downstream schema updates to all structural line flight matrices, ATC sector offsets, and global network routing nodes upon commit.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-top border-secondary d-none d-md-block font-monospace">
                        <span class="text-muted d-block text-uppercase tracking-widest mb-1" style="font-size: 0.6rem; letter-spacing: 0.08em;">SYSTEMIC STATE</span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="spinner-grow spinner-grow-sm text-warning" style="width: 8px; height: 8px;" role="status"></span>
                            <small class="text-warning fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.05em;">Awaiting Verification</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="modal-header border-bottom border-light-subtle px-4 py-3 d-flex justify-content-between align-items-center bg-light">
                        <span class="text-uppercase tracking-widest fw-bold text-dark font-monospace" style="font-size: 0.7rem; letter-spacing: 0.08em;"><i class="bi bi-sliders2-vertical text-secondary me-1.5"></i> Update Node Registration Parameters</span>
                        <button type="button" class="btn-close shadow-none small" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.7rem;"></button>
                    </div>

                    <form id="editForm" method="POST" class="p-4 m-0 bg-white">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label text-xs fw-bold text-secondary text-uppercase font-monospace mb-1" style="font-size: 0.68rem;">Official Facility Callsign/Name</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0 text-muted border-light-subtle rounded-start-1"><i class="bi bi-building"></i></span>
                                <input type="text" name="name" id="edit_name" required class="form-control border-light-subtle font-monospace text-uppercase ps-2 rounded-end-1" style="font-size: 0.8rem; letter-spacing: 0.01em;">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-4">
                                <label class="form-label text-xs fw-bold text-secondary text-uppercase font-monospace mb-1" style="font-size: 0.68rem;">IATA Code Designation</label>
                                <input type="text" name="iata_code" id="edit_iata_code" required maxlength="3" class="form-control form-control-sm text-uppercase font-monospace bg-light border-secondary text-center fw-bold tracking-widest text-primary rounded-1" style="font-size: 0.85rem; padding: 5px;">
                            </div>
                            <div class="col-8">
                                <label class="form-label text-xs fw-bold text-secondary text-uppercase font-monospace mb-1" style="font-size: 0.68rem;">Operational Timezone Boundary Offset</label>
                                <select name="timezone" id="edit_timezone" required class="form-select form-select-sm border-light-subtle font-monospace rounded-1" style="font-size: 0.775rem; height: 32px;">
                                    @foreach($timezones as $tz)
                                        <option value="{{ $tz }}">{{ $tz }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded-1 border border-light-subtle mb-4">
                            <span class="d-block text-uppercase text-muted fw-bold font-monospace mb-2.5" style="font-size: 0.625rem; letter-spacing: 0.08em;"><i class="bi bi-geo-alt-fill text-secondary"></i> Geographic Settlement Localization References</span>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="text" name="city" id="edit_city" required placeholder="Base City Terminal" class="form-control form-control-sm bg-white font-monospace rounded-1" style="font-size: 0.775rem;">
                                </div>
                                <div class="col-6">
                                    <input type="text" name="country" id="edit_country" required placeholder="Country Region Jurisdiction" class="form-control form-control-sm bg-white font-monospace rounded-1" style="font-size: 0.775rem;">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end align-items-center gap-2 pt-2 border-top border-light-subtle">
                            <button type="button" class="btn btn-link link-secondary text-decoration-none font-monospace text-uppercase fw-bold p-1 text-xs" style="letter-spacing: 0.02em;" data-bs-dismiss="modal">Abort Changes</button>
                            <button type="submit" class="btn btn-dark btn-sm rounded-1 px-4 font-monospace text-uppercase fw-bold text-xs shadow-xs py-2" style="letter-spacing: 0.05em;">
                                <i class="bi bi-arrow-clockwise me-1.5 small text-warning"></i> Commit Core Mutations [F10]
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
.text-xs { font-size: 0.725rem !important; }
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.modal-content { border-radius: 4px !important; }
input:focus, select:focus {
    border-color: #212529 !important;
    box-shadow: none !important;
}
</style>