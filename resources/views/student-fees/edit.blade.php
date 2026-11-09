@extends('layouts.app')
@section('title', 'Edit Fee Record')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('student-fees.index') }}">Monthly Fees</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Edit Fee Record</h4>
        <p class="text-muted small mb-0">
            {{ $studentFee->student->student_name }} —
            {{ month_name($studentFee->month) }} {{ $studentFee->year }}
        </p>
    </div>
</div>
<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Update Fee</div>
            <div class="card-body">
                <form method="POST" action="{{ route('student-fees.update', $studentFee) }}">
                    @csrf @method('PUT')
                    <input type="hidden" name="student_id" value="{{ $studentFee->student_id }}">
                    <input type="hidden" name="month" value="{{ $studentFee->month }}">
                    <input type="hidden" name="year" value="{{ $studentFee->year }}">

                    <div class="alert alert-light border mb-3">
                        <strong>{{ $studentFee->student->student_name }}</strong> —
                        {{ month_name($studentFee->month) }} {{ $studentFee->year }}
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Fee Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rs.</span>
                                    <input type="number" name="amount_due" class="form-control @error('amount_due') is-invalid @enderror"
                                        value="{{ old('amount_due', $studentFee->amount_due) }}" required min="0" step="1">
                                </div>
                                @error('amount_due')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Discount</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rs.</span>
                                    <input type="number" name="discount" class="form-control @error('discount') is-invalid @enderror"
                                        value="{{ old('discount', $studentFee->discount) }}" min="0" step="1">
                                </div>
                                @error('discount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Amount Paid <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rs.</span>
                                    <input type="number" name="amount_paid" class="form-control @error('amount_paid') is-invalid @enderror"
                                        value="{{ old('amount_paid', $studentFee->amount_paid) }}" required min="0" step="1">
                                </div>
                                @error('amount_paid')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Payment Date</label>
                        <input type="date" name="payment_date" class="form-control"
                            value="{{ old('payment_date', optional($studentFee->payment_date)->format('Y-m-d')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Notes</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $studentFee->notes) }}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update</button>
                        <a href="{{ route('student-fees.index', ['month' => $studentFee->month, 'year' => $studentFee->year]) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
