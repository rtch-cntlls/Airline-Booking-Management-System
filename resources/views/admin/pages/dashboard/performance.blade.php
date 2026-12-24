@extends('layout.admin')

@section('title', 'Network Performance — Skyline Airways')
@section('page_title', 'Network Performance')
@section('content')
<div class="d-flex flex-column gap-3">

    <div class="card border-0 bg-white perf-card">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 pb-3 mb-3">
                <div>
                    <h1 class="h6 fw-semibold mb-1 text-dark">Network Performance Metrics</h1>
                    <p class="text-secondary small mb-0">
                        Real-time tracking of flight throughput, schedule adherence, and active network disruptions.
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

                    @if(request()->hasAny(['start_date', 'end_date', 'p_sort', 'p_dir']))
                        <a href="{{ url()->current() }}" class="range-reset-btn">Reset</a>
                    @endif
                </form>
            </div>

            @include('admin.pages.dashboard.includes.card')
        </div>
    </div>

    @php
        $currentSort = request('p_sort', 'aggregate_flights');
        $currentDir = request('p_dir', 'desc');
        $columns = [
            ['key' => 'departure_airport_id', 'label' => 'Flight Path Sector', 'align' => 'start', 'pad' => 'ps-4'],
            ['key' => 'aggregate_flights', 'label' => 'Network Volume', 'align' => 'end', 'pad' => ''],
            ['key' => 'delayed_flights', 'label' => 'Delayed', 'align' => 'end', 'pad' => ''],
            ['key' => 'cancelled_flights', 'label' => 'Cancelled', 'align' => 'end', 'pad' => ''],
            ['key' => 'reliability', 'label' => 'Reliability (NRI)', 'align' => 'end', 'pad' => 'pe-4'],
        ];
    @endphp

    <div class="card border-0 rounded-3 bg-white">
        <div class="card-header bg-white border-0 p-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-semibold text-dark mb-0">Route Sector Corridors Overview</h2>
                <div class="text-secondary small">Aggregate flight volume, disruptions, and operational reliability scores.</div>
            </div>
            <span class="badge bg-light text-secondary fw-medium perf-meta-badge">
                {{ number_format($routePerformance->total()) }} {{ \Illuminate\Support\Str::plural('corridor', $routePerformance->total()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0 perf-table">
                <thead>
                    <tr class="text-secondary small">
                        @foreach($columns as $col)
                            @php
                                $isActive = $currentSort === $col['key'];
                                $nextDir = ($isActive && $currentDir === 'asc') ? 'desc' : 'asc';
                            @endphp
                            <th class="text-{{ $col['align'] }} {{ $col['pad'] }} fw-medium text-nowrap">
                                <a
                                    href="{{ request()->fullUrlWithQuery(['p_sort' => $col['key'], 'p_dir' => $nextDir]) }}"
                                    class="perf-sort-link {{ $isActive ? 'is-sorted' : '' }}"
                                >
                                    <span>{{ $col['label'] }}</span>
                                    @if($isActive)
                                        <i class="bi {{ $currentDir === 'asc' ? 'bi-caret-up-fill' : 'bi-caret-down-fill' }}"></i>
                                    @else
                                        <i class="bi bi-arrow-down-up perf-sort-idle"></i>
                                    @endif
                                </a>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($routePerformance as $rp)
                        @php
                            $reliability = (float) ($rp->reliability ?? 0);
                            $statusClass = $reliability < 75 ? 'perf-pill--danger' : ($reliability < 90 ? 'perf-pill--warning' : 'perf-pill--success');
                            $barClass = $reliability < 75 ? 'bg-danger' : ($reliability < 90 ? 'bg-warning' : 'bg-success');
                        @endphp
                        <tr class="perf-row">
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-2 fw-semibold text-dark">
                                    <span>{{ strtoupper($rp->departureAirport->iata_code ?? '---') }}</span>
                                    <i class="bi bi-arrow-right text-secondary perf-arrow"></i>
                                    <span>{{ strtoupper($rp->arrivalAirport->iata_code ?? '---') }}</span>
                                </div>
                                <div class="text-secondary perf-subtext">
                                    {{ $rp->departureAirport->city ?? '' }} &rarr; {{ $rp->arrivalAirport->city ?? '' }}
                                </div>
                            </td>
                            <td class="text-end py-3 text-dark perf-num">
                                <span class="fw-semibold">{{ number_format($rp->aggregate_flights) }}</span>
                                <span class="text-secondary perf-unit ms-1">legs</span>
                            </td>
                            <td class="text-end py-3 perf-num">
                                <span class="{{ $rp->delayed_flights > 0 ? 'text-warning fw-semibold' : 'text-secondary opacity-50' }}">
                                    {{ number_format($rp->delayed_flights) }}
                                </span>
                            </td>
                            <td class="text-end py-3 perf-num">
                                <span class="{{ $rp->cancelled_flights > 0 ? 'text-danger fw-semibold' : 'text-secondary opacity-50' }}">
                                    {{ number_format($rp->cancelled_flights) }}
                                </span>
                            </td>
                            <td class="text-end pe-4 py-3">
                                <div class="d-inline-flex flex-column align-items-end gap-1">
                                    <span class="badge fw-semibold perf-pill {{ $statusClass }} perf-num">
                                        {{ number_format($reliability, 1) }}%
                                    </span>
                                    <div class="progress perf-track">
                                        <div
                                            class="progress-bar {{ $barClass }}"
                                            role="progressbar"
                                            style="width: {{ min(100, max(0, $reliability)) }}%;"
                                            aria-valuenow="{{ round($reliability, 1) }}"
                                            aria-valuemin="0"
                                            aria-valuemax="100"
                                        ></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center gap-1 text-secondary small">
                                    <i class="bi bi-radar fs-4 opacity-50"></i>
                                    <span class="fw-medium text-dark">No Active Telemetry</span>
                                    <span>There are currently no flight paths or active route corridors to display.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($routePerformance->hasPages())
            <div class="card-footer bg-white border-0 py-3 px-4">
                {{ $routePerformance->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>
@endsection
@push('scripts')
    <script src="{{ asset('scripts/admin/range-picker.js') }}"></script>
@endpush

