@extends('layouts.app')
@section('title', 'Madrassa Yearly Report')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Madrassa Yearly Report</h4>
        <p class="text-muted small mb-0">{{ $year }}</p>
    </div>
    <a href="{{ route('reports.madrassa.yearly.pdf', ['year'=>$year]) }}" class="btn btn-danger" target="_blank">
        <i class="fas fa-file-pdf me-2"></i>Download PDF
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label mb-0 small fw-semibold">Year</label></div>
            <div class="col-auto">
                <input type="number" name="year" class="form-control form-control-sm" style="width:90px" value="{{ $year }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>View</button>
            </div>
        </form>
    </div>
</div>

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

<div class="card mb-4" style="border-color:#6b21a8">
    <div class="card-body d-flex justify-content-between align-items-center py-3">
        <div>
            <p class="text-muted small mb-0">Total Madrassa Other Funding — {{ $year }}</p>
            <h3 class="fw-bold mb-0 amount" style="color:#6b21a8">Rs. {{ number_format($report['total'], 0) }}</h3>
        </div>
        <i class="fas fa-book-open fa-2x opacity-50" style="color:#6b21a8"></i>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-calendar me-2 text-muted"></i>Month-by-Month Breakdown — {{ $year }}</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Month</th><th class="text-end">Collected</th><th>Progress</th></tr></thead>
            <tbody>
                @php $maxMonth = max($report['monthly_breakdown']) ?: 1; @endphp
                @foreach($report['monthly_breakdown'] as $m => $amount)
                <tr>
                    <td class="fw-semibold">{{ month_name($m) }}</td>
                    <td class="text-end amount fw-semibold {{ $amount > 0 ? '' : 'text-muted' }}">
                        Rs. {{ number_format($amount, 0) }}
                    </td>
                    <td style="width:40%">
                        <div class="progress" style="height:8px">
                            <div class="progress-bar" style="background:#6b21a8;width:{{ $maxMonth > 0 ? round(($amount/$maxMonth)*100) : 0 }}%"></div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td class="fw-bold">Total</td>
                    <td class="text-end fw-bold amount" style="color:#6b21a8">Rs. {{ number_format($report['total'], 0) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
