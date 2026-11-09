@extends('layouts.app')
@section('title', 'Masjid Yearly Report')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Masjid Yearly Report</h4>
        <p class="text-muted small mb-0">{{ $year }}</p>
    </div>
    <a href="{{ route('reports.masjid.yearly.pdf', ['year'=>$year]) }}" class="btn btn-danger" target="_blank">
        <i class="fas fa-file-pdf me-2"></i>Download PDF
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label mb-0 small fw-semibold">Year</label></div>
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

<!-- Fund Totals -->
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
            <div class="card-body d-flex justify-content-between align-items-start">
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
    @endforeach
</div>

<div class="card mb-4 border-success">
    <div class="card-body d-flex justify-content-between align-items-center py-3">
        <div>
            <p class="text-muted small mb-0">Total Masjid Funding — {{ $year }}</p>
            <h3 class="fw-bold text-success mb-0 amount">Rs. {{ number_format($report['total'], 0) }}</h3>
        </div>
        <i class="fas fa-mosque fa-2x text-success opacity-50"></i>
    </div>
</div>

<!-- Month-by-Month Breakdown -->
<div class="card">
    <div class="card-header"><i class="fas fa-calendar me-2 text-muted"></i>Month-by-Month Breakdown — {{ $year }}</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Month</th><th class="text-end">Amount Collected</th><th>Progress</th></tr></thead>
            <tbody>
                @php $maxMonth = max($report['monthly_breakdown']) ?: 1; @endphp
                @foreach($report['monthly_breakdown'] as $m => $amount)
                <tr>
                    <td class="fw-semibold">{{ month_name($m) }}</td>
                    <td class="text-end amount fw-semibold {{ $amount > 0 ? 'text-success' : 'text-muted' }}">
                        Rs. {{ number_format($amount, 0) }}
                    </td>
                    <td style="width:40%">
                        <div class="progress" style="height:8px">
                            <div class="progress-bar bg-success" style="width:{{ $maxMonth > 0 ? round(($amount/$maxMonth)*100) : 0 }}%"></div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td class="fw-bold">Total</td>
                    <td class="text-end fw-bold amount text-success">Rs. {{ number_format($report['total'], 0) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
