@extends('layout.admin')

@section('title', 'Pricing & Yield — Skyline Airways')
@section('page_title', 'Pricing & Yield')

@section('content')
<div class="d-flex flex-column gap-3">

    {{-- Header --}}
    <div class="card border-0 bg-white pricing-card">
        <div class="card-body p-3 p-md-4">
            <h1 class="h6 fw-semibold text-dark mb-1">Pricing &amp; Yield Command Matrix</h1>
            <p class="text-secondary small mb-0">
                Manage cabin class multipliers and automated yield adjustment rules across routes.
            </p>
        </div>
    </div>

    @include('components.alert')

    <div class="row g-3 align-items-start">

        {{-- Cabin Tier Multipliers --}}
        <div class="col-12 col-xl-5">
            <div class="card border-0 bg-white pricing-card overflow-hidden">
                <div class="card-header bg-white border-0 p-4 d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h2 class="h6 fw-semibold text-dark mb-0">Cabin Tier Multipliers</h2>
                        <div class="text-secondary small">Fare scaling by route and service cabin.</div>
                    </div>
                    <span class="badge bg-light text-secondary fw-medium pricing-meta-badge">
                        {{ number_format($classPrices->total()) }}
                    </span>
                </div>

                <div class="card-body px-4 pb-4 pt-0">
                    <form action="{{ route('admin.pricing.class_store') }}" method="POST" class="d-flex flex-column gap-3">
                        @csrf

                        <div>
                            <label for="pricingRouteSelect" class="form-label small fw-medium text-dark mb-1">
                                Route Sector
                            </label>
                            <select
                                id="pricingRouteSelect"
                                name="route_id"
                                class="form-select form-select-sm pricing-input @error('route_id') is-invalid @enderror"
                                required
                            >
                                <option value="">Select route</option>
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

                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="pricingClassSelect" class="form-label small fw-medium text-dark mb-1">
                                    Cabin Class
                                </label>
                                <select
                                    id="pricingClassSelect"
                                    name="class"
                                    class="form-select form-select-sm pricing-input @error('class') is-invalid @enderror"
                                    required
                                >
                                    <option value="economy" @selected(old('class', 'economy') === 'economy')>Economy</option>
                                    <option value="business" @selected(old('class') === 'business')>Business</option>
                                    <option value="first" @selected(old('class') === 'first')>First</option>
                                </select>
                                @error('class')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="pricingMultiplierInput" class="form-label small fw-medium text-dark mb-1">
                                    Multiplier
                                </label>
                                <input
                                    type="number"
                                    id="pricingMultiplierInput"
                                    name="multiplier"
                                    value="{{ old('multiplier') }}"
                                    step="0.01"
                                    min="0.10"
                                    max="10.00"
                                    class="form-control form-control-sm pricing-input @error('multiplier') is-invalid @enderror"
                                    placeholder="1.25"
                                    required
                                >
                                @error('multiplier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-sm btn-dark rounded-pill py-2 fw-medium w-100">
                            <i class="bi bi-check2 me-1"></i>Apply Coefficient
                        </button>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless table-hover align-middle mb-0 pricing-table">
                        <thead>
                            <tr class="text-dark text-uppercase">
                                <th class="ps-4 fw-medium">Sector</th>
                                <th class="fw-medium">Tier</th>
                                <th class="text-end fw-medium">Rate</th>
                                <th class="text-end pe-4 fw-medium">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($classPrices as $price)
                                <tr class="pricing-row">
                                    <td class="ps-4 py-2 fw-medium text-dark">
                                        {{ strtoupper($price->route->departureAirport->iata_code ?? '---') }}
                                        <i class="bi bi-arrow-right mx-1 text-secondary"></i>
                                        {{ strtoupper($price->route->arrivalAirport->iata_code ?? '---') }}
                                    </td>
                                    <td class="py-2">
                                        <span class="pricing-pill pricing-pill--neutral">
                                            {{ ucfirst((string) $price->class) }}
                                        </span>
                                    </td>
                                    <td class="text-end py-2 fw-semibold text-dark">
                                        {{ number_format((float) $price->multiplier, 2) }}x
                                    </td>
                                    <td class="text-end pe-4 py-2">
                                        <form
                                            action="{{ route('admin.pricing.class_destroy', $price->id) }}"
                                            method="POST"
                                            data-confirm="Remove this cabin tier multiplier?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger border-0 py-1 px-2" aria-label="Delete multiplier">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-secondary">
                                        No active cabin multipliers configured.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($classPrices->hasPages())
                    <div class="card-footer bg-white border-0 py-3 px-4 d-flex justify-content-center">
                        {{ $classPrices->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Yield Optimization Triggers --}}
        <div class="col-12 col-xl-7">
            <div class="card border-0 bg-white pricing-card overflow-hidden">
                <div class="card-header bg-white border-0 p-4 d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h2 class="h6 fw-semibold text-dark mb-0">Yield Optimization Triggers</h2>
                        <div class="text-secondary small">Automated adjustments based on remaining seats or departure horizon.</div>
                    </div>
                    <span class="badge bg-light text-secondary fw-medium pricing-meta-badge">
                        {{ number_format($rules->total()) }}
                    </span>
                </div>

                <div class="card-body px-4 pb-4 pt-0">
                    <form action="{{ route('admin.pricing.store') }}" method="POST" class="row g-3">
                        @csrf

                        <div class="col-12 col-md-6">
                            <label for="ruleNameInput" class="form-label small fw-medium text-dark mb-1">
                                Rule Name
                            </label>
                            <input
                                type="text"
                                id="ruleNameInput"
                                name="rule_name"
                                value="{{ old('rule_name') }}"
                                class="form-control form-control-sm pricing-input @error('rule_name') is-invalid @enderror"
                                placeholder="Peak Surge Pricing"
                                required
                            >
                            @error('rule_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6 col-md-3">
                            <label for="seatThresholdInput" class="form-label small fw-medium text-dark mb-1">
                                Seat Threshold
                            </label>
                            <input
                                type="number"
                                id="seatThresholdInput"
                                name="remaining_seats_threshold"
                                value="{{ old('remaining_seats_threshold') }}"
                                min="0"
                                class="form-control form-control-sm pricing-input @error('remaining_seats_threshold') is-invalid @enderror"
                                placeholder="15"
                            >
                            @error('remaining_seats_threshold')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-6 col-md-3">
                            <label for="daysHorizonInput" class="form-label small fw-medium text-dark mb-1">
                                Days Horizon
                            </label>
                            <input
                                type="number"
                                id="daysHorizonInput"
                                name="days_before_departure"
                                value="{{ old('days_before_departure') }}"
                                min="0"
                                class="form-control form-control-sm pricing-input @error('days_before_departure') is-invalid @enderror"
                                placeholder="7"
                            >
                            @error('days_before_departure')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-8">
                            <label for="modifierDeltaInput" class="form-label small fw-medium text-dark mb-1">
                                Price Adjustment (%)
                            </label>
                            <input
                                type="number"
                                id="modifierDeltaInput"
                                name="price_modifier_percentage"
                                value="{{ old('price_modifier_percentage') }}"
                                step="0.5"
                                min="-100"
                                max="500"
                                class="form-control form-control-sm pricing-input @error('price_modifier_percentage') is-invalid @enderror"
                                placeholder="15.0"
                                required
                            >
                            @error('price_modifier_percentage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 col-md-4 d-flex align-items-end">
                            <div class="form-check pb-2">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="ruleActiveCheck"
                                    name="is_active"
                                    value="1"
                                    @checked(old('is_active', true))
                                >
                                <label class="form-check-label small fw-medium text-dark" for="ruleActiveCheck">
                                    Active rule
                                </label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-sm btn-dark rounded-pill py-2 fw-medium w-100">
                                <i class="bi bi-plus-lg me-1"></i>Create Pricing Rule
                            </button>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless table-hover align-middle mb-0 pricing-table">
                        <thead>
                            <tr class="text-dark text-uppercase">
                                <th class="ps-4 fw-medium">Rule</th>
                                <th class="fw-medium">Thresholds</th>
                                <th class="text-end fw-medium">Adjustment</th>
                                <th class="fw-medium">Status</th>
                                <th class="text-end pe-4 fw-medium">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rules as $rule)
                                @php
                                    $delta = (float) $rule->price_modifier_percentage;
                                    $deltaClass = $delta > 0 ? 'text-success' : ($delta < 0 ? 'text-danger' : 'text-secondary');
                                @endphp
                                <tr class="pricing-row">
                                    <td class="ps-4 py-2 fw-medium text-dark ">
                                        {{ $rule->rule_name }}
                                    </td>
                                    <td class="py-2 text-dark pricing-subtext">
                                        Seats: {{ $rule->remaining_seats_threshold ?? 'Any' }} &middot;
                                        Days: {{ $rule->days_before_departure ?? 'Any' }}
                                    </td>
                                    <td class="text-end py-2 fw-semibold  {{ $deltaClass }}">
                                        {{ $delta > 0 ? '+' : '' }}{{ number_format($delta, 1) }}%
                                    </td>
                                    <td class="py-2">
                                        <span class="pricing-pill {{ $rule->is_active ? 'pricing-pill--active' : 'pricing-pill--neutral' }}">
                                            {{ $rule->is_active ? 'Active' : 'Paused' }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4 py-2">
                                        <form
                                            action="{{ route('admin.pricing.destroy', $rule->id) }}"
                                            method="POST"
                                            data-confirm="Delete this pricing rule?"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger border-0 py-1 px-2" aria-label="Delete rule">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-secondary ">
                                        No dynamic pricing rules defined.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($rules->hasPages())
                    <div class="card-footer bg-white pt-3">
                        {{ $rules->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
