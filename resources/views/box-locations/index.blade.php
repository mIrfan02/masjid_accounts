@extends('layouts.app')
@section('title', 'Box Locations')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Box Locations</h4>
        <p class="text-muted small mb-0">Manage donation box collection points</p>
    </div>
    <a href="{{ route('box-locations.create') }}" class="btn btn-success text-white">
        <i class="fas fa-plus me-2"></i>Add Box Location
    </a>
</div>

<div class="card">
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by box name or location..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="org_type" class="form-select">
                    <option value="">All Organizations</option>
                    <option value="masjid" {{ request('org_type') === 'masjid' ? 'selected' : '' }}>Masjid</option>
                    <option value="madrassa" {{ request('org_type') === 'madrassa' ? 'selected' : '' }}>Madrassa</option>
                    <option value="both" {{ request('org_type') === 'both' ? 'selected' : '' }}>Both</option>
                </select>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i>Search</button>
                <a href="{{ route('box-locations.index') }}" class="btn btn-outline-secondary ms-1">Clear</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Sr.</th>
                    <th>Box Name</th>
                    <th>Location</th>
                    <th>Business / Shop</th>
                    <th>Organization</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($boxes as $box)
                <tr>
                    <td class="text-muted small">{{ $boxes->firstItem() + $loop->index }}</td>
                    <td>
                        <a href="{{ route('box-locations.show', $box) }}" class="fw-semibold text-decoration-none">
                            {{ $box->box_name }}
                        </a>
                    </td>
                    <td class="small text-muted">{{ $box->location_name }}</td>
                    <td class="small text-muted">{{ $box->business_name ?? '—' }}</td>
                    <td>
                        @php
                            $orgColors = ['masjid' => 'badge-masjid', 'madrassa' => 'badge-madrassa', 'both' => 'bg-light text-dark border'];
                        @endphp
                        <span class="badge {{ $orgColors[$box->organization_type] ?? 'bg-secondary' }}">
                            {{ ucfirst($box->organization_type) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $box->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $box->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('box-locations.show', $box) }}" class="btn btn-sm btn-outline-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('box-locations.edit', $box) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('box-locations.destroy', $box) }}" class="d-inline"
                                onsubmit="return confirm('Delete {{ $box->box_name }}? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No box locations found. <a href="{{ route('box-locations.create') }}">Add one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($boxes->hasPages())
    <div class="card-body border-top d-flex justify-content-between align-items-center">
        <p class="text-muted small mb-0">Showing {{ $boxes->firstItem() }}–{{ $boxes->lastItem() }} of {{ $boxes->total() }}</p>
        {{ $boxes->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
