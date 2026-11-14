@extends('layouts.app')
@section('title', $person->full_name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('persons.index') }}">Funders</a></li>
            <li class="breadcrumb-item active">{{ $person->full_name }}</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">{{ $person->full_name }}</h4>
        <span class="badge {{ $person->is_active ? 'badge-active' : 'badge-inactive' }} mt-1">{{ $person->is_active ? 'Active' : 'Inactive' }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.person', $person) }}" class="btn btn-outline-success"><i class="fas fa-chart-bar me-1"></i>Report</a>
        <a href="{{ route('persons.edit', $person) }}" class="btn btn-primary"><i class="fas fa-edit me-1"></i>Edit</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <p class="text-muted small mb-1">Phone</p>
            <p class="fw-semibold mb-0">{{ $person->phone_number ?? '—' }}</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <p class="text-muted small mb-1">Masjid Contributions</p>
            <p class="fw-bold text-primary mb-0 amount">Rs. {{ number_format($masjidTotal, 0) }}</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <p class="text-muted small mb-1">Madrassa Contributions</p>
            <p class="fw-bold mb-0 amount" style="color:#6b21a8">Rs. {{ number_format($madrassaTotal, 0) }}</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <p class="text-muted small mb-1">Events &amp; Projects</p>
            <p class="fw-bold text-warning mb-0 amount">Rs. {{ number_format($otherDonationsTotal, 0) }}</p>
        </div>
    </div>
</div>

@if($person->address || $person->notes)
<div class="row g-3 mb-4">
    @if($person->address)
    <div class="col-md-6">
        <div class="card p-3">
            <p class="text-muted small mb-1"><i class="fas fa-map-marker-alt me-1"></i>Address</p>
            <p class="mb-0 small">{{ $person->address }}</p>
        </div>
    </div>
    @endif
    @if($person->notes)
    <div class="col-md-6">
        <div class="card p-3">
            <p class="text-muted small mb-1"><i class="fas fa-sticky-note me-1"></i>Notes</p>
            <p class="mb-0 small">{{ $person->notes }}</p>
        </div>
    </div>
    @endif
</div>
@endif

<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Groups</div>
            <div class="card-body">
                @forelse($person->activeGroups as $group)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-light text-dark border">{{ $group->name }}</span>
                        <span class="text-muted small">Joined {{ optional($group->pivot->joined_date)->format('d M Y') }}</span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Not a member of any group.</p>
                @endforelse
                <hr>
                <p class="text-muted small mb-1">Total Contributions</p>
                <h5 class="fw-bold amount text-success">Rs. {{ number_format($totalContributions, 0) }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Transaction History</span>
                <span class="badge bg-secondary">{{ $person->fundTransactions->where('is_voided', false)->count() }} records</span>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Org</th>
                            <th>Fund Type</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($person->fundTransactions->where('is_voided', false)->sortByDesc('transaction_date') as $t)
                        <tr>
                            <td class="small text-muted">{{ $t->transaction_date->format('d M Y') }}</td>
                            <td><span class="badge {{ $t->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">{{ ucfirst($t->organization_type) }}</span></td>
                            <td class="small">{{ $t->fund_type_label }}</td>
                            <td class="text-end amount fw-semibold">Rs. {{ number_format($t->amount, 0) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No transactions.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
