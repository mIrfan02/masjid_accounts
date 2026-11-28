@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">Dashboard</h4>
        <p class="text-muted small mb-0">{{ $periodLabel }} Overview</p>
    </div>
    {{-- Choose the month to look at --}}
    <form method="GET" class="d-flex gap-2 align-items-center">
        <select name="month" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Month">
            @foreach(range(1,12) as $m)
                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ month_name($m) }}</option>
            @endforeach
        </select>
        <select name="year" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Year">
            @foreach($availableYears as $y)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
        @if($month != now()->month || $year != now()->year)
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary text-nowrap">This month</a>
        @endif
    </form>
</div>

{{-- Donations received in the selected month: one block per organization --}}
@php
    $fundLabels = [
        'masjid'   => ['friday' => 'Friday Fund', 'welfare' => 'Welfare Fund', 'box' => 'Box Fund', 'other' => 'Other Fund'],
        'madrassa' => ['welfare' => 'Welfare Fund', 'box' => 'Box Fund', 'other' => 'Other Fund', 'ramadan_zakat' => 'Ramadan / Zakat', 'monthly_fee' => 'Monthly Fee'],
    ];
@endphp
<div class="row g-3 mb-3">
    @foreach(['masjid', 'madrassa'] as $org)
    @php
        $isMasjid = $org === 'masjid';
        $color = $isMasjid ? '#2563eb' : '#6b21a8';
        $orgTotal = $isMasjid ? $masjidCurrentMonth : $madrassaCurrentMonth;
        $rows = $fundBreakdown[$org];
    @endphp
    <div class="col-lg-6">
        <div class="card h-100" style="border-top:4px solid {{ $color }}">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge {{ $isMasjid ? 'badge-masjid' : 'badge-madrassa' }} mb-1">
                            <i class="fas fa-{{ $isMasjid ? 'mosque' : 'book-open' }} me-1"></i>{{ ucfirst($org) }}
                        </span>
                        <p class="small text-muted mb-0">{{ org_name($org) }}</p>
                    </div>
                    <div class="text-end">
                        <p class="text-muted small mb-0">Donations — {{ $periodLabel }}</p>
                        <h3 class="fw-bold mb-0 amount" style="color:{{ $color }}">Rs. {{ number_format($orgTotal, 0) }}</h3>
                        <p class="text-muted mb-0" style="font-size:0.75rem">{{ $donorCount[$org] }} donor(s)</p>
                    </div>
                </div>
                <table class="table table-sm mb-0">
                    <tbody>
                        @foreach($fundLabels[$org] as $type => $label)
                            @php $r = $rows[$type] ?? ['total' => 0, 'count' => 0]; @endphp
                            @continue($type === 'monthly_fee' && $r['total'] == 0)
                            <tr>
                                <td class="small">{{ $label }} <span class="text-muted">({{ $r['count'] }})</span></td>
                                <td class="small text-end amount fw-semibold">Rs. {{ number_format($r['total'], 0) }}</td>
                                <td style="width:35%">
                                    <div class="progress" style="height:6px" title="{{ $orgTotal > 0 ? round($r['total'] / $orgTotal * 100) : 0 }}%">
                                        <div class="progress-bar" style="width:{{ $orgTotal > 0 ? round($r['total'] / $orgTotal * 100) : 0 }}%;background:{{ $color }}"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @can('view fund_transactions')
                <div class="mt-2 text-end">
                    <a href="{{ route('fund-transactions.funds-list', ['org' => $org, 'month' => $month, 'year' => $year]) }}" class="small">View {{ ucfirst($org) }} donations →</a>
                </div>
                @endcan
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Month-wise donations for the selected year --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-chart-column me-2 text-muted"></i>Monthly Donations — {{ $year }}</span>
        <span class="small text-muted">Masjid Rs. {{ number_format(array_sum($series['masjid']), 0) }} &nbsp;|&nbsp; Madrassa Rs. {{ number_format(array_sum($series['madrassa']), 0) }}</span>
    </div>
    <div class="card-body">
        <div style="position:relative;height:280px">
            <canvas id="monthlyChart" aria-label="Masjid and Madrassa donations per month in {{ $year }}" role="img"></canvas>
        </div>
    </div>
</div>

{{-- Funding Cards --}}
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Masjid Funding — {{ $periodLabel }}</p>
                        <h4 class="fw-bold text-primary mb-0">Rs. {{ number_format($masjidCurrentMonth, 0) }}</h4>
                        <p class="text-muted small mt-1 mb-0">Yearly: Rs. {{ number_format($masjidCurrentYear, 0) }}</p>
                    </div>
                    <div class="rounded-3 p-3 bg-primary bg-opacity-10">
                        <i class="fas fa-mosque text-primary fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Madrassa Funding — {{ $periodLabel }}</p>
                        <h4 class="fw-bold mb-0" style="color:#6b21a8">Rs. {{ number_format($madrassaCurrentMonth, 0) }}</h4>
                        <p class="text-muted small mt-1 mb-0">Yearly: Rs. {{ number_format($madrassaCurrentYear, 0) }}</p>
                    </div>
                    <div class="rounded-3 p-3" style="background:rgba(107,33,168,0.1)">
                        <i class="fas fa-book-open fa-lg" style="color:#6b21a8"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted small mb-1">Combined Funding — {{ $periodLabel }}</p>
                        <h4 class="fw-bold text-success mb-0">Rs. {{ number_format($masjidCurrentMonth + $madrassaCurrentMonth, 0) }}</h4>
                        <p class="text-muted small mt-1 mb-0">Yearly: Rs. {{ number_format($masjidCurrentYear + $madrassaCurrentYear, 0) }}</p>
                    </div>
                    <div class="rounded-3 p-3 bg-success bg-opacity-10">
                        <i class="fas fa-chart-line text-success fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Expense + Balance Cards --}}
<div class="row g-3 mb-4">
    {{-- Masjid --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge badge-masjid"><i class="fas fa-mosque me-1"></i>Masjid</span>
                    <span class="text-muted small">{{ $periodLabel }}</span>
                </div>
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <p class="text-muted small mb-1" style="font-size:0.72rem">Funding</p>
                        <p class="fw-bold text-success amount mb-0">Rs. {{ number_format($masjidCurrentMonth, 0) }}</p>
                    </div>
                    <div class="col-4">
                        <p class="text-muted small mb-1" style="font-size:0.72rem">Expenses</p>
                        <p class="fw-bold text-danger amount mb-0">Rs. {{ number_format($masjidExpenseMonth, 0) }}</p>
                    </div>
                    <div class="col-4">
                        <p class="text-muted small mb-1" style="font-size:0.72rem">Balance</p>
                        <p class="fw-bold {{ $masjidBalanceMonth >= 0 ? 'text-success' : 'text-danger' }} amount mb-0">
                            Rs. {{ number_format(abs($masjidBalanceMonth), 0) }}
                            @if($masjidBalanceMonth < 0)<small class="text-danger">−</small>@endif
                        </p>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    @can('view expenses')<a href="{{ route('expenses.index', ['org' => 'masjid']) }}" class="btn btn-outline-danger btn-sm flex-fill">View Expenses</a>@endcan
                    @can('create expenses')<a href="{{ route('expenses.create', ['org' => 'masjid']) }}" class="btn btn-danger btn-sm text-white flex-fill">Add Expense</a>@endcan
                </div>
            </div>
        </div>
    </div>
    {{-- Madrassa --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge badge-madrassa"><i class="fas fa-book-open me-1"></i>Madrassa</span>
                    <span class="text-muted small">{{ $periodLabel }}</span>
                </div>
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <p class="text-muted small mb-1" style="font-size:0.72rem">Funding</p>
                        <p class="fw-bold text-success amount mb-0">Rs. {{ number_format($madrassaCurrentMonth, 0) }}</p>
                    </div>
                    <div class="col-4">
                        <p class="text-muted small mb-1" style="font-size:0.72rem">Expenses</p>
                        <p class="fw-bold text-danger amount mb-0">Rs. {{ number_format($madrassaExpenseMonth, 0) }}</p>
                    </div>
                    <div class="col-4">
                        <p class="text-muted small mb-1" style="font-size:0.72rem">Balance</p>
                        <p class="fw-bold {{ $madrassaBalanceMonth >= 0 ? 'text-success' : 'text-danger' }} amount mb-0">
                            Rs. {{ number_format(abs($madrassaBalanceMonth), 0) }}
                            @if($madrassaBalanceMonth < 0)<small class="text-danger">−</small>@endif
                        </p>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-3">
                    @can('view expenses')<a href="{{ route('expenses.index', ['org' => 'madrassa']) }}" class="btn btn-outline-danger btn-sm flex-fill">View Expenses</a>@endcan
                    @can('create expenses')<a href="{{ route('expenses.create', ['org' => 'madrassa']) }}" class="btn btn-danger btn-sm text-white flex-fill">Add Expense</a>@endcan
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-info bg-opacity-10">
                    <i class="fas fa-users text-info fa-lg"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Active Funders</p>
                    <h5 class="fw-bold mb-0">{{ $activePeople }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-warning bg-opacity-10">
                    <i class="fas fa-user-graduate text-warning fa-lg"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Active Students</p>
                    <h5 class="fw-bold mb-0">{{ $activeStudents }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-success bg-opacity-10">
                    <i class="fas fa-hand-holding-heart text-success fa-lg"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Welfare Fund {{ $year }}</p>
                    <h5 class="fw-bold mb-0">Rs. {{ number_format($welfareTotal, 0) }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-3 p-3 bg-danger bg-opacity-10">
                    <i class="fas fa-file-invoice-dollar text-danger fa-lg"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Fees Collected</p>
                    <h5 class="fw-bold mb-0">Rs. {{ number_format($feeCollected, 0) }}</h5>
                    <p class="text-muted mb-0" style="font-size:0.7rem">Expected: Rs. {{ number_format($feeExpected, 0) }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-exchange-alt me-2 text-muted"></i>Latest Transactions</span>
                @can('view fund_transactions')<a href="{{ route('fund-transactions.index') }}" class="btn btn-sm btn-outline-primary">View All</a>@endcan
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Person/Source</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestTransactions as $t)
                            <tr>
                                <td class="text-muted small">{{ $t->transaction_date->format('d M Y') }}</td>
                                <td>
                                    <span class="badge {{ $t->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">
                                        {{ ucfirst($t->organization_type) }}
                                    </span>
                                    <span class="text-muted small ms-1">{{ $t->fund_type_label }}</span>
                                </td>
                                <td>
                                    @if($t->is_secret)
                                        <span class="small"><i class="fas fa-user-secret me-1 text-dark"></i>{{ $t->donor_name }}</span>
                                    @elseif($t->person)
                                        <span class="small">{{ $t->person->display_name }}</span>
                                    @elseif($t->boxLocation)
                                        <span class="small text-muted"><i class="fas fa-box me-1"></i>{{ $t->boxLocation->box_name }}</span>
                                    @elseif($t->student)
                                        <span class="small text-muted"><i class="fas fa-user-graduate me-1"></i>{{ $t->student->student_name }}</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                                <td class="text-end amount text-success">Rs. {{ number_format($t->amount, 0) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No transactions recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-trophy me-2 text-warning"></i>Top Funders</span>
                @can('view persons')<a href="{{ route('persons.index') }}" class="btn btn-sm btn-outline-primary">View All</a>@endcan
            </div>
            <div class="card-body p-0">
                @forelse($topFunders as $i => $funder)
                <div class="d-flex align-items-center p-3 border-bottom">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3 fw-bold text-white"
                         style="width:36px;height:36px;min-width:36px;background:{{ ['#2563eb','#7c3aed','#059669','#d97706','#dc2626'][$i] ?? '#6b7280' }}">
                        {{ $i + 1 }}
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <p class="mb-0 fw-semibold small text-truncate">{{ $funder->display_name }}</p>
                        <p class="mb-0 text-muted" style="font-size:0.75rem">{{ $funder->display_phone }}</p>
                    </div>
                    <div class="text-end">
                        <p class="mb-0 amount text-success small fw-bold">Rs. {{ number_format($funder->total_amount, 0) }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4 px-3">No funders recorded yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Recent Expenses --}}
<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-receipt me-2 text-danger"></i>Recent Expenses</span>
                @can('view expenses')
                <div class="d-flex gap-1">
                    <a href="{{ route('expenses.index', ['org' => 'masjid']) }}" class="btn btn-sm btn-outline-primary">Masjid</a>
                    <a href="{{ route('expenses.index', ['org' => 'madrassa']) }}" class="btn btn-sm btn-outline-secondary">Madrassa</a>
                </div>
                @endcan
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Date</th><th>Org</th><th>Category</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($latestExpenses as $e)
                        <tr>
                            <td class="small text-muted">{{ $e->expense_date->format('d M Y') }}</td>
                            <td><span class="badge {{ $e->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">{{ ucfirst($e->organization_type) }}</span></td>
                            <td class="small">{{ $e->category_label }}{{ $e->subcategory_label ? ' / '.$e->subcategory_label : '' }}</td>
                            <td class="text-end amount fw-bold text-danger small">Rs. {{ number_format($e->amount, 0) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3 small">No expenses recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Yearly Balance Summary --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header"><i class="fas fa-balance-scale me-2 text-muted"></i>Yearly Balance — {{ $year }}</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light border text-center">
                            <p class="text-muted small mb-1"><i class="fas fa-mosque me-1"></i>Masjid</p>
                            <p class="text-success fw-semibold small mb-1">In: Rs. {{ number_format($masjidCurrentYear, 0) }}</p>
                            <p class="text-danger fw-semibold small mb-1">Out: Rs. {{ number_format($masjidExpenseYear, 0) }}</p>
                            <p class="fw-bold amount mb-0 {{ $masjidBalanceYear >= 0 ? 'text-success' : 'text-danger' }}">
                                Balance: Rs. {{ number_format(abs($masjidBalanceYear), 0) }}
                                @if($masjidBalanceYear < 0)<span class="text-danger small">(−)</span>@endif
                            </p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light border text-center">
                            <p class="text-muted small mb-1"><i class="fas fa-book-open me-1"></i>Madrassa</p>
                            <p class="text-success fw-semibold small mb-1">In: Rs. {{ number_format($madrassaCurrentYear, 0) }}</p>
                            <p class="text-danger fw-semibold small mb-1">Out: Rs. {{ number_format($madrassaExpenseYear, 0) }}</p>
                            <p class="fw-bold amount mb-0 {{ $madrassaBalanceYear >= 0 ? 'text-success' : 'text-danger' }}">
                                Balance: Rs. {{ number_format(abs($madrassaBalanceYear), 0) }}
                                @if($madrassaBalanceYear < 0)<span class="text-danger small">(−)</span>@endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-0">Combined Net Balance {{ $year }}</p>
                        @php $combinedBalance = $masjidBalanceYear + $madrassaBalanceYear; @endphp
                        <h5 class="fw-bold amount mb-0 {{ $combinedBalance >= 0 ? 'text-success' : 'text-danger' }}">
                            Rs. {{ number_format(abs($combinedBalance), 0) }}
                            @if($combinedBalance < 0) <small>(Deficit)</small> @endif
                        </h5>
                    </div>
                    @can('view overall_report')
                    <a href="{{ route('reports.overall', ['year' => $year]) }}" class="btn btn-sm btn-outline-primary">Full Report</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const el = document.getElementById('monthlyChart');
    if (!el || typeof Chart === 'undefined') return;
    @php $monthLabels = array_map(fn ($m) => month_name($m, 'M'), range(1, 12)); @endphp
    const months = @json($monthLabels);
    const selected = {{ $month - 1 }};
    const rs = v => 'Rs. ' + Number(v).toLocaleString();
    new Chart(el, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [
                { label: 'Masjid',   data: @json($series['masjid']),   backgroundColor: months.map((_, i) => i === selected ? '#1d4ed8' : 'rgba(37,99,235,0.55)'),  borderRadius: 4 },
                { label: 'Madrassa', data: @json($series['madrassa']), backgroundColor: months.map((_, i) => i === selected ? '#581c87' : 'rgba(107,33,168,0.55)'), borderRadius: 4 },
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { tooltip: { callbacks: { label: c => c.dataset.label + ': ' + rs(c.parsed.y) } } },
            scales: { y: { beginAtZero: true, ticks: { callback: v => rs(v) } } },
            // Click a month to open it on the dashboard
            onClick: (e, items) => {
                if (!items.length) return;
                const url = new URL(window.location.href);
                url.searchParams.set('month', items[0].index + 1);
                url.searchParams.set('year', '{{ $year }}');
                window.location.href = url.toString();
            }
        }
    });
})();
</script>
@endpush
