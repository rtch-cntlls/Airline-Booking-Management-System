@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="position-relative overflow-hidden rounded-4 p-4 border border-slate-200 station-hero-banner mb-3">
        <div class="position-absolute top-0 end-0 opacity-10 translate-middle-y translate-middle-x station-hero-icon">
            <i class="bi bi-broadcast"></i>
        </div>
        <div class="row align-items-center g-3 position-relative z-1">
            <div class="col-12 col-md-8 text-white">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 text-uppercase font-monospace tracking-widest px-2 py-1 real-time-badge">
                        Marketing Engine Core
                    </span>
                </div>
                <h1 class="h3 fw-bold text-white mb-1 tracking-tight">Yield Modifier & Campaign Registry</h1>
                <p class="text-slate-400 mb-0 small font-sans opacity-90">Inject promotional tariff overrides, manage campaign voucher payloads, and monitor inventory redemption metrics.</p>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <button type="button" class="btn btn-action-glow btn-sm font-sans fw-semibold rounded-3 px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#createPromoModal">
                    <i class="bi bi-plus-lg me-2"></i>Declassify Voucher
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-modern-success d-flex align-items-center p-3 mb-4 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-check-circle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase alert-title-tracking">System Confirmation</strong>
                <div class="small font-sans mt-1">{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="alert alert-modern-danger d-flex align-items-center p-3 mb-4 rounded-3 border shadow-sm fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-3 fs-5"></i>
            <div>
                <strong class="font-monospace text-uppercase alert-title-tracking">Execution Error</strong>
                <div class="small font-sans mt-1">
                    {{ session('error') ?? 'Validation exception encountered during commercial payload authorization.' }}
                </div>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-slate-200 rounded-4 shadow-sm overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom border-slate-100 py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div class="header-indicator-pill-dark rounded-pill"></div>
                <h2 class="h6 fw-bold text-slate-900 mb-0 font-sans">Campaign Incentives Matrix</h2>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 core-sector-table">
                <thead>
                    <tr>
                        <th style="width: 15%;">AUTH CODE</th>
                        <th style="width: 25%;">TARGET SCOPE</th>
                        <th style="width: 15%;">INCENTIVE DELTA</th>
                        <th style="width: 25%;">OPERATIONAL WINDOW</th>
                        <th style="width: 10%;">LOAD</th>
                        <th style="width: 10%;" class="text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promos as $promo)
                        <tr>
                            <td>
                                <span class="fw-bold bg-slate-900 text-white px-2 py-1 rounded-2 font-monospace table-cell-ref">
                                    {{ strtoupper($promo->code) }}
                                </span>
                            </td>
                            <td>
                                @if($promo->route)
                                    <div class="font-monospace small text-slate-700">
                                        {{ $promo->route->departureAirport->iata_code }} <i class="bi bi-arrow-right mx-1 text-slate-300"></i> {{ $promo->route->arrivalAirport->iata_code }}
                                    </div>
                                @else
                                    <span class="text-slate-400 font-monospace small">[GLOBAL_SYSTEMWIDE]</span>
                                @endif
                            </td>
                            <td class="fw-semibold text-slate-900">
                                {{ $promo->type === 'percentage' ? round($promo->value) . '%' : '$' . number_format($promo->value, 2) }}
                            </td>
                            <td>
                                <div class="text-slate-500 font-monospace small">
                                    <div class="d-flex align-items-center"><i class="bi bi-clock-history me-1 text-slate-300"></i>{{ $promo->starts_at->format('M d, H:i') }}</div>
                                    <div class="d-flex align-items-center"><i class="bi bi-stopwatch me-1 text-slate-300"></i>{{ $promo->expires_at->format('M d, H:i') }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="text-slate-700 font-monospace small mb-1">{{ $promo->used_count }} / {{ $promo->usage_limit ?? '∞' }}</div>
                                <div class="progress rounded-pill bg-slate-100" style="height: 4px; max-width: 80px;">
                                    <div class="progress-bar bg-slate-900" style="width: {{ $promo->usage_limit ? ($promo->used_count / $promo->usage_limit) * 100 : 0 }}%"></div>
                                </div>
                            </td>
                            <td class="text-end">
                                <form action="{{ route('admin.promos.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('CRITICAL WARNING: Purging this modifier affects active transaction paths. Proceed?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-action-delete px-2 py-1 rounded-2">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-slate-400">
                                <i class="bi bi-cone-striped fs-1 d-block mb-3 text-slate-300"></i>
                                [NO_INCENTIVES_DEPLOYED]
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-slate-50 border-top border-slate-100 p-3 text-slate-400 font-monospace text-xs text-center">
            MARKETING ENGINE CONTEXT: STATUS_ONLINE | CYCLE DATA SECURED
        </div>
    </div>
</div>

@include('admin.pages.promos.create')

<style>
    .text-slate-900 { color: #0f172a !important; }
    .text-slate-500 { color: #64748b !important; }
    .text-slate-400 { color: #94a3b8 !important; }
    .bg-slate-900 { background-color: #0f172a !important; }
    .bg-slate-50 { background-color: #f8fafc !important; }
    .bg-slate-100 { background-color: #f1f5f9 !important; }
    .border-slate-200 { border-color: #e2e8f0 !important; }
    .border-slate-100 { border-color: #f1f5f9 !important; }
    .station-hero-banner { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); }
    .station-hero-icon { font-size: 8rem; color: #38bdf8; }
    .btn-action-glow { background: #ffffff !important; color: #0f172a !important; border: 1px solid #e2e8f0 !important; }
    .btn-action-glow:hover { background: #0f172a !important; color: #ffffff !important; }
    .btn-action-delete { color: #ef4444; border: 1px solid transparent; }
    .btn-action-delete:hover { background-color: #fef2f2; border-color: #fee2e2; color: #dc2626; }
    .core-sector-table thead th { background-color: #fafafa !important; color: #475569 !important; font-size: 0.68rem !important; padding: 14px 20px !important; text-transform: uppercase; }
    .core-sector-table tbody td { padding: 14px 20px !important; }
    .header-indicator-pill-dark { width: 4px; height: 16px; background-color: #0f172a; }
    .alert-modern-success { background-color: #f0fdf4 !important; border-color: #bbf7d0 !important; color: #166534 !important; }
    .alert-modern-danger { background-color: #fef2f2 !important; border-color: #fecaca !important; color: #991b1b !important; }
    .table-cell-ref { font-size: 0.725rem; }
</style>
@endsection