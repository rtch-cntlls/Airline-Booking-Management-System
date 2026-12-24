@php
    $labelsArr = collect($routeLabels ?? [])->values();
    $valuesArr = collect($routeValues ?? [])->map(fn ($v) => (float) $v)->values();
    $yieldArr = collect($routeEfficiency ?? [])->map(fn ($v) => (float) $v)->values();
    $totalSectorRevenue = (float) $valuesArr->sum();
    $avgYieldPerNm = $yieldArr->count() > 0 ? (float) $yieldArr->avg() : 0.0;
@endphp

<div class="card border-0 bg-white h-100 route-chart-card">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-3 border-bottom">
            <div>
                <h2 class="h6 fw-semibold text-dark mb-1">High-Performance Sector Audit</h2>
                <p class="text-secondary small mb-0">Comparative revenue and yield efficiency across top corridors.</p>
            </div>

            <div class="btn-group btn-group-sm" role="group" aria-label="Sector metric mode">
                <button
                    type="button"
                    class="btn btn-outline-secondary active"
                    data-route-metric="revenue"
                    aria-pressed="true"
                >
                    Revenue
                </button>
                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-route-metric="yield"
                    aria-pressed="false"
                >
                    Yield / nm
                </button>
            </div>
        </div>

        @if($labelsArr->isEmpty())
            <div class="d-flex flex-column align-items-center justify-content-center gap-2 text-secondary small flex-grow-1 route-stage">
                <i class="bi bi-bar-chart-line fs-3 text-secondary"></i>
                <span>No active route telemetry available for visualization.</span>
            </div>
        @else
            <div class="row g-0 border-bottom">
                <div class="col-6 py-3 pe-3 border-end">
                    <div class="text-secondary small">Top Corridors Total</div>
                    <div class="fw-semibold text-dark route-tabular">
                        ₱{{ number_format($totalSectorRevenue, 0) }}
                    </div>
                </div>
                <div class="col-6 py-3 ps-3">
                    <div class="text-secondary small">Avg. Yield / nm</div>
                    <div class="fw-semibold text-dark route-tabular">
                        ₱{{ number_format($avgYieldPerNm, 1) }}
                    </div>
                </div>
            </div>

            <div class="position-relative pt-3 flex-grow-1 route-stage">
                <canvas
                    id="routeBarChart"
                    data-labels='@json($labelsArr)'
                    data-revenue='@json($valuesArr)'
                    data-yield='@json($yieldArr)'
                ></canvas>
            </div>
        @endif
    </div>
</div>
<script src="{{ asset('scripts/chart/route-chart.js') }}"></script>