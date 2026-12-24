<div class="modal fade" id="scheduleFlightModal" tabindex="-1" aria-labelledby="scheduleFlightModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 bg-white dispatch-modal-content">
            <div class="modal-header border-0 px-4 pt-4 pb-3">
                <div class="d-flex align-items-start gap-3">
                    <div>
                        <h5 class="modal-title fw-semibold text-dark mb-0" id="scheduleFlightModalLabel">
                            Schedule Sector Flight
                        </h5>
                        <p class="text-secondary small mb-0">
                            Assign a route corridor, active airframe, and UTC window.
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.dispatch.store') }}" method="POST" novalidate>
                @csrf

                <div class="modal-body px-4 py-2 d-flex flex-column gap-3">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 small py-2 px-3 mb-0 dispatch-modal-alert" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="dispatch-modal-section">
                        <div class="dispatch-modal-section-title">Flight Identity</div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-5">
                                <label for="flightNumberInput" class="form-label small fw-medium text-dark mb-1">
                                    Flight Number
                                </label>
                                <input
                                    type="text"
                                    id="flightNumberInput"
                                    name="flight_number"
                                    value="{{ old('flight_number') }}"
                                    class="form-control form-control-sm dispatch-modal-input @error('flight_number') is-invalid @enderror"
                                    placeholder="SK-550"
                                    maxlength="16"
                                    required
                                >
                                @error('flight_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-7">
                                <label for="flightAssetSelect" class="form-label small fw-medium text-dark mb-1">
                                    Assigned Airframe
                                </label>
                                <select
                                    id="flightAssetSelect"
                                    name="airplane_id"
                                    class="form-select form-select-sm dispatch-modal-input @error('airplane_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Choose active aircraft</option>
                                    @foreach($airplanes as $airplane)
                                        <option value="{{ $airplane->id }}" @selected(old('airplane_id') == $airplane->id)>
                                            {{ $airplane->model }} ({{ strtoupper($airplane->tail_number) }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('airplane_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="dispatch-modal-section">
                        <div class="dispatch-modal-section-title">Corridor &amp; Timing (UTC)</div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="flightRouteSelect" class="form-label small fw-medium text-dark mb-1">
                                    Route Sector
                                </label>
                                <select
                                    id="flightRouteSelect"
                                    name="route_id"
                                    class="form-select form-select-sm dispatch-modal-input @error('route_id') is-invalid @enderror"
                                    required
                                >
                                    <option value="">Select departure and arrival corridor</option>
                                    @foreach($routes as $route)
                                        <option value="{{ $route->id }}" @selected(old('route_id') == $route->id)>
                                            {{ strtoupper($route->departureAirport->iata_code ?? '---') }}
                                            &rarr;
                                            {{ strtoupper($route->arrivalAirport->iata_code ?? '---') }}
                                            @if(!empty($route->departureAirport->city) && !empty($route->arrivalAirport->city))
                                                ({{ $route->departureAirport->city }} to {{ $route->arrivalAirport->city }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('route_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="flightDepartureInput" class="form-label small fw-medium text-dark mb-1">
                                    Departure
                                </label>
                                <input
                                    type="datetime-local"
                                    id="flightDepartureInput"
                                    name="departure_time"
                                    value="{{ old('departure_time') }}"
                                    class="form-control form-control-sm dispatch-modal-input @error('departure_time') is-invalid @enderror"
                                    required
                                >
                                @error('departure_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="flightArrivalInput" class="form-label small fw-medium text-dark mb-1">
                                    Arrival
                                </label>
                                <input
                                    type="datetime-local"
                                    id="flightArrivalInput"
                                    name="arrival_time"
                                    value="{{ old('arrival_time') }}"
                                    class="form-control form-control-sm dispatch-modal-input @error('arrival_time') is-invalid @enderror"
                                    required
                                >
                                @error('arrival_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pt-3 pb-4 d-flex justify-content-between align-items-center">
                    <span class="text-secondary small">Initial status: Scheduled</span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm px-3 py-2 rounded-3" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-sm btn-dark px-4 py-2 rounded-3">
                            Dispatch Flight
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
