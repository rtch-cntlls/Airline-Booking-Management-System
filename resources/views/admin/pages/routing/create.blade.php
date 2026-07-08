<div class="modal fade" id="createRouteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-none overflow-hidden" style="background: #f8f9fa;">
            <div class="row g-0">
                <div class="col-md-4 text-white p-4 d-flex flex-column" 
                     style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('/images/bg-image.avif'); background-size: cover; background-position: center;">
                    <h5 class="fw-bold mb-3"><i class="bi bi-diagram-3 me-2"></i>Routing</h5>
                    <p class="small text-white-50">
                        Map a new sector between two nodes. Ensure distance and block time metrics are verified against standard flight plans.
                    </p>
                    <div class="mt-auto">
                        <div class="d-flex align-items-center gap-2 small">
                            <span class="badge bg-primary rounded-pill text-white">OPTIMIZED</span>
                            <span class="text-white-50">Infrastructure Ready</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                        <h6 class="text-uppercase fw-bold text-dark mb-0" style="letter-spacing: 2px; font-size: 0.75rem;">
                            Route Provisioning
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" style="font-size: 0.5rem;"></button>
                    </div>

                    <form action="{{ route('admin.routing.store') }}" method="POST">
                        @csrf
             
                        <div class="mb-3">
                            <label class="form-label text-uppercase text-muted fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 0.5px;">Origin Airport</label>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($airports as $ap)
                                    <input type="radio" class="btn-check" name="departure_airport_id" id="dep_{{ $ap->id }}" value="{{ $ap->id }}" required>
                                    <label class="btn btn-sm btn-outline-secondary rounded-0 px-3 py-1" style="font-size: 0.7rem;" for="dep_{{ $ap->id }}">{{ $ap->iata_code }}</label>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-uppercase text-muted fw-bold mb-2" style="font-size: 0.65rem; letter-spacing: 0.5px;">Destination Airport</label>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($airports as $ap)
                                    <input type="radio" class="btn-check" name="arrival_airport_id" id="arr_{{ $ap->id }}" value="{{ $ap->id }}" required>
                                    <label class="btn btn-sm btn-outline-secondary rounded-0 px-3 py-1" style="font-size: 0.7rem;" for="arr_{{ $ap->id }}">{{ $ap->iata_code }}</label>
                                @endforeach
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-12 mb-2">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Base Price (PHP)</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text border-0 bg-light rounded-0">₱</span>
                                    <input type="number" name="base_price" step="0.01" class="form-control border-0 bg-light rounded-0 shadow-none" placeholder="0.00" required>
                                </div>
                            </div>

                            <div class="col-6 mb-3">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Distance (nm)</label>
                                <input type="number" name="distance_miles" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" placeholder="0" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Block Time (mins)</label>
                                <input type="number" name="estimated_duration_minutes" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" placeholder="0" required>
                            </div>
                        </div>

                        <div class="d-grid mt-2">
                            <button type="submit" class="btn btn-dark btn-sm rounded-0 py-2 fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">
                                Commit New Route
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>