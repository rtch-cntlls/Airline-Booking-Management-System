@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center pb-3 mb-4 border-bottom border-secondary-subtle gap-3">
        <div>
            <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 tracking-tight">
                <i class="bi bi-graph-up-arrow text-secondary"></i>
                Revenue Accounting & Yield Auditing Terminal
            </h1>
            <p class="text-secondary mb-0 small" style="font-size: 0.825rem;">Monitor real-time cash liquidation, physical segment load-factors, and airframe asset optimization indexes.</p>
        </div>
        <div class="bg-white px-3 py-1.5 rounded-2 border border-light-subtle shadow-xs font-monospace text-xs text-muted d-flex align-items-center gap-2">
            <span class="spinner-grow spinner-grow-sm text-success" style="width: 8px; height: 8px;" role="status"></span>
            LEDGER STATUS: SYNCHRONIZED
        </div>
    </div>

    <div class="row g-3 mb-4 font-monospace text-xs">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="border border-light-subtle rounded-2 p-3 bg-light shadow-xs h-100 position-relative">
                <span class="text-muted text-uppercase tracking-wider d-block mb-1" style="font-size: 0.65rem; font-weight: 700;">Gross Revenue Liquidation</span>
                <h3 class="h4 fw-bold text-dark mb-0 font-monospace">₱{{ number_format($revenueMetrics['gross_revenue'], 2) }}</h3>
                <span class="text-muted text-uppercase" style="font-size: 0.65rem;">[REV_ACTUAL_PHP]</span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="border border-light-subtle rounded-2 p-3 bg-light shadow-xs h-100 position-relative">
                <span class="text-muted text-uppercase tracking-wider d-block mb-1" style="font-size: 0.65rem; font-weight: 700;">Confirmed Ticket Stock (Issued)</span>
                <h3 class="h4 fw-bold text-dark mb-0 font-monospace">{{ number_format($revenueMetrics['total_bookings']) }}</h3>
                <span class="text-muted text-uppercase" style="font-size: 0.65rem;">[SEGMENT_COUPONS_OK]</span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="border border-light-subtle rounded-2 p-3 bg-light shadow-xs h-100 position-relative">
                <span class="text-muted text-uppercase tracking-wider d-block mb-1" style="font-size: 0.65rem; font-weight: 700;">Voided Coupon Outflows</span>
                <h3 class="h4 fw-bold text-danger mb-0 font-monospace">₱{{ number_format($revenueMetrics['refunded_capital'], 2) }}</h3>
                <span class="text-muted text-uppercase" style="font-size: 0.65rem;">[REFUNDED_AMORTIZATION]</span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="border border-light-subtle rounded-2 p-3 bg-light shadow-xs h-100 position-relative">
                <span class="text-muted text-uppercase tracking-wider d-block mb-1" style="font-size: 0.65rem; font-weight: 700;">Purged Booking Dispositions</span>
                <h3 class="h4 fw-bold text-muted mb-0 font-monospace">{{ number_format($revenueMetrics['cancelled_count']) }}</h3>
                <span class="text-muted text-uppercase" style="font-size: 0.65rem;">[PNR_STATUS_CANCEL]</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-xl-6">
            <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                        <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                            <tr>
                                <th style="padding: 10px 16px;">CABIN_CLASS_ID</th>
                                <th style="padding: 10px 16px;" class="text-center">COUPONS_ISSUED</th>
                                <th style="padding: 10px 16px;" class="text-center">GROSS_LIQUIDATION</th>
                                <th style="padding: 10px 16px;" class="text-end">UNIT_YIELD_AVG</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-dark">
                            @foreach($yieldByClass as $yield)
                                <tr class="revenue-row">
                                    <td style="padding: 12px 16px;" class="fw-bold text-dark text-uppercase">
                                        <i class="bi bi-tag-fill text-secondary me-1.5"></i>[{{ substr($yield->class, 0, 1) }}] {{ $yield->class }}
                                    </td>
                                    <td style="padding: 12px 16px;" class="text-center text-secondary">
                                        {{ sprintf('%04d', $yield->tickets_issued) }}
                                    </td>
                                    <td style="padding: 12px 16px;" class="text-center fw-bold text-primary">
                                        ₱{{ number_format($yield->gross_sales, 2) }}
                                    </td>
                                    <td style="padding: 12px 16px;" class="text-end fw-bold text-success">
                                        ₱{{ number_format($yield->average_yield, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-top border-light-subtle p-2.5 bg-light d-flex justify-content-between align-items-center" style="font-size: 0.68rem; font-weight: 500;">
                    <div class="text-secondary text-uppercase font-monospace text-xs">
                        METRIC SET: CABIN_YIELD_BALANCER
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="border border-secondary-subtle rounded-1 overflow-hidden bg-white shadow-xs">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-xs font-monospace">
                        <thead class="bg-dark text-light border-bottom border-secondary text-uppercase tracking-wider" style="font-size: 0.68rem; font-weight: 700;">
                            <tr>
                                <th style="padding: 10px 16px;">ROUTE_SECTOR_PAIR</th>
                                <th style="padding: 10px 16px;" class="text-center">DISTANCE_STAGE</th>
                                <th style="padding: 10px 16px;" class="text-end">CALCULATED_REVENUE_OUTPUT</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y text-dark">
                            @forelse($topRoutes as $route)
                                <tr class="revenue-row">
                                    <td style="padding: 12px 16px;">
                                        <div class="d-flex align-items-center gap-1.5">
                                            <span class="fw-bold bg-light text-dark px-2 py-0.5 rounded border border-secondary border-opacity-25 shadow-inner" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                                {{ strtoupper($route->departureAirport->iata_code) }}
                                            </span>
                                            <i class="bi bi-arrow-right text-muted small mx-0.5"></i>
                                            <span class="fw-bold bg-light text-dark px-2 py-0.5 rounded border border-secondary border-opacity-25 shadow-inner" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                                {{ strtoupper($route->arrivalAirport->iata_code) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td style="padding: 12px 16px;" class="text-center text-secondary">
                                        {{ sprintf('%04d', $route->distance_miles) }} NM
                                    </td>
                                    <td style="padding: 12px 16px;" class="text-end fw-bold text-dark card-title h6 mb-0">
                                        ₱{{ number_format($route->route_revenue, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted text-uppercase font-monospace text-xs" style="background-color: #fafafa;">
                                        <i class="bi bi-slash-square d-block mb-2 text-secondary fs-4"></i>
                                        [SYS_ALERT]: No localized flight segment accounting matches tracked down.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-top border-light-subtle p-2.5 bg-light d-flex justify-content-between align-items-center" style="font-size: 0.68rem; font-weight: 500;">
                    <div class="text-secondary text-uppercase font-monospace text-xs">
                        METRIC SET: SECTOR_VOLUME_PERFORMANCE
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.725rem !important; }
.revenue-row:hover { background-color: rgba(0, 0, 0, 0.015) !important; }

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: #ccc; border-radius: 2px; }
::-webkit-scrollbar-thumb:hover { background: #999; }
</style>
@endsection