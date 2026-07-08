<div class="modal fade" id="createPromoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-none overflow-hidden" style="background: #f8f9fa;">
            <div class="row g-0">
                <!-- Sidebar -->
                <div class="col-md-4 text-white p-4 d-flex flex-column" 
                     style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('/images/bg-image.avif'); background-size: cover; background-position: center;">
                    <h5 class="fw-bold mb-3"><i class="bi bi-tag me-2"></i>Promos</h5>
                    <p class="small text-white-50">
                        Define promo identifiers, fare constraints, and usage limits. Ensure all timing parameters are synchronized.
                    </p>
                    <div class="mt-auto">
                        <div class="d-flex align-items-center gap-2 small">
                            <span class="badge bg-warning rounded-pill text-dark">ACTIVE</span>
                            <span class="text-white-50">System Authorized</span>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <div class="col-md-8 bg-white p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                        <h6 class="text-uppercase fw-bold text-dark mb-0" style="letter-spacing: 2px; font-size: 0.75rem;">
                            Voucher Provisioning
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" style="font-size: 0.5rem;"></button>
                    </div>

                    <form action="{{ route('admin.promos.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Promo Identifier</label>
                            <input type="text" name="code" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none text-uppercase" placeholder="e.g., FLY2026" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Target Route Constraint</label>
                            <select name="route_id" class="form-select form-select-sm border-0 bg-light rounded-0 shadow-none">
                                <option value="">Global Override (All Sectors)</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}">{{ $route->departureAirport->iata_code }} ➔ {{ $route->arrivalAirport->iata_code }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-2">
                            <div class="col-6 mb-3">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Formula Type</label>
                                <select name="type" class="form-select form-select-sm border-0 bg-light rounded-0 shadow-none" required>
                                    <option value="percentage">Percentage</option>
                                    <option value="fixed">Fixed Amount</option>
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Value</label>
                                <input type="number" step="0.01" name="value" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" placeholder="0.00" required>
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-6 mb-3">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Start Date</label>
                                <input type="datetime-local" name="starts_at" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Expiry Date</label>
                                <input type="datetime-local" name="expires_at" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Usage Limit</label>
                            <input type="number" name="usage_limit" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" placeholder="Leave empty for infinite">
                        </div>

                        <div class="d-grid mt-2">
                            <button type="submit" class="btn btn-dark btn-sm rounded-0 py-2 fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">
                                Authorize Promo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>