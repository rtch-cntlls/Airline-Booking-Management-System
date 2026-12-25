<div class="row g-3 mb-2">
    @foreach($summaryCards as $card)
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border border-light shadow-sm bg-white h-100 seats-kpi-card">
                <div class="card-body p-3 p-md-4 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        <span class="small fw-semibold text-dark text-uppercase text-truncate">
                            {{ $card['title'] }}
                        </span>
                        <span class="badge bg-light text-secondary fw-medium seats-meta-badge">
                            {{ $card['badge'] }}
                        </span>
                    </div>

                    <div class="fs-4 fw-bold text-dark">
                        {{ $card['value'] }}
                    </div>

                    <div class="text-secondary mt-2 seats-subtext">
                        Current fleet status
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
