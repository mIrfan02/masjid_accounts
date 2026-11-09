@extends('layouts.app')
@section('title', 'Audit Logs')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Audit Logs</h4>
        <p class="text-muted small mb-0">System activity trail</p>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-3">
                <select name="action" class="form-select form-select-sm">
                    <option value="">All Actions</option>
                    <option value="created" {{ request('action') === 'created' ? 'selected' : '' }}>Created</option>
                    <option value="updated" {{ request('action') === 'updated' ? 'selected' : '' }}>Updated</option>
                    <option value="deleted" {{ request('action') === 'deleted' ? 'selected' : '' }}>Deleted</option>
                    <option value="voided" {{ request('action') === 'voided' ? 'selected' : '' }}>Voided</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="text" name="type" class="form-control form-control-sm"
                    placeholder="Filter by model type..." value="{{ request('type') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Filter</button>
                <a href="{{ route('audit-logs.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Date / Time</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Record</th>
                    <th>IP Address</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr>
                    <td class="text-muted small">{{ $log->created_at->format('d M Y, H:i') }}</td>
                    <td class="small fw-semibold">{{ optional($log->user)->name ?? '<em>System</em>' }}</td>
                    <td>
                        @php
                            $actionColors = ['created' => 'success', 'updated' => 'primary', 'deleted' => 'danger', 'voided' => 'warning'];
                            $color = $actionColors[$log->action] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} border border-{{ $color }} border-opacity-25">
                            {{ ucfirst($log->action) }}
                        </span>
                    </td>
                    <td class="small">
                        <span class="text-muted">{{ class_basename($log->auditable_type) }}</span>
                        <span class="text-muted"> #{{ $log->auditable_id }}</span>
                    </td>
                    <td class="text-muted small">{{ $log->ip_address ?? '—' }}</td>
                    <td>
                        <a href="{{ route('audit-logs.show', $log) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No audit logs found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
    <div class="card-body border-top d-flex justify-content-between align-items-center">
        <p class="text-muted small mb-0">Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }}</p>
        {{ $logs->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
