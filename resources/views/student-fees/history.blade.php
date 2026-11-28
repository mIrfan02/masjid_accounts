@extends('layouts.app')
@section('title', 'Fee Record — ' . $student->student_name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
            <li class="breadcrumb-item"><a href="{{ route('students.show', $student) }}">{{ $student->student_name }}</a></li>
            <li class="breadcrumb-item active">Fee Record</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Fee Record — {{ $student->student_name }}</h4>
        <p class="text-muted small mb-0">
            Guardian: {{ $student->guardian_name ?? '—' }}
            @if($student->admission_date) &nbsp;|&nbsp; Admitted: {{ $student->admission_date->format('d M Y') }} @endif
            &nbsp;|&nbsp; {{ $year ? "Year $year" : 'Complete record' }}
        </p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <form method="GET" class="d-flex gap-2">
            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Complete record</option>
                @foreach($availableYears as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('students.fee-history.pdf', [$student] + ($year ? ['year' => $year] : [])) }}" class="btn btn-danger btn-sm text-nowrap" target="_blank">
            <i class="fas fa-file-pdf me-1"></i>PDF
        </a>
    </div>
</div>

<div class="row g-3 mb-3">
    @foreach([
        ['Total Fee', $totals['due'], 'text-dark'],
        ['Discount', $totals['discount'], 'text-info'],
        ['Paid', $totals['paid'], 'text-success'],
        ['Remaining', $totals['remaining'], $totals['remaining'] > 0 ? 'text-danger' : 'text-success'],
    ] as [$label, $value, $cls])
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100"><div class="card-body py-3">
            <p class="text-muted small mb-1">{{ $label }}</p>
            <h5 class="fw-bold mb-0 {{ $cls }} amount">Rs. {{ number_format($value, 0) }}</h5>
        </div></div>
    </div>
    @endforeach
</div>
@if($totals['not_recorded'] > 0)
    <div class="alert alert-warning py-2 small">
        <i class="fas fa-exclamation-triangle me-1"></i>
        {{ $totals['not_recorded'] }} of {{ $totals['months'] }} month(s) have no fee record yet (shown as "Not recorded").
    </div>
@endif

@forelse($years as $y => $months)
@php $yr = collect($months)->pluck('record')->filter(); @endphp
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><i class="fas fa-calendar me-2 text-muted"></i>{{ $y }}</span>
        <span class="small text-muted">
            Paid <strong class="text-success">Rs. {{ number_format($yr->sum('amount_paid'), 0) }}</strong>
            &nbsp;|&nbsp; Remaining <strong class="text-danger">Rs. {{ number_format($yr->sum(fn($r) => $r->remaining_amount), 0) }}</strong>
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Month</th><th class="text-end">Fee</th><th class="text-end">Discount</th>
                    <th class="text-end">Paid</th><th class="text-end">Remaining</th><th>Paid On</th><th>Status</th><th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($months as $row)
                @php $r = $row['record']; @endphp
                <tr>
                    <td class="small fw-semibold">{{ month_name($row['month']) }}</td>
                    @if($r)
                        <td class="text-end small amount">{{ number_format($r->amount_due, 0) }}</td>
                        <td class="text-end small amount">{{ $r->discount > 0 ? number_format($r->discount, 0) : '—' }}</td>
                        <td class="text-end small amount text-success">{{ number_format($r->amount_paid, 0) }}</td>
                        <td class="text-end small amount {{ $r->remaining_amount > 0 ? 'text-danger' : '' }}">{{ number_format($r->remaining_amount, 0) }}</td>
                        <td class="small text-muted">{{ $r->payment_date?->format('d M Y') ?? '—' }}</td>
                        <td><span class="badge {{ $r->status_badge_class }}">{{ ucfirst($r->payment_status) }}</span></td>
                        <td class="text-end">
                            @can('edit student_fees')
                            <a href="{{ route('student-fees.edit', $r) }}" class="btn btn-sm btn-outline-primary py-0"><i class="fas fa-edit"></i></a>
                            @endcan
                        </td>
                    @else
                        <td colspan="5" class="small text-muted fst-italic">Not recorded</td>
                        <td><span class="badge bg-secondary">Not recorded</span></td>
                        <td class="text-end">
                            @can('create student_fees')
                            <a href="{{ route('student-fees.create', ['student_id' => $student->id, 'month' => $row['month'], 'year' => $row['year']]) }}" class="btn btn-sm btn-outline-success py-0" title="Add fee"><i class="fas fa-plus"></i></a>
                            @endcan
                        </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@empty
<div class="card"><div class="card-body text-center text-muted py-5">No fee months for this period.</div></div>
@endforelse
@endsection
