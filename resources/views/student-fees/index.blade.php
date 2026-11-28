@extends('layouts.app')
@section('title', 'Monthly Fees')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Monthly Fees</h4>
        <p class="text-muted small mb-0">
            {{ month_name($month) }} {{ $year }}
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('student-fees.bulk-create', ['month' => $month, 'year' => $year]) }}" class="btn btn-outline-primary">
            <i class="fas fa-layer-group me-1"></i>Bulk Entry
        </a>
        @can('create student_fees')
        <a href="{{ route('student-fees.create', ['month' => $month, 'year' => $year]) }}" class="btn btn-success text-white">
            <i class="fas fa-plus me-2"></i>Record Fee
        </a>
        @endcan
    </div>
</div>

<!-- Month Filter -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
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
            <div class="col-auto">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="partial" {{ request('status') === 'partial' ? 'selected' : '' }}>Partial</option>
                    <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Filter</button>
                <a href="{{ route('student-fees.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <p class="text-muted small mb-1">Total Students</p>
            <h5 class="fw-bold text-primary mb-0">{{ $summary['total_students'] }}</h5>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <p class="text-muted small mb-1">Paid</p>
            <h5 class="fw-bold text-success mb-0">{{ $summary['paid_count'] }}</h5>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <p class="text-muted small mb-1">Partial</p>
            <h5 class="fw-bold text-warning mb-0">{{ $summary['partial_count'] }}</h5>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <p class="text-muted small mb-1">Unpaid</p>
            <h5 class="fw-bold text-danger mb-0">{{ $summary['unpaid_count'] }}</h5>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <p class="text-muted small mb-1">Collected</p>
            <h5 class="fw-bold text-success mb-0 amount" style="font-size:0.9rem">Rs. {{ number_format($summary['total_collected'], 0) }}</h5>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card p-3 text-center">
            <p class="text-muted small mb-1">Outstanding @if($summary['total_discount'] > 0)<span class="text-info" title="Discount given">(Disc. Rs. {{ number_format($summary['total_discount'], 0) }})</span>@endif</p>
            <h5 class="fw-bold text-danger mb-0 amount" style="font-size:0.9rem">Rs. {{ number_format($summary['outstanding'], 0) }}</h5>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Month / Year</th>
                    <th>Fee</th>
                    <th>Discount</th>
                    <th>Amount Paid</th>
                    <th>Remaining</th>
                    <th>Status</th>
                    <th>Paid On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $fee)
                <tr>
                    <td>
                        <a href="{{ route('students.show', $fee->student) }}" class="fw-semibold text-decoration-none small">
                            {{ optional($fee->student)->student_name ?? '—' }}
                        </a>
                    </td>
                    <td class="small text-muted">
                        {{ month_name($fee->month) }} {{ $fee->year }}
                    </td>
                    <td class="amount small">Rs. {{ number_format($fee->amount_due, 0) }}</td>
                    <td class="amount small text-info">{{ $fee->discount > 0 ? 'Rs. ' . number_format($fee->discount, 0) : '—' }}</td>
                    <td class="amount small fw-semibold">Rs. {{ number_format($fee->amount_paid, 0) }}</td>
                    <td class="amount small {{ $fee->remaining_amount > 0 ? 'text-danger' : 'text-success' }}">
                        Rs. {{ number_format($fee->remaining_amount, 0) }}
                    </td>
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
                        <div class="d-flex gap-1">
                            @can('edit student_fees')
                            <a href="{{ route('student-fees.edit', $fee) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            @include('partials.whatsapp', [
                                'url'   => $fee->whatsapp_url,
                                'title' => $fee->payment_status === 'paid' ? 'Send payment receipt on WhatsApp' : 'Send pending fee reminder on WhatsApp',
                            ])
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-5">
                    No fee records for {{ month_name($month) }} {{ $year }}.
                    <a href="{{ route('student-fees.bulk-create', compact('month','year')) }}">Create bulk entry</a>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())
    <div class="card-body border-top d-flex justify-content-between align-items-center">
        <p class="text-muted small mb-0">Showing {{ $records->firstItem() }}–{{ $records->lastItem() }} of {{ $records->total() }}</p>
        {{ $records->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@if($unrecordedStudents && $unrecordedStudents->total())
<div class="card mt-4 border-danger">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold text-danger">
            <i class="fas fa-exclamation-circle me-2"></i>No Fee Recorded — {{ month_name($month) }} {{ $year }}
            <span class="badge bg-danger ms-1">{{ $unrecordedStudents->total() }}</span>
        </span>
        <span class="text-muted small">Send a reminder to guardians who have not paid yet</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Student</th><th>Guardian</th><th>Phone</th><th>Pending</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @foreach($unrecordedStudents as $s)
                <tr>
                    <td><a href="{{ route('students.show', $s) }}" class="fw-semibold text-decoration-none small">{{ $s->student_name }}</a></td>
                    <td class="small">{{ $s->guardian_name }}</td>
                    <td class="small text-muted">{{ $s->guardian_phone ?? '—' }}</td>
                    <td class="amount small text-danger fw-semibold">Rs. {{ number_format($s->net_monthly_fee, 0) }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            @can('create student_fees')
                            <a href="{{ route('student-fees.create', ['student_id' => $s->id, 'month' => $month, 'year' => $year]) }}"
                               class="btn btn-sm btn-outline-success" title="Record fee"><i class="fas fa-plus"></i></a>
                            @endcan
                            @include('partials.whatsapp', [
                                'url'   => $s->feeReminderWhatsappUrl($month, $year),
                                'title' => 'Send pending fee reminder on WhatsApp',
                            ])
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $unrecordedStudents])
</div>
@endif
@endsection
