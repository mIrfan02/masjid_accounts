@extends('layouts.app')
@section('title', $mehfil->title)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('mehfils.index') }}">Mehfil Events</a></li>
            <li class="breadcrumb-item active">{{ $mehfil->title }}</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">{{ $mehfil->title }}</h4>
        <p class="text-muted small mb-0">
            {{ $mehfil->event_date->format('d M Y') }}
            @if($mehfil->location) &nbsp;·&nbsp; {{ $mehfil->location }} @endif
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('mehfils.pdf', $mehfil) }}" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-1"></i>Download PDF
        </a>
        <a href="{{ route('mehfils.edit', $mehfil) }}" class="btn btn-primary">
            <i class="fas fa-edit me-1"></i>Edit
        </a>
    </div>
</div>

{{-- Summary --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 border-success text-center">
            <p class="text-muted small mb-1">Total Donations</p>
            <h4 class="fw-bold text-success amount">Rs. {{ number_format($mehfil->total_donations, 0) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-danger text-center">
            <p class="text-muted small mb-1">Total Expenses</p>
            <h4 class="fw-bold text-danger amount">Rs. {{ number_format($mehfil->total_expenses, 0) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 {{ $mehfil->balance >= 0 ? 'border-success':'border-danger' }} text-center">
            <p class="text-muted small mb-1">Balance</p>
            <h4 class="fw-bold amount {{ $mehfil->balance >= 0 ? 'text-success':'text-danger' }}">
                Rs. {{ number_format(abs($mehfil->balance), 0) }}
                @if($mehfil->balance < 0) <small>(Deficit)</small> @endif
            </h4>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Donations --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-hand-holding-heart text-success me-2"></i>Donations ({{ $donations->total() }})</span>
                <button class="btn btn-sm btn-success text-white" data-bs-toggle="modal" data-bs-target="#addDonationModal">
                    <i class="fas fa-plus me-1"></i>Add
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Donor</th><th>Date</th><th>Method</th><th class="text-end">Amount</th><th></th></tr></thead>
                    <tbody>
                        @forelse($donations as $d)
                        <tr>
                            <td class="small fw-semibold">{{ $d->donor_display }}</td>
                            <td class="small text-muted">{{ $d->donation_date->format('d M Y') }}</td>
                            <td class="small text-muted">{{ payment_method_label($d->payment_method) }}</td>
                            <td class="text-end amount fw-bold text-success">Rs. {{ number_format($d->amount,0) }}</td>
                            <td class="d-flex gap-1">
                                @if($d->person)
                                    @include('partials.whatsapp', ['url' => $d->whatsapp_url, 'title' => 'Send receipt to donor on WhatsApp (Urdu)'])
                                @endif
                                <form method="POST" action="{{ route('mehfils.donations.delete', $d) }}"
                                    onsubmit="return confirm('Remove this donation?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-1"><i class="fas fa-times"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3 small">No donations yet.</td></tr>
                        @endforelse
                    </tbody>
                    @if($donations->total())
                    <tfoot class="table-light">
                        <tr><td colspan="3" class="fw-bold text-end">Total</td>
                        <td class="text-end amount fw-bold text-success">Rs. {{ number_format($mehfil->total_donations,0) }}</td><td></td></tr>
                    </tfoot>
                    @endif
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $donations])
        </div>
    </div>

    {{-- Expenses --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-receipt text-danger me-2"></i>Expenses ({{ $expenses->total() }})</span>
                <button class="btn btn-sm btn-danger text-white" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
                    <i class="fas fa-plus me-1"></i>Add
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Category</th><th>Paid To</th><th>Notes</th><th class="text-end">Amount</th><th></th></tr></thead>
                    <tbody>
                        @forelse($expenses as $e)
                        <tr>
                            <td class="small fw-semibold">{{ $e->category_label }}</td>
                            <td class="small text-muted">{{ $e->paid_to ?? '—' }}</td>
                            <td class="small text-muted" style="max-width:130px">
                                <span class="d-block text-truncate">{{ $e->notes ?? '—' }}</span>
                            </td>
                            <td class="text-end amount fw-bold text-danger">Rs. {{ number_format($e->amount,0) }}</td>
                            <td>
                                <form method="POST" action="{{ route('mehfils.expenses.delete', $e) }}"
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
                        <td class="text-end amount fw-bold text-danger">Rs. {{ number_format($mehfil->total_expenses,0) }}</td><td></td></tr>
                    </tfoot>
                    @endif
                </table>
            </div>
            @include('partials.pagination', ['paginator' => $expenses])
        </div>
    </div>
</div>

{{-- Add Donation Modal --}}
<div class="modal fade" id="addDonationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">Add Donation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" action="{{ route('mehfils.donations.add', $mehfil) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Person (from system)</label>
                        <select name="person_id" id="donor_person" class="form-select">
                            <option value="">— Walk-in / Anonymous —</option>
                            @foreach($persons as $p)
                                <option value="{{ $p->id }}">{{ $p->full_name }}{{ $p->phone_number ? ' — '.$p->phone_number : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Or Enter Name Manually</label>
                        <input type="text" name="donor_name" class="form-control" placeholder="Leave blank if selected from system">
                    </div>
                    <div class="row g-2">
                        <div class="col-7">
                            <label class="form-label fw-semibold small">Amount <span class="text-danger">*</span></label>
                            <div class="input-group"><span class="input-group-text">Rs.</span>
                            <input type="number" name="amount" class="form-control" required min="1" placeholder="0"></div>
                        </div>
                        <div class="col-5">
                            <label class="form-label fw-semibold small">Date</label>
                            <input type="date" name="donation_date" class="form-control" value="{{ date('Y-m-d') }}">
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
                        <input type="text" name="notes" class="form-control" placeholder="Optional">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success text-white">Save Donation</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add Expense Modal --}}
<div class="modal fade" id="addExpenseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title fw-bold">Add Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form method="POST" action="{{ route('mehfils.expenses.add', $mehfil) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                        <select name="category" class="form-select" required>
                            @foreach($expenseCategories as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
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
                        <label class="form-label fw-semibold small">Paid To</label>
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
                        <label class="form-label fw-semibold small">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="What was this for?"></textarea>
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
    $('#donor_person').select2({ theme:'bootstrap-5', dropdownParent:$('#addDonationModal'), placeholder:'Select person...', allowClear:true, width:'100%' });
});
</script>
@endpush
