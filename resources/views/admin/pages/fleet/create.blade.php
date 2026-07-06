<div class="modal fade" id="addfleetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden rounded-4">
            <div class="modal-header border-0 pb-0 pt-4 px-4 mb-2">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center">
                    <span class="p-2 bg-info bg-opacity-10 text-info rounded-3 me-2">
                        <i class="bi bi-airplane-engines-fill"></i>
                    </span>
                    Commission New Airframe
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-4 d-none d-md-block p-4" style="background: linear-gradient(135deg, #2fa8d0 0%, #1c7a9b 100%);">
                        <div class="text-white">
                            <h6 class="text-uppercase fw-bold opacity-75 small">Provisioning</h6>
                            <p class="small opacity-90 mt-3">Register a new asset into the master fleet matrix. Ensure all technical identifiers are accurate.</p>
                            <img src="https://images.unsplash.com/photo-1569154941061-e231b4725ef1?q=80&w=400&auto=format&fit=crop" 
                                 class="img-fluid rounded-3 mt-4 shadow-sm" alt="Aircraft">
                        </div>
                    </div>

                    <div class="col-md-8 p-4">
                        <form action="{{ route('admin.fleet.store') }}" method="POST">
                            @csrf
                            
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-muted">Tail Number</label>
                                    <input type="text" name="tail_number" class="form-control border-slate-200" placeholder="e.g., N737AA" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold text-muted">Payload Capacity (PAX)</label>
                                    <input type="number" name="total_capacity" class="form-control border-slate-200" placeholder="180" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">Airframe Model</label>
                                <input type="text" name="model" class="form-control border-slate-200" placeholder="e.g., Boeing 737-MAX 8" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">Operational State</label>
                                <select name="status" class="form-select border-slate-200">
                                    <option value="active">Active Service</option>
                                    <option value="maintenance">Grounded Maintenance</option>
                                    <option value="retired">Decommissioned</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn text-white px-4" style="background-color: #2fa8d0;">Commission Asset</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>