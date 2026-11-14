@extends('layouts.app')
@section('title', $specialProject->title)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('special-projects.index') }}">Special Projects</a></li>
            <li class="breadcrumb-item active">{{ $specialProject->title }}</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">{{ $specialProject->title }}</h4>
        <div class="d-flex gap-1 mt-1 flex-wrap">
            <span class="badge {{ $specialProject->organization_type === 'masjid' ? 'badge-masjid' : ($specialProject->organization_type === 'madrassa' ? 'badge-madrassa' : 'bg-light text-dark border') }}">
                {{ ucfirst($specialProject->organization_type) }}
            </span>
            @php $sc = ['active'=>'success','completed'=>'primary','paused'=>'warning']; @endphp
            <span class="badge bg-{{ $sc[$specialProject->status] ?? 'secondary' }}">
                {{ ucfirst($specialProject->status) }}
            </span>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('special-projects.pdf', $specialProject) }}" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-1"></i>PDF
        </a>
        <a href="{{ route('special-projects.edit', $specialProject) }}" class="btn btn-primary">
            <i class="fas fa-edit me-1"></i>Edit
        </a>
    </div>
</div>

@if($specialProject->description)
<div class="alert alert-light border mb-4"><i class="fas fa-info-circle me-2 text-muted"></i>{{ $specialProject->description }}</div>
@endif

{{-- Summary --}}
<div class="row g-3 mb-4">
    @if($specialProject->target_amount)
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <p class="text-muted small mb-1">Target</p>
            <h5 class="fw-bold amount mb-0">Rs. {{ number_format($specialProject->target_amount, 0) }}</h5>
            <div class="progress mt-2" style="height:6px">
                <div class="progress-bar bg-success" style="width:{{ $specialProject->progress_percent }}%"></div>
            </div>
            <p class="text-muted mt-1 mb-0" style="font-size:0.72rem">{{ $specialProject->progress_percent }}% funded</p>
        </div>
    </div>
    @endif
    <div class="col-md-3">
        <div class="card p-3 border-success text-center">
            <p class="text-muted small mb-1">Total Funded</p>
            <h5 class="fw-bold text-success amount">Rs. {{ number_format($specialProject->total_funded, 0) }}</h5>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-danger text-center">
            <p class="text-muted small mb-1">Total Spent</p>
            <h5 class="fw-bold text-danger amount">Rs. {{ number_format($specialProject->total_spent, 0) }}</h5>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 {{ $specialProject->balance >= 0 ? 'border-success':'border-danger' }} text-center">
            <p class="text-muted small mb-1">Balance</p>
            <h5 class="fw-bold amount {{ $specialProject->balance >= 0 ? 'text-success':'text-danger' }}">
                Rs. {{ number_format(abs($specialProject->balance), 0) }}
                @if($specialProject->balance < 0)<small>(Deficit)</small>@endif
            </h5>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Fundings --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-hand-holding-heart text-success me-2"></i>Funding ({{ $fundings->total() }})</span>
                <button class="btn btn-sm btn-success text-white" data-bs-toggle="modal" data-bs-target="#addFundingModal">
                    <i class="fas fa-plus me-1"></i>Add Funding
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Donor</th><th>Date</th><th>Via</th><th>Notes</th><th class="text-end">Amount</th><th></th></tr></thead>
                    <tbody>
                        @forelse($fundings as $f)
                        <tr>
                            <td class="small fw-semibold">{{ $f->donor_display }}</td>
                            <td class="small text-muted">{{ $f->funding_date->format('d M Y') }}</td>
                            <td class="small text-muted">{{ payment_method_label($f->payment_method) }}</td>
                            <td class="small text-muted" style="max-width:120px">
                                <span class="text-truncate d-block">{{ $f->notes ?? '—' }}</span>
                            </td>
                            <td class="text-end amount fw-bold text-success">Rs. {{ number_format($f->amount,0) }}</td>
                            <td class="d-flex gap-1">
                                @if($f->person)
                                    @include('partials.whatsapp', ['url' => $f->whatsapp_url, 'title' => 'Send receipt to donor on WhatsApp (Urdu)'])
                                @endif
                                <form method="POST" action="{{ route('special-projects.fundings.delete', $f) }}"
                                    onsubmit="return confirm('Remove this funding entry?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-1"><i class="fas fa-times"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-3 small">No funding yet.</td></tr>
                        @endforelse
                    </tbody>
                    @if($fundings->total())
                    <tfoot class="table-light">
                        <tr><td colspan="4" class="fw-bold text-end">Total</td>
                        <td class="text-end amount fw-bold text-success">Rs. {{ number_format($specialProject->total_funded,0) }}</td><td></td></tr>
                    </tfoot>
                    @endif
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $fundings])
        </div>
    </div>

    {{-- Expenses --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-receipt text-danger me-2"></i>Expenses ({{ $expenses->total() }})</span>
                <button class="btn btn-sm btn-danger text-white" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                    <i class="fas fa-plus me-1"></i>Add Expense
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Category</th><th>Paid To</th><th>Notes</th><th class="text-end">Amount</th><th></th></tr></thead>
                    <tbody>
                        @forelse($expenses as $e)
                        <tr>
                            <td class="small fw-semibold">{{ $e->category }}</td>
                            <td class="small text-muted">{{ $e->paid_to ?? '—' }}</td>
                            <td class="small text-muted" style="max-width:130px">
                                <span class="text-truncate d-block" title="{{ $e->notes }}">{{ $e->notes ?? '—' }}</span>
                            </td>
                            <td class="text-end amount fw-bold text-danger">Rs. {{ number_format($e->amount,0) }}</td>
                            <td>
                                <form method="POST" action="{{ route('special-projects.expenses.delete', $e) }}"
                                    onsubmit="return confirm('Remove this expense?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-1"><i class="fas fa-times"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3 small">No expenses yet.</td></tr>
                        @endforelse
                    </tbody>
                    @if($expenses->total())
                    <tfoot class="table-light">
                        <tr><td colspan="3" class="fw-bold text-end">Total</td>
                        <td class="text-end amount fw-bold text-danger">Rs. {{ number_format($specialProject->total_spent,0) }}</td><td></td></tr>
                    </tfoot>
                    @endif
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $expenses])
        </div>
    </div>
</div>

{{-- Add Funding Modal --}}
<div class="modal fade" id="addFundingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Funding</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('special-projects.fundings.add', $specialProject) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Select Person (from system)</label>
                        <select name="person_id" id="funding_person" class="form-select">
                            <option value="">— Anonymous / Walk-in —</option>
                            @foreach($persons as $p)
                                <option value="{{ $p->id }}">{{ $p->full_name }}{{ $p->phone_number ? ' — '.$p->phone_number : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Or Enter Name Manually</label>
                        <input type="text" name="donor_name" class="form-control" placeholder="Leave blank if selected above">
                    </div>
                    <div class="row g-2">
                        <div class="col-7">
                            <label class="form-label fw-semibold small">Amount <span class="text-danger">*</span></label>
                            <div class="input-group"><span class="input-group-text">Rs.</span>
                            <input type="number" name="amount" class="form-control" required min="1" placeholder="0"></div>
                        </div>
                        <div class="col-5">
                            <label class="form-label fw-semibold small">Date</label>
                            <input type="date" name="funding_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label fw-semibold small">Payment Method</label>
                        <select name="payment_method" class="form-select">
                            @foreach(payment_methods() as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-2">
                        <label class="form-label fw-semibold small">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success text-white">Save Funding</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add Expense Modal --}}
<div class="modal fade" id="addExpenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('special-projects.expenses.add', $specialProject) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Category / Item <span class="text-danger">*</span></label>
                        <input type="text" name="category" class="form-control" required
                            placeholder="e.g. Solar Panels, Labour, Wiring, Cement...">
                        <div class="form-text">Type what was purchased or what the work was for</div>
                    </div>
                    <div class="row g-2">
                        <div class="col-7">
                            <label class="form-label fw-semibold small">Amount <span class="text-danger">*</span></label>
                            <div class="input-group"><span class="input-group-text">Rs.</span>
                            <input type="number" name="amount" class="form-control" required min="1" placeholder="0"></div>
                        </div>
                        <div class="col-5">
                            <label class="form-label fw-semibold small">Date</label>
                            <input type="date" name="expense_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label fw-semibold small">Paid To / Vendor</label>
                        <input type="text" name="paid_to" class="form-control" placeholder="Vendor or person paid">
                    </div>
                    <div class="mt-2">
                        <label class="form-label fw-semibold small">Payment Method</label>
                        <select name="payment_method" class="form-select">
                            @foreach(payment_methods() as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-2">
                        <label class="form-label fw-semibold small">Notes <span class="text-danger">*</span></label>
                        <textarea name="notes" class="form-control" rows="2" required
                            placeholder="Describe what this expense was for in detail..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger text-white">Save Expense</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function() {
    $('#funding_person').select2({ theme:'bootstrap-5', dropdownParent:$('#addFundingModal'), placeholder:'Select person...', allowClear:true, width:'100%' });
});
</script>
@endpush
