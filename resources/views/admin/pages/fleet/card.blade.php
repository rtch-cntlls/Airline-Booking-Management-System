<div class="row g-3 mb-2">
    @foreach($summaryCards as $card)
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card rounded-2 border-0 shadow-sm h-100 bg-white overflow-hidden">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 0.05em;">
                        {{ $card['title'] }}
                    </span>
                    <span class="badge rounded-pill" style="background-color: {{ $card['style']['bg'] }}; color: {{ $card['style']['text'] }}; font-size: 0.6rem;">
                        {{ $card['badge'] }}
                    </span>
                </div>

                <div class="d-flex align-items-baseline justify-content-between">
                    <h3 class="h3 fw-bolder mb-0" style="color: {{ $card['style']['text'] }}">
                        {{ $card['value'] }}
                    </h3>
                    <span class="px-2 py-1 rounded-2 small fw-bold {{ $card['growth'] >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}" 
                          style="font-size: 0.75rem;">
                        <i class="bi {{ $card['growth'] >= 0 ? 'bi-graph-up-arrow' : 'bi-graph-down-arrow' }} me-1"></i>
                        {{ number_format(abs($card['growth']), 1) }}%
                    </span>
                </div>
                
                <p class="text-muted mt-2 mb-0" style="font-size: 0.65rem;">Compared to previous week</p>
            </div>
        </div>
    </div>
    @endforeach
</div>