@extends('layouts.app')
@section('title', 'Audit Log Detail')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('audit-logs.index') }}">Audit Logs</a></li>
            <li class="breadcrumb-item active">Detail #{{ $auditLog->id }}</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Audit Log Detail</h4>
    </div>
    <a href="{{ route('audit-logs.index') }}" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i>Back</a>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Summary</div>
            <div class="card-body">
                <p class="small text-muted mb-1">Action</p>
                @php $actionColors = ['created'=>'success','updated'=>'primary','deleted'=>'danger','voided'=>'warning']; @endphp
                <p class="fw-bold mb-3">
                    <span class="badge bg-{{ $actionColors[$auditLog->action] ?? 'secondary' }}">
                        {{ ucfirst($auditLog->action) }}
                    </span>
                </p>
                <p class="small text-muted mb-1">Record</p>
                <p class="fw-semibold mb-3">{{ class_basename($auditLog->auditable_type) }} #{{ $auditLog->auditable_id }}</p>
                <p class="small text-muted mb-1">Performed By</p>
                <p class="fw-semibold mb-3">{{ optional($auditLog->user)->name ?? 'System' }}</p>
                <p class="small text-muted mb-1">Date / Time</p>
                <p class="fw-semibold mb-3">{{ $auditLog->created_at->format('d M Y, H:i:s') }}</p>
                <p class="small text-muted mb-1">IP Address</p>
                <p class="fw-semibold mb-0">{{ $auditLog->ip_address ?? '—' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header text-danger"><i class="fas fa-minus-circle me-2"></i>Before (Old Values)</div>
                    <div class="card-body">
                        @if($auditLog->old_values)
                            <pre class="small mb-0" style="white-space:pre-wrap;font-size:0.75rem">{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT) }}</pre>
                        @else
                            <p class="text-muted small mb-0">No previous values (new record).</p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header text-success"><i class="fas fa-plus-circle me-2"></i>After (New Values)</div>
                    <div class="card-body">
                        @if($auditLog->new_values)
                            <pre class="small mb-0" style="white-space:pre-wrap;font-size:0.75rem">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT) }}</pre>
                        @else
                            <p class="text-muted small mb-0">No new values (deleted record).</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
