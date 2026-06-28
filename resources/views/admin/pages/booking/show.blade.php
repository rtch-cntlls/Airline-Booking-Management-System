@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="mb-4 border-bottom border-secondary-subtle pb-3">
        <a href="{{ route('admin.booking.index') }}" class="text-decoration-none text-secondary d-inline-flex align-items-center gap-1 small fw-medium hover-text-dark font-monospace mb-2">
            <i class="bi bi-arrow-left-short fs-5"></i> RETURN TO MASTER RESERVATION METRICS LOG
        </a>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mt-1">
            <div>
                <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 font-monospace text-uppercase tracking-tight">
                    <i class="bi bi-terminal-dash-fill text-secondary"></i> 
                    PNR Record Master Matrix: <span class="bg-light text-primary border px-2 py-0.5 rounded" style="font-size: 0.95rem;">#{{ strtoupper($booking->booking_reference) }}</span>
                </h1>
                <p class="text-secondary mb-0 small mt-1" style="font-size: 0.825rem;">Authorized terminal portal for real-time manifest interrogation, fiscal audit histories, and manual operational state overrides.</p>
            </div>
            <div>
                @if($booking->status === 'confirmed')
                    <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace px-3 py-2 text-xs fw-bold">[PNR_STATUS_CONFIRMED]</span>
                @elseif($booking->status === 'pending')
                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle font-monospace px-3 py-2 text-xs fw-bold">[PNR_STATUS_CLEARING_HOLD]</span>
                @elseif($booking->status === 'cancelled')
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle font-monospace px-3 py-2 text-xs fw-bold">[PNR_STATUS_CANCELLED_VOID]</span>
                @else
                    <span class="badge bg-dark-subtle text-dark border border-dark-subtle font-monospace px-3 py-2 text-xs fw-bold">[PNR_STATUS_SETTLED_REFUND]</span>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <script>Swal.fire({ icon: 'success', title: '[SYS_OK]: ARCHIVE SYNCHRONIZED', text: "{{ session('success') }}", buttonsStyling: false, customClass: { confirmButton: 'btn btn-dark btn-sm font-monospace' } });</script>
    @endif

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card border-light-subtle shadow-xs bg-white rounded-2 overflow-hidden mb-4">
                <div class="card-header bg-light border-bottom border-light-subtle py-2.5 px-4">
                    <h5 class="card-title h7 fw-bold mb-0 text-dark font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.02em;">
                        <i class="bi bi-people-fill me-1.5 text-secondary"></i> Active Passenger Manifest Array
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 font-monospace" style="font-size: 0.75rem;">
                            <thead class="table-dark text-uppercase" style="font-size: 0.68rem; letter-spacing: 0.05em;">
                                <tr>
                                    <th class="ps-4 py-2.5">Legal Identity Name (Last, First)</th>
                                    <th class="py-2.5">Passport Docs Spec</th>
                                    <th class="py-2.5">LOPA Seat Code</th>
                                    <th class="py-2.5">Flight Node</th>
                                    <th class="text-end pe-4 py-2.5">Net Coupon Tariff</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($booking->tickets as $ticket)
                                <tr>
                                    <td class="ps-4 fw-bold text-dark text-uppercase">
                                        {{ $ticket->passenger_last_name }}, {{ $ticket->passenger_first_name }}
                                    </td>
                                    <td>
                                        <span class="text-secondary fw-semibold">{{ $ticket->passenger_passport_number ?? 'RECOGNITION_NOT_REQ' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-dark rounded-1 font-monospace px-2 py-1">{{ $ticket->seat->seat_number ?? $ticket->seat_id }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-bold text-primary">FL-{{ sprintf('%04d', $ticket->flight_id) }}</span>
                                            <a href="{{ route('admin.flights.manifest', $ticket->flight_id) }}" class="text-decoration-none text-muted border px-1.5 py-0.5 rounded bg-light hover-text-dark" style="font-size: 0.65rem;" title="Export Physical Flight Manifest Node">
                                                <i class="bi bi-file-earmark-spreadsheet-fill"></i> CSV
                                            </a>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4 fw-bold text-dark">${{ number_format($ticket->final_price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 py-3 text-end pe-4 font-monospace border-top border-light-subtle">
                    <span class="text-muted text-xs me-2 text-uppercase fw-semibold">Manifest Aggregate Ledger Value:</span>
                    <span class="fs-5 fw-bold text-dark">${{ number_format($booking->total_price, 2) }}</span>
                </div>
            </div>

            <div class="card border-light-subtle shadow-xs bg-white rounded-2 overflow-hidden">
                <div class="card-header bg-light border-bottom border-light-subtle py-2.5 px-4">
                    <h5 class="card-title h7 fw-bold mb-0 text-dark font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.02em;">
                        <i class="bi bi-shield-lock-fill me-1.5 text-secondary"></i> System Log Verification Ledger (Audit Trail)
                    </h5>
                </div>
                <div class="card-body p-4">
                    @forelse($booking->overrides as $override)
                        <div class="p-3 border rounded border-light-subtle mb-2 bg-light font-monospace" style="font-size: 0.725rem;">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-bold text-danger text-uppercase">[OVERRIDE_EXEC]: {{ str_replace('_', ' ', $override->action_type) }}</span>
                                <small class="text-muted">{{ $override->created_at->format('Y-m-d H:i:s') }} UTC</small>
                            </div>
                            <div class="mb-2 text-secondary bg-white p-2 border rounded-1 font-sans">"{{ $override->reason }}"</div>
                            <div class="text-muted d-flex gap-3 text-xs pt-1 border-top border-light-subtle" style="font-size: 0.68rem;">
                                <span>SIGN-OFF OFFICER ID: <strong class="text-dark">{{ strtoupper($override->admin->name ?? 'SYSTEM_AUTOMATION') }}</strong></span>
                                @if($override->refund_amount > 0)
                                    <span class="vr"></span>
                                    <span>DISBURSED DISPOSITION: <strong class="text-success">${{ number_format($override->refund_amount, 2) }}</strong></span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 font-monospace text-secondary" style="font-size: 0.75rem;">
                            <i class="bi bi-patch-check-fill text-success-emphasis me-1"></i> [LOG_OK]: Record operates within nominal baseline autonomous thresholds. No manual override sequences logged.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-light-subtle shadow-sm bg-white rounded-2 overflow-hidden sticky-top" style="top: 2rem;">
                <div class="card-header bg-dark text-white py-2.5 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="card-title h7 fw-bold mb-0 font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                        <i class="bi bi-sliders2-vertical me-1.5 text-secondary"></i> Override Control Block
                    </h5>
                    <span class="badge bg-secondary-subtle text-dark font-monospace text-xs" style="font-size: 0.6rem;">LVL_AUTH_02</span>
                </div>
                <div class="card-body p-4">
                    @if(in_array($booking->status, ['cancelled', 'refunded']))
                        <div class="alert alert-secondary border border-secondary-subtle bg-light text-muted p-3 mb-0 font-monospace rounded-1" style="font-size: 0.725rem;" role="alert">
                            <div class="fw-bold mb-1"><i class="bi bi-lock-fill me-1"></i> [RESTRAINED_TERMINAL_STATE]</div>
                            This PNR data configuration object has reached an unalterable operational state status. Terminal sequences cannot be manually overwritten.
                        </div>
                    @else
                        <form action="{{ route('admin.booking.override', $booking->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Select Directive Override Protocol</label>
                                <select name="action_type" id="actionTypeSelect" class="form-select form-select-sm border-light-subtle font-monospace rounded-1" onchange="toggleControlSubsections()">
                                    <option value="modify_price">[CMD_017] MANUAL FARE ADJUSTMENT ADJUST</option>
                                    <option value="cancel">[CMD_042] ADMINISTRATIVE DISMISSAL CANCELLATION</option>
                                    <option value="refund">[CMD_099] CORE HULL LEDGER RETURN DISBURSEMENT</option>
                                </select>
                            </div>

                            <div class="mb-3 control-fields-group" id="group_modify_price">
                                <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Target Modified Invoice Sum ($)</label>
                                <input type="number" step="0.01" name="new_total" class="form-control form-control-sm border-light-subtle font-monospace rounded-1" value="{{ $booking->total_price }}">
                            </div>
                            
                            <div class="mb-3 control-fields-group d-none" id="group_refund">
                                <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Authorized Outbound Refund Volume ($)</label>
                                <input type="number" step="0.01" name="refund_amount" class="form-control form-control-sm border-light-subtle font-monospace rounded-1" value="{{ $booking->total_price }}">
                                <span class="text-muted mt-1 d-block font-monospace" style="font-size: 0.625rem;">[RULE_WARN]: Limit cap rules restrict value from exceeding maximum core entry balances.</span>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-xs fw-bold text-secondary text-uppercase mb-1">Mandatory Business Justification Ledger Log</label>
                                <textarea name="reason" rows="3" class="form-control form-control-sm border-light-subtle rounded-1" placeholder="Enter explicit procedural engineering justification logic text..." required style="font-size: 0.75rem;"></textarea>
                            </div>

                            <button type="submit" class="btn btn-danger btn-sm w-100 fw-bold font-monospace text-uppercase shadow-xs py-2" style="font-size: 0.75rem; letter-spacing: 0.05em;" onclick="return confirm('CRITICAL SEQUENCE ACTION: You are initializing manual database overrides on a commercial financial transaction file object. Write operation logs will permanently serialize to system trails. Execute?');">
                                Force Administrative System Adjustment [F9]
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>

.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.75rem !important; }
.h7 { font-size: 0.8rem; }
.hover-text-dark:hover { color: #212529 !important; }

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #f8f9fa; }
::-webkit-scrollbar-thumb { background: #ced4da; border-radius: 3px; }
::-webkit-scrollbar-thumb:hover { background: #6c757d; }
</style>

<script>
function toggleControlSubsections() {
    const action = document.getElementById('actionTypeSelect').value;
    document.querySelectorAll('.control-fields-group').forEach(element => element.classList.add('d-none'));
    
    const contextGroup = document.getElementById('group_' + action);
    if(contextGroup) {
        contextGroup.classList.remove('d-none');
    }
}
</script>
@endsection