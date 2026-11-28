@extends('layouts.app')
@section('title', 'All Transactions')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">All Transactions</h4>
        <p class="text-muted small mb-0">Complete fund transaction history</p>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col-md-2">
                <select name="organization_type" class="form-select form-select-sm">
                    <option value="">All Orgs</option>
                    <option value="masjid" {{ request('organization_type') === 'masjid' ? 'selected' : '' }}>Masjid</option>
                    <option value="madrassa" {{ request('organization_type') === 'madrassa' ? 'selected' : '' }}>Madrassa</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="fund_type" class="form-select form-select-sm">
                    <option value="">All Fund Types</option>
                    <option value="friday" {{ request('fund_type') === 'friday' ? 'selected' : '' }}>Friday Fund</option>
                    <option value="welfare" {{ request('fund_type') === 'welfare' ? 'selected' : '' }}>Welfare Fund</option>
                    <option value="box" {{ request('fund_type') === 'box' ? 'selected' : '' }}>Box Fund</option>
                    <option value="other" {{ request('fund_type') === 'other' ? 'selected' : '' }}>Other Fund</option>
                    <option value="ramadan_zakat" {{ request('fund_type') === 'ramadan_zakat' ? 'selected' : '' }}>Ramadan/Zakat</option>
                    <option value="monthly_fee" {{ request('fund_type') === 'monthly_fee' ? 'selected' : '' }}>Student Fee</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="month" class="form-select form-select-sm">
                    <option value="">All Months</option>
                    @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                            {{ month_name($m) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="year" class="form-control form-control-sm" placeholder="Year" value="{{ request('year') }}" min="2000" max="2100">
            </div>
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search name, phone, box, student, notes..." value="{{ request('search') }}">
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Filter</button>
                <a href="{{ route('fund-transactions.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Clear</a>
            </div>
        </form>
    </div>
</div>

@if(isset($totalAmount))
<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="card p-3">
            <p class="text-muted small mb-1">Results Total</p>
            <h5 class="fw-bold text-success mb-0 amount">Rs. {{ number_format($totalAmount, 0) }}</h5>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <p class="text-muted small mb-1">Transactions Count</p>
            <h5 class="fw-bold mb-0">{{ $transactions->total() }}</h5>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Ref</th>
                    <th>Date</th>
                    <th>Org</th>
                    <th>Fund Type</th>
                    <th>Person / Source</th>
                    <th>Month / Year</th>
                    <th>Via</th>
                    <th class="text-end">Amount</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                <tr class="{{ $t->is_voided ? 'opacity-50' : '' }}">
                    <td class="text-muted small">{{ $t->id }}</td>
                    <td class="small">{{ $t->transaction_date->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $t->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">
                            {{ ucfirst($t->organization_type) }}
                        </span>
                    </td>
                    <td class="small">{{ $t->fund_type_label }}</td>
                    <td>
                        @if($t->is_secret)
                            <span class="small"><i class="fas fa-user-secret me-1 text-dark"></i>{{ $t->donor_name }}</span>
                        @elseif($t->person)
                            <a href="{{ route('persons.show', $t->person) }}" class="small text-decoration-none">{{ $t->person->display_name }}</a>
                        @elseif($t->boxLocation)
                            <span class="small text-muted"><i class="fas fa-box me-1"></i>{{ $t->boxLocation->box_name }}</span>
                        @elseif($t->student)
                            <span class="small text-muted"><i class="fas fa-user-graduate me-1"></i>{{ $t->student->student_name }}</span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td class="small text-muted">
                        {{ $t->month ? month_name($t->month, 'M') : '—' }}
                        {{ $t->year ?? '' }}
                    </td>
                    <td class="small text-muted">{{ payment_method_label($t->payment_method) }}</td>
                    <td class="text-end amount fw-semibold {{ $t->is_voided ? 'text-decoration-line-through text-muted' : 'text-success' }}">
                        Rs. {{ number_format($t->amount, 0) }}
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('fund-transactions.show', $t) }}" class="btn btn-sm btn-outline-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($t->person && !$t->is_voided)
                                @include('partials.whatsapp', ['url' => $t->whatsapp_url, 'title' => 'Send receipt to donor on WhatsApp (Urdu)'])
                            @endif
                            @if(!$t->is_voided)
                            @can('edit fund_transactions')
                            <a href="{{ route('fund-transactions.edit', $t) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            @can('void fund_transactions')
                            <form method="POST" action="{{ route('fund-transactions.void', $t) }}" class="d-inline"
                                onsubmit="return confirm('Void this transaction?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Void">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </form>
                            @endcan
                            @else
                            <span class="badge badge-inactive small">Voided</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-5">No transactions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->hasPages())
    <div class="card-body border-top d-flex justify-content-between align-items-center">
        <p class="text-muted small mb-0">Showing {{ $transactions->firstItem() }}–{{ $transactions->lastItem() }} of {{ $transactions->total() }}</p>
        {{ $transactions->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
