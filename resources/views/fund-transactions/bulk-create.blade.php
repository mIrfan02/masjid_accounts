@extends('layouts.app')
@section('title', 'Bulk Welfare Entry — ' . ucfirst($orgType))
@section('content')
@php $isMasjid = $orgType === 'masjid'; @endphp

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('fund-transactions.funds-list', ['org' => $orgType]) }}">{{ ucfirst($orgType) }} Funds</a></li>
            <li class="breadcrumb-item active">Bulk Welfare Entry</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">
            <span class="badge {{ $isMasjid ? 'badge-masjid' : 'badge-madrassa' }} me-2 fs-6">
                <i class="fas fa-{{ $isMasjid ? 'mosque' : 'book-open' }} me-1"></i>{{ ucfirst($orgType) }}
            </span>
            Bulk Welfare Entry — {{ $year }}
        </h4>
        <p class="text-muted small mb-0">Enter welfare amounts for many members and months at once — useful for adding previous records.</p>
    </div>
    <a href="{{ route('fund-transactions.bulk-create', ['org' => $isMasjid ? 'madrassa' : 'masjid', 'year' => $year]) }}" class="btn btn-outline-secondary btn-sm">
        Switch to {{ $isMasjid ? 'Madrassa' : 'Masjid' }}
    </a>
</div>

{{-- Year / who to show --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="org" value="{{ $orgType }}">
            <div class="col-auto"><label class="form-label mb-0 fw-semibold small">Year</label></div>
            <div class="col-auto">
                @if(current_year_only())
                    <input type="text" class="form-control form-control-sm" style="width:90px" value="{{ $year }}" disabled>
                @else
                    <input type="number" name="year" class="form-control form-control-sm" style="width:90px" value="{{ $year }}" min="2000" max="2100">
                @endif
            </div>
            <div class="col-auto">
                <div class="form-check mb-0">
                    <input type="checkbox" class="form-check-input" name="all" value="1" id="show_all" {{ $showAll ? 'checked' : '' }}>
                    <label class="form-check-label small" for="show_all">Show all funders (not only Welfare Group)</label>
                </div>
            </div>
            <div class="col-auto"><button class="btn btn-sm btn-primary"><i class="fas fa-sync me-1"></i>Load</button></div>
        </form>
    </div>
</div>

<form method="POST" action="{{ route('fund-transactions.bulk-store') }}" id="bulkForm">
    @csrf
    <input type="hidden" name="organization_type" value="{{ $orgType }}">
    <input type="hidden" name="year" value="{{ $year }}">
    @if($showAll)<input type="hidden" name="all" value="1">@endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span><i class="fas fa-users me-2 text-muted"></i>{{ $showAll ? 'All active funders' : 'Welfare Group members' }} ({{ $persons->count() }})</span>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="input-group input-group-sm" style="width:auto">
                    <span class="input-group-text">Fill empty cells of</span>
                    <select id="fillMonth" class="form-select form-select-sm" style="width:auto">
                        @foreach(range(1,12) as $m)<option value="{{ $m }}" {{ $m == now()->month ? 'selected' : '' }}>{{ month_name($m, 'M') }}</option>@endforeach
                    </select>
                    <span class="input-group-text">with Rs.</span>
                    <input type="number" id="fillAmount" class="form-control form-control-sm" style="width:90px" min="1" placeholder="500">
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="fillBtn">Fill</button>
                </div>
                <select name="payment_method" class="form-select form-select-sm" style="width:auto" title="Received via">
                    @foreach(payment_methods() as $val => $label)
                        <option value="{{ $val }}" {{ $val === 'cash' ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-bordered mb-0 align-middle" style="min-width:1100px">
                <thead class="table-light">
                    <tr>
                        <th style="min-width:180px">Member</th>
                        @foreach(range(1,12) as $m)
                            <th class="text-center small" style="width:78px">{{ month_name($m, 'M') }}</th>
                        @endforeach
                        <th class="text-end small" style="width:90px">Row Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($persons as $p)
                    <tr>
                        <td class="small fw-semibold">
                            {{ $p->display_name }}
                            @if($p->is_secret)<i class="fas fa-user-secret text-muted ms-1" title="Secret donor"></i>@endif
                        </td>
                        @foreach(range(1,12) as $m)
                            @php $done = $existing[$p->id][$m] ?? null; @endphp
                            <td class="p-1 text-center {{ $done ? 'bg-success bg-opacity-10' : '' }}">
                                @if($done)
                                    @can('edit fund_transactions')
                                        <a href="{{ route('fund-transactions.edit', $done) }}" class="small text-success fw-semibold text-decoration-none" title="Already recorded — click to edit">
                                            {{ number_format($done->amount, 0) }}
                                        </a>
                                    @else
                                        <span class="small text-success fw-semibold" title="Already recorded">{{ number_format($done->amount, 0) }}</span>
                                    @endcan
                                @else
                                    <input type="number" name="amounts[{{ $p->id }}][{{ $m }}]" data-month="{{ $m }}"
                                        class="form-control form-control-sm text-end px-1 cell" min="0" step="1"
                                        value="{{ old("amounts.{$p->id}.{$m}") }}">
                                @endif
                            </td>
                        @endforeach
                        <td class="text-end small fw-semibold row-total">0</td>
                    </tr>
                    @empty
                    <tr><td colspan="14" class="text-center text-muted py-5">
                        No members found. Add funders to the <strong>Welfare Group</strong>, or tick "Show all funders".
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-body border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="small text-muted">
                <span class="badge bg-success bg-opacity-25 text-success">Green</span> = already recorded (one welfare donation per member per month).
                New total: <strong>Rs. <span id="grandTotal">0</span></strong>
            </span>
            <button type="submit" class="btn btn-success text-white px-4"><i class="fas fa-save me-2"></i>Save All</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    const cells = document.querySelectorAll('.cell');
    function recalc() {
        let grand = 0;
        document.querySelectorAll('#bulkForm tbody tr').forEach(tr => {
            let sum = 0;
            tr.querySelectorAll('.cell').forEach(c => sum += parseFloat(c.value) || 0);
            const out = tr.querySelector('.row-total');
            if (out) out.textContent = sum.toLocaleString();
            grand += sum;
        });
        document.getElementById('grandTotal').textContent = grand.toLocaleString();
    }
    cells.forEach(c => c.addEventListener('input', recalc));
    document.getElementById('fillBtn').addEventListener('click', () => {
        const m = document.getElementById('fillMonth').value;
        const amt = document.getElementById('fillAmount').value;
        if (!amt) return;
        document.querySelectorAll('.cell[data-month="' + m + '"]').forEach(c => { if (!c.value) c.value = amt; });
        recalc();
    });
    document.getElementById('bulkForm').addEventListener('submit', e => {
        const total = document.getElementById('grandTotal').textContent;
        if (total === '0') { e.preventDefault(); alert('Please enter at least one amount.'); return; }
        if (!confirm('Save Rs. ' + total + ' of welfare donations?')) { e.preventDefault(); return; }
        // Only send filled cells (keeps the request small for long member lists)
        cells.forEach(c => { if (!c.value) c.disabled = true; });
    });
    recalc();
})();
</script>
@endpush
