@extends('layouts.app')
@section('title','Add Mehfil Event')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('mehfils.index') }}">Mehfil Events</a></li>
            <li class="breadcrumb-item active">Add</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Add Mehfil Event</h4>
    </div>
</div>
@if($errors->any())
<div class="alert alert-danger mb-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<div class="row"><div class="col-lg-6">
<div class="card">
    <div class="card-header">Event Details</div>
    <div class="card-body">
        <form method="POST" action="{{ route('mehfils.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">Event Title <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                    value="{{ old('title') }}" required placeholder="e.g. Eid Mehfil 2026">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Organization <span class="text-danger">*</span></label>
                    <select name="organization_type" class="form-select @error('organization_type') is-invalid @enderror" required>
                        <option value="both"     {{ old('organization_type','both') === 'both'     ? 'selected':'' }}>Both</option>
                        <option value="masjid"   {{ old('organization_type') === 'masjid'   ? 'selected':'' }}>Masjid</option>
                        <option value="madrassa" {{ old('organization_type') === 'madrassa' ? 'selected':'' }}>Madrassa</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Event Date <span class="text-danger">*</span></label>
                    <input type="date" name="event_date" class="form-control @error('event_date') is-invalid @enderror"
                        value="{{ old('event_date', date('Y-m-d')) }}" required>
                    @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label fw-semibold small">Location</label>
                <input type="text" name="location" class="form-control" value="{{ old('location') }}" placeholder="e.g. Main Hall, Masjid">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold small">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Event details...">{{ old('description') }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success text-white"><i class="fas fa-save me-2"></i>Create Event</button>
                <a href="{{ route('mehfils.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
</div></div>
@endsection
