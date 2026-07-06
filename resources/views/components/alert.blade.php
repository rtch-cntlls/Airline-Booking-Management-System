@if(session('success'))
    <div class="alert alert-modern-success d-flex align-items-center mb-4 mt-3 rounded-3 border shadow-sm fade show" role="alert">
        <i class="bi bi-check-circle-fill me-3 fs-5"></i>
        <div>
            <strong class="font-monospace text-uppercase alert-title-tracking">System Confirmation</strong>
            <div class="small font-sans mt-0">{{ session('success') }}</div>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error') || $errors->any())
    <div class="alert alert-modern-danger d-flex align-items-center p-3 mb-4 mt-3 rounded-3 border shadow-sm fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-3 fs-5"></i>
        <div>
            <strong class="font-monospace text-uppercase alert-title-tracking">Execution Error</strong>
            <div class="small font-sans mt-0">{{ session('error') ?? 'Validation constraint fault tripped during transaction execution.' }}</div>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif