<div class="modal fade" id="editAirportModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-none overflow-hidden" style="background: #f8f9fa;">
            <div class="row g-0">
                <div class="col-md-4 text-white p-4 d-flex flex-column" 
                     style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('/images/bg-image.avif'); background-size: cover; background-position: center;">
                    <h5 class="fw-bold mb-3"><i class="bi bi-pencil-square me-2"></i>Station</h5>
                    <p class="small text-white-50">
                        Updating node parameters. Changes will propagate across all linked flight schedules and routing tables.
                    </p>
                    <div class="mt-auto">
                        <div class="d-flex align-items-center gap-2 small">
                            <span class="badge bg-warning rounded-pill text-dark">UPDATE</span>
                            <span class="text-white-50">Sync Active</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-8 bg-white p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                        <h6 class="text-uppercase fw-bold text-dark mb-0" style="letter-spacing: 2px; font-size: 0.75rem;">
                            Edit Station Node
                        </h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" style="font-size: 0.5rem;"></button>
                    </div>

                    <form id="editForm" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Airport Name</label>
                            <input type="text" name="name" id="edit_name" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">IATA Code</label>
                                <input type="text" name="iata_code" id="edit_iata_code" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none text-uppercase" maxlength="3" required>
                            </div>
                            <div class="col-8">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Timezone</label>
                                <select name="timezone" id="edit_timezone" class="form-select form-select-sm border-0 bg-light rounded-0 shadow-none" required>
                                    @foreach($timezones as $tz)
                                        <option value="{{ $tz }}">{{ $tz }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row g-2 mb-4">
                            <div class="col-6">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">City</label>
                                <input type="text" name="city" id="edit_city" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label text-uppercase text-muted fw-bold mb-1" style="font-size: 0.65rem; letter-spacing: 0.5px;">Country</label>
                                <input type="text" name="country" id="edit_country" class="form-control form-control-sm border-0 bg-light rounded-0 shadow-none" required>
                            </div>
                        </div>

                        <div class="d-grid mt-2">
                            <button type="submit" class="btn btn-dark btn-sm rounded-0 py-2 fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">
                                Update Node
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>