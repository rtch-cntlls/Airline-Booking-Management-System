@php
    $statuses = ['Scheduled', 'Boarding', 'Departed', 'Landed', 'Delayed', 'Cancelled'];
    $activeStatus = request('status', '');
    $activeSearch = request('search', '');
    $hasFilters = filled($activeSearch) || filled($activeStatus);
@endphp

<div class="card border-0 bg-white dispatch-filter-card">
    <div class="card-body p-3">
        <form action="{{ route('admin.dispatch.index') }}" method="GET" id="dispatchFilterForm" class="d-flex flex-column gap-3">
            @foreach(request()->except(['search', 'status', 'page']) as $key => $val)
                @if(is_scalar($val))
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endif
            @endforeach

            <input type="hidden" name="status" id="dispatchStatusInput" value="{{ $activeStatus }}">

            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-6 col-lg-5">
                    <div class="input-group rounded-pill border overflow-hidden dispatch-search-group">
                        <span class="input-group-text bg-light border-0 ps-3 text-secondary">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            id="dispatchSearchInput"
                            value="{{ $activeSearch }}"
                            placeholder="Search flight number or tail..."
                            autocomplete="off"
                            class="form-control border-0 bg-light text-dark"
                        >
                        @if(filled($activeSearch))
                            <button
                                type="button"
                                class="btn btn-light border-0 pe-3 text-secondary dispatch-clear-btn"
                                data-clear-search
                                aria-label="Clear search"
                            >
                                <i class="bi bi-x-lg"></i>
                            </button>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-md-auto d-flex flex-wrap align-items-center gap-2 ms-md-auto">
                    @if($hasFilters)
                        <span class="badge bg-light text-secondary fw-medium dispatch-filter-count">
                            {{ (filled($activeSearch) ? 1 : 0) + (filled($activeStatus) ? 1 : 0) }} active
                        </span>
                    @endif

                    <button type="submit" class="btn btn-sm btn-dark px-3 py-2 rounded-pill">
                        <i class="bi bi-funnel me-1"></i>Apply Filters
                    </button>

                    @if($hasFilters)
                        <a href="{{ route('admin.dispatch.index', request()->except(['search', 'status', 'page'])) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                            Reset
                        </a>
                    @endif
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-1 pt-2 border-top">
                <button
                    type="button"
                    class="dispatch-chip {{ $activeStatus === '' ? 'is-active' : '' }}"
                    data-status-chip=""
                >
                    <span>All</span>
                </button>

                @foreach($statuses as $status)
                    <button
                        type="button"
                        class="dispatch-chip {{ $activeStatus === $status ? 'is-active' : '' }}"
                        data-status-chip="{{ $status }}"
                    >
                        <span class="dispatch-chip-dot dispatch-dot--{{ strtolower($status) }}"></span>
                        <span>{{ $status }}</span>
                    </button>
                @endforeach
            </div>
        </form>
    </div>
</div>
