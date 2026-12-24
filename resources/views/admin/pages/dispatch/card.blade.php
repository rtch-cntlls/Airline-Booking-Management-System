<div class="card border-0 bg-white mb-2 dispatch-strip-card">
    <div class="row g-0">
        @foreach($summaryCards as $card)
            @php
                $growth = (float) ($card['growth'] ?? 0);
                $isPositive = $growth >= 0;
            @endphp
            <div class="col-6 col-md-4 col-xl-2 dispatch-strip-cell">
                <div class="p-3 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        <span class="small fw-medium text-dark text-uppercase text-truncate">
                            {{ $card['title'] }}
                        </span>
                        <span class="badge bg-light text-secondary fw-medium dispatch-kpi-badge">
                            {{ $card['badge'] }}
                        </span>
                    </div>

                    <div class="d-flex align-items-baseline justify-content-between gap-2">
                        <div class="fs-4 fw-bold text-dark dispatch-kpi-value">
                            {{ number_format((int) ($card['value'] ?? 0)) }}
                        </div>
                        <span class="small fw-medium dispatch-kpi-trend {{ $isPositive ? 'text-success' : 'text-danger' }}">
                            <i class="bi {{ $isPositive ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i>
                            {{ number_format(abs($growth), 1) }}%
                        </span>
                    </div>

                    <div class="text-secondary mt-2 dispatch-kpi-sub">
                        vs. prior week
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
