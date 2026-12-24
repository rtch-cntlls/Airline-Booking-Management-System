@extends('layout.admin')

@section('title', 'Station Nodes — Skyline Airways')
@section('page_title', 'Station Nodes')
@section('content')
<div class="d-flex flex-column gap-3">

    {{-- Header + Summary Cards --}}
    <div class="card border-0 bg-white station-card">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 pb-3 mb-3">
                <div>
                    <h1 class="h6 fw-semibold text-dark mb-1">Station &amp; Gateway Registry</h1>
                    <p class="text-secondary small mb-0">
                        Manage registered airport hubs, geographic vectors, and regional timezones.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-dark px-4 py-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#addAirportModal">
                        <i class="bi bi-plus-lg me-1"></i>Register Station Node
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary px-4 py-2 rounded-pill">
                        <i class="bi bi-download me-1"></i>Export Registry
                    </button>
                </div>
            </div>

            @include('admin.pages.station.card')
        </div>
    </div>

    {{-- Search Filter --}}
    <form action="{{ route('admin.station.index') }}" method="GET" class="row g-2 align-items-center">
        @foreach(request()->except(['search', 'page']) as $key => $val)
            @if(is_scalar($val))
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endif
        @endforeach

        <div class="col-12 col-md-6 col-lg-5">
            <div class="input-group rounded-pill overflow-hidden station-search-group">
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
                <a href="{{ route('admin.station.index', request()->except(['search', 'page'])) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2">
                    Reset
                </a>
            @endif
        </div>
    </form>

    @include('components.alert')

    {{-- Node Allocation Registry Matrix --}}
    @php
        $currentSort = request('s_sort', 'iata_code');
        $currentDir = request('s_dir', 'asc');
        $columns = [
            ['key' => 'iata_code', 'label' => 'IATA Code', 'align' => 'start', 'pad' => 'ps-4'],
            ['key' => 'name', 'label' => 'Station Name', 'align' => 'start', 'pad' => ''],
            ['key' => 'city', 'label' => 'Geographic Vector', 'align' => 'start', 'pad' => ''],
            ['key' => 'timezone', 'label' => 'Timezone', 'align' => 'start', 'pad' => ''],
            ['key' => 'created_at', 'label' => 'Registered', 'align' => 'end', 'pad' => ''],
            ['key' => null, 'label' => 'Actions', 'align' => 'end', 'pad' => 'pe-4'],
        ];
    @endphp

    <div class="card border-0 bg-white station-card mb-2">
        <div class="card-header bg-white border-0 p-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-semibold text-dark mb-0">Node Allocation Registry Matrix</h2>
                <div class="text-secondary small">Inventory of global gateway nodes, locations, and sync schedules.</div>
            </div>
            <span class="badge bg-light text-secondary fw-medium station-meta-badge">
                {{ number_format($station->total()) }} {{ \Illuminate\Support\Str::plural('station', $station->total()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle mb-0 station-table">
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
                                        href="{{ request()->fullUrlWithQuery(['s_sort' => $col['key'], 's_dir' => $nextDir]) }}"
                                        class="station-sort-link {{ $isActive ? 'is-sorted' : '' }}"
                                    >
                                        <span>{{ $col['label'] }}</span>
                                        @if($isActive)
                                            <i class="bi {{ $currentDir === 'asc' ? 'bi-caret-up-fill' : 'bi-caret-down-fill' }}"></i>
                                        @else
                                            <i class="bi bi-arrow-down-up station-sort-idle"></i>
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
                    @forelse($station as $airport)
                        <tr class="station-row">
                            <td class="ps-4 py-2">
                                <span class="badge bg-light text-dark fw-semibold station-iata">
                                    {{ strtoupper($airport->iata_code) }}
                                </span>
                            </td>
                            <td class="py-2 fw-medium text-dark">
                                {{ $airport->name }}
                            </td>
                            <td class="py-2">
                                <div class="text-dark">{{ $airport->city }}</div>
                                <div class="text-secondary station-subtext">{{ $airport->country }}</div>
                            </td>
                            <td class="py-2 text-dark">
                                <i class="bi bi-clock me-1 opacity-75"></i>{{ $airport->timezone }}
                            </td>
                            <td class="text-end py-2 text-dark">
                                {{ optional($airport->created_at)->format('M d, Y') }}
                            </td>
                            <td class="text-end pe-4 py-2">
                                <div class="d-inline-flex justify-content-end gap-1">
                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary border-0 py-1 px-2"
                                        data-edit-station
                                        data-action="{{ url('/admin/station/' . $airport->id) }}"
                                        data-iata="{{ $airport->iata_code }}"
                                        data-name="{{ $airport->name }}"
                                        data-city="{{ $airport->city }}"
                                        data-country="{{ $airport->country }}"
                                        data-timezone="{{ $airport->timezone }}"
                                        aria-label="Edit station"
                                    >
                                        <i class="bi bi-sliders"></i>
                                    </button>

                                    <form
                                        action="{{ route('admin.station.destroy', $airport->id) }}"
                                        method="POST"
                                        data-confirm="Purge this network node from active records?"
                                    >
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger border-0 py-1 px-2" aria-label="Delete station">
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
                                    <i class="bi bi-radar fs-4 opacity-50"></i>
                                    <span>No active nodes registered in the system.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($station->hasPages())
            <div class="card-footer bg-white pt-3">
                {{ $station->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>

@include('admin.pages.station.create')
@include('admin.pages.station.edit')
@push('scripts')
    <script src="{{ asset('scripts/admin/station.js') }}"></script>
@endpush
@endsection


