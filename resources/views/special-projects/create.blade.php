@extends('layouts.app')
@section('title','New Project')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('special-projects.index') }}">Special Projects</a></li>
            <li class="breadcrumb-item active">New Project</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Create Special Project</h4>
    </div>
</div>
@if($errors->any())
<div class="alert alert-danger mb-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<div class="row"><div class="col-lg-7">
<div class="card">
    <div class="card-header">Project Details</div>
    <div class="card-body">
        <form method="POST" action="{{ route('special-projects.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">Project Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title') }}" required placeholder="e.g. Solar Panel Installation">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Organization <span class="text-danger">*</span></label>
                    <select name="organization_type" class="form-select" required>
                        <option value="both"     {{ old('organization_type','both') === 'both'     ? 'selected':'' }}>Both</option>
                        <option value="masjid"   {{ old('organization_type') === 'masjid'   ? 'selected':'' }}>Masjid</option>
                        <option value="madrassa" {{ old('organization_type') === 'madrassa' ? 'selected':'' }}>Madrassa</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Status</label>
                    <select name="status" class="form-select">
                        <option value="active">Active</option>
                        <option value="paused">Paused</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label fw-semibold small">Target Amount <span class="text-muted fw-normal">(optional)</span></label>
                <div class="input-group">
                    <span class="input-group-text">Rs.</span>
                    <input type="number" name="target_amount" class="form-control"
                        value="{{ old('target_amount') }}" min="0" placeholder="0">
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', date('Y-m-d')) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">End Date <span class="text-muted fw-normal">(optional)</span></label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
                </div>
            </div>
            <div class="mb-4 mt-3">
                <label class="form-label fw-semibold small">Description</label>
                <textarea name="description" class="form-control" rows="3"
                    placeholder="What is this project for?">{{ old('description') }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success text-white"><i class="fas fa-save me-2"></i>Create Project</button>
                <a href="{{ route('special-projects.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
