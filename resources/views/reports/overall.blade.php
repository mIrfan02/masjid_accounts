@extends('layouts.app')
@section('title', 'Overall Report')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Overall Report</h4>
        <p class="text-muted small mb-0">Combined funding — {{ org_name() }}</p>
    </div>
    <a href="{{ route('reports.overall.pdf') . (request()->all() ? '?' . http_build_query(request()->except('_token')) : '') }}" class="btn btn-danger" target="_blank">
        <i class="fas fa-file-pdf me-2"></i>Download PDF
    </a>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header fw-semibold"><i class="fas fa-filter me-2 text-muted"></i>Filters</div>
    <div class="card-body">
        <form method="GET">
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $filters['start_date'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $filters['end_date'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Month</label>
                    <select name="month" class="form-select">
                        <option value="">All Months</option>
                        @foreach(range(1,12) as $m)
                            <option value="{{ $m }}" {{ ($filters['month'] ?? '') == $m ? 'selected' : '' }}>
                                {{ month_name($m) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Year</label>
                    <input type="number" name="year" class="form-control" placeholder="e.g. 2026"
                        value="{{ $filters['year'] ?? '' }}" min="2000" max="2100">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Organization</label>
                    <select name="organization_type" class="form-select">
                        <option value="">Both</option>
                        <option value="masjid" {{ ($filters['organization_type'] ?? '') === 'masjid' ? 'selected' : '' }}>Masjid</option>
                        <option value="madrassa" {{ ($filters['organization_type'] ?? '') === 'madrassa' ? 'selected' : '' }}>Madrassa</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Fund Type</label>
                    <select name="fund_type" class="form-select">
                        <option value="">All Types</option>
                        <optgroup label="Masjid">
                            <option value="friday" {{ ($filters['fund_type'] ?? '') === 'friday' ? 'selected' : '' }}>Friday Fund</option>
                            <option value="welfare" {{ ($filters['fund_type'] ?? '') === 'welfare' ? 'selected' : '' }}>Welfare Fund</option>
                            <option value="box" {{ ($filters['fund_type'] ?? '') === 'box' ? 'selected' : '' }}>Box Fund</option>
                            <option value="other" {{ ($filters['fund_type'] ?? '') === 'other' ? 'selected' : '' }}>Other Fund</option>
                        </optgroup>
                        <optgroup label="Madrassa">
                            <option value="monthly_fee" {{ ($filters['fund_type'] ?? '') === 'monthly_fee' ? 'selected' : '' }}>Monthly Fee</option>
                            <option value="ramadan_zakat" {{ ($filters['fund_type'] ?? '') === 'ramadan_zakat' ? 'selected' : '' }}>Ramadan/Zakat</option>
                        </optgroup>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Person</label>
                    <select name="person_id" id="person_id_filter" class="form-select select2-person">
                        <option value="">All Persons</option>
                        @foreach($persons as $p)
                            <option value="{{ $p->id }}" {{ ($filters['person_id'] ?? '') == $p->id ? 'selected' : '' }}>
                                {{ $p->display_label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Group</label>
                    <select name="group_id" class="form-select">
                        <option value="">All Groups</option>
                        @foreach($groups as $g)
                            <option value="{{ $g->id }}" {{ ($filters['group_id'] ?? '') == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i>Apply Filters</button>
                    <a href="{{ route('reports.overall') }}" class="btn btn-outline-secondary">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Totals -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card border-primary">
            <div class="card-body text-center py-4">
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;background:rgba(37,99,235,0.1)">
                    <i class="fas fa-mosque text-primary fa-lg"></i>
                </div>
                <p class="text-muted small mb-1">Masjid Total</p>
                <h3 class="fw-bold text-primary amount">Rs. {{ number_format($report['masjid_total'], 0) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card" style="border-color:#6b21a8">
            <div class="card-body text-center py-4">
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;background:rgba(107,33,168,0.1)">
                    <i class="fas fa-book-open fa-lg" style="color:#6b21a8"></i>
                </div>
                <p class="text-muted small mb-1">Madrassa Total</p>
                <h3 class="fw-bold amount" style="color:#6b21a8">Rs. {{ number_format($report['madrassa_total'], 0) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-success">
            <div class="card-body text-center py-4">
                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                     style="width:56px;height:56px;background:rgba(22,163,74,0.1)">
                    <i class="fas fa-chart-line text-success fa-lg"></i>
                </div>
                <p class="text-muted small mb-1">Combined Total</p>
                <h3 class="fw-bold text-success amount">Rs. {{ number_format($report['combined_total'], 0) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Income vs expenses per organization -->
@include('reports.partials.overall-summary')

<!-- Transactions Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-list me-2 text-muted"></i>Transactions ({{ $report['transactions']->total() }})</span>
        <span class="text-muted small">Page {{ $report['transactions']->currentPage() }} of {{ $report['transactions']->lastPage() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Org</th>
                    <th>Fund Type</th>
                    <th>Person / Source</th>
                    <th>Month / Year</th>
                    <th>Recorded By</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($report['transactions'] as $t)
                <tr>
                    <td class="small text-muted">{{ $t->transaction_date->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $t->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">
                            {{ ucfirst($t->organization_type) }}
                        </span>
                    </td>
                    <td class="small">{{ $t->fund_type_label }}</td>
                    <td class="small">
                        {{ $t->donor_name }}{!! $t->is_secret ? ' <span class="badge bg-dark ms-1" title="Secret funder"><i class="fas fa-user-secret"></i></span>' : '' !!}
                    </td>
                    <td class="small text-muted">
                        {{ $t->month ? month_name($t->month, 'M') . ' ' . $t->year : '—' }}
                    </td>
                    <td class="small text-muted">{{ optional($t->createdBy)->name ?? '—' }}</td>
                    <td class="text-end amount fw-semibold">Rs. {{ number_format($t->amount, 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No transactions match the selected filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($report['transactions']->hasPages())
    <div class="card-body border-top d-flex justify-content-between align-items-center">
        <p class="text-muted small mb-0">
            Showing {{ $report['transactions']->firstItem() }}–{{ $report['transactions']->lastItem() }}
            of {{ $report['transactions']->total() }}
        </p>
        {{ $report['transactions']->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function() {
    $('#person_id_filter').select2({
        theme: 'bootstrap-5',
        placeholder: 'Search person...',
        allowClear: true,
        ajax: {
            url: '{{ route("persons.search") }}',
            dataType: 'json',
            delay: 250,
            data: params => ({ q: params.term }),
            processResults: data => ({ results: data.results }),
            cache: true
        },
        minimumInputLength: 1
    });
});
</script>
@endpush
