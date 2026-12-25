<div class="row g-3 mb-2">
    @foreach($summaryCards as $card)
        @php
            $growth = (float) ($card['growth'] ?? 0);
            $isPositive = $growth >= 0;
        @endphp
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border border-light shadow-sm bg-white h-100 booking-kpi-card">
                <div class="card-body p-3 p-md-4 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        <span class="small fw-medium text-dark text-uppercase text-truncate">
                            {{ $card['title'] }}
                        </span>
                        <span class="badge bg-light text-secondary fw-medium booking-meta-badge">
                            {{ $card['badge'] }}
                        </span>
                    </div>

                    <div class="d-flex align-items-baseline justify-content-between gap-2">
                        <div class="fs-4 fw-semibold text-dark">
                            {{ number_format((int) ($card['value'] ?? 0)) }}
                        </div>
                        <span class="small fw-medium {{ $isPositive ? 'text-success' : 'text-danger' }}">
                            <i class="bi {{ $isPositive ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i>
                            {{ number_format(abs($growth), 1) }}%
                        </span>
                    </div>

                    <div class="text-secondary mt-2 booking-subtext">
                        vs. prior week
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
