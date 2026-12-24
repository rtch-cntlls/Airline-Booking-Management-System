@php
    $cabins = [
        ['name' => 'First', 'key' => 'first', 'swatch' => 'cabin-swatch--first'],
        ['name' => 'Business', 'key' => 'business', 'swatch' => 'cabin-swatch--business'],
        ['name' => 'Economy', 'key' => 'economy', 'swatch' => 'cabin-swatch--economy'],
    ];

    $totalYield = (float) ($cabinValues->sum() ?? 0);
    $chartLabels = collect($cabins)->pluck('name')->values();
    $chartValues = collect($cabins)->map(function ($cabin) use ($yieldByClass) {
        $row = $yieldByClass->first(fn ($item) => strtolower((string) $item->class) === $cabin['key']);
        return $row ? (float) $row->gross_sales : 0.0;
    })->values();
@endphp

<div class="d-flex flex-column h-100">
    <div class="d-flex justify-content-between align-items-start gap-2 pb-3 border-bottom">
        <div>
            <h2 class="h6 fw-semibold text-dark mb-0">Yield Composition Breakdown</h2>
            <div class="text-secondary small">Revenue share across First, Business, and Economy cabins.</div>
        </div>
        <span class="text-secondary small  cabin-tabular">
            ₱{{ number_format($totalYield, 0) }}
        </span>
    </div>

    <div class="row g-4 align-items-center pt-3 flex-grow-1">
        <div class="col-12 col-sm-5">
            <div class="position-relative mx-auto cabin-donut-wrap">
                <canvas
                    id="cabinDonutChart"
                    data-labels='@json($chartLabels)'
                    data-values='@json($chartValues)'
                    data-total-label="₱{{ number_format($totalYield, 0) }}"
                ></canvas>
            </div>
        </div>

        <div class="col-12 col-sm-7">
            <div class="list-group list-group-flush">
                @foreach($cabins as $index => $cabin)
                    @php
                        $val = (float) ($chartValues[$index] ?? 0);
                        $share = $totalYield > 0 ? ($val / $totalYield) * 100 : 0;
                    @endphp
                    <div class="list-group-item px-0 py-3 bg-transparent border-0">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <span class="rounded-circle d-inline-block cabin-swatch {{ $cabin['swatch'] }}"></span>
                                <span class="fw-medium text-dark text-truncate">{{ $cabin['name'] }} Class</span>
                            </div>
                            <div class="d-flex align-items-baseline gap-2  cabin-tabular">
                                <span class="text-secondary small">{{ number_format($share, 1) }}%</span>
                                <span class="fw-semibold text-dark">₱{{ number_format($val, 0) }}</span>
                            </div>
                        </div>
                        <div class="progress cabin-progress">
                            <div
                                class="progress-bar {{ $cabin['swatch'] }}"
                                role="progressbar"
                                style="width: {{ min(100, max(0, $share)) }}%;"
                                aria-valuenow="{{ round($share, 1) }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            ></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

 <script src="{{ asset('scripts/chart/cabin-chart.js') }}"></script>
