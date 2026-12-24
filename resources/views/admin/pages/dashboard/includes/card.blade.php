<div class="row g-3 mb-2">
    @foreach($summaryCards as $card)
        @php
            $growth = (float) ($card['growth'] ?? 0);
            $isPositive = $growth >= 0;
        @endphp
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border border-light shadow-sm bg-white h-100 summary-kpi-card">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-semibold text-dark text-uppercase">{{ $card['title'] }}</span>
                        <span class="badge rounded-1 fw-medium text-dark d-lg-block d-none">
                            {{ $card['badge'] }}
                        </span>
                    </div>

                    <div class="d-flex align-items-baseline justify-content-between gap-2">
                        <div class="fs-4 fw-bold text-dark summary-kpi-value">
                            {{ $card['value'] }}
                        </div>
                        <span class="small fw-medium summary-kpi-trend {{ $isPositive ? 'text-success' : 'text-danger' }}">
                            <i class="bi {{ $isPositive ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i>
                            {{ number_format(abs($growth), 1) }}%
                        </span>
                    </div>

                    <div class="text-secondary mt-2 summary-kpi-sub">
                        vs. prior period
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
