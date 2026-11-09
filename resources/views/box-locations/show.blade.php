@extends('layouts.app')
@section('title', $boxLocation->box_name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('box-locations.index') }}">Box Locations</a></li>
            <li class="breadcrumb-item active">{{ $boxLocation->box_name }}</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">{{ $boxLocation->box_name }}</h4>
        <div class="d-flex gap-2 mt-1">
            <span class="badge {{ $boxLocation->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $boxLocation->is_active ? 'Active' : 'Inactive' }}</span>
            <span class="badge {{ ($boxLocation->organization_type ?? '') === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">
                {{ ucfirst($boxLocation->organization_type ?? 'Masjid') }}
            </span>
        </div>
    </div>
    <a href="{{ route('box-locations.edit', $boxLocation) }}" class="btn btn-primary"><i class="fas fa-edit me-1"></i>Edit</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3">
            <p class="text-muted small mb-1">Area / Location</p>
            <p class="fw-semibold mb-0">{{ $boxLocation->area ?? '—' }}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <p class="text-muted small mb-1">Total Collected</p>
            <p class="fw-bold text-success mb-0 amount">Rs. {{ number_format($totalCollected ?? 0, 0) }}</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <p class="text-muted small mb-1">This Year</p>
            <p class="fw-bold text-primary mb-0 amount">Rs. {{ number_format($thisYearCollected ?? 0, 0) }}</p>
        </div>
    </div>
</div>

@if($boxLocation->notes)
<div class="alert alert-light border mb-4">
    <i class="fas fa-info-circle me-2 text-muted"></i>{{ $boxLocation->notes }}
</div>
@endif

<div class="card">
    <div class="card-header"><i class="fas fa-history me-2 text-muted"></i>Collection History</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Month</th>
                    <th>Year</th>
                    <th>Fund Type</th>
                    <th class="text-end">Amount</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $t)
                <tr>
                    <td class="small text-muted">{{ $t->transaction_date->format('d M Y') }}</td>
                    <td class="small">{{ $t->month ? month_name($t->month) : '—' }}</td>
                    <td class="small">{{ $t->year ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $t->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">
                            {{ $t->fund_type_label }}
                        </span>
                    </td>
                    <td class="text-end amount fw-semibold text-success">Rs. {{ number_format($t->amount, 0) }}</td>
                    <td class="small text-muted">{{ Str::limit($t->notes, 40) ?? '—' }}</td>
                    <td>
                        <a href="{{ route('fund-transactions.show', $t) }}" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No collections recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if(isset($transactions) && method_exists($transactions, 'hasPages') && $transactions->hasPages())
    <div class="card-body border-top">
        {{ $transactions->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
