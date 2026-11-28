@extends('layouts.app')
@section('title', $student->student_name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
            <li class="breadcrumb-item active">{{ $student->student_name }}</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">{{ $student->student_name }}</h4>
        <span class="badge {{ $student->is_active ? 'badge-active' : 'badge-inactive' }} mt-1">{{ $student->is_active ? 'Active' : 'Inactive' }}</span>
    </div>
    <div class="d-flex gap-2">
        @can('view fee_history')
        <a href="{{ route('students.fee-history', $student) }}" class="btn btn-outline-dark">
            <i class="fas fa-history me-1"></i>Fee Record
        </a>
        @endcan
        @can('create student_fees')
        <a href="{{ route('student-fees.create', ['student_id' => $student->id]) }}" class="btn btn-outline-success">
            <i class="fas fa-plus me-1"></i>Record Fee
        </a>
        @endcan
        @can('edit students')
        <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">
            <i class="fas fa-edit me-1"></i>Edit
        </a>
        @endcan
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <p class="text-muted small mb-1">Guardian</p>
            <p class="fw-semibold mb-0">{{ $student->guardian_name ?? '—' }}</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <p class="text-muted small mb-1">Phone</p>
            <p class="fw-semibold mb-0">{{ $student->guardian_phone ?? '—' }}</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <p class="text-muted small mb-1">Monthly Fee</p>
            <p class="fw-bold text-primary mb-0 amount">Rs. {{ number_format($student->monthly_fee, 0) }}</p>
            @if($student->fee_discount > 0)
                <p class="small text-info mb-0">Discount Rs. {{ number_format($student->fee_discount, 0) }} → pays Rs. {{ number_format($student->net_monthly_fee, 0) }}</p>
            @endif
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <p class="text-muted small mb-1">Class / Level</p>
            <p class="fw-semibold mb-0">{{ $student->class_level ?? '—' }}</p>
        </div>
    </div>
</div>

@if($student->address || $student->notes || $student->admission_date)
<div class="row g-3 mb-4">
    @if($student->admission_date)
    <div class="col-md-4">
        <div class="card p-3">
            <p class="text-muted small mb-1"><i class="fas fa-calendar me-1"></i>Admission Date</p>
            <p class="fw-semibold mb-0">{{ $student->admission_date->format('d M Y') }}</p>
        </div>
    </div>
    @endif
    @if($student->address)
    <div class="col-md-4">
        <div class="card p-3">
            <p class="text-muted small mb-1"><i class="fas fa-map-marker-alt me-1"></i>Address</p>
            <p class="mb-0 small">{{ $student->address }}</p>
        </div>
    </div>
    @endif
    @if($student->notes)
    <div class="col-md-4">
        <div class="card p-3">
            <p class="text-muted small mb-1"><i class="fas fa-sticky-note me-1"></i>Notes</p>
            <p class="mb-0 small">{{ $student->notes }}</p>
        </div>
    </div>
    @endif
</div>
@endif

<!-- Fee Summary -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 border-success">
            <p class="text-muted small mb-1">Paid This Year</p>
            <h4 class="fw-bold text-success mb-0 amount">Rs. {{ number_format($paidThisYear ?? 0, 0) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-warning">
            <p class="text-muted small mb-1">Pending This Year</p>
            <h4 class="fw-bold text-warning mb-0 amount">Rs. {{ number_format($pendingThisYear ?? 0, 0) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <p class="text-muted small mb-1">Total Paid (All Time)</p>
            <h4 class="fw-bold mb-0 amount">Rs. {{ number_format($totalPaid ?? 0, 0) }}</h4>
        </div>
    </div>
</div>

<!-- Fee Records -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-file-invoice-dollar me-2 text-muted"></i>Fee Records</span>
        <a href="{{ route('student-fees.create', ['student_id' => $student->id]) }}" class="btn btn-sm btn-success text-white">
            <i class="fas fa-plus me-1"></i>Record Fee
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Year</th>
                    <th>Amount Due</th>
                    <th>Amount Paid</th>
                    <th>Status</th>
                    <th>Paid On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($feeRecords as $fee)
                <tr>
                    <td class="small">{{ month_name($fee->month) }}</td>
                    <td class="small">{{ $fee->year }}</td>
                    <td class="amount small">Rs. {{ number_format($fee->amount_due, 0) }}@if($fee->discount > 0) <span class="text-info">(−{{ number_format($fee->discount, 0) }})</span>@endif</td>
                    <td class="amount small">Rs. {{ number_format($fee->amount_paid, 0) }}</td>
                    <td>
                        @if($fee->payment_status === 'paid')
                            <span class="badge badge-paid">Paid</span>
                        @elseif($fee->payment_status === 'partial')
                            <span class="badge badge-partial">Partial</span>
                        @else
                            <span class="badge badge-unpaid">Unpaid</span>
                        @endif
                    </td>
                    <td class="small text-muted">{{ optional($fee->payment_date)->format('d M Y') ?? '—' }}</td>
                    <td>
                        @can('edit student_fees')
                        <a href="{{ route('student-fees.edit', $fee) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-3">No fee records.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $feeRecords])
</div>
@endsection
