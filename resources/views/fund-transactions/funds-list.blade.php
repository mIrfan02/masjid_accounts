@extends('layouts.app')
@section('title', ucfirst($orgType) . ' Funds')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">
            <span class="badge {{ $orgType === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }} me-2">
                <i class="fas fa-{{ $orgType === 'masjid' ? 'mosque' : 'book-open' }} me-1"></i>{{ ucfirst($orgType) }}
            </span>
            Fund Transactions
        </h4>
        <p class="text-muted small mb-0">All {{ ucfirst($orgType) }} funding records</p>
    </div>
    @can('create fund_transactions')
    <div class="d-flex gap-2">
        <a href="{{ route('fund-transactions.bulk-create', ['org' => $orgType]) }}" class="btn btn-outline-success">
            <i class="fas fa-table me-2"></i>Bulk Welfare Entry
        </a>
        <a href="{{ route('fund-transactions.create-unified', ['org' => $orgType]) }}" class="btn btn-success text-white">
            <i class="fas fa-plus me-2"></i>Add Transaction
        </a>
    </div>
    @endcan
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    @foreach($summary as $type => $amount)
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card p-3 text-center h-100 {{ request('fund_type') === $type ? 'border-primary' : '' }}"
             style="cursor:pointer" onclick="filterByType('{{ $type }}')">
            <p class="text-muted small mb-1" style="font-size:0.75rem">{{ $fundLabels[$type] ?? ucfirst($type) }}</p>
            <h6 class="fw-bold amount mb-0 {{ $amount > 0 ? 'text-success' : 'text-muted' }}">
                Rs. {{ number_format($amount, 0) }}
            </h6>
        </div>
    </div>
    @endforeach
    <div class="col-6 col-md-3 col-lg-2">
        <div class="card p-3 text-center h-100 border-success">
            <p class="text-muted small mb-1" style="font-size:0.75rem">Total</p>
            <h6 class="fw-bold amount mb-0 text-success">Rs. {{ number_format(array_sum($summary), 0) }}</h6>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" id="filterForm" class="row g-2 align-items-center">
            <input type="hidden" name="org" value="{{ $orgType }}">
            <div class="col-md-2">
                <select name="fund_type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Fund Types</option>
                    @foreach($fundLabels as $val => $label)
                        <option value="{{ $val }}" {{ request('fund_type') === $val ? 'selected' : '' }}>{{ $label }}</option>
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
                    placeholder="Year" value="{{ request('year', now()->year) }}"
                    onchange="this.form.submit()">
            </div>
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Search person, notes..." value="{{ request('search') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Search</button>
                <a href="{{ route('fund-transactions.funds-list', ['org' => $orgType]) }}"
                   class="btn btn-outline-secondary btn-sm ms-1">Clear</a>
            </div>
        </form>
    </div>
</div>

{{-- Transactions Table --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Fund Type</th>
                    <th>Person / Source</th>
                    <th>Month / Year</th>
                    <th>Notes</th>
                    <th>By</th>
                    <th>Via</th>
                    <th class="text-end">Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                <tr class="{{ $t->is_voided ? 'text-decoration-line-through text-muted opacity-50' : '' }}">
                    <td class="small">{{ $t->transaction_date->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $orgType === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">
                            {{ $t->fund_type_label }}
                        </span>
                        @if($t->is_voided)
                            <span class="badge bg-danger ms-1">Voided</span>
                        @endif
                    </td>
                    <td class="small fw-semibold">
                        {{ $t->donor_name }}{!! $t->is_secret ? ' <span class="badge bg-dark ms-1" title="Secret funder"><i class="fas fa-user-secret"></i></span>' : '' !!}
                    </td>
                    <td class="small text-muted">
                        {{ $t->month ? month_name($t->month, 'M').' '.$t->year : '—' }}
                    </td>
                    <td class="small text-muted" style="max-width:150px">
                        <span class="text-truncate d-block">{{ $t->notes ?? '—' }}</span>
                    </td>
                    <td class="small text-muted">{{ optional($t->createdBy)->name ?? '—' }}</td>
                    <td class="small text-muted">{{ payment_method_label($t->payment_method) }}</td>
                    <td class="text-end amount fw-bold text-success">Rs. {{ number_format($t->amount, 0) }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            @can('edit fund_transactions')
                            <a href="{{ route('fund-transactions.edit', $t) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            @if($t->person && !$t->is_voided)
                                @include('partials.whatsapp', ['url' => $t->whatsapp_url, 'title' => 'Send receipt to donor on WhatsApp (Urdu)'])
                            @endif
                            @if(!$t->is_voided)
                            @can('void fund_transactions')
                            <form method="POST" action="{{ route('fund-transactions.void', $t) }}"
                                onsubmit="return confirm('Void this transaction? It will be marked as cancelled.')">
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
                        <i class="fas fa-inbox fa-2x mb-2 d-block opacity-25"></i>
                        No transactions found.
                        @can('create fund_transactions')
                        <a href="{{ route('fund-transactions.create-unified', ['org' => $orgType]) }}">Add one now</a>
                        @endcan
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($transactions->count())
            <tfoot class="table-light">
                <tr>
                    <td colspan="6" class="fw-bold text-end">Page Total</td>
                    <td class="text-end amount fw-bold text-success">
                        Rs. {{ number_format($transactions->sum('amount'), 0) }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="card-body border-top d-flex justify-content-between align-items-center">
        <p class="text-muted small mb-0">
            Showing {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }} of {{ $transactions->total() }}
        </p>
        {{ $transactions->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
function filterByType(type) {
    const url = new URL(window.location.href);
    if (url.searchParams.get('fund_type') === type) {
        url.searchParams.delete('fund_type');
    } else {
        url.searchParams.set('fund_type', type);
    }
    window.location.href = url.toString();
}
</script>
@endpush
