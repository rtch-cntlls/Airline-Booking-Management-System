<div class="modal fade" id="addAirportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden bg-white">
            <div class="row g-0">
                
                <div class="col-md-4 bg-light border-end border-light-subtle p-4 d-flex flex-column justify-content-between">
                    <div>
                        <img src="../images/logo.png" alt="logo" width="50" class="mb-3">
                        <h5 class="fw-semibold text-dark mb-1" style="font-size: 0.95rem;">Hub Provisioning</h5>
                        <p class="text-secondary small mb-0" style="font-size: 0.775rem; line-height: 1.4;">
                            Initialize a new global entry station point. Ensure all spatial coordinates, operational time zones, and standardized IATA indicators align with international routing metrics.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-top border-light-subtle d-none d-md-block">
                        <span class="text-muted d-block font-monospace uppercase text-tracking" style="font-size: 0.65rem; letter-spacing: 0.05em;">SYSTEM ALLOCATION</span>
                        <small class="text-secondary" style="font-size: 0.725rem;">Status: Pending Commit</small>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="modal-header border-0 px-4 pt-4 pb-2 d-flex justify-content-between align-items-center bg-white">
                        <span class="text-uppercase tracking-wider fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.03em;">Registry Parameters</span>
                        <button type="button" class="btn-close shadow-none small" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.75rem;"></button>
                    </div>

                    <form action="{{ route('admin.station.store') }}" method="POST" class="px-4 pb-4 m-0">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-medium mb-1" style="font-size: 0.8rem;">Airport Name</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-building"></i></span>
                                <input type="text" name="name" required placeholder="Los Angeles International Airport" class="form-control border-start-0 ps-1" style="font-size: 0.825rem; py: 1.5;">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-4">
                                <label class="form-label text-secondary fw-medium mb-1" style="font-size: 0.8rem;">IATA Code</label>
                                <input type="text" name="iata_code" required maxlength="3" placeholder="LAX" class="form-control form-control-sm text-uppercase font-monospace bg-light-subtle border-light-subtle fw-bold tracking-wider text-primary" style="font-size: 0.85rem; padding: 6px;">
                            </div>
                            <div class="col-8">
                                <label class="form-label text-secondary fw-medium mb-1" style="font-size: 0.8rem;">Operational Timezone</label>
                                <select name="timezone" required class="form-select form-select-sm" style="font-size: 0.825rem; height: 33px;">
                                    @foreach($timezones as $tz)
                                        <option value="{{ $tz }}" {{ $tz === 'UTC' ? 'selected' : '' }}>{{ $tz }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded-2 border border-light-subtle mb-4">
                            <span class="d-block text-uppercase text-muted fw-semibold font-monospace mb-2" style="font-size: 0.65rem; letter-spacing: 0.02em;">Geographic Settlement</span>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="text" name="city" required placeholder="City / Settlement" class="form-control form-control-sm bg-white text-sm" style="font-size: 0.825rem;">
                                </div>
                                <div class="col-6">
                                    <input type="text" name="country" required placeholder="Country Region" class="form-control form-control-sm bg-white text-sm" style="font-size: 0.825rem;">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end align-items-center gap-2 pt-2">
                            <button type="button" class="btn btn-link link-secondary text-decoration-none small fw-medium px-2 py-1" style="font-size: 0.8rem;" data-bs-dismiss="modal">Discard</button>
                            <button type="submit" class="btn btn-dark btn-sm rounded-2 px-4 fw-medium" style="font-size: 0.8rem; letter-spacing: 0.01em;">
                                <i class="bi bi-hdd-network me-1.5 small"></i> Commit Hub Record
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>