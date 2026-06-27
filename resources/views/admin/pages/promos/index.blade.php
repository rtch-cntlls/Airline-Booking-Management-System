@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-4 mb-4 gap-3">
        <div>
            <h1 class="h5 fw-semibold text-dark mb-1">Campaign Incentives & Promotions</h1>
            <p class="text-secondary small mb-0" style="font-size: 0.825rem;">Deploy structural marketing triggers, percentage discounts, and usage-capped transaction tokens.</p>
        </div>
        <div>
            <button type="button" class="btn btn-dark btn-sm rounded-2 px-3 fw-medium" style="font-size: 0.8rem;" data-bs-toggle="modal" data-bs-target="#addPromoModal">
                <i class="bi bi-plus-lg me-1.5"></i> Construct Voucher
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 border border-success-subtle bg-success-subtle text-success-emphasis rounded-2 small mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="border border-light-subtle rounded-3 overflow-hidden bg-white shadow-sm mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.825rem;">
                <thead class="bg-light border-bottom border-light-subtle text-uppercase tracking-wider text-secondary" style="font-size: 0.725rem; font-weight: 600;">
                    <tr>
                        <th style="padding: 12px 16px;">Incentive Code</th>
                        <th style="padding: 12px 16px;">Voucher Parameters</th>
                        <th style="padding: 12px 16px;">Active Lifecycle Schedule</th>
                        <th style="padding: 12px 16px;">Inventory Utilization</th>
                        <th style="padding: 12px 16px;" class="text-end">Management</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light">
                    @forelse($promos as $promo)
                        <tr>
                            <td style="padding: 14px 16px;">
                                <span class="font-monospace fw-bold bg-light text-dark px-2 py-1 rounded border border-light-subtle" style="font-size: 0.775rem; letter-spacing: 0.05em;">
                                    {{ $promo->code }}
                                </span>
                            </td>
                            <td class="text-dark fw-medium" style="padding: 14px 16px;">
                                @if($promo->type === 'percentage')
                                    <span class="badge bg-info-subtle text-info-emphasis">{{ $promo->value }}% Deduction</span>
                                @else
                                    <span class="badge bg-success-subtle text-success-emphasis">${{ number_format($promo->value, 2) }} Offset</span>
                                @endif
                            </td>
                            <td class="text-secondary" style="padding: 14px 16px; font-size: 0.775rem;">
                                {{ $promo->starts_at->format('Y/m/d') }} → {{ $promo->expires_at->format('Y/m/d') }}
                            </td>
                            <td class="text-secondary" style="padding: 14px 16px;">
                                <span class="fw-semibold text-dark">{{ $promo->used_count }}</span> / {{ $promo->usage_limit ?? '∞' }} redemption logs
                            </td>
                            <td style="padding: 14px 16px;" class="text-end">
                                <div class="d-flex justify-content-end align-items-center gap-2">
                                    <button onclick="openEditPromoModal({{ json_encode($promo) }})" class="btn btn-link p-0 text-secondary hover-text-dark text-decoration-none fw-medium" style="font-size: 0.775rem;">Modify</button>
                                    <span class="text-light-subtle">|</span>
                                    <form action="{{ route('admin.promos.destroy', $promo->id) }}" method="POST" onsubmit="return confirm('Purge this promotional token record from inventory?');" class="m-0">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-link p-0 text-danger text-decoration-none" style="font-size: 0.775rem;">Purge</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-5 text-muted">No active promotional campaigns registered in system directories.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addPromoModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.promos.store') }}" method="POST" class="modal-content border-0 shadow">
            @csrf
            <div class="modal-header border-bottom border-light-subtle">
                <h6 class="modal-title fw-bold">Register Campaign Incentive Voucher</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="font-size: 0.825rem;">
                <div class="row g-2 mb-2">
                    <div class="col-7">
                        <label class="form-label text-secondary fw-medium">Code Token String</label>
                        <input type="text" name="code" class="form-control form-control-sm font-monospace text-uppercase" required placeholder="SUMMER25">
                    </div>
                    <div class="col-5">
                        <label class="form-label text-secondary fw-medium">Type Matrix</label>
                        <select name="type" class="form-select form-select-sm" required>
                            <option value="percentage">Percentage</option>
                            <option value="fixed">Fixed Currency</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Value Rate</label>
                        <input type="number" step="0.01" name="value" class="form-control form-control-sm" required placeholder="15.00">
                    </div>
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Redemption Cap Limit</label>
                        <input type="number" name="usage_limit" class="form-control form-control-sm" placeholder="Leave blank for infinite">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Starts At</label>
                        <input type="datetime-local" name="starts_at" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Expires At</label>
                        <input type="datetime-local" name="expires_at" class="form-control form-control-sm" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top border-light-subtle py-2">
                <button type="button" class="btn btn-light btn-sm px-3 fw-medium" style="font-size: 0.8rem;" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-dark btn-sm px-3 fw-medium" style="font-size: 0.8rem;">Initialize Token</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editPromoModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form id="editPromoForm" method="POST" class="modal-content border-0 shadow">
            @csrf @method('PUT')
            <div class="modal-header border-bottom border-light-subtle">
                <h6 class="modal-title fw-bold">Update Campaign Parameter Configuration</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="font-size: 0.825rem;">
                <div class="row g-2 mb-2">
                    <div class="col-7">
                        <label class="form-label text-secondary fw-medium">Code Token String</label>
                        <input type="text" id="edit_code" name="code" class="form-control form-control-sm font-monospace text-uppercase" required>
                    </div>
                    <div class="col-5">
                        <label class="form-label text-secondary fw-medium">Type Matrix</label>
                        <select id="edit_type" name="type" class="form-select form-select-sm" required>
                            <option value="percentage">Percentage</option>
                            <option value="fixed">Fixed Currency</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Value Rate</label>
                        <input type="number" step="0.01" id="edit_value" name="value" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Redemption Cap Limit</label>
                        <input type="number" id="edit_usage_limit" name="usage_limit" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Starts At</label>
                        <input type="datetime-local" id="edit_starts_at" name="starts_at" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label text-secondary fw-medium">Expires At</label>
                        <input type="datetime-local" id="edit_expires_at" name="expires_at" class="form-control form-control-sm" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top border-light-subtle py-2">
                <button type="button" class="btn btn-light btn-sm px-3 fw-medium" style="font-size: 0.8rem;" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-dark btn-sm px-3 fw-medium" style="font-size: 0.8rem;">Commit Adjustments</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditPromoModal(promo) {
        document.getElementById('editPromoForm').action = `/admin/promos/${promo.id}`;
        document.getElementById('edit_code').value = promo.code;
        document.getElementById('edit_type').value = promo.type;
        document.getElementById('edit_value').value = promo.value;
        document.getElementById('edit_usage_limit').value = promo.usage_limit;
        
        // Formatting datetimes for HTML inputs
        document.getElementById('edit_starts_at').value = promo.starts_at.substring(0, 16);
        document.getElementById('edit_expires_at').value = promo.expires_at.substring(0, 16);
        
        new bootstrap.Modal(document.getElementById('editPromoModal')).show();
    }
</script>
@endsection