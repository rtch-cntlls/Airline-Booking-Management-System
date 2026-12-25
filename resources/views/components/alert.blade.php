@if(session('success'))
    <div class="sky-alert sky-alert--success d-flex align-items-start gap-3 fade show" role="alert">
        <i class="bi bi-check-circle-fill sky-alert-icon flex-shrink-0" aria-hidden="true"></i>
        <div class="flex-grow-1 min-w-0">
            <div class="fw-semibold small sky-alert-title">Saved</div>
            <div class="small sky-alert-body">{{ session('success') }}</div>
        </div>
        <button type="button" class="btn-close sky-alert-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error') || $errors->any())
    @php
        $errorMessage = session('error')
            ?? $errors->first()
            ?? 'Unable to complete the requested action.';
    @endphp
    <div class="sky-alert sky-alert--danger d-flex align-items-start gap-3 fade show" role="alert">
        <i class="bi bi-exclamation-circle-fill sky-alert-icon flex-shrink-0" aria-hidden="true"></i>
        <div class="flex-grow-1 min-w-0">
            <div class="fw-semibold small sky-alert-title">Action Failed</div>
            <div class="small sky-alert-body">{{ $errorMessage }}</div>
        </div>
        <button type="button" class="btn-close sky-alert-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@push('scripts')
    <script src="{{ asset('scripts/admin/alert.js') }}"></script>
@endpush