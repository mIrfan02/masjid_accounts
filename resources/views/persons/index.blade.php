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
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Search by name or phone..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="month" class="form-select" title="Month for paid / pending status">
                    @foreach(range(1,12) as $m)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ month_name($m) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <input type="number" name="year" class="form-control" value="{{ $year }}" min="2000" max="2100">
            </div>
            <div class="col-md-2">
                <select name="month_status" class="form-select">
                    <option value="">Paid &amp; Pending</option>
                    <option value="paid" {{ request('month_status') === 'paid' ? 'selected' : '' }}>Paid this month</option>
                    <option value="pending" {{ request('month_status') === 'pending' ? 'selected' : '' }}>Pending this month</option>
                </select>
            </div>
            <div class="col-md-2">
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
                    <th>Sr.</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Groups</th>
                    <th>{{ month_name($month, 'M') }} {{ $year }}</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($persons as $person)
                <tr>
                    <td class="text-muted small">{{ $persons->firstItem() + $loop->index }}</td>
                    <td>
                        @if($person->is_hidden)
                            <span class="fw-semibold">{{ $person->display_name }}</span>
                        @else
                            <a href="{{ route('persons.show', $person) }}" class="fw-semibold text-decoration-none">{{ $person->display_name }}</a>
                        @endif
                        @if($person->is_secret)<span class="badge bg-dark ms-1" title="Secret donor"><i class="fas fa-user-secret"></i></span>@endif
                    </td>
                    <td class="text-muted small">{{ $person->display_phone ?? '—' }}</td>
                    <td>
                        @foreach($person->activeGroups as $group)
                            <span class="badge bg-light text-dark border small">{{ $group->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        @if($person->month_paid > 0)
                            <span class="badge badge-paid">Paid</span>
                            @if($person->month_paid_shown > 0)
                                <span class="small text-success amount">Rs. {{ number_format($person->month_paid_shown, 0) }}</span>
                            @endif
                        @else
                            <span class="badge badge-unpaid">Pending</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $person->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $person->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            @unless($person->is_hidden)
                            <a href="{{ route('persons.show', $person) }}" class="btn btn-sm btn-outline-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            @can('edit persons')
                            <a href="{{ route('persons.edit', $person) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            @can('view reports')
                            <a href="{{ route('reports.person', $person) }}" class="btn btn-sm btn-outline-success" title="Report">
                                <i class="fas fa-chart-bar"></i>
                            </a>
                            @endcan
                            @endunless
                            @include('partials.whatsapp', [
                                'url'   => \App\Support\WhatsAppMessage::donorMonthStatus($person, (float) $person->month_paid, $month, $year),
                                'title' => $person->month_paid > 0 ? 'Send payment received message (Urdu)' : 'Send pending amount reminder (Urdu)',
                            ])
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
                <tr><td colspan="7" class="text-center text-muted py-5">No funders found.</td></tr>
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
