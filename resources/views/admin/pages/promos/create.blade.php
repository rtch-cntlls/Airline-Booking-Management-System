<div class="modal fade" id="createPromoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white border-0">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="bi bi-tag"></i> Create Voucher Promo
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="row g-0">
                <div class="col-md-4 bg-dark p-4 d-flex flex-column border-end">
                    <h6 class="text-uppercase text-secondary fw-bold small mb-3">
                        <i class="bi bi-gear me-1"></i> Configuration
                    </h6>
                    <p class="text-white small mb-0">
                        Define promo identifiers, fare constraints, and usage limits. Ensure all timing parameters are synchronized for proper activation.
                    </p>
                    <div class="mt-auto pt-4 text-primary small">
                        <i class="bi bi-shield-check"></i> System Ready
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <form action="{{ route('admin.promos.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Promo Identifier</label>
                            <input type="text" name="code" class="form-control form-control-sm text-uppercase" placeholder="e.g., FLY2026" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Target Route Constraint</label>
                            <select name="route_id" class="form-select form-select-sm">
                                <option value="">Global Override (All Sectors)</option>
                                @foreach($routes as $route)
                                    <option value="{{ $route->id }}">
                                        {{ $route->departureAirport->iata_code }} &rarr; {{ $route->arrivalAirport->iata_code }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Formula Type</label>
                                <select name="type" class="form-select form-select-sm" required>
                                    <option value="percentage">Percentage</option>
                                    <option value="fixed">Fixed Amount</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Value</label>
                                <input type="number" step="0.01" name="value" class="form-control form-control-sm" placeholder="15.00" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Start Date</label>
                                <input type="datetime-local" name="starts_at" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Expiry Date</label>
                                <input type="datetime-local" name="expires_at" class="form-control form-control-sm" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Usage Limit</label>
                            <input type="number" name="usage_limit" class="form-control form-control-sm" placeholder="Leave empty for infinite">
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <button type="button" class="btn btn-dark px-3 btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary btn-sm px-4">
                                <i class="bi bi-check-circle me-1"></i> Authorize Promo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>