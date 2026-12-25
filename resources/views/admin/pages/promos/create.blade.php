<div class="modal fade" id="createPromoModal" tabindex="-1" aria-labelledby="createPromoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 bg-white promo-modal-content">
            <div class="modal-header border-0 px-4 pt-4 pb-3">
                <div>
                    <h5 class="modal-title fw-semibold text-dark mb-0" id="createPromoModalLabel">
                        Create Promo Voucher
                    </h5>
                    <p class="text-secondary small mb-0">
                        Set discount rules, route scope, active dates, and redemption caps.
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.promos.store') }}" method="POST" novalidate>
                @csrf

                <div class="modal-body px-4 py-2 d-flex flex-column gap-3">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 small py-2 px-3 mb-0 promo-modal-alert" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="promo-modal-section">
                        <div class="promo-modal-section-title">Voucher &amp; Scope</div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="promoCodeInput" class="form-label small fw-medium text-dark mb-1">
                                    Promo Code
                                </label>
                                <input
                                    type="text"
                                    id="promoCodeInput"
                                    name="code"
                                    value="{{ old('code') }}"
                                    class="form-control form-control-sm text-uppercase promo-modal-input @error('code') is-invalid @enderror"
                                    placeholder="FLY2026"
                                    required
                                >
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="promoRouteSelect" class="form-label small fw-medium text-dark mb-1">
                                    Route Scope
                                </label>
                                <select
                                    id="promoRouteSelect"
                                    name="route_id"
                                    class="form-select form-select-sm promo-modal-input @error('route_id') is-invalid @enderror"
                                >
                                    <option value="">All Routes (Network-wide)</option>
                                    @foreach($routes as $route)
                                        <option value="{{ $route->id }}" @selected((string) old('route_id') === (string) $route->id)>
                                            {{ strtoupper($route->departureAirport->iata_code ?? '---') }}
                                            &rarr;
                                            {{ strtoupper($route->arrivalAirport->iata_code ?? '---') }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('route_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="promo-modal-section">
                        <div class="promo-modal-section-title">Discount &amp; Limits</div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="promoTypeSelect" class="form-label small fw-medium text-dark mb-1">
                                    Discount Type
                                </label>
                                <select
                                    id="promoTypeSelect"
                                    name="type"
                                    class="form-select form-select-sm promo-modal-input @error('type') is-invalid @enderror"
                                    required
                                >
                                    <option value="percentage" @selected(old('type', 'percentage') === 'percentage')>Percentage (%)</option>
                                    <option value="fixed" @selected(old('type') === 'fixed')>Fixed Amount (PHP)</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="promoValueInput" class="form-label small fw-medium text-dark mb-1">
                                    Discount Value
                                </label>
                                <input
                                    type="number"
                                    id="promoValueInput"
                                    name="value"
                                    value="{{ old('value') }}"
                                    step="0.01"
                                    min="0.01"
                                    class="form-control form-control-sm promo-modal-input @error('value') is-invalid @enderror"
                                    placeholder="15.00"
                                    required
                                >
                                @error('value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="promoUsageLimitInput" class="form-label small fw-medium text-dark mb-1">
                                    Usage Limit
                                </label>
                                <input
                                    type="number"
                                    id="promoUsageLimitInput"
                                    name="usage_limit"
                                    value="{{ old('usage_limit') }}"
                                    min="1"
                                    class="form-control form-control-sm promo-modal-input @error('usage_limit') is-invalid @enderror"
                                    placeholder="Unlimited"
                                >
                                @error('usage_limit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="promo-modal-section">
                        <div class="promo-modal-section-title">Validity Window</div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="promoStartsAtInput" class="form-label small fw-medium text-dark mb-1">
                                    Starts At
                                </label>
                                <input
                                    type="datetime-local"
                                    id="promoStartsAtInput"
                                    name="starts_at"
                                    value="{{ old('starts_at') }}"
                                    class="form-control form-control-sm promo-modal-input @error('starts_at') is-invalid @enderror"
                                    required
                                >
                                @error('starts_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="promoExpiresAtInput" class="form-label small fw-medium text-dark mb-1">
                                    Expires At
                                </label>
                                <input
                                    type="datetime-local"
                                    id="promoExpiresAtInput"
                                    name="expires_at"
                                    value="{{ old('expires_at') }}"
                                    class="form-control form-control-sm promo-modal-input @error('expires_at') is-invalid @enderror"
                                    required
                                >
                                @error('expires_at')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pt-3 pb-4 d-flex justify-content-between align-items-center">
                    <span class="text-secondary small">Active within configured window</span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm px-3 py-2" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-sm btn-dark px-4 py-2 rounded-3">
                            Create Voucher
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
