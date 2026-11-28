@extends('layouts.app')
@section('title', 'Add Funder')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('persons.index') }}">Funders</a></li>
            <li class="breadcrumb-item active">Add Funder</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Add New Funder</h4>
    </div>
</div>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Personal Information</div>
            <div class="card-body">
                <form method="POST" action="{{ route('persons.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                                    value="{{ old('full_name') }}" required placeholder="Muhammad Ali">
                                @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Phone Number</label>
                                <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number') }}" placeholder="03001234567">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Home address (optional)">{{ old('address') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Any notes about this person">{{ old('notes') }}</textarea>
                    </div>
                    @include('persons.partials.secret-donor')
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>

                    <hr>
                    <h6 class="fw-bold mb-3">Group Membership <span class="text-muted fw-normal small">(Optional)</span></h6>
                    @foreach($groups as $group)
                    <div class="border rounded-3 p-3 mb-2" id="group-row-{{ $group->id }}">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input group-check"
                                name="group_ids[]" value="{{ $group->id }}"
                                id="group_{{ $group->id }}"
                                data-target="joined-{{ $group->id }}"
                                {{ in_array($group->id, old('group_ids', [])) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="group_{{ $group->id }}">{{ $group->name }}</label>
                        </div>
                        <div class="mt-2 ms-4 d-none" id="joined-{{ $group->id }}">
                            <label class="form-label small">Joined Date</label>
                            <input type="date" name="joined_dates[{{ $group->id }}]" class="form-control form-control-sm" style="max-width:200px"
                                value="{{ old('joined_dates.' . $group->id, date('Y-m-d')) }}">
                        </div>
                    </div>
                    @endforeach

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success text-white">
                            <i class="fas fa-save me-2"></i>Save Funder
                        </button>
                        <a href="{{ route('persons.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('.group-check').forEach(checkbox => {
    const targetId = checkbox.dataset.target;
    const target = document.getElementById(targetId);
    checkbox.addEventListener('change', () => {
        target.classList.toggle('d-none', !checkbox.checked);
    });
    if (checkbox.checked) target.classList.remove('d-none');
});
</script>
@endpush
