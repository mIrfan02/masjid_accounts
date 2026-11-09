@extends('layouts.app')
@section('title','Edit Mehfil Event')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('mehfils.index') }}">Mehfil Events</a></li>
            <li class="breadcrumb-item"><a href="{{ route('mehfils.show', $mehfil) }}">{{ $mehfil->title }}</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Edit Event</h4>
    </div>
</div>
@if($errors->any())
<div class="alert alert-danger mb-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<div class="row"><div class="col-lg-6">
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('mehfils.update', $mehfil) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold small">Event Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $mehfil->title) }}" required>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Organization</label>
                    <select name="organization_type" class="form-select">
                        <option value="both"     {{ old('organization_type',$mehfil->organization_type) === 'both'     ? 'selected':'' }}>Both</option>
                        <option value="masjid"   {{ old('organization_type',$mehfil->organization_type) === 'masjid'   ? 'selected':'' }}>Masjid</option>
                        <option value="madrassa" {{ old('organization_type',$mehfil->organization_type) === 'madrassa' ? 'selected':'' }}>Madrassa</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Event Date</label>
                    <input type="date" name="event_date" class="form-control"
                        value="{{ old('event_date', $mehfil->event_date->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label fw-semibold small">Location</label>
                <input type="text" name="location" class="form-control" value="{{ old('location', $mehfil->location) }}">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $mehfil->description) }}</textarea>
            </div>
            <div class="mb-4">
                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                        {{ old('is_active', $mehfil->is_active) ? 'checked':'' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update</button>
                <a href="{{ route('mehfils.show', $mehfil) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
