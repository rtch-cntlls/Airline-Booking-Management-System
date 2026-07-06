<div class="modal fade" id="editfleetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden rounded-4">
            <div class="modal-header border-0 pb-0 pt-4 px-4 mb-2">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                    <span class="p-2 bg-info bg-opacity-10 text-info rounded-3 me-2">
                        <i class="bi bi-sliders"></i>
                    </span>
                    Modify Airframe Configuration
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 d-none d-md-block p-4" style="background: linear-gradient(135deg, #2fa8d0 0%, #1c7a9b 100%);">
                        <div class="text-white">
                            <h6 class="text-uppercase fw-bold opacity-75 small">Active Update</h6>
                            <p class="small opacity-90 mt-3">You are currently modifying the technical configuration of an existing fleet asset.</p>
                            <img src="https://images.unsplash.com/photo-1542296332-2e4473faf563?q=80&w=400&auto=format&fit=crop" 
                                 class="img-fluid rounded-3 mt-4 shadow-sm" alt="Aircraft">
                        </div>
                    </div>

                    <div class="col-md-8 p-4">
                        <form id="editForm" action="" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Tail Registration (Immutable)</label>
                                <input type="text" id="edit_tail_number" class="form-control bg-light text-secondary border-0" disabled>
                                <small class="text-muted d-block mt-1">Registration cannot be modified after commissioning.</small>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-muted">Airframe Model</label>
                                    <input type="text" name="model" id="edit_model" class="form-control border-slate-200" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Payload Capacity (PAX)</label>
                                <input type="number" name="total_capacity" id="edit_total_capacity" class="form-control border-slate-200" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">Operational State</label>
                                <select name="status" id="edit_status" class="form-select border-slate-200">
                                    <option value="active">Active Service</option>
                                    <option value="maintenance">Grounded Maintenance</option>
                                    <option value="retired">Decommissioned</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                                <button type="button" class="btn btn-dark px-4" data-bs-dismiss="modal">Abort</button>
                                <button type="submit" class="btn text-white px-4" style="background-color: #2fa8d0;">Commit Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>