@extends('layouts.app')
@section('title', 'Madrassa Monthly Report')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Madrassa Monthly Report</h4>
        <p class="text-muted small mb-0">{{ $monthName }}</p>
    </div>
    <a href="{{ route('reports.madrassa.monthly.pdf', ['month'=>$month,'year'=>$year]) }}" class="btn btn-danger" target="_blank">
        <i class="fas fa-file-pdf me-2"></i>Download PDF
    </a>
</div>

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
                <input type="number" name="year" class="form-control form-control-sm" style="width:90px" value="{{ $year }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>View</button>
            </div>
        </form>
    </div>
</div>

<!-- Student Fee Summary -->
<div class="card mb-4">
    <div class="card-header fw-bold"><i class="fas fa-user-graduate me-2 text-muted"></i>Student Fees — {{ $monthName }}</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-6 col-md-2 text-center">
                <p class="text-muted small mb-1">Total Students</p>
                <h5 class="fw-bold">{{ $feeReport['total_students'] }}</h5>
            </div>
            <div class="col-6 col-md-2 text-center">
                <p class="text-muted small mb-1">Paid</p>
                <h5 class="fw-bold text-success">{{ $feeReport['paid_count'] }}</h5>
            </div>
            <div class="col-6 col-md-2 text-center">
                <p class="text-muted small mb-1">Partial</p>
                <h5 class="fw-bold text-warning">{{ $feeReport['partial_count'] }}</h5>
            </div>
            <div class="col-6 col-md-2 text-center">
                <p class="text-muted small mb-1">Unpaid</p>
                <h5 class="fw-bold text-danger">{{ $feeReport['unpaid_count'] }}</h5>
            </div>
            <div class="col-6 col-md-2 text-center">
                <p class="text-muted small mb-1">Expected</p>
                <h5 class="fw-bold amount" style="font-size:0.9rem">Rs. {{ number_format($feeReport['total_expected'], 0) }}</h5>
            </div>
            <div class="col-6 col-md-2 text-center">
                <p class="text-muted small mb-1">Collected</p>
                <h5 class="fw-bold text-success amount" style="font-size:0.9rem">Rs. {{ number_format($feeReport['total_collected'], 0) }}</h5>
            </div>
        </div>
    </div>
</div>

<!-- Other Fund Totals -->
<div class="row g-3 mb-4">
    @php
        $funds = [
            ['label'=>'Welfare Fund','key'=>'welfare','color'=>'success'],
            ['label'=>'Box Fund','key'=>'box','color'=>'info'],
            ['label'=>'Other Fund','key'=>'other','color'=>'secondary'],
            ['label'=>'Ramadan / Zakat','key'=>'ramadan_zakat','color'=>'warning'],
        ];
    @endphp
    @foreach($funds as $fund)
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <p class="text-muted small mb-1">{{ $fund['label'] }}</p>
                <h5 class="fw-bold mb-0 amount">Rs. {{ number_format($report[$fund['key']], 0) }}</h5>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Grand Total -->
<div class="card mb-4" style="border-color:#6b21a8">
    <div class="card-body d-flex justify-content-between align-items-center py-3">
        <div>
            <p class="text-muted small mb-0">Total Madrassa Funding (excl. fees) — {{ $monthName }}</p>
            <h3 class="fw-bold mb-0 amount" style="color:#6b21a8">Rs. {{ number_format($report['total'] + $feeReport['total_collected'], 0) }}</h3>
            <p class="text-muted small mb-0">Other funds: Rs. {{ number_format($report['total'], 0) }} + Fees: Rs. {{ number_format($feeReport['total_collected'], 0) }}</p>
        </div>
        <i class="fas fa-book-open fa-2x opacity-50" style="color:#6b21a8"></i>
    </div>
</div>

<!-- Transactions -->
<div class="card">
    <div class="card-header"><i class="fas fa-list me-2 text-muted"></i>Transactions for {{ $monthName }}</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Date</th><th>Fund Type</th><th>Person / Student</th><th>Notes</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                @forelse($report['transactions'] as $t)
                <tr>
                    <td class="small text-muted">{{ $t->transaction_date->format('d M Y') }}</td>
                    <td><span class="badge badge-madrassa">{{ $t->fund_type_label }}</span></td>
                    <td class="small">{{ $t->donor_name }}{!! $t->is_secret ? ' <span class="badge bg-dark ms-1" title="Secret funder"><i class="fas fa-user-secret"></i></span>' : '' !!}</td>
                    <td class="small text-muted">{{ $t->notes ?? '—' }}</td>
                    <td class="text-end amount fw-semibold">Rs. {{ number_format($t->amount, 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No transactions for this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $report['transactions']])
</div>
@endsection
