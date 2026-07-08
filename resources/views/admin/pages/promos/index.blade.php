@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 overflow-hidden position-relative mb-4">
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(rgba(255, 255, 255, 0.319), rgba(255,255,255,0.9)), url('{{ asset('images/bg-image.avif') }}'); background-size: cover; background-position: center; z-index: 0;">
        </div>
    
        <div class="card-body position-relative" style="z-index: 1;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="card-title fw-bold mb-1 text-dark">Yield Modifier & Campaign Registry</h5>
                    <p class="text-muted small mb-0">
                        Inject promotional tariff overrides, manage campaign voucher payloads.
                    </p>
                </div>
                <div class="text-end d-none d-md-block">
                    <button type="button" class="btn btn-dark btn-sm px-3 py-2 text-white" data-bs-toggle="modal" data-bs-target="#createPromoModal">
                        <i class="bi bi-plus-lg me-1"></i>Declassify Voucher
                    </button>
                    <button type="button" class="btn btn-dark btn-sm px-3 py-2 text-white">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Manifests
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
            <h2 class="h6 fw-bold text-dark mb-0">Campaign Incentives Matrix</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                <thead>
                    <tr class="text-uppercase text-muted" style="font-size: 0.7rem;">
                        <th class="ps-3">Auth Code</th>
                        <th>Target Scope</th>
                        <th>Incentive Delta</th>
                        <th>Operational Window</th>
                        <th>Redemption Load</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promos as $promo)
                        <tr>
                            <td class="ps-3">
                                <span class="fw-bold bg-dark text-white px-2 py-1 rounded font-monospace" style="font-size: 0.75rem;">
                                    {{ strtoupper($promo->code) }}
                                </span>
                            </td>
                            <td>
                                @if($promo->route)
                                    <div class="fw-semibold text-dark" style="font-size: 0.85rem;">
                                        {{ $promo->route->departureAirport->iata_code }} &rarr; {{ $promo->route->arrivalAirport->iata_code }}
                                    </div>
                                @else
                                    <span class="text-muted font-monospace" style="font-size: 0.75rem;">[GLOBAL_WIDE]</span>
                                @endif
                            </td>
                            <td class="fw-bold text-dark font-monospace">{{ $promo->type === 'percentage' ? round($promo->value) . '%' : '₱' . number_format($promo->value, 2) }}</td>
                            <td>
                                <div class="text-muted font-monospace" style="font-size: 0.7rem;">
                                    <div class="d-flex align-items-center"><i class="bi bi-clock-history me-1"></i>{{ $promo->starts_at->format('M d, H:i') }}</div>
                                    <div class="d-flex align-items-center"><i class="bi bi-stopwatch me-1"></i>{{ $promo->expires_at->format('M d, H:i') }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="font-monospace small mb-1" style="font-size: 0.75rem;">{{ $promo->used_count }} / {{ $promo->usage_limit ?? '∞' }}</div>
                                <div class="progress rounded-pill bg-light" style="height: 6px; width: 100px;">
                                    <div class="progress-bar bg-dark" style="width: {{ $promo->usage_limit ? ($promo->used_count / $promo->usage_limit) * 100 : 0 }}%"></div>
                                </div>
                            </td>
                            <td class="text-end pe-3">
                                <form action="{{ route('admin.promos.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('CRITICAL WARNING: Purging this modifier affects active transaction paths. Proceed?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger border-0 rounded-2 py-0 px-2"><i class="bi bi-trash3"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center justify-content-center text-muted">
                                    <i class="bi bi-cone-striped fs-2 mb-2 opacity-50"></i>
                                    <h6 class="fw-bold text-secondary mb-1">No Incentives Deployed</h6>
                                    <p class="small mb-0">System registry is currently clear of promotional payloads.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('admin.pages.promos.create')
@endsection