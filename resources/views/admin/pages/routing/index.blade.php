@extends('layout.admin')

@section('title', 'Route Engineering — Skyline Airways')
@section('page_title', 'Route Engineering')

@section('content')
<div class="d-flex flex-column gap-3">

    {{-- Header + Summary Strip --}}
    <div class="card border-0 bg-white routing-card">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 pb-3 mb-3">
                <div>
                    <h1 class="h6 fw-semibold text-dark mb-1">Route Engineering &amp; Corridor Management</h1>
                    <p class="text-secondary small mb-0">
                        Define new flight paths, configure dynamic pricing, and manage network-wide connectivity.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-dark px-3 py-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#createRouteModal">
                        <i class="bi bi-plus-lg me-1"></i>Initialize New Sector
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3 py-2 rounded-pill">
                        <i class="bi bi-download me-1"></i>Export Registry
                    </button>
                </div>
            </div>

            @include('admin.pages.routing.card')
        </div>
    </div>

    {{-- Search Filter --}}
    <form action="{{ route('admin.routing.index') }}" method="GET" class="row g-2 align-items-center">
        @foreach(request()->except(['search', 'page']) as $key => $val)
            @if(is_scalar($val))
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endif
        @endforeach

        <div class="col-12 col-md-6 col-lg-5">
            <div class="input-group rounded-pill overflow-hidden routing-search-group">
                <span class="input-group-text border-0 ps-3 text-secondary">
                    <i class="bi bi-search"></i>
                </span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by IATA code, city, or airport..."
                    autocomplete="off"
                    class="form-control border-0 p-2 text-dark"
                >
            </div>
        </div>

        <div class="col-12 col-md-auto d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-dark px-4 py-2 rounded-pill">
                <i class="bi bi-funnel me-1"></i>Filter Parameters
            </button>
            @if(request()->filled('search'))
                <a href="{{ route('admin.routing.index', request()->except(['search', 'page'])) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2">
                    Reset
                </a>
            @endif
        </div>
    </form>

    @include('components.alert')

    {{-- Sector Routing Registry Matrix --}}
    @php
        $currentSort = request('p_sort', 'id');
        $currentDir = request('p_dir', 'desc');
        $routeCols = [
            ['key' => 'departureAirport.iata_code', 'label' => 'Sector Path & Coverage', 'align' => 'start', 'pad' => 'ps-4'],
            ['key' => 'distance_miles', 'label' => 'Distance', 'align' => 'end', 'pad' => ''],
            ['key' => 'estimated_duration_minutes', 'label' => 'Block Duration', 'align' => 'end', 'pad' => ''],
            ['key' => 'base_price', 'label' => 'Base Tariff', 'align' => 'end', 'pad' => ''],
            ['key' => null, 'label' => 'Management', 'align' => 'end', 'pad' => 'pe-4'],
        ];
    @endphp

    <div class="card border-0 bg-white routing-card">
        <div class="card-header bg-white border-0 p-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-semibold text-dark mb-0">Sector Routing Registry Matrix</h2>
                <div class="text-secondary small">Operational flight corridors, block times, and base fare structure.</div>
            </div>
            <span class="badge bg-light text-secondary fw-medium routing-meta-badge">
                {{ number_format($routes->total()) }} {{ \Illuminate\Support\Str::plural('sector', $routes->total()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle mb-0 routing-table">
                <thead>
                    <tr class="text-secondary">
                        @foreach($routeCols as $col)
                            @php
                                $isSortable = !empty($col['key']);
                                $isActive = $isSortable && $currentSort === $col['key'];
                                $nextDir = ($isActive && $currentDir === 'asc') ? 'desc' : 'asc';
                            @endphp
                            <th class="text-{{ $col['align'] }} {{ $col['pad'] }} fw-medium text-uppercase text-nowrap">
                                @if($isSortable)
                                    <a
                                        href="{{ request()->fullUrlWithQuery(['p_sort' => $col['key'], 'p_dir' => $nextDir]) }}"
                                        class="routing-sort-link {{ $isActive ? 'is-sorted' : '' }}"
                                    >
                                        <span>{{ $col['label'] }}</span>
                                        @if($isActive)
                                            <i class="bi {{ $currentDir === 'asc' ? 'bi-caret-up-fill' : 'bi-caret-down-fill' }}"></i>
                                        @else
                                            <i class="bi bi-arrow-down-up routing-sort-idle"></i>
                                        @endif
                                    </a>
                                @else
                                    <span>{{ $col['label'] }}</span>
                                @endif
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($routes as $rt)
                        @php
                            $mins = (int) ($rt->estimated_duration_minutes ?? 0);
                            $hours = intdiv($mins, 60);
                            $remMins = $mins % 60;
                        @endphp
                        <tr class="routing-row">
                            <td class="ps-4 py-2">
                                <div class="d-flex align-items-center gap-2 fw-semibold text-dark">
                                    <span>{{ strtoupper($rt->departureAirport->iata_code ?? '---') }}</span>
                                    <i class="bi bi-arrow-right text-dark routing-arrow"></i>
                                    <span>{{ strtoupper($rt->arrivalAirport->iata_code ?? '---') }}</span>
                                </div>
                                <div class="text-secondary routing-subtext">
                                    {{ $rt->departureAirport->name ?? '' }} &rarr; {{ $rt->arrivalAirport->name ?? '' }}
                                </div>
                            </td>
                            <td class="text-end py-2 fw-semibold text-dark">
                                {{ number_format($rt->distance_miles) }} <span class="text-secondary">NM</span>
                            </td>
                            <td class="text-end py-2 fw-semibold text-dark">
                                {{ $hours }}h {{ sprintf('%02d', $remMins) }}m
                            </td>
                            <td class="text-end py-2 fw-semibold text-success">
                                ₱{{ number_format($rt->base_price, 2) }}
                            </td>
                            <td class="text-end pe-4 py-2">
                                <form
                                    action="{{ route('admin.routing.destroy', $rt->id) }}"
                                    method="POST"
                                    data-confirm="Purge this routing segment from active tracking?"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn border-0 btn-outline-danger py-1 px-2" aria-label="Delete route">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center gap-1 text-secondary small">
                                    <i class="bi bi-bezier2 fs-4 opacity-50"></i>
                                    <span class="fw-medium text-dark">No Sectors Registered</span>
                                    <span>Configure new flight corridors to populate the registry.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($routes->hasPages())
            <div class="card-footer bg-white pt-3">
                {{ $routes->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    {{-- Dynamic Pricing Modifier Ruleset --}}
    <div class="card border-0 bg-white routing-card mb-2">
        <div class="card-header bg-white border-0 p-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-semibold text-dark mb-0">Dynamic Pricing Modifier Ruleset</h2>
                <div class="text-secondary small">Yield management and inventory-based tariff adjustments.</div>
            </div>
            <span class="badge bg-light text-secondary fw-medium routing-meta-badge">
                {{ number_format($pricingRules->total()) }} {{ \Illuminate\Support\Str::plural('rule', $pricingRules->total()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle mb-0 routing-table">
                <thead>
                    <tr class="text-secondary text-uppercase">
                        <th class="ps-4 fw-medium">Strategy Rule</th>
                        <th class="text-end fw-medium">Inventory Threshold</th>
                        <th class="text-end fw-medium">Time Horizon</th>
                        <th class="text-end fw-medium">Modifier</th>
                        <th class="text-end pe-4 fw-medium">Lifecycle</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pricingRules as $rule)
                        @php
                            $mod = (float) ($rule->price_modifier_percentage ?? 0);
                            $isPositiveMod = $mod >= 0;
                        @endphp
                        <tr class="routing-row {{ !$rule->is_active ? 'routing-row--inactive' : '' }}">
                            <td class="ps-4 py-2">
                                <div class="fw-medium text-dark">{{ $rule->rule_name }}</div>
                                <div class="text-secondary routing-subtext">
                                    Rule #{{ sprintf('%04d', $rule->id) }}
                                </div>
                            </td>
                            <td class="text-end py-2 text-dark fw-semibold">
                                {{ $rule->remaining_seats_threshold ?? '—' }}
                                <span class="text-secondary">seats</span>
                            </td>
                            <td class="text-end py-2 text-dark fw-semibold">
                                {{ $rule->days_before_departure ?? '—' }}
                                <span class="text-secondary">days</span>
                            </td>
                            <td class="text-end py-2">
                                <div class="fw-semibold {{ $isPositiveMod ? 'text-success' : 'text-danger' }}">
                                    {{ $isPositiveMod ? '+' : '' }}{{ number_format($mod, 1) }}%
                                </div>
                                <div class="text-secondary routing-subtext">
                                    {{ $isPositiveMod ? 'Yield uplift' : 'Discount' }}
                                </div>
                            </td>
                            <td class="text-end pe-4 py-2">
                                <span class="badge routing-status-pill {{ $rule->is_active ? 'routing-status-pill--active' : 'routing-status-pill--inactive' }}">
                                    {{ $rule->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <div class="text-secondary routing-subtext mt-1">
                                    {{ optional($rule->updated_at)->format('M d, Y') }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center gap-1 text-secondary small">
                                    <i class="bi bi-sliders fs-4 opacity-50"></i>
                                    <span>No pricing rulesets defined.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pricingRules->hasPages())
            <div class="card-footer bg-white pt-3">
                {{ $pricingRules->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>

@include('admin.pages.routing.create')

@push('scripts')
    <script src="{{ asset('scripts/admin/routing.js') }}"></script>
@endpush
@endsection

