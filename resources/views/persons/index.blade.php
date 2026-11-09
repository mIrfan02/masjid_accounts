@extends('layouts.app')
@section('title', 'Funders')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Funders / People</h4>
        <p class="text-muted small mb-0">Manage all funders and donors</p>
    </div>
    <a href="{{ route('persons.create') }}" class="btn btn-success text-white">
        <i class="fas fa-user-plus me-2"></i>Add Funder
    </a>
</div>

<div class="card">
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by name or phone..." value="{{ request('search') }}">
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
                <a href="{{ route('persons.index') }}" class="btn btn-outline-secondary ms-1">Clear</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Groups</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($persons as $person)
                <tr>
                    <td class="text-muted small">{{ $person->id }}</td>
                    <td>
                        <a href="{{ route('persons.show', $person) }}" class="fw-semibold text-decoration-none">{{ $person->full_name }}</a>
                    </td>
                    <td class="text-muted small">{{ $person->phone_number ?? '—' }}</td>
                    <td>
                        @foreach($person->activeGroups as $group)
                            <span class="badge bg-light text-dark border small">{{ $group->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        <span class="badge {{ $person->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $person->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('persons.show', $person) }}" class="btn btn-sm btn-outline-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('persons.edit', $person) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('reports.person', $person) }}" class="btn btn-sm btn-outline-success" title="Report">
                                <i class="fas fa-chart-bar"></i>
                            </a>
                            <form method="POST" action="{{ route('persons.toggle-status', $person) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-warning" title="{{ $person->is_active ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas fa-{{ $person->is_active ? 'ban' : 'check-circle' }}"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No funders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($persons->hasPages())
    <div class="card-body border-top d-flex justify-content-between align-items-center">
        <p class="text-muted small mb-0">Showing {{ $persons->firstItem() }}–{{ $persons->lastItem() }} of {{ $persons->total() }}</p>
        {{ $persons->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
