@extends('layout.admin')

@section('title', 'Central Dispatch — Skyline Airways')
@section('page_title', 'Central Dispatch')

@section('content')
<div class="d-flex flex-column gap-3">

    <div class="card border-0 bg-white dispatch-card">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 pb-3 mb-3">
                <div>
                    <h1 class="h6 fw-semibold text-dark mb-1">Central Dispatch &amp; Operational Timetable</h1>
                    <p class="text-secondary small mb-0">
                        Real-time monitoring of flight scheduling, aircraft status, and network-wide operational flow.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm rounded-pill btn-dark px-3 py-2" data-bs-toggle="modal" data-bs-target="#scheduleFlightModal">
                        <i class="bi bi-plus-lg me-1"></i>Schedule Sector Flight
                    </button>
                    <button type="button" class="btn btn-sm rounded-pill btn-outline-secondary px-3 py-2">
                        <i class="bi bi-download me-1"></i>Export Report
                    </button>
                </div>
            </div>

            @include('admin.pages.dispatch.card')
        </div>
    </div>

    @include('admin.pages.dispatch.filters')

    @include('components.alert')

    @php
        $currentSort = request('sort', 'departure_time');
        $currentDir = request('dir', 'asc');
        $columns = [
            ['key' => 'flight_number', 'label' => 'Flight Ref', 'align' => 'start', 'pad' => 'ps-4'],
            ['key' => 'route_id', 'label' => 'Route Sector', 'align' => 'start', 'pad' => ''],
            ['key' => null, 'label' => 'Assigned Airframe', 'align' => 'start', 'pad' => ''],
            ['key' => 'departure_time', 'label' => 'Departure (UTC)', 'align' => 'start', 'pad' => ''],
            ['key' => 'arrival_time', 'label' => 'Arrival (UTC)', 'align' => 'start', 'pad' => ''],
            ['key' => 'status', 'label' => 'Status Stream', 'align' => 'start', 'pad' => ''],
            ['key' => null, 'label' => 'Actions', 'align' => 'end', 'pad' => 'pe-4'],
        ];
    @endphp

    <div class="card border-0 rounded-3 bg-white dispatch-card">
        <div class="card-header bg-white border-0 p-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-semibold text-dark mb-0">Active Operational Timetable Matrix</h2>
                <div class="text-secondary small">Live dispatch monitoring and airframe assignment tracking.</div>
            </div>
            <span class="badge bg-light text-secondary fw-medium  dispatch-meta-badge">
                {{ number_format($flights->total()) }} {{ \Illuminate\Support\Str::plural('flight', $flights->total()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0 dispatch-table">
                <thead>
                    <tr class="text-secondary small">
                        @foreach($columns as $col)
                            @php
                                $isSortable = !empty($col['key']);
                                $isActive = $isSortable && $currentSort === $col['key'];
                                $nextDir = ($isActive && $currentDir === 'asc') ? 'desc' : 'asc';
                            @endphp
                            <th class="text-{{ $col['align'] }} {{ $col['pad'] }} fw-medium text-nowrap">
                                @if($isSortable)
                                    <a
                                        href="{{ request()->fullUrlWithQuery(['sort' => $col['key'], 'dir' => $nextDir]) }}"
                                        class="dispatch-sort-link {{ $isActive ? 'is-sorted' : '' }}"
                                    >
                                        <span>{{ $col['label'] }}</span>
                                        @if($isActive)
                                            <i class="bi {{ $currentDir === 'asc' ? 'bi-caret-up-fill' : 'bi-caret-down-fill' }}"></i>
                                        @else
                                            <i class="bi bi-arrow-down-up dispatch-sort-idle"></i>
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
                    @forelse($flights as $flight)
                        <tr class="dispatch-row">
                            <td class="ps-4 py-3  fw-medium text-primary small">
                                {{ strtoupper($flight->flight_number) }}
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2  fw-semibold text-dark small">
                                    <span>{{ strtoupper($flight->route->departureAirport->iata_code ?? '---') }}</span>
                                    <i class="bi bi-arrow-right text-secondary dispatch-arrow"></i>
                                    <span>{{ strtoupper($flight->route->arrivalAirport->iata_code ?? '---') }}</span>
                                </div>
                            </td>
                            <td class="py-3">
                                <div class="fw-medium text-dark small">{{ $flight->airplane->model ?? 'Unassigned' }}</div>
                                <div class="text-secondary  dispatch-subtext">
                                    {{ strtoupper($flight->airplane->tail_number ?? '---') }}
                                </div>
                            </td>
                            <td class="py-3  text-secondary small dispatch-num">
                                {{ optional($flight->departure_time)->format('M d, y H:i') }}
                            </td>
                            <td class="py-3  text-secondary small dispatch-num">
                                {{ optional($flight->arrival_time)->format('M d, y H:i') }}
                            </td>
                            <td class="py-3">
                                <form action="{{ route('admin.dispatch.status', $flight->id) }}" method="POST">
                                    @csrf
                                    <select
                                        name="status"
                                        class="form-select form-select-sm border-0 bg-light fw-medium text-dark dispatch-status-select"
                                        data-auto-submit="true"
                                    >
                                        @foreach(['Scheduled', 'Delayed', 'Boarding', 'Departed', 'Landed', 'Cancelled'] as $s)
                                            <option value="{{ $s }}" {{ $flight->status === $s ? 'selected' : '' }}>
                                                {{ $s }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="text-end pe-4 py-3">
                                <form
                                    action="{{ route('admin.dispatch.destroy', $flight->id) }}"
                                    method="POST"
                                    data-confirm="Purge flight from dispatch?"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-1 px-2" aria-label="Delete flight">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center gap-1 text-secondary small">
                                    <i class="bi bi-airplane fs-4 opacity-50"></i>
                                    <span>No live segments initialized in the dispatch matrix.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($flights->hasPages())
            <div class="card-footer bg-white border-0 py-3 px-4 d-flex justify-content-center">
                {{ $flights->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>

@include('admin.pages.dispatch.create')
@push('scripts')
    <script src="{{ asset('scripts/admin/dispatch.js') }}"></script>
@endpush
@endsection


