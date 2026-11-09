@extends('layouts.app')
@section('title', 'Add Student')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Students</a></li>
            <li class="breadcrumb-item active">Add Student</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Add New Student</h4>
    </div>
</div>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Student Information</div>
            <div class="card-body">
                <form method="POST" action="{{ route('students.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Student Name <span class="text-danger">*</span></label>
                                <input type="text" name="student_name" class="form-control @error('student_name') is-invalid @enderror"
                                    value="{{ old('student_name') }}" required placeholder="Full name">
                                @error('student_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Guardian Name</label>
                                <input type="text" name="guardian_name" class="form-control" value="{{ old('guardian_name') }}" placeholder="Father/Guardian">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Guardian Phone <span class="text-muted fw-normal"><i class="fab fa-whatsapp text-success"></i> WhatsApp</span></label>
                                <input type="text" name="guardian_phone" class="form-control @error('guardian_phone') is-invalid @enderror" value="{{ old('guardian_phone') }}" placeholder="03001234567">
                                @error('guardian_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Monthly Fee (Rs.) <span class="text-danger">*</span></label>
                                <input type="number" name="monthly_fee" class="form-control @error('monthly_fee') is-invalid @enderror"
                                    value="{{ old('monthly_fee', 0) }}" required min="0" step="1">
                                @error('monthly_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Fee Discount (Rs.) <span class="text-muted fw-normal">(per month)</span></label>
                                <input type="number" name="fee_discount" class="form-control @error('fee_discount') is-invalid @enderror"
                                    value="{{ old('fee_discount', 0) }}" min="0" step="1">
                                @error('fee_discount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Pre-filled as the discount when recording this student's monthly fee.</div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Date of Admission</label>
                                <input type="date" name="admission_date" class="form-control" value="{{ old('admission_date', date('Y-m-d')) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">Class / Level</label>
                                <input type="text" name="class_level" class="form-control" value="{{ old('class_level') }}" placeholder="e.g. Nazra, Hifz">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Home address">{{ old('address') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Any additional notes">{{ old('notes') }}</textarea>
                    </div>
                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success text-white">
                            <i class="fas fa-save me-2"></i>Save Student
                        </button>
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
