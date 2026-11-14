@extends('layouts.app')
@section('title', 'Groups')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Groups</h4>
        <p class="text-muted small mb-0">Manage funder groups and memberships</p>
    </div>
    <a href="{{ route('groups.create') }}" class="btn btn-success text-white">
        <i class="fas fa-plus me-2"></i>Add Group
    </a>
</div>

<div class="card">
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by group name..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i>Search</button>
                <a href="{{ route('groups.index') }}" class="btn btn-outline-secondary ms-1">Clear</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Sr.</th>
                    <th>Group Name</th>
                    <th>Description</th>
                    <th>Active Members</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groups as $group)
                <tr>
                    <td class="text-muted small">{{ $groups->firstItem() + $loop->index }}</td>
                    <td>
                        <a href="{{ route('groups.show', $group) }}" class="fw-semibold text-decoration-none">{{ $group->name }}</a>
                    </td>
                    <td class="text-muted small">{{ Str::limit($group->description, 60) ?? '—' }}</td>
                    <td>
                        <span class="badge bg-info text-white">{{ $group->active_members_count ?? $group->activeMembers->count() }} members</span>
                    </td>
                    <td>
                        <span class="badge {{ $group->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $group->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('groups.show', $group) }}" class="btn btn-sm btn-outline-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('groups.edit', $group) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('reports.group', $group) }}" class="btn btn-sm btn-outline-success" title="Report">
                                <i class="fas fa-chart-bar"></i>
                            </a>
                            <form method="POST" action="{{ route('groups.destroy', $group) }}" class="d-inline"
                                onsubmit="return confirm('Delete this group?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No groups found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($groups->hasPages())
    <div class="card-body border-top d-flex justify-content-between align-items-center">
        <p class="text-muted small mb-0">Showing {{ $groups->firstItem() }}–{{ $groups->lastItem() }} of {{ $groups->total() }}</p>
        {{ $groups->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
