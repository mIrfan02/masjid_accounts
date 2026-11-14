{{-- Shared staff form fields. Expects: $staff --}}
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold small">Full Name <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $staff->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold small">Phone Number</label>
        <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror"
            value="{{ old('phone_number', $staff->phone_number) }}" placeholder="03xx-xxxxxxx">
        @error('phone_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold small">Works For <span class="text-danger">*</span></label>
        <select name="organization_type" class="form-select @error('organization_type') is-invalid @enderror" required>
            @foreach(\App\Models\Staff::ORGANIZATIONS as $val => $label)
                <option value="{{ $val }}" {{ old('organization_type', $staff->organization_type) === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('organization_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold small">Designation</label>
        <input type="text" name="designation" class="form-control" list="designation_list"
            value="{{ old('designation', $staff->designation) }}" placeholder="e.g. Teacher, Imam, Cleaner">
        <datalist id="designation_list">
            @foreach(['Imam', 'Muezzin', 'Mudarris (Hifz)', 'Mualim (Dars-e-Nizami)', 'Teacher (School)', 'Qari', 'Cook', 'Cleaner', 'Guard', 'Accountant'] as $d)
                <option value="{{ $d }}">
            @endforeach
        </datalist>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold small">Monthly Salary (Rs.)</label>
        <div class="input-group">
            <span class="input-group-text">Rs.</span>
            <input type="number" name="monthly_salary" class="form-control @error('monthly_salary') is-invalid @enderror"
                value="{{ old('monthly_salary', $staff->monthly_salary) }}" min="0" step="1">
        </div>
        <div class="form-text">Pre-fills the amount when recording their salary expense.</div>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold small">Joining Date</label>
        <input type="date" name="joining_date" class="form-control"
            value="{{ old('joining_date', optional($staff->joining_date)->format('Y-m-d')) }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold small">Notes</label>
        <textarea name="notes" class="form-control" rows="2">{{ old('notes', $staff->notes) }}</textarea>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                {{ old('is_active', $staff->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
    </div>
</div>
