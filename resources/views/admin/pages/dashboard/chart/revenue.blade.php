<div class="card border-0 bg-white rounded-3 mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-3 border-bottom">
            <div>
                <h6 class="fw-semibold text-dark mb-1">Revenue Velocity Trend</h6>
                <p class="text-secondary small mb-0">Daily gross intake vs. 7-day moving average</p>
            </div>

            <div class="btn-group btn-group-sm" role="group" aria-label="Chart series toggles">
                <button
                    type="button"
                    class="btn btn-outline-dark active d-inline-flex align-items-center gap-2"
                    data-series-toggle="0"
                    aria-pressed="true"
                >
                    <span>Daily</span>
                </button>
                <button
                    type="button"
                    class="btn btn-outline-dark active d-inline-flex align-items-center gap-2"
                    data-series-toggle="1"
                    aria-pressed="true"
                >
                    <span>7-Day MA</span>
                </button>
            </div>
        </div>

        @if(empty($dataPoints))
            <div class="d-flex flex-column align-items-center justify-content-center gap-2 text-secondary small rev-stage">
                <i class="bi bi-graph-up fs-3 text-secondary"></i>
                <span>Insufficient data for revenue trend analysis.</span>
            </div>
        @else
            @php
                $totalRevenue = array_sum($dataPoints);
                $avgRevenue = count($dataPoints) > 0 ? $totalRevenue / count($dataPoints) : 0;
                $peakRevenue = count($dataPoints) > 0 ? max($dataPoints) : 0;
            @endphp

            <div class="row g-0 border-bottom">
                <div class="col-12 col-sm-4 py-3 pe-sm-3 border-bottom border-sm-bottom-0 border-sm-end">
                    <div class="text-secondary small">Period Total</div>
                    <div class="fw-semibold text-dark font-monospace rev-tabular">
                        ₱{{ number_format($totalRevenue, 0) }}
                    </div>
                </div>
                <div class="col-12 col-sm-4 py-3 px-sm-3 border-bottom border-sm-bottom-0 border-sm-end">
                    <div class="text-secondary small">Daily Avg</div>
                    <div class="fw-semibold text-dark font-monospace rev-tabular">
                        ₱{{ number_format($avgRevenue, 0) }}
                    </div>
                </div>
                <div class="col-12 col-sm-4 py-3 ps-sm-3">
                    <div class="text-secondary small">Peak Day</div>
                    <div class="fw-semibold text-dark font-monospace rev-tabular">
                        ₱{{ number_format($peakRevenue, 0) }}
                    </div>
                </div>
            </div>

            <div class="position-relative pt-3 rev-stage">
                <canvas
                    id="revenueChart"
                    data-labels='@json($labels)'
                    data-values='@json($dataPoints)'
                    data-moving-average='@json($movingAverage)'
                ></canvas>
            </div>
        @endif
    </div>
</div>
    <script src="{{ asset('scripts/chart/revenue-chart.js') }}"></script>

