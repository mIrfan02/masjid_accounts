@extends('layouts.app')
@section('title', 'Masjid Monthly Report')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Masjid Monthly Report</h4>
        <p class="text-muted small mb-0">{{ $monthName }}</p>
    </div>
    <a href="{{ route('reports.masjid.monthly.pdf', ['month'=>$month,'year'=>$year]) }}" class="btn btn-danger" target="_blank">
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
                <input type="number" name="year" class="form-control form-control-sm" style="width:90px"
                    value="{{ $year }}" min="2000" max="2100">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>View</button>
            </div>
        </form>
    </div>
</div>

<!-- Fund Summary Cards -->
<div class="row g-3 mb-4">
    @php
        $funds = [
            ['label'=>'Friday Fund','key'=>'friday','icon'=>'fas fa-sun','color'=>'warning'],
            ['label'=>'Welfare Fund','key'=>'welfare','icon'=>'fas fa-hand-holding-heart','color'=>'success'],
            ['label'=>'Box Fund','key'=>'box','icon'=>'fas fa-box','color'=>'info'],
            ['label'=>'Other Fund','key'=>'other','icon'=>'fas fa-donate','color'=>'secondary'],
        ];
    @endphp
    @foreach($funds as $fund)
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">{{ $fund['label'] }}</p>
                        <h5 class="fw-bold mb-0 amount">Rs. {{ number_format($report[$fund['key']], 0) }}</h5>
                    </div>
                    <div class="rounded-3 p-2 bg-{{ $fund['color'] }} bg-opacity-10">
                        <i class="{{ $fund['icon'] }} text-{{ $fund['color'] }}"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Total -->
<div class="card mb-4 border-success">
    <div class="card-body d-flex justify-content-between align-items-center py-3">
        <div>
            <p class="text-muted small mb-0">Total Masjid Funding — {{ $monthName }}</p>
            <h3 class="fw-bold text-success mb-0 amount">Rs. {{ number_format($report['total'], 0) }}</h3>
        </div>
        <i class="fas fa-mosque fa-2x text-success opacity-50"></i>
    </div>
</div>

<!-- Transactions Table -->
<div class="card">
    <div class="card-header"><i class="fas fa-list me-2 text-muted"></i>Transactions for {{ $monthName }}</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Date</th><th>Fund Type</th><th>Person / Source</th><th>Notes</th><th class="text-end">Amount</th></tr>
            </thead>
            <tbody>
                @forelse($report['transactions'] as $t)
                <tr>
                    <td class="small text-muted">{{ $t->transaction_date->format('d M Y') }}</td>
                    <td><span class="badge badge-masjid">{{ $t->fund_type_label }}</span></td>
                    <td class="small">
                        {{ $t->donor_name }}{!! $t->is_secret ? ' <span class="badge bg-dark ms-1" title="Secret funder"><i class="fas fa-user-secret"></i></span>' : '' !!}
                    </td>
                    <td class="small text-muted">{{ $t->notes ?? '—' }}</td>
                    <td class="text-end amount fw-semibold">Rs. {{ number_format($t->amount, 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No transactions for this period.</td></tr>
                @endforelse
            </tbody>
            @if($report['transactions']->total() > 0)
            <tfoot class="table-light">
                <tr>
                    <td colspan="4" class="fw-bold text-end">Total</td>
                    <td class="text-end fw-bold amount text-success">Rs. {{ number_format($report['total'], 0) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $report['transactions']])
</div>
@endsection
