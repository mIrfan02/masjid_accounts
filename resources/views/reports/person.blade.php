@extends('layouts.app')
@section('title', 'Person Report — ' . $person->display_name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('persons.index') }}">Funders</a></li>
            <li class="breadcrumb-item"><a href="{{ route('persons.show', $person) }}">{{ $person->display_name }}</a></li>
            <li class="breadcrumb-item active">Report</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Contribution Report — {{ $person->display_name }}</h4>
        <p class="text-muted small mb-0">{{ $person->phone_number }} · <i class="fas fa-calendar-alt me-1"></i>{{ $periodLabel }}</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('reports.person.pdf', $person) . '?' . http_build_query(array_merge(request()->only(['start_date','end_date','month','year','org_filter']),[])) }}"
           class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-1"></i>Download PDF (All)
        </a>
        <a href="{{ route('reports.person.pdf', $person) . '?' . http_build_query(array_merge(request()->only(['start_date','end_date','month','year']),['org_filter'=>'masjid'])) }}"
           class="btn btn-outline-primary btn-sm" target="_blank">
            <i class="fas fa-mosque me-1"></i>Masjid PDF
        </a>
        <a href="{{ route('reports.person.pdf', $person) . '?' . http_build_query(array_merge(request()->only(['start_date','end_date','month','year']),['org_filter'=>'madrassa'])) }}"
           class="btn btn-outline-secondary btn-sm" target="_blank" style="border-color:#6b21a8;color:#6b21a8">
            <i class="fas fa-book-open me-1"></i>Madrassa PDF
        </a>
    </div>
</div>

<!-- Filters -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label mb-0 small fw-semibold">Month</label></div>
            <div class="col-auto">
                <select name="month" class="form-select form-select-sm">
                    <option value="">Whole year</option>
                    @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ month_name($m) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select name="year" class="form-select form-select-sm">
                    <option value="">All years</option>
                    @foreach(range(now()->year, 2020) as $y)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto text-muted small">or</div>
            <div class="col-auto"><label class="form-label mb-0 small fw-semibold">From</label></div>
            <div class="col-auto">
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}">
            </div>
            <div class="col-auto"><label class="form-label mb-0 small fw-semibold">To</label></div>
            <div class="col-auto">
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}">
            </div>
            <div class="col-auto">
                <select name="org_filter" class="form-select form-select-sm">
                    <option value="">Both Masjid & Madrassa</option>
                    <option value="masjid"   {{ request('org_filter') === 'masjid'   ? 'selected' : '' }}>Masjid Only</option>
                    <option value="madrassa" {{ request('org_filter') === 'madrassa' ? 'selected' : '' }}>Madrassa Only</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Filter</button>
                <a href="{{ route('reports.person', $person) }}" class="btn btn-outline-secondary btn-sm ms-1">Clear</a>
            </div>
        </form>
    </div>
</div>

<!-- Totals -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card {{ request('org_filter') === 'masjid' ? 'border-primary' : '' }}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1">Masjid Contributions</p>
                        <h4 class="fw-bold text-primary amount">Rs. {{ number_format($masjidTotal, 0) }}</h4>
                    </div>
                    <a href="{{ route('reports.person', $person) . '?' . http_build_query(array_merge(request()->except('org_filter'), ['org_filter' => 'masjid'])) }}"
                       class="btn btn-sm btn-outline-primary" title="View Masjid only">
                        <i class="fas fa-mosque"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card {{ request('org_filter') === 'madrassa' ? '' : '' }}"
             style="{{ request('org_filter') === 'madrassa' ? 'border-color:#6b21a8' : '' }}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1">Madrassa Contributions</p>
                        <h4 class="fw-bold amount" style="color:#6b21a8">Rs. {{ number_format($madrassaTotal, 0) }}</h4>
                    </div>
                    <a href="{{ route('reports.person', $person) . '?' . http_build_query(array_merge(request()->except('org_filter'), ['org_filter' => 'madrassa'])) }}"
                       class="btn btn-sm btn-outline-secondary" title="View Madrassa only"
                       style="border-color:#6b21a8;color:#6b21a8">
                        <i class="fas fa-book-open"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <p class="text-muted small mb-1">Events &amp; Projects</p>
                <h4 class="fw-bold amount text-warning">Rs. {{ number_format($eventsTotal + $projectsTotal, 0) }}</h4>
                <p class="text-muted small mb-0">{{ $eventDonations->total() }} event · {{ $projectFundings->total() }} project</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-success">
            <div class="card-body">
                <p class="text-muted small mb-1">Grand Total</p>
                <h4 class="fw-bold text-success amount">Rs. {{ number_format($grandTotal, 0) }}</h4>
                <p class="text-muted small mb-0">{{ $transactions->total() + $eventDonations->total() + $projectFundings->total() }} donations</p>
            </div>
        </div>
    </div>
</div>

<!-- Groups -->
@if($person->activeGroups->count())
<div class="alert alert-light border mb-4">
    <strong>Groups:</strong>
    @foreach($person->activeGroups as $g)
        <span class="badge bg-light text-dark border ms-1">{{ $g->name }}</span>
    @endforeach
    @if(request('org_filter'))
        &nbsp;<span class="badge bg-warning text-dark">Showing: {{ ucfirst(request('org_filter')) }} only</span>
    @endif
</div>
@endif

<!-- Transactions -->
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span><i class="fas fa-list me-2 text-muted"></i>Transactions ({{ $transactions->total() }})</span>
        @if(request('org_filter'))
            <span class="badge {{ request('org_filter') === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">
                {{ ucfirst(request('org_filter')) }} Only
            </span>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Organization</th>
                    <th>Fund Type</th>
                    <th>Month/Year</th>
                    <th>Via</th>
                    <th>Notes</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                <tr>
                    <td class="small text-muted">{{ $t->transaction_date->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $t->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">
                            {{ ucfirst($t->organization_type) }}
                        </span>
                    </td>
                    <td class="small">{{ $t->fund_type_label }}</td>
                    <td class="small text-muted">{{ $t->month ? month_name($t->month, 'M').' '.$t->year : '—' }}</td>
                    <td class="small text-muted">{{ payment_method_label($t->payment_method) }}</td>
                    <td class="small text-muted">{{ $t->notes ?? '—' }}</td>
                    <td class="text-end amount fw-semibold">Rs. {{ number_format($t->amount, 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No transactions found.</td></tr>
                @endforelse
            </tbody>
            @if($transactions->total())
            <tfoot class="table-light">
                <tr>
                    <td colspan="6" class="fw-bold text-end">Total</td>
                    <td class="text-end fw-bold amount text-success">Rs. {{ number_format($total, 0) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $transactions])
</div>

@foreach([
    ['title' => 'Event / Mehfil Donations', 'icon' => 'star', 'rows' => $eventDonations, 'total' => $eventsTotal,
     'date' => 'donation_date', 'for' => fn($r) => optional($r->mehfil)->title, 'link' => fn($r) => $r->mehfil ? route('mehfils.show', $r->mehfil) : null],
    ['title' => 'Special Project Donations', 'icon' => 'project-diagram', 'rows' => $projectFundings, 'total' => $projectsTotal,
     'date' => 'funding_date', 'for' => fn($r) => optional($r->project)->title, 'link' => fn($r) => $r->project ? route('special-projects.show', $r->project) : null],
] as $section)
<div class="card mt-4">
    <div class="card-header"><i class="fas fa-{{ $section['icon'] }} me-2 text-muted"></i>{{ $section['title'] }} ({{ $section['rows']->total() }})</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Date</th><th>For</th><th>Via</th><th>Notes</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                @forelse($section['rows'] as $r)
                <tr>
                    <td class="small text-muted">{{ $r->{$section['date']}->format('d M Y') }}</td>
                    <td class="small">
                        @if($section['link']($r))<a href="{{ $section['link']($r) }}" class="text-decoration-none">{{ $section['for']($r) }}</a>@else — @endif
                    </td>
                    <td class="small text-muted">{{ payment_method_label($r->payment_method) }}</td>
                    <td class="small text-muted">{{ $r->notes ?? '—' }}</td>
                    <td class="text-end amount fw-semibold">Rs. {{ number_format($r->amount, 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3 small">None in this period.</td></tr>
                @endforelse
            </tbody>
            @if($section['rows']->total())
            <tfoot class="table-light">
                <tr><td colspan="4" class="fw-bold text-end">Total</td><td class="text-end fw-bold amount text-success">Rs. {{ number_format($section['total'], 0) }}</td></tr>
            </tfoot>
            @endif
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $section['rows']])
</div>
@endforeach
@endsection
