@extends('layout.admin')

@section('title', 'Promo Codes — Skyline Airways')
@section('page_title', 'Promo Codes')


@section('content')
<div class="d-flex flex-column gap-3">

    {{-- Header --}}
    <div class="card border-0 bg-white promos-card">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h1 class="h5 fw-semibold text-dark mb-1">Yield Modifier &amp; Campaign Registry</h1>
                    <p class="text-secondary small mb-0">
                        Configure promotional vouchers, route scopes, active windows, and redemption caps.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button
                        type="button"
                        class="btn btn-sm btn-dark rounded-pill px-3 py-2 fw-medium"
                        data-bs-toggle="modal"
                        data-bs-target="#createPromoModal"
                    >
                        <i class="bi bi-plus-lg me-1"></i>New Voucher
                    </button>
                </div>
            </div>
        </div>
    </div>

    @include('components.alert')

    {{-- Campaign Incentives Matrix --}}
    <div class="card border-0 bg-white promos-card overflow-hidden">
        <div class="card-header bg-white border-0 p-4 pb-3 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h6 fw-semibold text-dark mb-0">Campaign Incentives Matrix</h2>
                <div class="text-secondary small">Active and scheduled promotional codes.</div>
            </div>
            <span class="badge bg-light text-secondary fw-medium promos-count-badge">
                {{ number_format($promos->total()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle mb-0 promos-table">
                <thead>
                    <tr class="text-dark text-uppercase">
                        <th class="ps-4 fw-medium">Code</th>
                        <th class="fw-medium">Scope</th>
                        <th class="fw-medium">Discount</th>
                        <th class="fw-medium">Active Window</th>
                        <th class="fw-medium">Redemptions</th>
                        <th class="text-end pe-4 fw-medium">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promos as $promo)
                        @php
                            $now = \Illuminate\Support\Carbon::now();
                            $isActive = $now->between($promo->starts_at, $promo->expires_at);
                            $isExpired = $now->gt($promo->expires_at);
                            $usagePercent = $promo->usage_limit
                                ? min(100, ($promo->used_count / max(1, (int) $promo->usage_limit)) * 100)
                                : 0;
                        @endphp
                        <tr class="promos-row">
                            <td class="ps-4 py-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="promos-code-badge">{{ strtoupper($promo->code) }}</span>
                                    @if($isActive)
                                        <span class="promos-pill promos-pill--active">Live</span>
                                    @elseif($isExpired)
                                        <span class="promos-pill promos-pill--muted">Expired</span>
                                    @else
                                        <span class="promos-pill promos-pill--scheduled">Scheduled</span>
                                    @endif
                                </div>
                            </td>

                            <td class="py-2">
                                @if($promo->route)
                                    <span class="fw-medium text-dark">
                                        {{ strtoupper($promo->route->departureAirport->iata_code ?? '---') }}
                                        <i class="bi bi-arrow-right mx-1 text-secondary"></i>
                                        {{ strtoupper($promo->route->arrivalAirport->iata_code ?? '---') }}
                                    </span>
                                @else
                                    <span class="promos-pill promos-pill--muted">All Routes</span>
                                @endif
                            </td>

                            <td class="py-2 fw-semibold text-dark">
                                @if($promo->type === 'percentage')
                                    {{ rtrim(rtrim(number_format((float) $promo->value, 2), '0'), '.') }}% off
                                @else
                                    ₱{{ number_format((float) $promo->value, 2) }} off
                                @endif
                            </td>

                            <td class="py-2 text-secondary small">
                                <div class="text-primary">{{ $promo->starts_at->format('M d, Y') }}</div>
                                <div class="text-secondary">to {{ $promo->expires_at->format('M d, Y') }}</div>
                            </td>

                            <td class="py-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="promos-progress" role="progressbar" aria-valuenow="{{ (int) $usagePercent }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="promos-progress-bar" style="width: {{ $usagePercent }}%;"></div>
                                    </div>
                                    <span class="text-secondary small">
                                        {{ (int) $promo->used_count }} / {{ $promo->usage_limit ?? 'Unlimited' }}
                                    </span>
                                </div>
                            </td>

                            <td class="text-end pe-4 py-2">
                                <form
                                    action="{{ route('admin.promos.destroy', $promo->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    data-confirm="Delete promo code {{ strtoupper($promo->code) }}? This cannot be undone."
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="btn btn-outline-danger border-0 py-1 px-2"
                                        aria-label="Delete promo code {{ strtoupper($promo->code) }}"
                                    >
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-secondary">
                                    <i class="bi bi-ticket-perforated fs-4 d-block mb-2 opacity-75"></i>
                                    <div class="fw-medium text-dark mb-1">No Promo Codes Configured</div>
                                    <div>Create a voucher to offer route-specific or network-wide discounts.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($promos->hasPages())
            <div class="card-footer bg-white pt-3">
                {{ $promos->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>

@include('admin.pages.promos.create')
@endsection
