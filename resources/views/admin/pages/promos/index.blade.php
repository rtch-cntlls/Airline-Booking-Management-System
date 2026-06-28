@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3 mb-4 border-bottom border-secondary-subtle gap-3">
        <div>
            <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 tracking-tight">
                <i class="bi bi-broadcast text-secondary"></i> Yield Modifier & Campaign Incentives Registry
            </h1>
            <p class="text-secondary mb-0 small" style="font-size: 0.825rem;">Inject promotional tariff overrides, manage campaign voucher payloads, and monitor inventory redemption metrics.</p>
        </div>
        <div>
            <button type="button" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold rounded-1 px-3 tracking-wide text-xs py-2 shadow-xs" data-bs-toggle="modal" data-bs-target="#createPromoModal">
                <i class="bi bi-plus-square-fill me-1.5 text-secondary"></i> [F2] Declassify Voucher Payload
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 border border-success-subtle bg-success-subtle text-success-emphasis rounded-1 font-monospace text-xs mb-4 shadow-xs" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> [SYS_OK]: {{ session('success') }}
        </div>
    @endif
    @if(session('error') || $errors->any())
        <div class="p-3 border border-danger-subtle bg-danger-subtle text-danger-emphasis rounded-1 font-monospace text-xs mb-4 shadow-xs" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> [SYS_ERR]: {{ session('error') ?? 'Validation exception encountered during commercial payload authorization.' }}
        </div>
    @endif

    <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                    <tr>
                        <th style="width: 20%; padding: 10px 16px;">CAMPAIGN AUTH CODE</th>
                        <th style="width: 25%; padding: 10px 16px;">TARGET FARE SCOPE</th>
                        <th style="width: 15%; padding: 10px 16px;" class="text-center">INCENTIVE DELTA</th>
                        <th style="width: 20%; padding: 10px 16px;">OPERATIONAL HORIZON WINDOW</th>
                        <th style="width: 12%; padding: 10px 16px;" class="text-center">REDEMPTION LOAD</th>
                        <th style="width: 8%; padding: 10px 16px;" class="text-end">ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="divide-y text-dark">
                    @forelse($promos as $promo)
                        <tr class="campaign-row">
                            <td style="padding: 12px 16px;">
                                <span class="fw-bold bg-light text-primary px-2 py-1 rounded border border-secondary border-opacity-25 shadow-inner" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                    {{ strtoupper($promo->code) }}
                                </span>
                            </td>
                            <td style="padding: 12px 16px;">
                                @if($promo->route)
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="bg-light text-dark border border-secondary border-opacity-25 px-1.5 py-0.5 rounded fw-bold" style="font-size: 0.68rem;">{{ $promo->route->departureAirport->iata_code }}</span>
                                        <i class="bi bi-arrow-right text-muted small px-0.5"></i>
                                        <span class="bg-light text-dark border border-secondary border-opacity-25 px-1.5 py-0.5 rounded fw-bold" style="font-size: 0.68rem;">{{ $promo->route->arrivalAirport->iata_code }}</span>
                                    </div>
                                @else
                                    <span class="text-muted fw-bold tracking-wide" style="font-size: 0.68rem;">[GLOBAL_SYSTEMWIDE]</span>
                                @endif
                            </td>
                            <td style="padding: 12px 16px;" class="text-center fw-bold text-dark card-title h6 mb-0">
                                {{ $promo->type === 'percentage' ? round($promo->value) . '%' : '$' . number_format($promo->value, 2) }} REDUCTION
                            </td>
                            <td style="padding: 12px 16px;" class="text-secondary font-sans">
                                <div style="font-size: 0.68rem;"><span class="text-muted font-monospace text-uppercase">IGNITION:</span> <span class="font-monospace text-dark fw-semibold">{{ $promo->starts_at->format('Y-m-d H:i') }}</span></div>
                                <div style="font-size: 0.68rem;"><span class="text-muted font-monospace text-uppercase">CLOSURE:</span> <span class="font-monospace text-dark fw-semibold">{{ $promo->expires_at->format('Y-m-d H:i') }}</span></div>
                            </td>
                            <td style="padding: 12px 16px;">
                                <div class="text-center fw-bold text-dark mb-1">{{ $promo->used_count }} / {{ $promo->usage_limit ?? '∞' }}</div>
                                <div class="progress rounded-0 bg-secondary-subtle mx-auto" style="height: 3px; max-width: 80px;">
                                    <div class="progress-bar bg-dark" role="progressbar" style="width: {{ $promo->usage_limit ? ($promo->used_count / $promo->usage_limit) * 100 : 0 }}%"></div>
                                </div>
                            </td>
                            <td style="padding: 12px 16px;">
                                <div class="d-flex justify-content-end align-items-center">
                                    <form action="{{ route('admin.promos.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('CRITICAL WARNING: Purging this modifier entirely blocks active commercial transaction paths using this token entry. Proceed?');" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 text-danger text-uppercase fw-bold text-decoration-none" style="font-size: 0.68rem;">[PURGE]</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted text-uppercase font-monospace text-xs" style="background-color: #fafafa;">
                                <i class="bi bi-slash-square d-block mb-2 text-secondary fs-4"></i>
                                [NO_INCENTIVES_DEPLOYED]: Deployed metrics parameter matrix is currently structural empty.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-top border-light-subtle p-3 bg-light d-flex justify-content-between align-items-center" style="font-size: 0.7rem; font-weight: 500;">
            <div class="text-secondary text-uppercase font-monospace text-xs">
                MARKETING ENGINE CONTEXT: STATUS_ONLINE
            </div>
            <div class="text-muted text-xs font-monospace">
                CYCLE DATA SECURED [SYS_OK]
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="createPromoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.promos.store') }}" method="POST" class="modal-content border border-secondary rounded-1 overflow-hidden bg-white shadow">
            @csrf
            <div class="modal-header bg-dark text-light border-bottom border-secondary py-2.5 px-4">
                <h5 class="modal-title fw-bold font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                    <i class="bi bi-terminal-fill text-secondary me-1.5"></i> Voucher Parameter Configuration
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.65rem;"></button>
            </div>
            <div class="modal-body d-flex flex-column gap-3 p-4 text-xs font-monospace">
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Promo Authorization Identifier</label>
                    <input type="text" name="code" class="form-control form-control-sm text-uppercase font-monospace rounded-1 border-light-subtle" placeholder="e.g. FLYSKY2026" required style="letter-spacing: 0.05em;">
                </div>
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Target Fare Constraint Scope</label>
                    <select name="route_id" class="form-select form-select-sm font-monospace rounded-1 border-light-subtle">
                        <option value="">-- SYSTEM-WIDE OVERRIDE (ALL ACTIVE SECTORS) --</option>
                        @foreach($routes as $route)
                            <option value="{{ $route->id }}">
                                SEGMENT: {{ $route->departureAirport->iata_code }} &rarr; {{ $route->arrivalAirport->iata_code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Incentive Formula Formula</label>
                        <select name="type" class="form-select form-select-sm font-monospace rounded-1 border-light-subtle" required>
                            <option value="percentage">PERCENTAGE VALUE SCALE</option>
                            <option value="fixed">FIXED FLAT LIQUIDATION</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Scale Modifier Delta</label>
                        <input type="number" step="0.01" name="value" class="form-control form-control-sm font-monospace rounded-1 border-light-subtle" placeholder="e.g. 15.00" required>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Ignition Launch Window</label>
                        <input type="datetime-local" name="starts_at" class="form-control form-control-sm font-monospace rounded-1 border-light-subtle" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Termination Closure Deadline</label>
                        <input type="datetime-local" name="expires_at" class="form-control form-control-sm font-monospace rounded-1 border-light-subtle" required>
                    </div>
                </div>
                <div>
                    <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Global Seat Redistribution Allotment Cap</label>
                    <input type="number" name="usage_limit" class="form-control form-control-sm font-monospace rounded-1 border-light-subtle" placeholder="NULL VALUE FOR INFINITE DEPLOYMENT">
                </div>
            </div>
            <div class="modal-footer bg-light border-top border-light-subtle p-3">
                <button type="button" class="btn btn-secondary btn-sm font-monospace text-uppercase fw-bold text-xs px-3" data-bs-dismiss="modal">Abstain</button>
                <button type="submit" class="btn btn-dark btn-sm font-monospace text-uppercase fw-bold text-xs px-3">[F8] Authorize Incentive Deployment</button>
            </div>
        </form>
    </div>
</div>

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.725rem !important; }
.campaign-row:hover { background-color: rgba(0, 0, 0, 0.015) !important; }
.font-sans { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; }

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: #ccc; border-radius: 2px; }
::-webkit-scrollbar-thumb:hover { background: #999; }
</style>
@endsection