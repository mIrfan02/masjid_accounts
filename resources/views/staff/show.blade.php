@extends('layouts.app')
@section('title', $staff->name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('staff.index') }}">Staff</a></li>
            <li class="breadcrumb-item active">{{ $staff->name }}</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">{{ $staff->name }}</h4>
        <span class="text-muted small">{{ $staff->designation }} · {{ \App\Models\Staff::ORGANIZATIONS[$staff->organization_type] ?? '' }}</span>
        <span class="badge {{ $staff->is_active ? 'badge-active' : 'badge-inactive' }} ms-1">{{ $staff->is_active ? 'Active' : 'Inactive' }}</span>
    </div>
    <a href="{{ route('staff.edit', $staff) }}" class="btn btn-primary"><i class="fas fa-edit me-1"></i>Edit</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3">
        <p class="text-muted small mb-1">Phone</p>
        <p class="fw-semibold mb-0">{{ $staff->phone_number ?? '—' }}</p>
    </div></div>
    <div class="col-md-3"><div class="card p-3">
        <p class="text-muted small mb-1">Monthly Salary</p>
        <p class="fw-bold mb-0 amount">{{ $staff->monthly_salary ? 'Rs. ' . number_format($staff->monthly_salary, 0) : '—' }}</p>
    </div></div>
    <div class="col-md-3"><div class="card p-3">
        <p class="text-muted small mb-1">Joined</p>
        <p class="fw-semibold mb-0">{{ optional($staff->joining_date)->format('d M Y') ?? '—' }}</p>
    </div></div>
    <div class="col-md-3"><div class="card p-3">
        <p class="text-muted small mb-1">Total Paid</p>
        <p class="fw-bold text-danger mb-0 amount">Rs. {{ number_format($totalPaid, 0) }}</p>
    </div></div>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-receipt me-2 text-muted"></i>Payment History</div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Date</th><th>Org</th><th>For</th><th>Method</th><th class="text-end">Amount</th><th></th></tr></thead>
            <tbody>
                @forelse($expenses as $e)
                <tr>
                    <td class="small">{{ $e->expense_date->format('d M Y') }}</td>
                    <td><span class="badge {{ $e->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">{{ ucfirst($e->organization_type) }}</span></td>
                    <td class="small">{{ $e->salary_month_year ?: $e->full_description }}</td>
                    <td class="small text-muted">{{ payment_method_label($e->payment_method) }}</td>
                    <td class="text-end amount fw-semibold text-danger">Rs. {{ number_format($e->amount, 0) }}</td>
                    <td><a href="{{ route('expenses.show', $e) }}" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4 small">No payments recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($expenses->hasPages())
    <div class="card-body border-top">{{ $expenses->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
