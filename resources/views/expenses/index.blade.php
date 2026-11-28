@extends('layouts.app')
@section('title', ucfirst($orgType) . ' Expenses')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">
            <span class="badge {{ $orgType === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }} me-2">
                <i class="fas fa-{{ $orgType === 'masjid' ? 'mosque' : 'book-open' }} me-1"></i>{{ ucfirst($orgType) }}
            </span>
            Expenses
        </h4>
        <p class="text-muted small mb-0">All {{ ucfirst($orgType) }} expense records</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('expenses.reports.monthly', ['org' => $orgType]) }}" class="btn btn-outline-primary">
            <i class="fas fa-chart-bar me-1"></i>Monthly Report
        </a>
        @can('create expenses')
        <a href="{{ route('expenses.create', ['org' => $orgType]) }}" class="btn btn-danger text-white">
            <i class="fas fa-plus me-2"></i>Add Expense
        </a>
        @endcan
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    @foreach($categories as $key => $label)
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card p-3 text-center h-100 {{ request('category') === $key ? 'border-danger' : '' }}"
             style="cursor:pointer" onclick="window.location='{{ request()->fullUrlWithQuery(['category' => $key]) }}'">
            <p class="text-muted mb-1" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:.04em">{{ $label }}</p>
            <h6 class="fw-bold amount mb-0 {{ ($summary[$key] ?? 0) > 0 ? 'text-danger' : 'text-muted' }}">
                Rs. {{ number_format($summary[$key] ?? 0, 0) }}
            </h6>
        </div>
    </div>
    @endforeach
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card p-3 text-center h-100 border-danger">
            <p class="text-muted mb-1" style="font-size:0.72rem;text-transform:uppercase">Total</p>
            <h6 class="fw-bold amount mb-0 text-danger">Rs. {{ number_format(array_sum($summary), 0) }}</h6>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="org" value="{{ $orgType }}">
            <div class="col-md-2">
                <select name="category" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    @foreach($categories as $val => $label)
                        <option value="{{ $val }}" {{ request('category') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="month" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Months</option>
                    @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                            {{ month_name($m) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="year" class="form-control form-control-sm"
                    placeholder="Year" value="{{ request('year', now()->year) }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Search paid to, notes..." value="{{ request('search') }}">
            </div>
            <div class="col-auto d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Search</button>
                <a href="{{ route('expenses.index', ['org' => $orgType]) }}" class="btn btn-outline-secondary btn-sm">Clear</a>
            </div>
            <div class="col-auto">
                <div class="form-check form-check-inline mb-0">
                    <input type="checkbox" class="form-check-input" name="show_voided" id="show_voided"
                        {{ request('show_voided') ? 'checked' : '' }} onchange="this.form.submit()">
                    <label class="form-check-label small" for="show_voided">Show voided</label>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Paid To</th>
                    <th>Month/Year</th>
                    <th>Payment</th>
                    <th>Files</th>
                    <th class="text-end">Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $expense)
                <tr class="{{ $expense->is_voided ? 'opacity-50' : '' }}">
                    <td class="small text-muted">{{ $expense->expense_date->format('d M Y') }}</td>
                    <td>
                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">
                            {{ $expense->category_label }}
                        </span>
                        @if($expense->subcategory_label)
                            <div class="text-muted" style="font-size:0.72rem">{{ $expense->subcategory_label }}</div>
                        @endif
                        @if($expense->is_voided)
                            <span class="badge bg-secondary ms-1">Voided</span>
                        @endif
                    </td>
                    <td class="small">
                        {{ $expense->custom_description ?? ($expense->category === 'other' ? '—' : $expense->full_description) }}
                        @if($expense->payee_name)
                            <div class="text-muted" style="font-size:0.72rem"><i class="fas fa-user me-1"></i>{{ $expense->payee_name }}</div>
                        @endif
                    </td>
                    <td class="small">{{ $expense->paid_to ?? '—' }}</td>
                    <td class="small text-muted">
                        {{ $expense->month ? month_name($expense->month, 'M').' '.$expense->year : '—' }}
                    </td>
                    <td class="small text-muted">{{ payment_method_label($expense->payment_method) }}</td>
                    <td>
                        @if($expense->attachments->count())
                            <span class="badge bg-light text-dark border">
                                <i class="fas fa-paperclip me-1"></i>{{ $expense->attachments->count() }}
                            </span>
                        @endif
                    </td>
                    <td class="text-end amount fw-bold text-danger">Rs. {{ number_format($expense->amount, 0) }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('expenses.show', $expense) }}" class="btn btn-sm btn-outline-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(!$expense->is_voided)
                            @can('edit expenses')
                            <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            @can('void expenses')
                            <form method="POST" action="{{ route('expenses.void', $expense) }}"
                                onsubmit="return confirm('Void this expense record?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Void">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </form>
                            @endcan
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-5">
                        <i class="fas fa-receipt fa-2x mb-2 d-block opacity-25"></i>
                        No expenses found.
                        @can('create expenses')
                        <a href="{{ route('expenses.create', ['org' => $orgType]) }}">Add one now</a>
                        @endcan
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($expenses->count())
            <tfoot class="table-light">
                <tr>
                    <td colspan="7" class="fw-bold text-end">Page Total</td>
                    <td class="text-end amount fw-bold text-danger">Rs. {{ number_format($expenses->sum('amount'), 0) }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @if($expenses->hasPages())
    <div class="card-body border-top d-flex justify-content-between align-items-center">
        <p class="text-muted small mb-0">Showing {{ $expenses->firstItem() }}–{{ $expenses->lastItem() }} of {{ $expenses->total() }}</p>
        {{ $expenses->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
