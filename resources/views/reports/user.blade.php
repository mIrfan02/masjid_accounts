@extends('layouts.app')
@section('title', 'User Report')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">User Collection Report</h4>
        <p class="text-muted small mb-0">
            {{ $user ? $user->name : 'All users' }} · <i class="fas fa-calendar-alt me-1"></i>{{ $periodLabel }}
        </p>
    </div>
    <a href="{{ route('reports.user.pdf', request()->query()) }}" class="btn btn-danger" target="_blank">
        <i class="fas fa-file-pdf me-2"></i>Download PDF
    </a>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">User</label>
                <select name="user_id" id="user_id" class="form-select">
                    <option value="">— All users (summary) —</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ optional($user)->id === $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Report For</label>
                <select name="period" id="period" class="form-select">
                    <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Specific Month</option>
                    <option value="year"  {{ $period === 'year'  ? 'selected' : '' }}>Whole Year</option>
                </select>
            </div>
            <div class="col-md-2" id="month_wrap">
                <label class="form-label small fw-semibold">Month</label>
                <select name="month" class="form-select">
                    @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ month_name($m) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Year</label>
                <input type="number" name="year" class="form-control" value="{{ $year }}" min="2000" max="2100">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-chart-bar me-1"></i>Generate</button>
            </div>
        </form>
    </div>
</div>

@if(!$user)
    {{-- All users summary --}}
    <div class="card">
        <div class="card-header fw-semibold"><i class="fas fa-users me-2 text-muted"></i>Recorded by each user — {{ $periodLabel }}</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th class="text-end">Masjid Funds</th>
                        <th class="text-end">Madrassa Funds</th>
                        <th class="text-end">Student Fees</th>
                        <th class="text-end">Total Collected</th>
                        <th class="text-end">Expenses Entered</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summary as $row)
                    <tr>
                        <td class="fw-semibold">{{ $row['user']->name }} <span class="text-muted small">({{ $row['count'] }} entries)</span></td>
                        <td class="text-end amount">Rs. {{ number_format($row['masjid'], 0) }}</td>
                        <td class="text-end amount">Rs. {{ number_format($row['madrassa'], 0) }}</td>
                        <td class="text-end amount">Rs. {{ number_format($row['fees'], 0) }}</td>
                        <td class="text-end amount fw-bold text-success">Rs. {{ number_format($row['masjid'] + $row['madrassa'] + $row['fees'], 0) }}</td>
                        <td class="text-end amount text-danger">Rs. {{ number_format($row['expenses'], 0) }}</td>
                        <td>
                            <a href="{{ route('reports.user', array_merge(request()->query(), ['user_id' => $row['user']->id])) }}" class="btn btn-sm btn-outline-info" title="Details">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">Nothing was recorded in {{ $periodLabel }}.</td></tr>
                    @endforelse
                </tbody>
                @if($summary->isNotEmpty())
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td>Total</td>
                        <td class="text-end amount">Rs. {{ number_format($summary->sum('masjid'), 0) }}</td>
                        <td class="text-end amount">Rs. {{ number_format($summary->sum('madrassa'), 0) }}</td>
                        <td class="text-end amount">Rs. {{ number_format($summary->sum('fees'), 0) }}</td>
                        <td class="text-end amount text-success">Rs. {{ number_format($summary->sum('masjid') + $summary->sum('madrassa') + $summary->sum('fees'), 0) }}</td>
                        <td class="text-end amount text-danger">Rs. {{ number_format($summary->sum('expenses'), 0) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
@else
    {{-- Single user detail --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="card p-3 text-center">
            <p class="text-muted small mb-1">Masjid Funds</p>
            <h5 class="fw-bold mb-0 amount" style="color:#1e40af">Rs. {{ number_format($masjidTotal, 0) }}</h5>
        </div></div>
        <div class="col-6 col-md-3"><div class="card p-3 text-center">
            <p class="text-muted small mb-1">Madrassa Funds</p>
            <h5 class="fw-bold mb-0 amount" style="color:#6b21a8">Rs. {{ number_format($madrassaTotal, 0) }}</h5>
        </div></div>
        <div class="col-6 col-md-3"><div class="card p-3 text-center">
            <p class="text-muted small mb-1">Student Fees Collected</p>
            <h5 class="fw-bold text-success mb-0 amount">Rs. {{ number_format($feesTotal, 0) }}</h5>
        </div></div>
        <div class="col-6 col-md-3"><div class="card p-3 text-center">
            <p class="text-muted small mb-1">Expenses Entered</p>
            <h5 class="fw-bold text-danger mb-0 amount">Rs. {{ number_format($expensesTotal, 0) }}</h5>
        </div></div>
    </div>

    @if($byFundType->isNotEmpty())
    <div class="card mb-4">
        <div class="card-header fw-semibold"><i class="fas fa-layer-group me-2 text-muted"></i>By Fund Type</div>
        <div class="card-body d-flex flex-wrap gap-2">
            @foreach($byFundType as $label => $sum)
                <span class="badge bg-light text-dark border p-2">{{ $label }}: <strong>Rs. {{ number_format($sum, 0) }}</strong></span>
            @endforeach
        </div>
    </div>
    @endif

    <div class="card mb-4">
        <div class="card-header fw-semibold"><i class="fas fa-hand-holding-usd me-2 text-muted"></i>Funds Recorded ({{ $transactions->total() }})</div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead><tr><th>Date</th><th>Org</th><th>Fund</th><th>Donor / Source</th><th>Notes</th><th class="text-end">Amount</th></tr></thead>
                <tbody>
                    @forelse($transactions as $t)
                    <tr>
                        <td class="small">{{ $t->transaction_date->format('d M Y') }}</td>
                        <td><span class="badge {{ $t->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">{{ ucfirst($t->organization_type) }}</span></td>
                        <td class="small">{{ $t->fund_type_label }}</td>
                        <td class="small">{{ $t->donor_name }}@if($t->is_secret) <span class="badge bg-dark" title="Secret funder"><i class="fas fa-user-secret"></i></span>@endif</td>
                        <td class="small text-muted">{{ $t->notes ?? '—' }}</td>
                        <td class="text-end amount fw-semibold text-success">Rs. {{ number_format($t->amount, 0) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-3 small">No fund entries.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $transactions])
    </div>

    <div class="card mb-4">
        <div class="card-header fw-semibold"><i class="fas fa-user-graduate me-2 text-muted"></i>Student Fees Collected ({{ $feeRecords->total() }})</div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead><tr><th>Student</th><th>For Month</th><th>Paid On</th><th>Status</th><th class="text-end">Paid</th></tr></thead>
                <tbody>
                    @forelse($feeRecords as $f)
                    <tr>
                        <td class="small">{{ optional($f->student)->student_name ?? '—' }}</td>
                        <td class="small">{{ month_name($f->month) }} {{ $f->year }}</td>
                        <td class="small text-muted">{{ optional($f->payment_date)->format('d M Y') ?? '—' }}</td>
                        <td><span class="badge badge-{{ $f->payment_status }}">{{ ucfirst($f->payment_status) }}</span></td>
                        <td class="text-end amount fw-semibold text-success">Rs. {{ number_format($f->amount_paid, 0) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-3 small">No fees collected.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $feeRecords])
    </div>

    <div class="card">
        <div class="card-header fw-semibold"><i class="fas fa-receipt me-2 text-muted"></i>Expenses Entered ({{ $expenseList->total() }})</div>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead><tr><th>Date</th><th>Org</th><th>Description</th><th>Method</th><th class="text-end">Amount</th></tr></thead>
                <tbody>
                    @forelse($expenseList as $e)
                    <tr>
                        <td class="small">{{ $e->expense_date->format('d M Y') }}</td>
                        <td><span class="badge {{ $e->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">{{ ucfirst($e->organization_type) }}</span></td>
                        <td class="small">{{ $e->full_description }}{{ $e->payee_name ? ' — ' . $e->payee_name : '' }}</td>
                        <td class="small text-muted">{{ payment_method_label($e->payment_method) }}</td>
                        <td class="text-end amount fw-semibold text-danger">Rs. {{ number_format($e->amount, 0) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-3 small">No expenses entered.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $expenseList])
    </div>
@endif
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#user_id').select2({ theme: 'bootstrap-5', width: '100%' });
    const toggleMonth = () => $('#month_wrap').toggle($('#period').val() === 'month');
    $('#period').on('change', toggleMonth);
    toggleMonth();
});
</script>
@endpush
