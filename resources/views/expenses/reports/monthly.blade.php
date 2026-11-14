@extends('layouts.app')
@section('title', ucfirst($orgType) . ' Expense Report — ' . $monthName)
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">
            <span class="badge {{ $orgType === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }} me-2">{{ ucfirst($orgType) }}</span>
            Expense Report — {{ $monthName }}
        </h4>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('expenses.reports.yearly', ['org' => $orgType, 'year' => $year]) }}" class="btn btn-outline-secondary">
            <i class="fas fa-calendar me-1"></i>Yearly View
        </a>
        <a href="{{ route('expenses.reports.monthly.pdf', ['org' => $orgType, 'month' => $month, 'year' => $year]) }}"
           class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-2"></i>Download PDF
        </a>
    </div>
</div>

{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="org" value="{{ $orgType }}">
            <div class="col-auto">
                <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                            {{ month_name($m) }}
                        </option>
                    @endforeach
                </select>
            </div>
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

{{-- Balance Summary --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3 border-success">
            <p class="text-muted small mb-1">Total Funding Received</p>
            <h4 class="fw-bold text-success amount">Rs. {{ number_format($funding, 0) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-danger">
            <p class="text-muted small mb-1">Total Expenses</p>
            <h4 class="fw-bold text-danger amount">Rs. {{ number_format($report['total'], 0) }}</h4>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 {{ $balance >= 0 ? 'border-success' : 'border-danger' }}">
            <p class="text-muted small mb-1">Remaining Balance</p>
            <h4 class="fw-bold {{ $balance >= 0 ? 'text-success' : 'text-danger' }} amount">
                Rs. {{ number_format(abs($balance), 0) }}
                @if($balance < 0) <small class="text-danger">(Deficit)</small> @endif
            </h4>
        </div>
    </div>
</div>

{{-- Category Breakdown --}}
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

{{-- Transactions --}}
<div class="card">
    <div class="card-header"><i class="fas fa-list me-2 text-muted"></i>Expense Transactions — {{ $monthName }}</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Description / Person</th>
                    <th>Paid To</th>
                    <th>Payment</th>
                    <th>Files</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['transactions'] as $t)
                <tr>
                    <td class="small text-muted">{{ $t->expense_date->format('d M Y') }}</td>
                    <td>
                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 small">
                            {{ $t->category_label }}
                        </span>
                        @if($t->subcategory_label)
                            <div class="text-muted" style="font-size:0.72rem">{{ $t->subcategory_label }}</div>
                        @endif
                    </td>
                    <td class="small">
                        {{ $t->custom_description ?? $t->full_description }}
                        @if($t->payee_name) <div class="text-muted" style="font-size:0.72rem">{{ $t->payee_name }}</div> @endif
                    </td>
                    <td class="small text-muted">{{ $t->paid_to ?? '—' }}</td>
                    <td class="small text-muted">{{ payment_method_label($t->payment_method) }}</td>
                    <td>
                        @if($t->attachments->count())
                            <a href="{{ route('expenses.show', $t) }}" class="badge bg-light text-dark border text-decoration-none">
                                <i class="fas fa-paperclip me-1"></i>{{ $t->attachments->count() }}
                            </a>
                        @endif
                    </td>
                    <td class="text-end amount fw-bold text-danger">Rs. {{ number_format($t->amount, 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No expenses for this period.</td></tr>
                @endforelse
            </tbody>
            @if($report['transactions']->total())
            <tfoot class="table-light">
                <tr>
                    <td colspan="6" class="fw-bold text-end">Total Expenses</td>
                    <td class="text-end fw-bold amount text-danger">Rs. {{ number_format($report['total'], 0) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $report['transactions']])
</div>
@endsection
