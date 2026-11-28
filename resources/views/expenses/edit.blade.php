@extends('layouts.app')
@section('title', 'Edit Expense')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('expenses.index', ['org' => $expense->organization_type]) }}">{{ ucfirst($expense->organization_type) }} Expenses</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Edit Expense</h4>
    </div>
    <a href="{{ route('expenses.show', $expense) }}" class="btn btn-outline-secondary">
        <i class="fas fa-eye me-1"></i>View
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
            <div class="card-body">
                <form method="POST" action="{{ route('expenses.update', $expense) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <input type="hidden" name="organization_type" value="{{ $expense->organization_type }}">

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                @foreach($categories[$expense->organization_type] as $val => $label)
                                    <option value="{{ $val }}" {{ old('category', $expense->category) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6" id="subcategory_wrap">
                            <label class="form-label fw-semibold small">Subcategory</label>
                            <select name="subcategory" id="subcategory" class="form-select">
                                <option value="">— None —</option>
                                @foreach(\App\Models\Expense::subcategoriesFor($expense->organization_type)[$expense->category] ?? [] as $val => $label)
                                    <option value="{{ $val }}" {{ old('subcategory', $expense->subcategory) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3" id="custom_desc_wrap" style="{{ $expense->category === 'other' ? '' : 'display:none' }}">
                        <label class="form-label fw-semibold small">Description</label>
                        <input type="text" name="custom_description" class="form-control"
                            value="{{ old('custom_description', $expense->custom_description) }}">
                    </div>

                    <div id="salary_wrap" class="row g-3 mb-3" style="{{ $expense->category === 'salary' ? '' : 'display:none' }}">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Staff Member</label>
                            <select name="staff_id" id="staff_id" class="form-select">
                                <option value="">— Select —</option>
                                @foreach($staffList as $s)
                                    <option value="{{ $s->id }}" {{ old('staff_id', $expense->staff_id) == $s->id ? 'selected' : '' }}>
                                        {{ $s->name }}{{ $s->designation ? ' — '.$s->designation : '' }}{{ $s->is_active ? '' : ' (inactive)' }}
                                    </option>
                                @endforeach
                            </select>
                            @if(!$expense->staff_id && $expense->person)
                                <div class="form-text">Previously linked to: {{ $expense->person->display_name }}</div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Salary Month/Year</label>
                            <input type="text" name="salary_month_year" class="form-control"
                                value="{{ old('salary_month_year', $expense->salary_month_year) }}">
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Amount (Rs.) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rs.</span>
                                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror"
                                    value="{{ old('amount', $expense->amount) }}" required min="1">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Expense Date</label>
                            <input type="date" name="expense_date" class="form-control"
                                value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Payment Method</label>
                            <select name="payment_method" class="form-select">
                                <option value="">— Select —</option>
                                @foreach($paymentMethods as $val => $label)
                                    <option value="{{ $val }}" {{ old('payment_method', $expense->payment_method) === $val ? 'selected' : '' }}>{{ $label }}</option>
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
                                    <option value="{{ $m }}" {{ old('month', $expense->month) == $m ? 'selected' : '' }}>
                                        {{ month_name($m) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Year</label>
                            <input type="number" name="year" class="form-control" value="{{ old('year', $expense->year) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Paid To / Vendor</label>
                            <input type="text" name="paid_to" class="form-control" value="{{ old('paid_to', $expense->paid_to) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Notes</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $expense->notes) }}</textarea>
                    </div>

                    {{-- Existing attachments --}}
                    @if($expense->attachments->count())
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Existing Attachments</label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($expense->attachments as $att)
                            <div class="border rounded p-2 d-flex align-items-center gap-2 bg-light" style="font-size:0.8rem">
                                @if($att->is_image)
                                    <a href="{{ $att->url }}" target="_blank">
                                        <img src="{{ $att->url }}" alt="" style="width:48px;height:48px;object-fit:cover" class="rounded">
                                    </a>
                                @else
                                    <i class="fas fa-file-pdf text-danger fa-2x"></i>
                                @endif
                                <a href="{{ $att->url }}" target="_blank" class="text-decoration-none">{{ $att->original_name }}</a>
                                <span class="text-muted">({{ $att->file_size_formatted }})</span>
                                <form method="POST" action="{{ route('expenses.attachments.delete', $att) }}" class="d-inline"
                                    onsubmit="return confirm('Remove this attachment?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-1" title="Remove">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Add More Attachments</label>
                        <x-file-upload name="attachments[]" multiple accept="image/*,.pdf"
                            help="Upload receipts/images or capture a photo with the camera." />
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Update Expense
                        </button>
                        <a href="{{ route('expenses.show', $expense) }}" class="btn btn-outline-secondary">Cancel</a>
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
    $('#staff_id').select2({ theme: 'bootstrap-5', placeholder: 'Select staff...', allowClear: true, width: '100%' });
    const subcategoryData = @json(\App\Models\Expense::subcategoriesFor($expense->organization_type));
    const categorySelect = document.getElementById('category');

    function updateFields() {
        const cat = categorySelect.value;
        const sub = document.getElementById('subcategory');
        const subWrap = document.getElementById('subcategory_wrap');
        if (subcategoryData[cat]) {
            subWrap.style.display = '';
            const current = sub.value;
            sub.innerHTML = '<option value="">— None —</option>';
            Object.entries(subcategoryData[cat]).forEach(([v,l]) => {
                sub.appendChild(new Option(l, v, false, v === current));
            });
        } else {
            subWrap.style.display = 'none';
        }
        document.getElementById('custom_desc_wrap').style.display = cat === 'other' ? '' : 'none';
        document.getElementById('salary_wrap').style.display = cat === 'salary' ? '' : 'none';
    }
    categorySelect.addEventListener('change', updateFields);
    updateFields();
});
</script>
@endpush
