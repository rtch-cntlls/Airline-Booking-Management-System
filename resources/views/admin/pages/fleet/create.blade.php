<div class="modal fade" id="addfleetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-none overflow-hidden" style="background: #f8f9fa;">
            <div class="row g-0">
                <div class="col-md-4 text-white p-4 d-flex flex-column" 
                     style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('/images/bg-image.avif'); background-size: cover; background-position: center;">
                    <h5 class="fw-bold mb-3"><i class="bi bi-airplane-engines me-2"></i>Fleet</h5>
                    <p class="small text-white-50">
                        Register a new asset into the master fleet matrix. Ensure all technical identifiers are verified for system logging.
                    </p>
                    <div class="mt-auto">
                        <div class="d-flex align-items-center gap-2 small">
                            <span class="badge bg-info rounded-pill text-dark">CORE</span>
                            <span class="text-white-50">Asset Management</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                        <h6 class="text-uppercase fw-bold text-dark mb-0" style="letter-spacing: 2px; font-size: 0.75rem;">
                            Commission Airframe
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" style="font-size: 0.5rem;"></button>
                    </div>

                    <form action="{{ route('admin.fleet.store') }}" method="POST">
                        @csrf
                        <div class="row g-2">
                            <div class="col-6 mb-2">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Tail Number</label>
                                <input type="text" name="tail_number" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" placeholder="e.g., N737AA" required>
                            </div>
                            <div class="col-6 mb-2">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Payload (PAX)</label>
                                <input type="number" name="total_capacity" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" placeholder="180" required>
                            </div>

                            <div class="col-12 mb-2">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Airframe Model</label>
                                <input type="text" name="model" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" placeholder="e.g., Boeing 737-MAX 8" required>
                            </div>

                            <div class="col-12 mb-4">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Operational State</label>
                                <select name="status" class="form-select form-select-sm border-0 bg-light rounded-0 shadow-none">
                                    <option value="active">Active Service</option>
                                    <option value="maintenance">Grounded Maintenance</option>
                                    <option value="retired">Decommissioned</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark btn-sm rounded-0 py-2 fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">
                                Commission Asset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>