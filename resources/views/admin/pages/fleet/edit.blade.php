<div class="modal fade" id="editfleetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square"></i> Edit Fleet Asset
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="row g-0">
                <div class="col-md-4 bg-dark p-4 d-flex flex-column border-end border-secondary">
                    <h6 class="text-uppercase text-secondary fw-bold small mb-3">
                        <i class="bi bi-shield-exclamation me-1"></i> Registry Update
                    </h6>
                    <p class="text-white-50 small mb-0" style="line-height: 1.5;">
                        Updating hull registration and capacity parameters will affect all linked schedules and active dispatch metrics.
                    </p>
                    <div class="mt-auto pt-4 text-warning small">
                        <i class="bi bi-info-circle"></i> Requires Verification
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <form id="editForm" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <h6 class="text-uppercase text-muted fw-bold small mb-3">Airframe Telemetry</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-5">
                                <label class="form-label small fw-semibold text-secondary">Tail Registration</label>
                                <input type="text" name="tail_number" id="edit_tail_number" class="form-control form-control-sm text-uppercase" required>
                            </div>
                            <div class="col-7">
                                <label class="form-label small fw-semibold text-secondary">Airframe Model</label>
                                <input type="text" name="model" id="edit_model" class="form-control form-control-sm text-uppercase" required>
                            </div>
                        </div>

                        <h6 class="text-uppercase text-muted fw-bold small mb-3">Deployment Parameters</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Payload Limit (PAX)</label>
                                <input type="number" name="total_capacity" id="edit_total_capacity" class="form-control form-control-sm" min="1" max="1000" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Operational Status</label>
                                <select name="status" id="edit_status" class="form-select form-select-sm">
                                    <option value="active">Active Service</option>
                                    <option value="maintenance">Maintenance</option>
                                    <option value="retired">Decommissioned</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <button type="button" class="btn btn-outline-secondary px-3 btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-dark btn-sm px-4">
                                <i class="bi bi-save me-1"></i> Update Record
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>