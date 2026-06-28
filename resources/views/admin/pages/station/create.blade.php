<div class="modal fade" id="addAirportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm rounded-2 overflow-hidden bg-white">
            <div class="row g-0">
                
                <div class="col-md-4 bg-dark text-light p-4 d-flex flex-column justify-content-between border-end border-secondary">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <div class="p-2 bg-secondary bg-opacity-20 text-primary rounded-1 border border-secondary border-opacity-30">
                                <i class="bi bi-broadcast-pin fs-5"></i>
                            </div>
                            <div>
                                <span class="d-block text-muted font-monospace text-uppercase" style="font-size: 0.6rem; letter-spacing: 0.05em;">NETWORK OVERLAY</span>
                                <h5 class="fw-bold mb-0 font-monospace text-uppercase" style="font-size: 0.85rem; tracking-tight: -0.02em;">HUB PROVISIONING</h5>
                            </div>
                        </div>
                        <p class="text-secondary font-monospace small mb-0" style="font-size: 0.725rem; line-height: 1.5; color: #8b949e !important;">
                            Initialize a new global network entry node. Ensure all geospatial coordinates, temporal operating baselines, and certified IATA tracking standards match international scheduling interfaces.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-top border-secondary border-opacity-40 d-none d-md-block">
                        <span class="text-muted d-block font-monospace text-uppercase" style="font-size: 0.6rem; letter-spacing: 0.08em;">SYSTEMIC ALLOCATION</span>
                        <small class="text-warning font-monospace fw-bold" style="font-size: 0.7rem;">[NODE_STATUS: STAGED]</small>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="modal-header border-bottom border-light-subtle px-4 py-3 d-flex justify-content-between align-items-center bg-light">
                        <span class="text-uppercase font-monospace fw-bold text-muted" style="font-size: 0.68rem; letter-spacing: 0.05em;">DATA INPUT MATRIX: TELEMETRY_01</span>
                        <button type="button" class="btn-close shadow-none small" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.7rem;"></button>
                    </div>

                    <form action="{{ route('admin.station.store') }}" method="POST" class="px-4 py-4 m-0 bg-white">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label text-xs fw-bold text-secondary text-uppercase font-monospace mb-1" style="font-size: 0.68rem;">Hub Designation Name</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0 text-muted border-light-subtle font-monospace text-xs">NAME:</span>
                                <input type="text" name="name" required placeholder="e.g., KINGSFORD SMITH INTERNATIONAL" class="form-control border-start-0 ps-1 font-monospace text-uppercase rounded-end-1 border-light-subtle" style="font-size: 0.8rem; letter-spacing: 0.02em;">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-4">
                                <label class="form-label text-xs fw-bold text-secondary text-uppercase font-monospace mb-1" style="font-size: 0.68rem;">IATA Identifier</label>
                                <input type="text" name="iata_code" required maxlength="3" placeholder="SYD" class="form-control form-control-sm text-uppercase font-monospace bg-light-subtle border-secondary fw-bold tracking-widest text-primary rounded-1" style="font-size: 0.875rem; padding: 5px 10px;">
                            </div>
                            <div class="col-8">
                                <label class="form-label text-xs fw-bold text-secondary text-uppercase font-monospace mb-1" style="font-size: 0.68rem;">Temporal Operating Matrix (Timezone)</label>
                                <select name="timezone" required class="form-select form-select-sm border-light-subtle font-monospace rounded-1" style="font-size: 0.8rem; height: 32px;">
                                    @foreach($timezones as $tz)
                                        <option value="{{ $tz }}" {{ $tz === 'UTC' ? 'selected' : '' }}>{{ $tz }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded-1 border border-light-subtle mb-4">
                            <span class="d-block text-uppercase text-muted fw-bold font-monospace mb-2.5" style="font-size: 0.625rem; letter-spacing: 0.06em;"><i class="bi bi-geo-alt-fill me-1"></i> Geospatial Coordinates Settlement</span>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="text" name="city" required placeholder="TERMINAL CITY (e.g., SYDNEY)" class="form-control form-control-sm bg-white font-monospace text-uppercase rounded-1 border-light-subtle" style="font-size: 0.775rem;">
                                </div>
                                <div class="col-6">
                                    <input type="text" name="country" required placeholder="COUNTRY REGION (e.g., AUSTRALIA)" class="form-control form-control-sm bg-white font-monospace text-uppercase rounded-1 border-light-subtle" style="font-size: 0.775rem;">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end align-items-center gap-2 pt-2 border-top border-light-subtle">
                            <button type="button" class="btn btn-link link-secondary text-decoration-none font-monospace text-uppercase fw-bold p-1 px-2" style="font-size: 0.725rem; letter-spacing: 0.03em;" data-bs-dismiss="modal">Abort</button>
                            <button type="submit" class="btn btn-dark btn-sm rounded-1 px-4 font-monospace text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                <i class="bi bi-hdd-network-fill me-1.5 small"></i> Commit Hub Record [ENTER]
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
.text-xs { font-size: 0.75rem !important; }
</style>