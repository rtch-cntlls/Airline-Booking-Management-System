<div class="modal fade" id="addAirportModal" tabindex="-1" aria-labelledby="addAirportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 bg-white station-modal-content">
            <div class="modal-header border-0 px-4 pt-4 pb-3">
                <div class="d-flex align-items-start gap-3">
                    <div>
                        <h5 class="modal-title fw-semibold text-dark mb-0" id="addAirportModalLabel">
                            Register Station Node
                        </h5>
                        <p class="text-secondary small mb-0">
                            Add an airport hub with IATA metadata and regional timezone sync.
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.station.store') }}" method="POST" novalidate>
                @csrf

                <div class="modal-body px-4 py-2 d-flex flex-column gap-3">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 small py-2 px-3 mb-0 station-modal-alert" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="station-modal-section">
                        <div class="station-modal-section-title">Node Identity</div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="stationNameInput" class="form-label small fw-medium text-dark mb-1">
                                    Airport Name
                                </label>
                                <input
                                    type="text"
                                    id="stationNameInput"
                                    name="name"
                                    value="{{ old('name') }}"
                                    class="form-control form-control-sm station-modal-input @error('name') is-invalid @enderror"
                                    placeholder="Mactan-Cebu International Airport"
                                    required
                                >
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-4">
                                <label for="stationIataInput" class="form-label small fw-medium text-dark mb-1">
                                    IATA Code
                                </label>
                                <input
                                    type="text"
                                    id="stationIataInput"
                                    name="iata_code"
                                    value="{{ old('iata_code') }}"
                                    class="form-control form-control-sm text-uppercase station-modal-input @error('iata_code') is-invalid @enderror"
                                    placeholder="CEB"
                                    maxlength="3"
                                    required
                                >
                                @error('iata_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-8">
                                <label for="stationTimezoneSelect" class="form-label small fw-medium text-dark mb-1">
                                    Timezone
                                </label>
                                <select
                                    id="stationTimezoneSelect"
                                    name="timezone"
                                    class="form-select form-select-sm station-modal-input @error('timezone') is-invalid @enderror"
                                    required
                                >
                                    @php
                                        $selectedTz = old('timezone', 'Asia/Manila');
                                    @endphp
                                    @foreach($timezones as $tz)
                                        <option value="{{ $tz }}" @selected($selectedTz === $tz)>{{ $tz }}</option>
                                    @endforeach
                                </select>
                                @error('timezone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="station-modal-section">
                        <div class="station-modal-section-title">Geographic Vector</div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="stationCityInput" class="form-label small fw-medium text-dark mb-1">
                                    City
                                </label>
                                <input
                                    type="text"
                                    id="stationCityInput"
                                    name="city"
                                    value="{{ old('city') }}"
                                    class="form-control form-control-sm station-modal-input @error('city') is-invalid @enderror"
                                    placeholder="Lapu-Lapu City"
                                    required
                                >
                                @error('city')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="stationCountryInput" class="form-label small fw-medium text-dark mb-1">
                                    Country
                                </label>
                                <input
                                    type="text"
                                    id="stationCountryInput"
                                    name="country"
                                    value="{{ old('country') }}"
                                    class="form-control form-control-sm station-modal-input @error('country') is-invalid @enderror"
                                    placeholder="Philippines"
                                    required
                                >
                                @error('country')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pt-3 pb-4 d-flex justify-content-between align-items-center">
                    <span class="text-secondary small">3-letter IATA code required</span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm px-3 py-2" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-sm btn-dark px-4 py-2 rounded-3">
                            Provision Station
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
