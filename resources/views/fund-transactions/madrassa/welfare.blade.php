@extends('layouts.app')
@section('title', 'Madrassa — Welfare Fund')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="fas fa-hand-holding-heart text-success me-2"></i>Welfare Fund — Madrassa</h4>
        <p class="text-muted small mb-0">Record a madrassa welfare fund donation</p>
    </div>
    <a href="{{ route('fund-transactions.index', ['organization_type' => 'madrassa', 'fund_type' => 'welfare_fund']) }}"
        class="btn btn-outline-secondary">
        <i class="fas fa-list me-1"></i>View All
    </a>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <span class="badge badge-madrassa">Madrassa</span>
                <span>Welfare Fund Entry</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('fund-transactions.store') }}">
                    @csrf
                    @include('fund-transactions.partials.form', [
                        'organizationType' => 'madrassa',
                        'fundType'         => 'welfare',
                        'showPersonField'  => true,
                        'showBoxField'     => false,
                        'showStudentField' => false,
                        'showGroupField'   => true,
                        'showDonationType' => false,
                    ])
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success text-white">
                            <i class="fas fa-save me-2"></i>Save Entry
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="fas fa-history me-2 text-muted"></i>Recent Welfare Entries</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Date</th><th>Person</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse($recentTransactions ?? [] as $t)
                        <tr>
                            <td class="small text-muted">{{ $t->transaction_date->format('d M') }}</td>
                            <td class="small">{{ $t->donor_name }}{!! $t->is_secret ? ' <span class="badge bg-dark ms-1" title="Secret funder"><i class="fas fa-user-secret"></i></span>' : '' !!}</td>
                            <td class="text-end amount small fw-semibold text-success">Rs. {{ number_format($t->amount, 0) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-3 small">No entries yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function() {
    $('.select2-person').select2({ theme: 'bootstrap-5', placeholder: '— Search by name —' });
});
</script>
@endpush
