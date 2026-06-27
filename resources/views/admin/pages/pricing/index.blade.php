@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-4 mb-4 gap-3">
        <div>
            <h1 class="h5 fw-semibold text-dark mb-1">Dynamic Fare Matrix & Pricing</h1>
            <p class="text-secondary small mb-0" style="font-size: 0.825rem;">Configure real-time automated scaling pricing rules mapped against cabin thresholds or booking lead timelines.</p>
        </div>
        <div>
            <button type="button" class="btn btn-dark btn-sm rounded-2 px-3 fw-medium" style="font-size: 0.8rem;" data-bs-toggle="modal" data-bs-target="#addRuleModal">
                <i class="bi bi-plus-lg me-1.5"></i> Construct Pricing Rule
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 border border-success-subtle bg-success-subtle text-success-emphasis rounded-2 small mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="border border-light-subtle rounded-3 overflow-hidden bg-white shadow-sm mb-5">
        <div class="p-3 bg-light border-bottom border-light-subtle">
            <h6 class="mb-0 fw-semibold text-dark" style="font-size: 0.85rem;">Active Real-time Algorithmic Rule Triggers</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.825rem;">
                <thead class="bg-light text-uppercase tracking-wider text-secondary" style="font-size: 0.725rem; font-weight: 600;">
                    <tr>
                        <th style="padding: 12px 16px;">Rule Context</th>
                        <th style="padding: 12px 16px;">Remaining Seats Factor</th>
                        <th style="padding: 12px 16px;">Time Offset Margin</th>
                        <th style="padding: 12px 16px;">Fare Modifier</th>
                        <th style="padding: 12px 16px;">Status</th>
                        <th style="padding: 12px 16px;" class="text-end">Management</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light">
                    @forelse($rules as $rule)
                        <tr>
                            <td class="text-dark fw-medium" style="padding: 14px 16px;">{{ $rule->rule_name }}</td>
                            <td class="text-secondary" style="padding: 14px 16px;">{{ $rule->remaining_seats_threshold ?? 'N/A' }} seats or lower</td>
                            <td class="text-secondary" style="padding: 14px 16px;">≤ {{ $rule->days_before_departure ?? 'N/A' }} days out</td>
                            <td class="fw-semibold {{ $rule->price_modifier_percentage >= 0 ? 'text-danger' : 'text-success' }}" style="padding: 14px 16px;">
                                {{ $rule->price_modifier_percentage >= 0 ? '+' : '' }}{{ $rule->price_modifier_percentage }}%
                            </td>
                            <td style="padding: 14px 16px;">
                                @if($rule->is_active)
                                    <span class="d-inline-flex align-items-center gap-1.5 px-2 py-0.5 rounded-pill bg-success-subtle text-success-emphasis fw-medium" style="font-size: 0.75rem;">Active</span>
                                @else
                                    <span class="d-inline-flex align-items-center gap-1.5 px-2 py-0.5 rounded-pill bg-secondary-subtle text-secondary-emphasis fw-medium" style="font-size: 0.75rem;">Suspended</span>
                                @endif
                            </td>
                            <td style="padding: 14px 16px;" class="text-end">
                                <div class="d-flex justify-content-end align-items-center gap-2">
                                    <button onclick="openEditRuleModal({{ json_encode($rule) }})" class="btn btn-link p-0 text-secondary hover-text-dark text-decoration-none fw-medium" style="font-size: 0.775rem;">Modify</button>
                                    <span class="text-light-subtle">|</span>
                                    <form action="{{ route('admin.pricing.destroy', $rule->id) }}" method="POST" onsubmit="return confirm('Drop this structural algorithmic layer?');" class="m-0">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 text-danger text-decoration-none" style="font-size: 0.775rem;">Purge</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No pricing adjustment automation layers deployed.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addRuleModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.pricing.store') }}" method="POST" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header border-bottom border-light-subtle">
                <h6 class="modal-title fw-bold">Construct Dynamic Pricing Parameter</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body space-y-3" style="font-size: 0.825rem;">
                <div class="mb-2">
                    <label class="form-label text-secondary fw-medium">Rule Descriptive Label</label>
                    <input type="text" name="rule_name" class="form-control form-control-sm" required placeholder="e.g., Last-minute Demand Escalation">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Seat Threshold Floor</label>
                        <input type="number" name="remaining_seats_threshold" class="form-control form-control-sm" placeholder="e.g., 10">
                    </div>
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Days Pre-Departure</label>
                        <input type="number" name="days_before_departure" class="form-control form-control-sm" placeholder="e.g., 7">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary fw-medium">Modifier Percentage Impact (%)</label>
                    <input type="number" step="0.01" name="price_modifier_percentage" class="form-control form-control-sm" required placeholder="e.g., 25.00 for a 25% price bump">
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="flexSwitchCheckDefault" checked value="1">
                    <label class="form-check-label text-secondary fw-medium" for="flexSwitchCheckDefault">Enforce execution immediately</label>
                </div>
            </div>
            <div class="modal-footer border-top border-light-subtle py-2">
                <button type="button" class="btn btn-light btn-sm px-3 fw-medium" style="font-size: 0.8rem;" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-dark btn-sm px-3 fw-medium" style="font-size: 0.8rem;">Commit Ruleset</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editRuleModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editRuleForm" method="POST" class="modal-content border-0 shadow">
            @csrf @method('PUT')
            <div class="modal-header border-bottom border-light-subtle">
                <h6 class="modal-title fw-bold">Modify Core Matrix Parameters</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="font-size: 0.825rem;">
                <div class="mb-2">
                    <label class="form-label text-secondary fw-medium">Rule Label</label>
                    <input type="text" id="edit_rule_name" name="rule_name" class="form-control form-control-sm" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Seat Threshold Floor</label>
                        <input type="number" id="edit_remaining_seats_threshold" name="remaining_seats_threshold" class="form-control form-control-sm">
                    </div>
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Days Pre-Departure</label>
                        <input type="number" id="edit_days_before_departure" name="days_before_departure" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label text-secondary fw-medium">Modifier Percentage Impact (%)</label>
                    <input type="number" step="0.01" id="edit_price_modifier_percentage" name="price_modifier_percentage" class="form-control form-control-sm" required>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active" value="1">
                    <label class="form-check-label text-secondary fw-medium" for="edit_is_active">Active State Deployment</label>
                </div>
            </div>
            <div class="modal-footer border-top border-light-subtle py-2">
                <button type="button" class="btn btn-light btn-sm px-3 fw-medium" style="font-size: 0.8rem;" data-bs-dismiss="modal">Dismiss</button>
                <button type="submit" class="btn btn-dark btn-sm px-3 fw-medium" style="font-size: 0.8rem;">Apply Modifications</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditRuleModal(rule) {
        document.getElementById('editRuleForm').action = `/admin/pricing/${rule.id}`;
        document.getElementById('edit_rule_name').value = rule.rule_name;
        document.getElementById('edit_remaining_seats_threshold').value = rule.remaining_seats_threshold;
        document.getElementById('edit_days_before_departure').value = rule.days_before_departure;
        document.getElementById('edit_price_modifier_percentage').value = rule.price_modifier_percentage;
        document.getElementById('edit_is_active').checked = rule.is_active;
        
        new bootstrap.Modal(document.getElementById('editRuleModal')).show();
    }
</script>
@endsection