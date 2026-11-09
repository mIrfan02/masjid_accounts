@extends('layouts.app')
@section('title', 'Edit Staff')
@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
        <li class="breadcrumb-item"><a href="{{ route('staff.index') }}">Staff</a></li>
        <li class="breadcrumb-item"><a href="{{ route('staff.show', $staff) }}">{{ $staff->name }}</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol></nav>
    <h4 class="fw-bold mb-0">Edit Staff — {{ $staff->name }}</h4>
</div>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('staff.update', $staff) }}">
                    @csrf @method('PUT')
                    @include('staff._form')
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update</button>
                        <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
