@extends('layouts.app')
@section('title', 'Edit User')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Users</a></li>
            <li class="breadcrumb-item active">Edit {{ $user->name }}</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Edit User</h4>
    </div>
</div>
<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">User Details</div>
            <div class="card-body">
                <form method="POST" action="{{ route('users.update', $user) }}">
                    @csrf @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">New Password <span class="text-muted fw-normal">(leave blank to keep)</span></label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Leave blank to keep current">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat new password">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Assign Roles</label>
                        <div class="row g-2">
                            @foreach($roles as $role)
                            <div class="col-md-6">
                                <div class="form-check border rounded-3 p-2 ps-4">
                                    <input type="checkbox" class="form-check-input" name="roles[]"
                                        value="{{ $role->name }}" id="role_{{ $role->id }}"
                                        {{ in_array($role->name, old('roles', $userRoles)) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold" for="role_{{ $role->id }}">
                                        {{ ucwords(str_replace('-', ' ', $role->name)) }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Special access: only the Super Admin can approve these for a user --}}
                    @role('super-admin')
                    @php $direct = old('special_access', $user->getDirectPermissions()->pluck('name')->all()); @endphp
                    <input type="hidden" name="special_access_present" value="1">
                    <div class="mb-3 border rounded-3 p-3" style="background:#fffbeb">
                        <label class="form-label fw-semibold small mb-1">
                            <i class="fas fa-key text-warning me-1"></i>Special Access (Super Admin approval)
                        </label>
                        <div class="form-text mb-2">Tick to approve access for this user, in addition to their role.</div>
                        <div class="row g-2">
                            @foreach(\Database\Seeders\RolesAndPermissionsSeeder::SPECIAL_ACCESS as $perm => $label)
                            @php $viaRole = $user->hasPermissionTo($perm) && !in_array($perm, $direct); @endphp
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" name="special_access[]"
                                        value="{{ $perm }}" id="sa_{{ $loop->index }}"
                                        {{ in_array($perm, $direct) || $viaRole ? 'checked' : '' }} {{ $viaRole ? 'disabled' : '' }}>
                                    <label class="form-check-label small" for="sa_{{ $loop->index }}">
                                        {{ $label }} @if($viaRole)<span class="text-muted">(included in role)</span>@endif
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endrole

                    @if($user->id !== auth()->id())
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                                {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                    @endif

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update User</button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
