@extends('layouts.app')
@section('title', 'Bulk Fee Entry')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('student-fees.index') }}">Monthly Fees</a></li>
            <li class="breadcrumb-item active">Bulk Entry</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Bulk Fee Entry</h4>
        <p class="text-muted small mb-0">Record fees for all students at once</p>
    </div>
</div>

<form method="POST" action="{{ route('student-fees.bulk-store') }}">
    @csrf
    <div class="card mb-3">
        <div class="card-body py-2">
            <div class="row g-2 align-items-center">
                <div class="col-auto"><label class="form-label mb-0 fw-semibold small">Month</label></div>
                <div class="col-auto">
                    <select name="month" class="form-select form-select-sm">
                        @foreach(range(1,12) as $m)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                {{ month_name($m) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <input type="number" name="year" class="form-control form-control-sm" style="width:90px"
                        value="{{ $year }}" min="2000" max="2100">
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <span><i class="fas fa-layer-group me-2 text-muted"></i>All Active Students ({{ $students->count() }})</span>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="fillAllBtn">
                    <i class="fas fa-fill me-1"></i>Mark All as Fully Paid
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table mb-0" id="bulkTable">
                <thead>
                    <tr>
                        <th style="width:200px">Student</th>
                        <th style="width:130px">Default Fee</th>
                        <th style="width:150px">Fee Amount</th>
                        <th style="width:120px">Discount</th>
                        <th style="width:150px">Amount Paid</th>
                        <th style="width:130px">Payment Date</th>
                        <th>Status</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    @php $existing = $existingRecords->get($student->id); @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold small">{{ $student->student_name }}</div>
                            <div class="text-muted" style="font-size:0.75rem">{{ $student->guardian_name }}</div>
                        </td>
                        <td class="text-muted small amount">Rs. {{ number_format($student->monthly_fee, 0) }}</td>
                        <td>
                            <input type="number" name="fees[{{ $student->id }}][amount_due]"
                                class="form-control form-control-sm amount-due"
                                data-default="{{ $student->monthly_fee }}"
                                value="{{ $existing ? $existing->amount_due : $student->monthly_fee }}"
                                min="0" step="1">
                        </td>
                        <td>
                            <input type="number" name="fees[{{ $student->id }}][discount]"
                                class="form-control form-control-sm fee-discount"
                                value="{{ $existing ? (float) $existing->discount : (float) $student->fee_discount }}"
                                min="0" step="1">
                        </td>
                        <td>
                            <input type="number" name="fees[{{ $student->id }}][amount_paid]"
                                class="form-control form-control-sm amount-paid"
                                value="{{ $existing ? $existing->amount_paid : '' }}"
                                min="0" step="1" placeholder="0">
                        </td>
                        <td>
                            <input type="date" name="fees[{{ $student->id }}][payment_date]"
                                class="form-control form-control-sm"
                                value="{{ $existing ? optional($existing->payment_date)->format('Y-m-d') : date('Y-m-d') }}">
                        </td>
                        <td>
                            @if($existing)
                                <span class="badge {{ $existing->payment_status === 'paid' ? 'badge-paid' : ($existing->payment_status === 'partial' ? 'badge-partial' : 'badge-unpaid') }}">
                                    {{ ucfirst($existing->payment_status) }}
                                </span>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td>
                            <input type="text" name="fees[{{ $student->id }}][notes]"
                                class="form-control form-control-sm" placeholder="Optional" value="{{ $existing->notes ?? '' }}">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body border-top d-flex gap-2">
            <button type="submit" class="btn btn-success text-white">
                <i class="fas fa-save me-2"></i>Save All Fees
            </button>
            <a href="{{ route('student-fees.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
</form>
@endsection
@push('scripts')
<script>
document.getElementById('fillAllBtn').addEventListener('click', function() {
    document.querySelectorAll('.amount-paid').forEach(function(input) {
        const row = input.closest('tr');
        const due = +row.querySelector('.amount-due').value || 0;
        const discount = +row.querySelector('.fee-discount').value || 0;
        input.value = Math.max(0, due - discount);
    });
});
</script>
@endpush
