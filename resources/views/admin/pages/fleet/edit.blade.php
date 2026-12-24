@push('styles')
    <link rel="stylesheet" href="{{ asset('style/admin/fleet-modal.css') }}">
@endpush

<div class="modal fade" id="editfleetModal" tabindex="-1" aria-labelledby="editfleetModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 bg-white fleet-modal-content">
            <div class="modal-header border-0 px-4 pt-4 pb-3">
                <div class="d-flex align-items-start gap-3">
                    <div>
                        <h5 class="modal-title fw-semibold text-dark mb-0" id="editfleetModalLabel">
                            Airframe Configuration
                        </h5>
                        <p class="text-secondary small mb-0">
                            Update model specs, seating capacity, and operational readiness.
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="editForm" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="modal-body px-4 py-2 d-flex flex-column gap-3">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 small py-2 px-3 mb-0 fleet-modal-alert" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="fleet-modal-section">
                        <div class="fleet-modal-section-title">Airframe Identity</div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="edit_tail_number" class="form-label small fw-medium text-dark mb-1">
                                    Tail Registration
                                </label>
                                <input
                                    type="text"
                                    id="edit_tail_number"
                                    name="tail_number"
                                    value="{{ old('tail_number') }}"
                                    class="form-control form-control-sm text-uppercase fleet-modal-input @error('tail_number') is-invalid @enderror"
                                    maxlength="20"
                                    required
                                >
                                @error('tail_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="edit_total_capacity" class="form-label small fw-medium text-dark mb-1">
                                    Payload Capacity (PAX)
                                </label>
                                <input
                                    type="number"
                                    id="edit_total_capacity"
                                    name="total_capacity"
                                    value="{{ old('total_capacity') }}"
                                    min="1"
                                    max="1000"
                                    class="form-control form-control-sm fleet-modal-input @error('total_capacity') is-invalid @enderror"
                                    required
                                >
                                @error('total_capacity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="edit_model" class="form-label small fw-medium text-dark mb-1">
                                    Airframe Model
                                </label>
                                <input
                                    type="text"
                                    id="edit_model"
                                    name="model"
                                    value="{{ old('model') }}"
                                    class="form-control form-control-sm fleet-modal-input @error('model') is-invalid @enderror"
                                    required
                                >
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="fleet-modal-section">
                        <div class="fleet-modal-section-title">Operational State</div>
                        <div>
                            <label for="edit_status" class="form-label small fw-medium text-dark mb-1">
                                Service Status
                            </label>
                            <select
                                name="status"
                                id="edit_status"
                                class="form-select form-select-sm fleet-modal-input @error('status') is-invalid @enderror"
                                required
                            >
                                <option value="active" @selected(old('status') === 'active')>Active Service</option>
                                <option value="maintenance" @selected(old('status') === 'maintenance')>Maintenance</option>
                                <option value="retired" @selected(old('status') === 'retired')>Retired</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 px-4 pt-3 pb-4 d-flex justify-content-between align-items-center">
                    <span class="text-secondary small">Synced with dispatch assignments</span>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm px-3 py-2" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-sm btn-dark px-4 py-2 rounded-3">
                            Commit Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
