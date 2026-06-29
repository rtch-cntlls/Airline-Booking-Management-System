<div class="modal fade" id="createPromoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.promos.store') }}" method="POST" class="modal-content border border-secondary rounded-1 overflow-hidden bg-white shadow">
            @csrf
            <div class="modal-header bg-dark text-light border-bottom border-secondary py-2.5 px-4">
                <h5 class="modal-title fw-bold font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                    <i class="bi bi-terminal-fill text-secondary me-1.5"></i> Voucher Parameter Configuration
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.65rem;"></button>
            </div>
            <div class="modal-body d-flex flex-column gap-3 p-4 text-xs font-monospace">
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Promo Authorization Identifier</label>
                    <input type="text" name="code" class="form-control form-control-sm text-uppercase font-monospace rounded-1 border-light-subtle" placeholder="e.g. FLYSKY2026" required style="letter-spacing: 0.05em;">
                </div>
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Target Fare Constraint Scope</label>
                    <select name="route_id" class="form-select form-select-sm font-monospace rounded-1 border-light-subtle">
                        <option value="">-- SYSTEM-WIDE OVERRIDE (ALL ACTIVE SECTORS) --</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}">
                                SEGMENT: {{ $route->departureAirport->iata_code }} &rarr; {{ $route->arrivalAirport->iata_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Incentive Formula Formula</label>
                        <select name="type" class="form-select form-select-sm font-monospace rounded-1 border-light-subtle" required>
                            <option value="percentage">PERCENTAGE VALUE SCALE</option>
                            <option value="fixed">FIXED FLAT LIQUIDATION</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Scale Modifier Delta</label>
                        <input type="number" step="0.01" name="value" class="form-control form-control-sm font-monospace rounded-1 border-light-subtle" placeholder="e.g. 15.00" required>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Ignition Launch Window</label>
                        <input type="datetime-local" name="starts_at" class="form-control form-control-sm font-monospace rounded-1 border-light-subtle" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Termination Closure Deadline</label>
                        <input type="datetime-local" name="expires_at" class="form-control form-control-sm font-monospace rounded-1 border-light-subtle" required>
                    </div>
                </div>
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Global Seat Redistribution Allotment Cap</label>
                    <input type="number" name="usage_limit" class="form-control form-control-sm font-monospace rounded-1 border-light-subtle" placeholder="NULL VALUE FOR INFINITE DEPLOYMENT">
                </div>
            </div>
            <div class="modal-footer bg-light border-top border-light-subtle p-3">
                <button type="button" class="btn btn-secondary btn-sm font-monospace text-uppercase fw-bold text-xs px-3" data-bs-dismiss="modal">Abstain</button>
                <button type="submit" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold text-xs px-3">[F8] Authorize Incentive Deployment</button>
            </div>
        </form>
    </div>
</div>