@extends('layouts.app')
@section('title', ucfirst($orgType) . ' Expense Report — ' . $year)
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">
            <span class="badge {{ $orgType === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }} me-2">{{ ucfirst($orgType) }}</span>
            Expense Report — {{ $year }}
        </h4>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('expenses.reports.monthly', ['org' => $orgType]) }}" class="btn btn-outline-secondary">
            <i class="fas fa-calendar-alt me-1"></i>Monthly View
        </a>
        <a href="{{ route('expenses.reports.yearly.pdf', ['org' => $orgType, 'year' => $year]) }}"
           class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-2"></i>Download PDF
        </a>
    </div>
</div>

{{-- Year picker --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="org" value="{{ $orgType }}">
            <div class="col-auto">
                <input type="number" name="year" class="form-control form-control-sm" style="width:90px"
                    value="{{ $year }}" onchange="this.form.submit()">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm">View</button>
            </div>
        </form>
    </div>
</div>

{{-- Balance --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 border-success">
            <p class="text-muted small mb-1">Total Funding — {{ $year }}</p>
            <h4 class="fw-bold text-success amount">Rs. {{ number_format($funding, 0) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-danger">
            <p class="text-muted small mb-1">Total Expenses — {{ $year }}</p>
            <h4 class="fw-bold text-danger amount">Rs. {{ number_format($report['total'], 0) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 {{ $balance >= 0 ? 'border-success' : 'border-danger' }}">
            <p class="text-muted small mb-1">Net Balance — {{ $year }}</p>
            <h4 class="fw-bold {{ $balance >= 0 ? 'text-success' : 'text-danger' }} amount">
                Rs. {{ number_format(abs($balance), 0) }}
                @if($balance < 0)<small>(Deficit)</small>@endif
            </h4>
        </div>
    </div>
</div>

{{-- Category totals --}}
<div class="row g-3 mb-4">
    @foreach($categories as $key => $label)
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center">
            <p class="text-muted mb-1" style="font-size:0.75rem;text-transform:uppercase">{{ $label }}</p>
            <h5 class="fw-bold amount mb-0 {{ ($report['by_category'][$key] ?? 0) > 0 ? 'text-danger' : 'text-muted' }}">
                Rs. {{ number_format($report['by_category'][$key] ?? 0, 0) }}
            </h5>
        </div>
    </div>
    @endforeach
</div>

{{-- Monthly breakdown --}}
<div class="card">
    <div class="card-header"><i class="fas fa-calendar me-2 text-muted"></i>Month-by-Month Breakdown — {{ $year }}</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Month</th>
                    <th class="text-end">Expenses</th>
                    <th>Progress</th>
                    <th class="text-end">
                        <a href="{{ route('expenses.reports.monthly', ['org' => $orgType]) }}" class="btn btn-sm btn-outline-secondary">Details</a>
                    </th>
                </tr>
            </thead>
            <tbody>
                @php $maxAmount = max($report['monthly_breakdown']) ?: 1; @endphp
                @foreach($report['monthly_breakdown'] as $m => $amount)
                <tr>
                    <td class="fw-semibold">{{ month_name($m) }}</td>
                    <td class="text-end amount fw-semibold {{ $amount > 0 ? 'text-danger' : 'text-muted' }}">
                        Rs. {{ number_format($amount, 0) }}
                    </td>
                    <td style="width:35%">
                        <div class="progress" style="height:8px">
                            <div class="progress-bar bg-danger" style="width:{{ round(($amount/$maxAmount)*100) }}%"></div>
                        </div>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('expenses.reports.monthly', ['org' => $orgType, 'month' => $m, 'year' => $year]) }}"
                           class="btn btn-sm btn-outline-secondary py-0">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td class="fw-bold">Total</td>
                    <td class="text-end fw-bold amount text-danger">Rs. {{ number_format($report['total'], 0) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
