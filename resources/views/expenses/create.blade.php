@extends('layouts.app')
@section('title', 'Add Expense')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('expenses.index', ['org' => $orgType]) }}">{{ ucfirst($orgType) }} Expenses</a></li>
            <li class="breadcrumb-item active">Add Expense</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">
            <span class="badge {{ $orgType === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }} me-2">
                <i class="fas fa-{{ $orgType === 'masjid' ? 'mosque' : 'book-open' }} me-1"></i>{{ ucfirst($orgType) }}
            </span>
            Add Expense
        </h4>
    </div>
    <a href="{{ route('expenses.index', ['org' => $orgType]) }}" class="btn btn-outline-secondary">
        <i class="fas fa-list me-1"></i>View All
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger alert-dismissible mb-3">
    <strong>Please fix:</strong>
    <ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <span class="badge {{ $orgType === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }} me-2">{{ ucfirst($orgType) }}</span>
                <span class="text-muted small"><i class="fas fa-lock me-1"></i>Organization fixed.
                    <a href="{{ route('expenses.create', ['org' => $orgType === 'masjid' ? 'madrassa' : 'masjid']) }}" class="ms-1">
                        Switch to {{ $orgType === 'masjid' ? 'Madrassa' : 'Masjid' }}
                    </a>
                </span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('expenses.store') }}" enctype="multipart/form-data" id="expenseForm">
                    @csrf
                    <input type="hidden" name="organization_type" value="{{ $orgType }}">

                    {{-- Category + Subcategory --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select form-select-lg @error('category') is-invalid @enderror" required>
                                <option value="">— Select Category —</option>
                                @foreach($categories[$orgType] as $val => $label)
                                    <option value="{{ $val }}" {{ old('category') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6" id="subcategory_wrap" style="display:none">
                            <label class="form-label fw-semibold small">Subcategory</label>
                            <select name="subcategory" id="subcategory" class="form-select">
                                <option value="">— Select Subcategory —</option>
                            </select>
                        </div>
                    </div>

                    {{-- Custom description for Other --}}
                    <div class="mb-3" id="custom_desc_wrap" style="display:none">
                        <label class="form-label fw-semibold small">Description <span class="text-danger">*</span></label>
                        <input type="text" name="custom_description" class="form-control @error('custom_description') is-invalid @enderror"
                            value="{{ old('custom_description') }}" placeholder="Describe the expense...">
                        @error('custom_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Salary: staff person + salary month --}}
                    <div id="salary_wrap" class="row g-3 mb-3" style="display:none">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Staff Member <span class="text-muted fw-normal">(optional)</span></label>
                            <select name="staff_id" id="staff_id" class="form-select">
                                <option value="">— Select staff member —</option>
                                @foreach($staffList as $s)
                                    <option value="{{ $s->id }}" data-salary="{{ $s->monthly_salary }}" data-name="{{ $s->name }}"
                                        {{ old('staff_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->name }}{{ $s->designation ? ' — '.$s->designation : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">
                                @if($staffList->isEmpty()) No {{ $orgType }} staff yet. @endif
                                <a href="{{ route('staff.create', ['org' => $orgType]) }}" target="_blank">+ Add staff</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Salary Month/Year</label>
                            <input type="text" name="salary_month_year" class="form-control"
                                value="{{ old('salary_month_year') }}" placeholder="e.g. August 2026">
                        </div>
                    </div>

                    <hr class="my-3">

                    {{-- Amount + Date --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Amount (Rs.) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text fw-bold">Rs.</span>
                                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror"
                                    value="{{ old('amount') }}" required min="1" step="1" placeholder="0">
                            </div>
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Expense Date <span class="text-muted fw-normal">(defaults today)</span></label>
                            <input type="date" name="expense_date" class="form-control"
                                value="{{ old('expense_date', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Payment Method</label>
                            <select name="payment_method" class="form-select">
                                <option value="">— Select —</option>
                                @foreach($paymentMethods as $val => $label)
                                    <option value="{{ $val }}" {{ old('payment_method') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Month</label>
                            <select name="month" class="form-select">
                                <option value="">— Select —</option>
                                @foreach(range(1,12) as $m)
                                    <option value="{{ $m }}" {{ old('month', now()->month) == $m ? 'selected' : '' }}>
                                        {{ month_name($m) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Year</label>
                            <input type="number" name="year" class="form-control"
                                value="{{ old('year', now()->year) }}" min="2000" max="2100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Paid To / Vendor</label>
                            <input type="text" name="paid_to" class="form-control"
                                value="{{ old('paid_to') }}" placeholder="Vendor or recipient name">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Notes <span class="text-muted fw-normal">(optional)</span></label>
                        <textarea name="notes" class="form-control" rows="2"
                            placeholder="Any additional notes...">{{ old('notes') }}</textarea>
                    </div>

                    {{-- Attachments --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">
                            Receipt / Proof <span class="text-muted fw-normal">(optional — images or PDF)</span>
                        </label>
                        <x-file-upload name="attachments[]" multiple accept="image/*,.pdf"
                            help="Upload receipts/images or capture a photo with the camera. Max 5 files, 5 MB each." />
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger text-white px-4">
                            <i class="fas fa-save me-2"></i>Save Expense
                        </button>
                        <button type="reset" class="btn btn-outline-secondary">Clear</button>
                        <a href="{{ route('expenses.index', ['org' => $orgType]) }}" class="btn btn-outline-secondary ms-auto">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#staff_id').select2({ theme: 'bootstrap-5', placeholder: 'Select staff member...', allowClear: true, width: '100%' });

    // Pre-fill amount and "paid to" from the selected staff member
    $('#staff_id').on('change', function () {
        const opt = $(this).find(':selected');
        const amount = $('[name="amount"]'), paidTo = $('[name="paid_to"]');
        if (opt.data('salary') && !amount.val()) amount.val(Math.round(opt.data('salary')));
        if (opt.data('name') && !paidTo.val()) paidTo.val(opt.data('name'));
    });

    const subcategoryData = @json(\App\Models\Expense::subcategoriesFor($orgType));

    const categorySelect = document.getElementById('category');
    const subcategorySelect = document.getElementById('subcategory');
    const subcategoryWrap = document.getElementById('subcategory_wrap');
    const customDescWrap  = document.getElementById('custom_desc_wrap');
    const salaryWrap      = document.getElementById('salary_wrap');

    function updateFields() {
        const cat = categorySelect.value;

        // Subcategory
        if (subcategoryData[cat]) {
            subcategoryWrap.style.display = '';
            subcategorySelect.innerHTML = '<option value="">— Select Subcategory —</option>';
            Object.entries(subcategoryData[cat]).forEach(([val, label]) => {
                const opt = new Option(label, val);
                subcategorySelect.appendChild(opt);
            });
        } else {
            subcategoryWrap.style.display = 'none';
            subcategorySelect.value = '';
        }

        // Custom description
        customDescWrap.style.display = cat === 'other' ? '' : 'none';

        // Salary fields
        salaryWrap.style.display = cat === 'salary' ? '' : 'none';
    }

    categorySelect.addEventListener('change', updateFields);

    // Restore old values on validation error
    @if(old('category'))
        categorySelect.value = '{{ old('category') }}';
        updateFields();
        @if(old('subcategory'))
            subcategorySelect.value = '{{ old('subcategory') }}';
        @endif
    @endif
});
</script>
@endpush
