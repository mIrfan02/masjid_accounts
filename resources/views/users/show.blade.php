@extends('layouts.app')
@section('title', $user->name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
            <li class="breadcrumb-item active">{{ $user->name }}</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">{{ $user->name }}</h4>
        <span class="badge {{ $user->is_active ? 'badge-active' : 'badge-inactive' }}">
            {{ $user->is_active ? 'Active' : 'Inactive' }}
        </span>
    </div>
    <a href="{{ route('users.edit', $user) }}" class="btn btn-primary"><i class="fas fa-edit me-1"></i>Edit</a>
</div>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Profile</div>
            <div class="card-body">
                <p class="small text-muted mb-1">Email</p>
                <p class="fw-semibold mb-3">{{ $user->email }}</p>
                <p class="small text-muted mb-1">Phone</p>
                <p class="fw-semibold mb-3">{{ $user->phone ?? '—' }}</p>
                <p class="small text-muted mb-1">Member Since</p>
                <p class="fw-semibold mb-0">{{ $user->created_at->format('d M Y') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Roles</div>
            <div class="card-body">
                @forelse($user->roles as $role)
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 me-1 mb-1 p-2">
                        <i class="fas fa-shield-alt me-1"></i>{{ ucwords(str_replace('-', ' ', $role->name)) }}
                    </span>
                @empty
                    <p class="text-muted small mb-0">No roles assigned.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Permissions</div>
            <div class="card-body" style="max-height:200px;overflow-y:auto">
                @foreach($user->getAllPermissions() as $perm)
                    <span class="badge bg-light text-dark border small me-1 mb-1">{{ $perm->name }}</span>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
