@extends('layouts.app')
@section('title', 'Students')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Students</h4>
        <p class="text-muted small mb-0">Manage madrassa students</p>
    </div>
    <a href="{{ route('students.create') }}" class="btn btn-success text-white">
        <i class="fas fa-user-plus me-2"></i>Add Student
    </a>
</div>

<div class="card">
    <div class="card-body border-bottom">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by name or guardian..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search me-1"></i>Search</button>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary ms-1">Clear</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Sr.</th>
                    <th>Student Name</th>
                    <th>Guardian</th>
                    <th>Phone</th>
                    <th>Monthly Fee</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                <tr>
                    <td class="text-muted small">{{ $students->firstItem() + $loop->index }}</td>
                    <td>
                        <a href="{{ route('students.show', $student) }}" class="fw-semibold text-decoration-none">{{ $student->student_name }}</a>
                    </td>
                    <td class="text-muted small">{{ $student->guardian_name ?? '—' }}</td>
                    <td class="text-muted small">{{ $student->guardian_phone ?? '—' }}</td>
                    <td class="amount small">Rs. {{ number_format($student->monthly_fee, 0) }}</td>
                    <td>
                        <span class="badge {{ $student->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $student->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            @can('edit students')
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            @can('create student_fees')
                            <a href="{{ route('student-fees.create', ['student_id' => $student->id]) }}" class="btn btn-sm btn-outline-success" title="Record Fee">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </a>
                            @endcan
                            @can('view fee_history')
                            <a href="{{ route('students.fee-history', $student) }}" class="btn btn-sm btn-outline-dark" title="Full fee record">
                                <i class="fas fa-history"></i>
                            </a>
                            @endcan
                            <form method="POST" action="{{ route('students.toggle-status', $student) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-warning" title="{{ $student->is_active ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas fa-{{ $student->is_active ? 'ban' : 'check-circle' }}"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">No students found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($students->hasPages())
    <div class="card-body border-top d-flex justify-content-between align-items-center">
        <p class="text-muted small mb-0">Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ $students->total() }}</p>
        {{ $students->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
