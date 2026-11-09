@extends('layouts.app')
@section('title','Mehfil Events')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="fas fa-star text-warning me-2"></i>Mehfil / Events</h4>
        <p class="text-muted small mb-0">Manage religious events, collections & expenses</p>
    </div>
    <a href="{{ route('mehfils.create') }}" class="btn btn-success text-white">
        <i class="fas fa-plus me-2"></i>Add Event
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Search event title..." value="{{ request('search') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Search</button>
                <a href="{{ route('mehfils.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Organization</th>
                    <th>Location</th>
                    <th class="text-end text-success">Collected</th>
                    <th class="text-end text-danger">Expenses</th>
                    <th class="text-end">Balance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mehfils as $mehfil)
                @php $balance = ($mehfil->total_donations ?? 0) - ($mehfil->total_expenses ?? 0); @endphp
                <tr>
                    <td>
                        <a href="{{ route('mehfils.show', $mehfil) }}" class="fw-semibold text-decoration-none">
                            {{ $mehfil->title }}
                        </a>
                    </td>
                    <td class="small text-muted">{{ $mehfil->event_date->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $mehfil->organization_type === 'masjid' ? 'badge-masjid' : ($mehfil->organization_type === 'madrassa' ? 'badge-madrassa' : 'bg-light text-dark border') }}">
                            {{ ucfirst($mehfil->organization_type) }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ $mehfil->location ?? '—' }}</td>
                    <td class="text-end amount fw-semibold text-success">Rs. {{ number_format($mehfil->total_donations ?? 0, 0) }}</td>
                    <td class="text-end amount fw-semibold text-danger">Rs. {{ number_format($mehfil->total_expenses ?? 0, 0) }}</td>
                    <td class="text-end amount fw-bold {{ $balance >= 0 ? 'text-success' : 'text-danger' }}">
                        Rs. {{ number_format(abs($balance), 0) }}
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('mehfils.show', $mehfil) }}" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('mehfils.edit', $mehfil) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                            <a href="{{ route('mehfils.pdf', $mehfil) }}" class="btn btn-sm btn-outline-danger" target="_blank"><i class="fas fa-file-pdf"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-5">No events yet. <a href="{{ route('mehfils.create') }}">Create one</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($mehfils->hasPages())
    <div class="card-body border-top d-flex justify-content-between align-items-center">
        <p class="text-muted small mb-0">Showing {{ $mehfils->firstItem() }}–{{ $mehfils->lastItem() }} of {{ $mehfils->total() }}</p>
        {{ $mehfils->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
