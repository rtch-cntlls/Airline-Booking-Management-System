<div class="modal fade" id="scheduleFlightModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white border-0">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="bi bi-calendar-check"></i> Schedule New Flight
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="row g-0">
                <div class="col-md-4 bg-dark p-4 d-flex flex-column border-end border-secondary">
                    <h6 class="text-uppercase text-secondary fw-bold small mb-3">
                        <i class="bi bi-info-circle me-1"></i> Provisioning
                    </h6>
                    <p class="text-white small mb-0">
                        Configure sector routing and assign hardware assets. Ensure all timing parameters are synchronized to UTC to maintain system schedule integrity.
                    </p>
                    <div class="mt-auto pt-4 text-primary small">
                        <i class="bi bi-shield-check"></i> System Ready
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <form action="{{ route('admin.dispatch.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Flight Identification</label>
                            <input type="text" name="flight_number" class="form-control form-control-sm text-uppercase" placeholder="e.g., AT-550" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Route Node</label>
                                <select name="route_id" class="form-select form-select-sm" required>
                                    <option value="">Select Route</option>
                                    @foreach($routes as $route)
                                        <option value="{{ $route->id }}">{{ $route->departureAirport->iata_code }} ➔ {{ $route->arrivalAirport->iata_code }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Airframe Asset</label>
                                <select name="airplane_id" class="form-select form-select-sm" required>
                                    <option value="">Select Asset</option>
                                    @foreach($airplanes as $airplane)
                                        <option value="{{ $airplane->id }}">{{ $airplane->model }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Departure (UTC)</label>
                                <input type="datetime-local" name="departure_time" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Arrival (UTC)</label>
                                <input type="datetime-local" name="arrival_time" class="form-control form-control-sm" required>
                            </div>
                        </div>

                        <input type="hidden" name="status" value="Scheduled">

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <button type="button" class="btn btn-dark px-3 btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-custom btn-sm px-4">
                                <i class="bi bi-send me-1"></i> Execute Dispatch
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>