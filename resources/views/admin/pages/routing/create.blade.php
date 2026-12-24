<div class="modal fade" id="createRouteModal" tabindex="-1" aria-labelledby="createRouteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-white routing-modal-content">
            <div class="modal-header border-0 px-4 pt-4 pb-3">
                <div class="d-flex align-items-start gap-3">
                    <div>
                        <h5 class="modal-title fw-semibold text-dark mb-0" id="createRouteModalLabel">
                            Initialize New Sector
                        </h5>
                        <p class="text-secondary small mb-0">
                            Map a corridor between two airports and set base fare, distance, and block time.
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.routing.store') }}" method="POST" novalidate>
                @csrf

                <div class="modal-body px-4 py-2 d-flex flex-column gap-3">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 small py-2 px-3 mb-0 routing-modal-alert" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="routing-modal-section">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="routing-modal-section-title mb-0">Origin Airport</span>
                            @error('departure_airport_id')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($airports as $ap)
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="departure_airport_id"
                                    id="dep_{{ $ap->id }}"
                                    value="{{ $ap->id }}"
                                    @checked((string) old('departure_airport_id') === (string) $ap->id)
                                    required
                                >
                                <label class="routing-airport-chip" for="dep_{{ $ap->id }}">
                                    <span class="fw-semibold">{{ strtoupper($ap->iata_code) }}</span>
                                    @if(!empty($ap->city))
                                        <span class="routing-airport-city">{{ $ap->city }}</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="routing-modal-section">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="routing-modal-section-title mb-0">Destination Airport</span>
                            @error('arrival_airport_id')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($airports as $ap)
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="arrival_airport_id"
                                    id="arr_{{ $ap->id }}"
                                    value="{{ $ap->id }}"
                                    @checked((string) old('arrival_airport_id') === (string) $ap->id)
                                    required
                                >
                                <label class="routing-airport-chip" for="arr_{{ $ap->id }}">
                                    <span class="fw-semibold">{{ strtoupper($ap->iata_code) }}</span>
                                    @if(!empty($ap->city))
                                        <span class="routing-airport-city">{{ $ap->city }}</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="routing-modal-section">
                        <div class="routing-modal-section-title">Tariff &amp; Telemetry</div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-4">
                                <label for="routeBasePriceInput" class="form-label small fw-medium text-dark mb-1">
                                    Base Price (PHP)
                                </label>
                                <div class="input-group input-group-sm routing-modal-group">
                                    <span class="input-group-text routing-modal-prefix">₱</span>
                                    <input
                                        type="number"
                                        id="routeBasePriceInput"
                                        name="base_price"
                                        step="0.01"
                                        min="0"
                                        value="{{ old('base_price') }}"
                                        class="form-control routing-modal-input @error('base_price') is-invalid @enderror"
                                        placeholder="0.00"
                                        required
                                    >
                                </div>
                                @error('base_price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-4">
                                <label for="routeDistanceInput" class="form-label small fw-medium text-dark mb-1">
                                    Distance (NM)
                                </label>
                                <input
                                    type="number"
                                    id="routeDistanceInput"
                                    name="distance_miles"
                                    min="1"
                                    value="{{ old('distance_miles') }}"
                                    class="form-control form-control-sm routing-modal-input @error('distance_miles') is-invalid @enderror"
                                    placeholder="0"
                                    required
                                >
                                @error('distance_miles')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-4">
                                <label for="routeDurationInput" class="form-label small fw-medium text-dark mb-1">
                                    Block Time (mins)
                                </label>
                                <input
                                    type="number"
                                    id="routeDurationInput"
                                    name="estimated_duration_minutes"
                                    min="1"
                                    value="{{ old('estimated_duration_minutes') }}"
                                    class="form-control form-control-sm routing-modal-input @error('estimated_duration_minutes') is-invalid @enderror"
                                    placeholder="0"
                                    required
                                >
                                @error('estimated_duration_minutes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pt-3 pb-4 d-flex justify-content-between align-items-center">
                    <span class="text-secondary small">Origin and destination must differ</span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm px-3 py-2" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-sm btn-dark px-4 py-2 rounded-3">
                            Commit Route
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
