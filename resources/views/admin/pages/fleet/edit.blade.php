<div class="modal fade" id="editfleetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 680px;">
        <div class="modal-content border-0 shadow-lg overflow-hidden rounded-4 bg-white">
            <form id="editForm" method="POST" class="m-0">
                @csrf
                @method('PUT')
                <div class="d-flex flex-column flex-md-row">
                    
                    <div class="p-4 bg-light border-end border-light-subtle d-flex flex-column justify-content-between" style="width: 100%; max-width: 240px; min-width: 220px;">
                        <div>
                            <img src="../images/logo.png" alt="logo" width="50" class="mb-3">
                            <h5 class="fw-bold text-dark mb-1 tracking-tight" style="font-size: 0.95rem;">Asset Configuration</h5>
                            <p class="text-secondary mb-0" style="font-size: 0.775rem; line-height: 1.4;">
                                Modifying dynamic fleet profiles will immediately alter dependent scheduling instances and systemic seat allocations across live networks.
                            </p>
                        </div>
                        
                        <div class="pt-4 border-top border-light-subtle d-none d-md-block">
                            <span class="d-block text-uppercase text-muted fw-bold tracking-wider mb-2" style="font-size: 0.65rem;">Revision Rule</span>
                            <div class="d-flex align-items-center gap-2 text-secondary" style="font-size: 0.75rem;">
                                <span class="p-1 bg-warning rounded-circle animate-pulse"></span>
                                <span>Edits impact live scheduling</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between bg-white">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-uppercase text-secondary fw-bold tracking-wider" style="font-size: 0.7rem;">Update Registry</span>
                            <button type="button" class="btn-close shadow-none p-1" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.65rem;"></button>
                        </div>

                        <div class="d-flex flex-column gap-3 mb-4">
                    
                            <div class="p-3 bg-light-subtle border border-light-subtle rounded-3">
                                <div class="row g-2">
                                    <div class="col-12 col-sm-5">
                                        <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem;">Tail Registration</label>
                                        <input type="text" name="tail_number" id="edit_tail_number" required class="form-control form-control-sm text-uppercase font-monospace border-light-subtle focus-ring shadow-none bg-white py-1.5" style="font-size: 0.8rem; letter-spacing: 0.05em;">
                                    </div>
                                    <div class="col-12 col-sm-7">
                                        <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem;">Aircraft Model Profile</label>
                                        <input type="text" name="model" id="edit_model" required class="form-control form-control-sm text-uppercase border-light-subtle focus-ring shadow-none bg-white py-1.5" style="font-size: 0.8rem;">
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 bg-light-subtle border border-light-subtle rounded-3">
                                <div class="row g-2">
                                    <div class="col-12 col-sm-6">
                                        <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem;">Certified Capacity</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="total_capacity" id="edit_total_capacity" required min="1" max="1000" class="form-control border-light-subtle shadow-none bg-white py-1.5" style="font-size: 0.8rem;">
                                            <span class="input-group-text bg-white border-light-subtle text-muted px-2" style="font-size: 0.75rem;">pax</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <label class="form-label text-secondary fw-semibold mb-1" style="font-size: 0.75rem;">Deployment Status</label>
                                        <select name="status" id="edit_status" class="form-select form-select-sm border-light-subtle shadow-none bg-white py-1.5" style="font-size: 0.8rem;">
                                            <option value="active">Active Service</option>
                                            <option value="maintenance">Maintenance / AOG</option>
                                            <option value="retired">Decommissioned</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="d-flex gap-2 justify-content-end border-top border-light-subtle pt-3">
                            <button type="button" class="btn btn-link link-secondary text-decoration-none btn-sm px-3 fw-medium" style="font-size: 0.775rem;" data-bs-dismiss="modal">Discard</button>
                            <button type="submit" class="btn btn-dark btn-sm px-4 fw-medium rounded-2 shadow-sm" style="font-size: 0.775rem;">Save Changes</button>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>