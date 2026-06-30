<div class="modal fade" id="editAirportModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-dark text-white px-4 py-3 border-0">
                <h5 class="modal-title d-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square"></i> Edit Station Node
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="row g-0">
                <div class="col-md-4 bg-dark text-light p-4 d-flex flex-column border-end border-secondary">
                    <h6 class="text-uppercase text-secondary fw-bold small mb-3">
                        <i class="bi bi-gear-wide-connected me-1"></i> Mutation Context
                    </h6>
                    <p class="text-white-50 small mb-0">
                        Updating existing node parameters. Changes will propagate across all linked flight schedules and routing tables.
                    </p>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <form id="editForm" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Airport Name</label>
                            <input type="text" name="name" id="edit_name" class="form-control form-control-sm" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-4">
                                <label class="form-label small fw-semibold text-secondary">IATA Code</label>
                                <input type="text" name="iata_code" id="edit_iata_code" class="form-control form-control-sm text-uppercase" maxlength="3" required>
                            </div>
                            <div class="col-8">
                                <label class="form-label small fw-semibold text-secondary">Timezone</label>
                                <select name="timezone" id="edit_timezone" class="form-select form-select-sm" required>
                                    @foreach($timezones as $tz)
                                        <option value="{{ $tz }}">{{ $tz }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">City</label>
                                <input type="text" name="city" id="edit_city" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-secondary">Country</label>
                                <input type="text" name="country" id="edit_country" class="form-control form-control-sm" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top mt-3">
                            <button type="button" class="btn btn-dark btn-sm" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-custom btn-sm px-4">
                                <i class="bi bi-save me-1"></i> Update Node
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>