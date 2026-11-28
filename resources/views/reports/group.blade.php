@extends('layouts.app')
@section('title', 'Group Report — ' . $group->name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('groups.index') }}">Groups</a></li>
            <li class="breadcrumb-item"><a href="{{ route('groups.show', $group) }}">{{ $group->name }}</a></li>
            <li class="breadcrumb-item active">Report</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Group Report — {{ $group->name }}</h4>
        <p class="text-muted small mb-0">{{ $year }}</p>
    </div>
    <a href="{{ route('reports.group.pdf', $group) . '?year=' . $year }}" class="btn btn-danger" target="_blank">
        <i class="fas fa-file-pdf me-2"></i>Download PDF
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label mb-0 small fw-semibold">Year</label></div>
            <div class="col-auto">
                <input type="number" name="year" class="form-control form-control-sm" style="width:90px" value="{{ $year }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>View</button>
            </div>
        </form>
    </div>
</div>

<!-- Group Totals -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <p class="text-muted small mb-1">Active Members</p>
                <h4 class="fw-bold text-primary mb-0">{{ $members->total() }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <p class="text-muted small mb-1">Masjid Funding {{ $year }}</p>
                <h4 class="fw-bold text-primary mb-0 amount">Rs. {{ number_format($masjidTotal, 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <p class="text-muted small mb-1">Madrassa Funding {{ $year }}</p>
                <h4 class="fw-bold mb-0 amount" style="color:#6b21a8">Rs. {{ number_format($madrassaTotal, 0) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-success">
            <div class="card-body text-center">
                <p class="text-muted small mb-1">Total {{ $year }}</p>
                <h4 class="fw-bold text-success mb-0 amount">Rs. {{ number_format($masjidTotal + $madrassaTotal, 0) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Member Contributions -->
<div class="card">
    <div class="card-header"><i class="fas fa-users me-2 text-muted"></i>Member Contributions — {{ $year }}</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Member Name</th>
                    <th>Joined</th>
                    <th class="text-end">Masjid</th>
                    <th class="text-end">Madrassa</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($memberContributions as $i => $mc)
                <tr>
                    <td class="text-muted small">{{ $members->firstItem() + $i }}</td>
                    <td>
                        <a href="{{ route('persons.show', $mc['membership']->person) }}" class="fw-semibold text-decoration-none small">
                            {{ $mc['membership']->person->display_name }}
                        </a>
                        <div class="text-muted" style="font-size:0.75rem">{{ $mc['membership']->person->phone_number }}</div>
                    </td>
                    <td class="small text-muted">{{ optional($mc['membership']->joined_date)->format('d M Y') }}</td>
                    <td class="text-end amount small">Rs. {{ number_format($mc['masjid'], 0) }}</td>
                    <td class="text-end amount small">Rs. {{ number_format($mc['madrassa'], 0) }}</td>
                    <td class="text-end amount fw-bold text-success">Rs. {{ number_format($mc['total'], 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No active members.</td></tr>
                @endforelse
            </tbody>
            @if(count($memberContributions))
            <tfoot class="table-light">
                <tr>
                    <td colspan="3" class="fw-bold text-end">Total</td>
                    <td class="text-end fw-bold amount text-primary">Rs. {{ number_format($masjidTotal, 0) }}</td>
                    <td class="text-end fw-bold amount" style="color:#6b21a8">Rs. {{ number_format($madrassaTotal, 0) }}</td>
                    <td class="text-end fw-bold amount text-success">Rs. {{ number_format($masjidTotal + $madrassaTotal, 0) }}</td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $members])
</div>
@endsection
