{{-- Permission checks run after login, so a 403 always has a logged-in user --}}
@extends('layouts.app')
@section('title', 'Access Denied')
@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-7 col-lg-5">
        <div class="card text-center">
            <div class="card-body p-5">
                <div class="mb-3"><i class="fas fa-lock fa-3x text-warning"></i></div>
                <h4 class="fw-bold">Access Denied</h4>
                <p class="text-muted mb-4">
                    You do not have permission to open this page.
                    If you need it, please ask the <strong>Super Admin</strong> to approve access for your account.
                </p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary"><i class="fas fa-home me-1"></i>Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>
@endsection
