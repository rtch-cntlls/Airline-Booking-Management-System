@extends('layout.admin')

@section('title', 'Cabin Configuration — Skyline Airways')
@section('page_title', 'Cabin Configuration')
@section('content')
<div class="d-flex flex-column gap-3">

    {{-- Header + Summary Cards --}}
    <div class="card border-0 bg-white seats-card">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 pb-3 mb-3">
                <div>
                    <h1 class="h6 fw-semibold text-dark mb-1">Cabin Configuration &amp; Seating Matrix</h1>
                    <p class="text-secondary small mb-0">
                        Manage seating layouts, verify capacity thresholds, and ensure cabin compliance.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-dark px-3 py-2 rounded-pill">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export Layout Config
                    </button>
                </div>
            </div>

            @include('admin.pages.seats.card')
        </div>
    </div>

    @include('components.alert')

    {{-- Corporate Airframe Fleet Distribution Ledger --}}
    @php
        $currentSort = request('p_sort', 'model');
        $currentDir = request('p_dir', 'asc');
        $columns = [
            ['key' => 'tail_number', 'label' => 'Tail Registry', 'align' => 'start', 'pad' => 'ps-4'],
            ['key' => 'model', 'label' => 'Model & Profile', 'align' => 'start', 'pad' => ''],
            ['key' => 'total_capacity', 'label' => 'Max Capacity', 'align' => 'end', 'pad' => ''],
            ['key' => null, 'label' => 'Seat Allocation Progress', 'align' => 'start', 'pad' => ''],
            ['key' => null, 'label' => 'Actions', 'align' => 'end', 'pad' => 'pe-4'],
        ];
    @endphp

    <div class="card border-0 bg-white seats-card mb-2">
        <div class="card-header bg-white border-0 p-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-semibold text-dark mb-0">Fleet Distribution Ledger</h2>
                <div class="text-secondary small">Status of cabin configurations, capacity limits, and seat mapping.</div>
            </div>
            <span class="badge bg-light text-secondary fw-medium seats-meta-badge">
                {{ number_format($fleet->total()) }} {{ \Illuminate\Support\Str::plural('airframe', $fleet->total()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle mb-0 seats-table">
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
                                        class="seats-sort-link {{ $isActive ? 'is-sorted' : '' }}"
                                    >
                                        <span>{{ $col['label'] }}</span>
                                        @if($isActive)
                                            <i class="bi {{ $currentDir === 'asc' ? 'bi-caret-up-fill' : 'bi-caret-down-fill' }}"></i>
                                        @else
                                            <i class="bi bi-arrow-down-up seats-sort-idle"></i>
                                        @endif
                                    </a>
                                @else
                                    <span class="seats-sort-link">{{ $col['label'] }}</span>
                                @endif
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($fleet as $plane)
                        @php
                            $hasConfig = $plane->seats_count > 0;
                            $capacity = max((int) $plane->total_capacity, 1);
                            $compliancePct = $hasConfig ? min((int) round(($plane->seats_count / $capacity) * 100), 100) : 0;
                            $barClass = !$hasConfig
                                ? 'seats-progress-bar--danger'
                                : ($compliancePct < 100 ? 'seats-progress-bar--warning' : 'seats-progress-bar--success');
                        @endphp
                        <tr class="seats-row">
                            <td class="ps-4 py-2 fw-semibold text-dark ">
                                {{ strtoupper($plane->tail_number) }}
                            </td>
                            <td class="py-2">
                                <div class="fw-medium text-dark  mb-1">{{ $plane->model }}</div>
                                <span class="seats-status-pill {{ $hasConfig ? 'seats-status-pill--active' : 'seats-status-pill--pending' }}">
                                    {{ $hasConfig ? 'Mapped' : 'Unmapped' }}
                                </span>
                            </td>
                            <td class="text-end py-2 ">
                                <span class="fw-bold text-dark">{{ number_format((int) $plane->total_capacity) }}</span>
                                <span class="text-secondary">seats</span>
                            </td>
                            <td class="py-2 seats-progress-cell">
                                <div class="d-flex justify-content-between align-items-center mb-1 seats-subtext">
                                    <span class="text-secondary">
                                        {{ number_format((int) $plane->seats_count) }} / {{ number_format((int) $plane->total_capacity) }} mapped
                                    </span>
                                    <span class="fw-semibold {{ !$hasConfig ? 'text-danger' : ($compliancePct < 100 ? 'text-warning' : 'text-success') }}">
                                        {{ $compliancePct }}%
                                    </span>
                                </div>
                                <progress
                                    class="seats-progress {{ $barClass }}"
                                    value="{{ $compliancePct }}"
                                    max="100"
                                >
                                    {{ $compliancePct }}%
                                </progress>
                            </td>
                            <td class="text-end pe-4 py-2">
                                <a
                                    href="{{ route('admin.seats.configure', $plane->id) }}"
                                    class="btn btn-sm rounded-pill px-3 {{ $hasConfig ? 'btn-outline-dark' : 'btn-dark' }}"
                                >
                                    {{ $hasConfig ? 'Modify' : 'Initialize' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center gap-1 text-secondary ">
                                    <i class="bi bi-airplane-engines fs-4 opacity-50"></i>
                                    <span class="fw-medium text-dark">No Fleet Data</span>
                                    <span>There are no airframes currently registered in the ledger.</span>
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
@endsection
