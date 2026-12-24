@extends('layout.admin')

@section('title', 'Fleet Inventory — Skyline Airways')
@section('page_title', 'Fleet Inventory')

@section('content')
<div class="d-flex flex-column gap-3">

    {{-- Header + Summary Cards --}}
    <div class="card border-0 bg-white fleet-card">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 pb-3 mb-3">
                <div>
                    <h1 class="h6 fw-semibold text-dark mb-1">Fleet Inventory &amp; Airframe Status</h1>
                    <p class="text-secondary small mb-0">
                        Monitor airframe operational status, seating capacity, and maintenance intervals.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-dark px-3 py-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#addfleetModal">
                        <i class="bi bi-plus-lg me-1"></i>Commission New Airframe
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3 py-2 rounded-pill">
                        <i class="bi bi-download me-1"></i>Export Fleet Registry
                    </button>
                </div>
            </div>

            @include('admin.pages.fleet.card')
        </div>
    </div>

        {{-- Search & Status Filter --}}
    @php
        $fleetStatuses = [
            ''            => 'All Statuses',
            'active'      => 'Active Service',
            'maintenance' => 'Maintenance',
            'retired'     => 'Retired',
        ];
        $activeFleetStatus = request('status', '');
        $activeFleetLabel = $fleetStatuses[$activeFleetStatus] ?? 'All Statuses';
    @endphp

    <form action="{{ route('admin.fleet.index') }}" method="GET" id="fleetFilterForm" class="row g-2 align-items-center">
        @foreach(request()->except(['search', 'status', 'page']) as $key => $val)
            @if(is_scalar($val))
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endif
        @endforeach

        <input type="hidden" name="status" id="fleetStatusInput" value="{{ $activeFleetStatus }}">

        <div class="col-12 col-md-5 col-lg-4">
            <div class="input-group rounded-pill overflow-hidden fleet-search-group">
                <span class="input-group-text border-0 ps-3 text-secondary">
                    <i class="bi bi-search"></i>
                </span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search tail number or model..."
                    autocomplete="off"
                    class="form-control border-0 p-2 text-dark"
                >
            </div>
        </div>

        <div class="col-12 col-md-auto">
            <div class="fleet-filter-picker" data-fleet-picker>
                <button
                    type="button"
                    class="fleet-filter-trigger"
                    aria-expanded="false"
                    aria-haspopup="listbox"
                >
                    <span class="fleet-filter-left">
                        @if($activeFleetStatus !== '')
                            <span class="fleet-filter-dot fleet-dot--{{ $activeFleetStatus }}" data-fleet-dot></span>
                        @else
                            <span class="fleet-filter-dot fleet-dot--all" data-fleet-dot></span>
                        @endif
                        <span data-fleet-label>{{ $activeFleetLabel }}</span>
                    </span>
                    <i class="bi bi-chevron-down fleet-filter-chevron"></i>
                </button>

                <div class="fleet-filter-menu" role="listbox" hidden>
                    @foreach($fleetStatuses as $value => $label)
                        @php $isSelected = $activeFleetStatus === $value; @endphp
                        <button
                            type="button"
                            class="fleet-filter-option {{ $isSelected ? 'is-selected' : '' }}"
                            role="option"
                            aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                            data-value="{{ $value }}"
                            data-dot-class="fleet-dot--{{ $value !== '' ? $value : 'all' }}"
                        >
                            <span class="fleet-filter-dot fleet-dot--{{ $value !== '' ? $value : 'all' }}"></span>
                            <span>{{ $label }}</span>
                            @if($isSelected)
                                <i class="bi bi-check2 ms-auto"></i>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12 col-md-auto d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-dark px-4 py-2 rounded-pill">
                <i class="bi bi-funnel me-1"></i>Filter Parameters
            </button>
            @if(request()->filled('search') || request()->filled('status'))
                <a href="{{ route('admin.fleet.index', request()->except(['search', 'status', 'page'])) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2">
                    Reset
                </a>
            @endif
        </div>
    </form>


    @include('components.alert')

    {{-- Registered Airframe Assets Matrix --}}
    @php
        $currentSort = request('p_sort', 'created_at');
        $currentDir = request('p_dir', 'desc');
        $columns = [
            ['key' => 'tail_number', 'label' => 'Registration', 'align' => 'start', 'pad' => 'ps-4'],
            ['key' => 'model', 'label' => 'Airframe Specs', 'align' => 'start', 'pad' => ''],
            ['key' => 'total_capacity', 'label' => 'Capacity', 'align' => 'end', 'pad' => ''],
            ['key' => 'status', 'label' => 'Status', 'align' => 'start', 'pad' => ''],
            ['key' => 'created_at', 'label' => 'Registered', 'align' => 'end', 'pad' => ''],
            ['key' => null, 'label' => 'Operations', 'align' => 'end', 'pad' => 'pe-4'],
        ];
    @endphp

    <div class="card border-0 bg-white fleet-card mb-2">
        <div class="card-header bg-white border-0 p-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-semibold text-dark mb-0">Registered Airframe Assets Matrix</h2>
                <div class="text-secondary small">Technical specifications, seat counts, and operational readiness.</div>
            </div>
            <span class="badge bg-light text-secondary fw-medium fleet-meta-badge">
                {{ number_format($fleet->total()) }} {{ \Illuminate\Support\Str::plural('airframe', $fleet->total()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle mb-0 fleet-table">
                <thead>
                    <tr class="text-dark text-uppercase">
                        @foreach($columns as $col)
                            @php
                                $isSortable = !empty($col['key']);
                                $isActive = $isSortable && $currentSort === $col['key'];
                                $nextDir = ($isActive && $currentDir === 'asc') ? 'desc' : 'asc';
                            @endphp
                            <th class="text-{{ $col['align'] }} {{ $col['pad'] }} fw-medium text-nowrap">
                                @if($isSortable)
                                    <a
                                        href="{{ request()->fullUrlWithQuery(['p_sort' => $col['key'], 'p_dir' => $nextDir]) }}"
                                        class="fleet-sort-link {{ $isActive ? 'is-sorted' : '' }}"
                                    >
                                        <span>{{ $col['label'] }}</span>
                                        @if($isActive)
                                            <i class="bi {{ $currentDir === 'asc' ? 'bi-caret-up-fill' : 'bi-caret-down-fill' }}"></i>
                                        @else
                                            <i class="bi bi-arrow-down-up fleet-sort-idle"></i>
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
                    @forelse($fleet as $plane)
                        @php
                            $statusKey = strtolower((string) $plane->status);
                            $statusLabel = match ($statusKey) {
                                'active' => 'Active',
                                'maintenance' => 'Maintenance',
                                'retired' => 'Retired',
                                default => ucfirst($statusKey),
                            };
                            $statusClass = match ($statusKey) {
                                'active' => 'fleet-status-pill--active',
                                'maintenance' => 'fleet-status-pill--maintenance',
                                'retired' => 'fleet-status-pill--retired',
                                default => 'fleet-status-pill--retired',
                            };
                        @endphp
                        <tr class="fleet-row">
                            <td class="ps-4 py-2 fw-semibold text-dark">
                                {{ strtoupper($plane->tail_number) }}
                            </td>
                            <td class="py-2">
                                <div class="fw-medium text-dark">{{ $plane->model }}</div>
                                <div class="text-secondary fleet-subtext">
                                    Asset #{{ str_pad((string) $plane->id, 4, '0', STR_PAD_LEFT) }}
                                </div>
                            </td>
                            <td class="text-end py-2">
                                <span class="fw-medium text-dark">{{ number_format((int) $plane->total_capacity) }}</span>
                                <span class="text-secondary">seats</span>
                            </td>
                            <td class="py-2">
                                <span class="fleet-status-pill {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="text-end py-2 text-dark fw-medium">
                                {{ optional($plane->created_at)->format('M d, Y') }}
                            </td>
                            <td class="text-end pe-4 py-2">
                                <div class="d-inline-flex justify-content-end gap-1">
                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary border-0 py-1 px-2"
                                        data-edit-fleet
                                        data-action="{{ url('/admin/fleet/' . $plane->id) }}"
                                        data-tail-number="{{ $plane->tail_number }}"
                                        data-model="{{ $plane->model }}"
                                        data-total-capacity="{{ $plane->total_capacity }}"
                                        data-status="{{ $plane->status }}"
                                        aria-label="Edit airframe"
                                    >
                                        <i class="bi bi-sliders"></i>
                                    </button>

                                    <form
                                        action="{{ route('admin.fleet.destroy', $plane->id) }}"
                                        method="POST"
                                        data-confirm="Confirm permanent purge of this airframe?"
                                    >
                                        @csrf
                                        <button type="submit" class="btn border-0 btn-outline-danger py-1 px-2" aria-label="Delete airframe">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center gap-1 text-secondary small">
                                    <i class="bi bi-airplane-engines fs-4 opacity-50"></i>
                                    <span>No registered airframes in database.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($fleet->hasPages())
            <div class="card-footer bg-white pt-3">
                {{ $fleet->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>

@include('admin.pages.fleet.create')
@include('admin.pages.fleet.edit')
@push('scripts')
    <script src="{{ asset('scripts/admin/fleet.js') }}"></script>
@endpush
@endsection


