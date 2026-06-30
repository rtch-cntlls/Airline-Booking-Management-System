<div class="modal fade" id="addAirportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white border-0">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="bi bi-airplane-engines"></i> Add New Airport
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="row g-0">
                <div class="col-md-4 bg-dark p-4 d-flex flex-column border-end">
                    <h6 class="text-uppercase text-secondary fw-bold small mb-3">
                        <i class="bi bi-info-circle me-1"></i> Provisioning
                    </h6>
                    <p class="text-white small mb-0">
                        Add a new airport to your network. Please ensure the IATA code and location details are accurate to maintain system integrity.
                    </p>
                    <div class="mt-auto pt-4 text-primary small">
                        <i class="bi bi-shield-check"></i> Verified Entry
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <form action="{{ route('admin.station.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Airport Name</label>
                            <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g., Kingsford Smith International" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-4">
                                <label class="form-label small fw-semibold text-secondary">IATA Code</label>
                                <input type="text" name="iata_code" class="form-control form-control-sm text-uppercase" placeholder="SYD" maxlength="3" required>
                            </div>
                            <div class="col-8">
                                <label class="form-label small fw-semibold text-secondary">Timezone</label>
                                <select name="timezone" class="form-select" required>
                                    @foreach($timezones as $tz)
                                        <option value="{{ $tz }}" {{ $tz === 'UTC' ? 'selected' : '' }}>{{ $tz }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">City</label>
                                <input type="text" name="city" class="form-control form-control-sm" placeholder="City name" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Country</label>
                                <input type="text" name="country" class="form-control form-control-sm" placeholder="Country" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <button type="button" class="btn btn-dark px-3 btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-custom btn-sm px-4">
                                <i class="bi bi-plus-circle me-1"></i> Add Airport
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>