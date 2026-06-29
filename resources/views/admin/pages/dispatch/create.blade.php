<div class="modal fade" id="scheduleFlightModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('admin.dispatch.store') }}" method="POST" class="modal-content border-0 overflow-hidden shadow-lg" style="border-radius: 1rem;">
            @csrf
            <div class="modal-body p-0">
                <div class="row g-0">
                    <!-- Left Sidebar Pane -->
                    <div class="col-md-4 bg-dark text-white p-4 d-flex flex-column justify-content-center">
                        <h5 class="fw-bold mb-2">Flight Dispatch</h5>
                        <p class="text-white-50" style="font-size: 0.8rem; line-height: 1.4;">Configure sector routing and assign hardware assets. Ensure all timing parameters are synchronized to UTC.</p>
                        <div class="mt-auto">
                            <span class="badge bg-white text-dark rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                <i class="bi bi-shield-check me-1"></i> SYSTEM READY
                            </span>
                        </div>
                    </div>

                    <!-- Right Main Pane -->
                    <div class="col-md-8 p-4 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark m-0">Input Flight Manifest</h6>
                            <button type="button" class="btn-close" style="font-size: 0.7rem;" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.025rem;">Flight Identification</label>
                                <input type="text" name="flight_number" class="form-control form-control-sm bg-light border-0" placeholder="e.g., AT-550" required>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.025rem;">Route Node</label>
                                <select name="route_id" class="form-select form-select-sm bg-light border-0">
                                    <option>Select Destination</option>
                                    @foreach($routes as $route)
                                        <option value="{{ $route->id }}">{{ $route->departureAirport->iata_code }} to {{ $route->arrivalAirport->iata_code }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.025rem;">Airframe Asset</label>
                                <select name="airplane_id" class="form-select form-select-sm bg-light border-0">
                                    <option>Select Asset</option>
                                    @foreach($airplanes as $airplane)
                                        <option value="{{ $airplane->id }}">{{ $airplane->model }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.025rem;">Departure (UTC)</label>
                                <input type="datetime-local" name="departure_time" class="form-control form-control-sm bg-light border-0" required>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.025rem;">Arrival (UTC)</label>
                                <input type="datetime-local" name="arrival_time" class="form-control form-control-sm bg-light border-0" required>
                            </div>
                        </div>

                        <div class="mt-4 pt-2 border-top d-flex justify-content-end align-items-center gap-2">
                            <button type="button" class="btn btn-dark" style="font-size: 0.8rem;" data-bs-dismiss="modal">Discard</button>
                            <button type="submit" class="btn btn-custom px-3" style="font-size: 0.8rem;">Execute Dispatch</button>
                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" name="status" value="Scheduled">
        </form>
    </div>
</div>