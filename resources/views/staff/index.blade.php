@extends('layouts.app')
@section('title', 'Staff')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Staff</h4>
        <p class="text-muted small mb-0">Masjid &amp; Madrassa staff — shown in the salary expense dropdown</p>
    </div>
    <a href="{{ route('staff.create') }}" class="btn btn-success text-white">
        <i class="fas fa-user-plus me-2"></i>Add Staff
    </a>
</div>

<div class="card">
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search name, phone, designation..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="org" class="form-select">
                    <option value="">All Organizations</option>
                    @foreach(\App\Models\Staff::ORGANIZATIONS as $val => $label)
                        <option value="{{ $val }}" {{ request('org') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>All</option>
                </select>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i>Search</button>
                <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary ms-1">Clear</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Works For</th>
                    <th>Phone</th>
                    <th class="text-end">Monthly Salary</th>
                    <th class="text-end">Total Paid</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($staff as $s)
                <tr>
                    <td><a href="{{ route('staff.show', $s) }}" class="fw-semibold text-decoration-none">{{ $s->name }}</a></td>
                    <td class="small">{{ $s->designation ?? '—' }}</td>
                    <td>
                        @if($s->organization_type === 'both')
                            <span class="badge badge-masjid">Masjid</span> <span class="badge badge-madrassa">Madrassa</span>
                        @else
                            <span class="badge {{ $s->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">{{ ucfirst($s->organization_type) }}</span>
                        @endif
                    </td>
                    <td class="small text-muted">{{ $s->phone_number ?? '—' }}</td>
                    <td class="text-end amount small">{{ $s->monthly_salary ? 'Rs. ' . number_format($s->monthly_salary, 0) : '—' }}</td>
                    <td class="text-end amount small fw-semibold text-danger">Rs. {{ number_format($s->total_paid ?? 0, 0) }}</td>
                    <td>
                        <span class="badge {{ $s->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $s->is_active ? 'Active' : 'Inactive' }}</span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('staff.show', $s) }}" class="btn btn-sm btn-outline-info" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('staff.edit', $s) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('staff.destroy', $s) }}" class="d-inline"
                                onsubmit="return confirm('Remove this staff member? Past salary records are kept.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-5">
                    No staff found. <a href="{{ route('staff.create') }}">Add the first staff member</a>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($staff->hasPages())
    <div class="card-body border-top">{{ $staff->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection
