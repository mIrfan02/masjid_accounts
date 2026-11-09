@extends('layouts.app')
@section('title','Special Projects')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="fas fa-project-diagram text-primary me-2"></i>Special Projects</h4>
        <p class="text-muted small mb-0">Solar panels, construction, major works — track funding & expenses</p>
    </div>
    <a href="{{ route('special-projects.create') }}" class="btn btn-success text-white">
        <i class="fas fa-plus me-2"></i>New Project
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Search projects..." value="{{ request('search') }}">
            </div>
            <div class="col-auto">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="active"    {{ request('status') === 'active'    ? 'selected':'' }}>Active</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected':'' }}>Completed</option>
                    <option value="paused"    {{ request('status') === 'paused'    ? 'selected':'' }}>Paused</option>
                </select>
            </div>
            <div class="col-auto">
                <select name="org" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">All Orgs</option>
                    <option value="masjid"   {{ request('org') === 'masjid'   ? 'selected':'' }}>Masjid</option>
                    <option value="madrassa" {{ request('org') === 'madrassa' ? 'selected':'' }}>Madrassa</option>
                    <option value="both"     {{ request('org') === 'both'     ? 'selected':'' }}>Both</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
                <a href="{{ route('special-projects.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @forelse($projects as $project)
    @php
        $funded  = $project->total_funded  ?? 0;
        $spent   = $project->total_spent   ?? 0;
        $balance = $funded - $spent;
        $progress = $project->target_amount > 0 ? min(100, round(($funded / $project->target_amount) * 100)) : 0;
        $statusColors = ['active'=>'success','completed'=>'primary','paused'=>'warning'];
    @endphp
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h6 class="fw-bold mb-1">
                            <a href="{{ route('special-projects.show', $project) }}" class="text-decoration-none">
                                {{ $project->title }}
                            </a>
                        </h6>
                        <div class="d-flex gap-1 flex-wrap">
                            <span class="badge {{ $project->organization_type === 'masjid' ? 'badge-masjid' : ($project->organization_type === 'madrassa' ? 'badge-madrassa' : 'bg-light text-dark border') }}">
                                {{ ucfirst($project->organization_type) }}
                            </span>
                            <span class="badge bg-{{ $statusColors[$project->status] ?? 'secondary' }} bg-opacity-10 text-{{ $statusColors[$project->status] ?? 'secondary' }} border">
                                {{ ucfirst($project->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ route('special-projects.show', $project) }}" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a>
                        <a href="{{ route('special-projects.pdf', $project) }}" class="btn btn-sm btn-outline-danger" target="_blank"><i class="fas fa-file-pdf"></i></a>
                    </div>
                </div>

                @if($project->description)
                <p class="text-muted small mb-2">{{ Str::limit($project->description, 80) }}</p>
                @endif

                @if($project->target_amount)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Progress</span>
                        <span class="fw-semibold">{{ $progress }}%</span>
                    </div>
                    <div class="progress" style="height:8px">
                        <div class="progress-bar bg-success" style="width:{{ $progress }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-1" style="font-size:0.75rem">
                        <span class="text-success">Funded: Rs. {{ number_format($funded, 0) }}</span>
                        <span class="text-muted">Target: Rs. {{ number_format($project->target_amount, 0) }}</span>
                    </div>
                </div>
                @endif

                <div class="row g-2 text-center mt-1">
                    <div class="col-4">
                        <p class="text-muted mb-0" style="font-size:0.72rem">Funded</p>
                        <p class="fw-bold text-success amount mb-0 small">Rs. {{ number_format($funded, 0) }}</p>
                    </div>
                    <div class="col-4">
                        <p class="text-muted mb-0" style="font-size:0.72rem">Spent</p>
                        <p class="fw-bold text-danger amount mb-0 small">Rs. {{ number_format($spent, 0) }}</p>
                    </div>
                    <div class="col-4">
                        <p class="text-muted mb-0" style="font-size:0.72rem">Balance</p>
                        <p class="fw-bold amount mb-0 small {{ $balance >= 0 ? 'text-success':'text-danger' }}">
                            Rs. {{ number_format(abs($balance), 0) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card p-5 text-center text-muted">
            <i class="fas fa-project-diagram fa-3x mb-3 opacity-25"></i>
            <p>No projects yet. <a href="{{ route('special-projects.create') }}">Create one</a></p>
        </div>
    </div>
    @endforelse
</div>

@if($projects->hasPages())
<div class="mt-3 d-flex justify-content-between align-items-center">
    <p class="text-muted small mb-0">Showing {{ $projects->firstItem() }}–{{ $projects->lastItem() }} of {{ $projects->total() }}</p>
    {{ $projects->withQueryString()->links('pagination::bootstrap-5') }}
</div>
@endif
@endsection
