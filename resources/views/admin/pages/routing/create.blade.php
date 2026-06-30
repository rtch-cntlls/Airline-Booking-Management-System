<div class="modal fade" id="createRouteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white border-0">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="bi bi-diagram-3"></i> Create New Route
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="row g-0">
                <div class="col-md-4 bg-dark p-4 d-flex flex-column border-end">
                    <h6 class="text-uppercase text-secondary fw-bold small mb-3">
                        <i class="bi bi-info-circle me-1"></i> Provisioning
                    </h6>
                    <p class="text-white small mb-0">
                        Map a new sector between two airport nodes. Ensure distance and block time metrics are verified against standard flight plans to maintain scheduling integrity.
                    </p>
                    <div class="mt-auto pt-4 text-primary small">
                        <i class="bi bi-shield-check"></i> System Optimized
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <form action="{{ route('admin.routing.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Origin Airport</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($airports as $ap)
                                    <input type="radio" class="btn-check" name="departure_airport_id" id="dep_{{ $ap->id }}" value="{{ $ap->id }}" required>
                                    <label class="btn btn-outline-dark btn-sm px-3" for="dep_{{ $ap->id }}">{{ $ap->iata_code }}</label>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Destination Airport</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($airports as $ap)
                                    <input type="radio" class="btn-check" name="arrival_airport_id" id="arr_{{ $ap->id }}" value="{{ $ap->id }}" required>
                                    <label class="btn btn-outline-dark btn-sm px-3" for="arr_{{ $ap->id }}">{{ $ap->iata_code }}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Base Price (PHP)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light">₱</span>
                                <input type="number" name="base_price" step="0.01" class="form-control" placeholder="0.00" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Distance (nm)</label>
                                <input type="number" name="distance_miles" class="form-control form-control-sm" placeholder="0" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Block Time (mins)</label>
                                <input type="number" name="estimated_duration_minutes" class="form-control form-control-sm" placeholder="0" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <button type="button" class="btn btn-dark px-3 btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-custom btn-sm px-4">
                                <i class="bi bi-check2-circle me-1"></i> Save Route
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>