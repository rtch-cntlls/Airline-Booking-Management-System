<div class="modal fade" id="createRouteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden">
            <div class="modal-header bg-dark text-white px-4 py-3 border-0">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="bi bi-diagram-3"></i> Create New Route
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.routing.store') }}" method="POST">
                @csrf
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-md-6 border-end bg-light p-4">
                            <h6 class="text-uppercase text-muted fw-bold small mb-3">
                                <i class="bi bi-geo-alt me-1"></i> Airport Pairings
                            </h6>
                            
                            <div class="mb-4">
                                <label class="form-label small fw-semibold text-secondary">Origin Airport</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($airports as $ap)
                                        <input type="radio" class="btn-check" name="departure_airport_id" id="dep_{{ $ap->id }}" value="{{ $ap->id }}" required>
                                        <label class="btn btn-outline-dark btn-sm px-3" for="dep_{{ $ap->id }}">{{ $ap->iata_code }}</label>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="mb-0">
                                <label class="form-label small fw-semibold text-secondary">Destination Airport</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($airports as $ap)
                                        <input type="radio" class="btn-check" name="arrival_airport_id" id="arr_{{ $ap->id }}" value="{{ $ap->id }}" required>
                                        <label class="btn btn-outline-dark btn-sm px-3" for="arr_{{ $ap->id }}">{{ $ap->iata_code }}</label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 p-4 bg-white">
                            <h6 class="text-uppercase text-muted fw-bold small mb-3">
                                <i class="bi bi-sliders me-1"></i> Flight Specifications
                            </h6>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">Base Price (PHP)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-secondary-subtle">₱</span>
                                    <input type="number" name="base_price" step="0.01" class="form-control" placeholder="0.00" required>
                                </div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold text-secondary">Distance</label>
                                    <div class="input-group">
                                        <input type="number" name="distance_miles" class="form-control" placeholder="0" required>
                                        <span class="input-group-text bg-light border-secondary-subtle small">nm</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold text-secondary">Block Time</label>
                                    <div class="input-group">
                                        <input type="number" name="estimated_duration_minutes" class="form-control" placeholder="0" required>
                                        <span class="input-group-text bg-light border-secondary-subtle small">min</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 p-3 bg-light rounded text-muted small">
                                <i class="bi bi-info-circle me-1 text-warning"></i> New routes are immediately added to the network core upon commitment.
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border border-top">
                    <button type="button" class="btn btn-dark" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-custom">
                        <i class="bi bi-check2-circle me-1"></i> Save Route
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>