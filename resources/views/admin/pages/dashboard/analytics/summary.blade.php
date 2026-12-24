<div class="card bg-white border-0 rounded-3">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 pb-3 mb-3">
            <div>
                <h1 class="h6 fw-semibold mb-1 text-dark">Executive Operational Summary</h1>
                <p class="text-secondary small mb-0">
                    Confirmed bookings, refunds, cancellations, and sector yield for the selected window.
                </p>
            </div>

            <form method="GET" action="{{ url()->current() }}" id="rangeFilterForm" class="d-flex flex-wrap align-items-center gap-2">
                @foreach(request()->except(['start_date', 'end_date']) as $key => $val)
                    @if(is_scalar($val))
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endif
                @endforeach

                <input type="hidden" name="start_date" id="rangeStartInput" value="{{ request('start_date', now()->subDays(30)->format('Y-m-d')) }}">
                <input type="hidden" name="end_date" id="rangeEndInput" value="{{ request('end_date', now()->format('Y-m-d')) }}">

                <div class="range-presets" role="group" aria-label="Quick ranges">
                    <button type="button" class="range-preset-btn" data-days="7">7D</button>
                    <button type="button" class="range-preset-btn" data-days="30">30D</button>
                    <button type="button" class="range-preset-btn" data-days="90">90D</button>
                </div>

                <div class="position-relative" id="rangePickerRoot">
                    <button type="button" class="range-trigger" id="rangeTrigger" aria-expanded="false">
                        <i class="bi bi-calendar3"></i>
                        <span id="rangeDisplay">Loading range...</span>
                        <i class="bi bi-chevron-down"></i>
                    </button>

                    <div class="range-popover" id="rangePopover" hidden>
                        <div class="range-popover-head">
                            <button type="button" class="range-nav-btn" id="prevMonthBtn" aria-label="Previous month">
                                <i class="bi bi-chevron-left"></i>
                            </button>
                            <div class="range-month-label" id="rangeMonthLabel"></div>
                            <button type="button" class="range-nav-btn" id="nextMonthBtn" aria-label="Next month">
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>

                        <div class="range-weekdays">
                            <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                        </div>
                        <div class="range-days" id="rangeDaysGrid"></div>

                        <div class="range-popover-foot">
                            <div class="range-hint" id="rangeHint">Select start and end date</div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="rangeCancelBtn">Cancel</button>
                                <button type="submit" class="btn btn-sm btn-dark px-3">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>

                @if(request()->hasAny(['start_date', 'end_date', 'sort', 'dir', 'r_sort', 'r_dir']))
                    <a href="{{ url()->current() }}" class="range-reset-btn">Reset</a>
                @endif
            </form>
        </div>

        <div class="row g-3">
            @foreach($summaryCards as $card)
                @php
                    $growth = (float) ($card['growth'] ?? 0);
                    $isPositive = $growth >= 0;
                @endphp
                <div class="col-6 col-md-3">
                    <div class="border border-light rounded-3 shadow-sm px-4 py-3 bg-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-semibold text-dark text-uppercase">{{ $card['title'] }}</span>
                            <span class="badge rounded-1 fw-medium text-dark d-lg-block d-none">
                                {{ $card['badge'] }}
                            </span>
                        </div>

                        <div class="d-flex align-items-baseline justify-content-between gap-2">
                            <div class="fs-4 fw-bold text-dark" style="font-variant-numeric: tabular-nums;">
                                {{ $card['value'] }}
                            </div>
                            <span class="small fw-medium {{ $isPositive ? 'text-success' : 'text-danger' }}" style="font-variant-numeric: tabular-nums;">
                                <i class="bi {{ $isPositive ? 'bi-arrow-up-right' : 'bi-arrow-down-right' }}"></i>{{ number_format(abs($growth), 1) }}%
                            </span>
                        </div>

                        <div class="text-secondary mt-2" style="font-size: 12px;">
                            vs. prior period
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@push('scripts')
    <script src="{{ asset('scripts/admin/range-picker.js') }}"></script>
@endpush

