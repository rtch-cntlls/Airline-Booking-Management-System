<div class="modal fade" id="scheduleFlightModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-none overflow-hidden" style="background: #f8f9fa;">
            <div class="row g-0">
                <div class="col-md-4 text-white p-4 d-flex flex-column" 
                     style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('/images/bg-image.avif'); background-size: cover; background-position: center;">
                    <h5 class="fw-bold mb-3"><i class="bi bi-airplane-engines me-2"></i>Dispatch</h5>
                    <p class="small text-white-50">
                        Configure sector routing and hardware assets. Ensure all timing parameters are synchronized to UTC.
                    </p>
                    <div class="mt-auto">
                        <div class="d-flex align-items-center gap-2 small">
                            <span class="badge bg-success rounded-pill text-dark">LIVE</span>
                            <span class="text-white-50">System Operational</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                        <h6 class="text-uppercase fw-bold text-dark mb-0" style="letter-spacing: 2px; font-size: 0.75rem;">
                            Flight Dispatch
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" style="font-size: 0.5rem;"></button>
                    </div>
                
                    <form action="{{ route('admin.dispatch.store') }}" method="POST">
                        @csrf
                        <div class="row g-2">
                            <div class="col-12 mb-1">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Flight Number</label>
                                <input type="text" name="flight_number" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" placeholder="e.g., AT-550" required>
                            </div>
       
                            <div class="col-6 mb-1">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Route</label>
                                <select name="route_id" class="form-select form-select-sm border-0 bg-light rounded-0 shadow-none" required>
                                    <option value="">Select Route</option>
                                    @foreach($routes as $route)
                                        <option value="{{ $route->id }}">{{ $route->departureAirport->iata_code }} ➔ {{ $route->arrivalAirport->iata_code }}</option>
                                    @endforeach
                                </select>
                            </div>
                
                            <div class="col-6 mb-1">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Asset</label>
                                <select name="airplane_id" class="form-select form-select-sm border-0 bg-light rounded-0 shadow-none" required>
                                    <option value="">Select Asset</option>
                                    @foreach($airplanes as $airplane)
                                        <option value="{{ $airplane->id }}">{{ $airplane->model }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-6 mb-3">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Departure (UTC)</label>
                                <input type="datetime-local" name="departure_time" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Arrival (UTC)</label>
                                <input type="datetime-local" name="arrival_time" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none">
                            </div>
                        </div>
      
                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark btn-sm rounded-0 py-2 fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">
                                Dispatch Sequence
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>