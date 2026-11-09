@extends('layouts.app')
@section('title', 'Record Fee')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('student-fees.index') }}">Monthly Fees</a></li>
            <li class="breadcrumb-item active">Record Fee</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Record Student Fee</h4>
    </div>
</div>
<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Fee Details</div>
            <div class="card-body">
                <form method="POST" action="{{ route('student-fees.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Student <span class="text-danger">*</span></label>
                        <select name="student_id" id="student_id" class="form-select select2-student @error('student_id') is-invalid @enderror" required>
                            <option value="">— Search student —</option>
                            @foreach($students as $s)
                                <option value="{{ $s->id }}"
                                    data-fee="{{ $s->monthly_fee }}" data-discount="{{ $s->fee_discount }}"
                                    {{ old('student_id', optional($selectedStudent)->id) == $s->id ? 'selected' : '' }}>
                                    {{ $s->student_name }} ({{ $s->guardian_name }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Month <span class="text-danger">*</span></label>
                                <select name="month" class="form-select @error('month') is-invalid @enderror" required>
                                    @foreach(range(1,12) as $m)
                                        <option value="{{ $m }}" {{ old('month', $month) == $m ? 'selected' : '' }}>
                                            {{ month_name($m) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('month')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Year <span class="text-danger">*</span></label>
                                <input type="number" name="year" class="form-control @error('year') is-invalid @enderror"
                                    value="{{ old('year', $year) }}" required min="2000" max="2100">
                                @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Fee Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rs.</span>
                                    <input type="number" name="amount_due" id="amount_due" class="form-control @error('amount_due') is-invalid @enderror"
                                        value="{{ old('amount_due', optional($selectedStudent)->monthly_fee ?? '') }}"
                                        required min="0" step="1">
                                </div>
                                @error('amount_due')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Discount</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rs.</span>
                                    <input type="number" name="discount" id="discount" class="form-control @error('discount') is-invalid @enderror"
                                        value="{{ old('discount', optional($selectedStudent)->fee_discount ?? 0) }}" min="0" step="1">
                                </div>
                                @error('discount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                <div class="form-text">Net payable: <strong id="net_payable">Rs. 0</strong></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Amount Paid <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rs.</span>
                                    <input type="number" name="amount_paid" id="amount_paid" class="form-control @error('amount_paid') is-invalid @enderror"
                                        value="{{ old('amount_paid', '0') }}" required min="0" step="1">
                                </div>
                                @error('amount_paid')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Payment Date</label>
                        <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', date('Y-m-d')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes">{{ old('notes') }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success text-white"><i class="fas fa-save me-2"></i>Save Fee</button>
                        <a href="{{ route('student-fees.index') }}" class="btn btn-outline-secondary">Cancel</a>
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
    // Local select2 — shows all students immediately on open, filter by typing
    $('#student_id').select2({
        theme: 'bootstrap-5',
        placeholder: 'Select or search student...',
        allowClear: true,
        width: '100%'
    });

    // Auto-fill fee and discount from the student's defaults
    $('#student_id').on('change', function() {
        const opt = $(this).find(':selected');
        if (opt.data('fee')) $('#amount_due').val(Math.round(opt.data('fee')));
        $('#discount').val(Math.round(opt.data('discount') || 0));
        updateNet();
    });

    function updateNet() {
        const net = Math.max(0, (+$('#amount_due').val() || 0) - (+$('#discount').val() || 0));
        $('#net_payable').text('Rs. ' + net.toLocaleString());
    }
    $('#amount_due, #discount').on('input', updateNet);
    updateNet();
});
</script>
@endpush
