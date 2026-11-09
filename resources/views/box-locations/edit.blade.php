@extends('layouts.app')
@section('title', 'Edit Box Location')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('box-locations.index') }}">Box Locations</a></li>
            <li class="breadcrumb-item"><a href="{{ route('box-locations.show', $boxLocation) }}">{{ $boxLocation->box_name }}</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Edit Box Location</h4>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible mb-3">
        <strong>Please fix the following:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Box Location Details</div>
            <div class="card-body">
                <form method="POST" action="{{ route('box-locations.update', $boxLocation) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Box Name <span class="text-danger">*</span></label>
                            <input type="text" name="box_name"
                                class="form-control @error('box_name') is-invalid @enderror"
                                value="{{ old('box_name', $boxLocation->box_name) }}" required>
                            @error('box_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Location Name <span class="text-danger">*</span></label>
                            <input type="text" name="location_name"
                                class="form-control @error('location_name') is-invalid @enderror"
                                value="{{ old('location_name', $boxLocation->location_name) }}" required>
                            @error('location_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Business / Shop Name <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" name="business_name" class="form-control"
                                value="{{ old('business_name', $boxLocation->business_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Contact Person <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" name="contact_person" class="form-control"
                                value="{{ old('contact_person', $boxLocation->contact_person) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Phone <span class="text-muted fw-normal">(optional)</span></label>
                            <input type="text" name="phone" class="form-control"
                                value="{{ old('phone', $boxLocation->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Organization <span class="text-danger">*</span></label>
                            <select name="organization_type"
                                class="form-select @error('organization_type') is-invalid @enderror" required>
                                <option value="">— Select —</option>
                                <option value="masjid"   {{ old('organization_type', $boxLocation->organization_type) === 'masjid'   ? 'selected' : '' }}>Masjid</option>
                                <option value="madrassa" {{ old('organization_type', $boxLocation->organization_type) === 'madrassa' ? 'selected' : '' }}>Madrassa</option>
                                <option value="both"     {{ old('organization_type', $boxLocation->organization_type) === 'both'     ? 'selected' : '' }}>Both</option>
                            </select>
                            @error('organization_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Address <span class="text-muted fw-normal">(optional)</span></label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $boxLocation->address) }}</textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input type="checkbox" class="form-check-input" name="is_active"
                                    id="is_active" value="1"
                                    {{ old('is_active', $boxLocation->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update
                        </button>
                        <a href="{{ route('box-locations.show', $boxLocation) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
