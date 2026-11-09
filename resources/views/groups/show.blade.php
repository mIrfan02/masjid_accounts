@extends('layouts.app')
@section('title', $group->name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('groups.index') }}">Groups</a></li>
            <li class="breadcrumb-item active">{{ $group->name }}</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">{{ $group->name }}</h4>
        <span class="badge {{ $group->is_active ? 'badge-active' : 'badge-inactive' }} mt-1">{{ $group->is_active ? 'Active' : 'Inactive' }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.group', $group) }}" class="btn btn-outline-success"><i class="fas fa-chart-bar me-1"></i>Report</a>
        <a href="{{ route('groups.edit', $group) }}" class="btn btn-primary"><i class="fas fa-edit me-1"></i>Edit</a>
    </div>
</div>

@if($group->description)
<div class="alert alert-light border mb-4">
    <i class="fas fa-info-circle me-2 text-muted"></i>{{ $group->description }}
</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <p class="text-muted small mb-1">Active Members</p>
            <h4 class="fw-bold text-primary mb-0">{{ $memberships->where('is_active', true)->count() }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <p class="text-muted small mb-1">Masjid Funding</p>
            <h4 class="fw-bold text-primary mb-0 amount">Rs. {{ number_format($masjidFunding, 0) }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <p class="text-muted small mb-1">Madrassa Funding</p>
            <h4 class="fw-bold mb-0 amount" style="color:#6b21a8">Rs. {{ number_format($madrassaFunding, 0) }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 text-center">
            <p class="text-muted small mb-1">Total Funding</p>
            <h4 class="fw-bold text-success mb-0 amount">Rs. {{ number_format($totalFunding, 0) }}</h4>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-users me-2 text-muted"></i>Members</span>
                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                    <i class="fas fa-user-plus me-1"></i>Add Member
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Name</th><th>Joined</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse($memberships as $membership)
                        <tr>
                            <td>
                                <a href="{{ route('persons.show', $membership->person) }}" class="text-decoration-none small fw-semibold">
                                    {{ $membership->person->full_name }}
                                </a>
                                <div class="text-muted" style="font-size:0.75rem">{{ $membership->person->phone_number }}</div>
                            </td>
                            <td class="text-muted small">{{ optional($membership->joined_date)->format('d M Y') }}</td>
                            <td>
                                <span class="badge {{ $membership->is_active ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $membership->is_active ? 'Active' : 'Left' }}
                                </span>
                            </td>
                            <td>
                                @if($membership->is_active)
                                <form method="POST" action="{{ route('groups.members.remove', [$group, $membership->person]) }}"
                                    onsubmit="return confirm('Remove {{ $membership->person->full_name }} from this group?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove"><i class="fas fa-times"></i></button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No members yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($memberships->hasPages())
            <div class="card-body border-top">{{ $memberships->withQueryString()->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="fas fa-exchange-alt me-2 text-muted"></i>Group Transactions</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Date</th><th>Person</th><th>Type</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($group->fundTransactions()->active()->with('person')->latest('transaction_date')->take(15)->get() as $t)
                        <tr>
                            <td class="small text-muted">{{ $t->transaction_date->format('d M Y') }}</td>
                            <td class="small">{{ $t->donor_name }}{!! $t->is_secret ? ' <span class="badge bg-dark ms-1" title="Secret funder"><i class="fas fa-user-secret"></i></span>' : '' !!}</td>
                            <td>
                                <span class="badge {{ $t->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">
                                    {{ ucfirst($t->organization_type) }}
                                </span>
                            </td>
                            <td class="text-end amount fw-semibold small">Rs. {{ number_format($t->amount, 0) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No transactions found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add Member to {{ $group->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('groups.members.add', $group) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Select Person <span class="text-danger">*</span></label>
                        <select name="person_id" class="form-select select2-modal" required>
                            <option value="">— Select person —</option>
                            @foreach(\App\Models\Person::active()->orderBy('full_name')->get() as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->full_name }}{{ $p->phone_number ? ' — '.$p->phone_number : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Joined Date <span class="text-danger">*</span></label>
                        <input type="date" name="joined_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Member</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function() {
    $('.select2-modal').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#addMemberModal'),
        placeholder: 'Select or search person...',
        allowClear: true,
        width: '100%'
    });
});
</script>
@endpush
