<div class="modal fade" id="addfleetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white border-0">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="bi bi-airplane-engines"></i> Register New Asset
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="row g-0">
                <div class="col-md-4 bg-dark p-4 d-flex flex-column border-end border-secondary">
                    <h6 class="text-uppercase text-secondary fw-bold small mb-3">
                        <i class="bi bi-info-circle me-1"></i> Fleet Provisioning
                    </h6>
                    <p class="text-white small mb-0">
                        Add a new aircraft to the operational fleet. Ensure structural details and seating capacity are accurately mapped to maintain flight logs.
                    </p>
                    <div class="mt-auto pt-4 text-primary small">
                        <i class="bi bi-shield-check"></i> System Integrated
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <form action="{{ route('admin.fleet.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Tail Number</label>
                                <input type="text" name="tail_number" class="form-control form-control-sm text-uppercase" placeholder="e.g., N737AA" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Payload Capacity</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="total_capacity" class="form-control" placeholder="180" required>
                                    <span class="input-group-text bg-light text-muted">PAX</span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Aircraft Model</label>
                            <input type="text" name="model" class="form-control form-control-sm" placeholder="e.g., Boeing 737-MAX 8" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Operational Status</label>
                            <select name="status" class="form-select form-select-sm" required>
                                <option value="active">Active Service</option>
                                <option value="maintenance">Line Maintenance</option>
                                <option value="retired">Decommissioned</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <button type="button" class="btn btn-secondary px-3 btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-dark btn-sm px-4">
                                <i class="bi bi-check2-circle me-1"></i> Register Asset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>