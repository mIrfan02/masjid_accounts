@extends('layouts.app')
@section('title', 'Madrassa — Ramadan / Zakat Fund')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0"><i class="fas fa-moon text-warning me-2"></i>Ramadan / Zakat Fund — Madrassa</h4>
        <p class="text-muted small mb-0">Record Ramadan, Zakat, or Fitra donation</p>
    </div>
    <a href="{{ route('fund-transactions.index', ['organization_type' => 'madrassa', 'fund_type' => 'ramadan_fund']) }}"
        class="btn btn-outline-secondary">
        <i class="fas fa-list me-1"></i>View All
    </a>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex align-items-center gap-2">
                <span class="badge badge-madrassa">Madrassa</span>
                <span>Ramadan / Zakat Entry</span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('fund-transactions.store') }}">
                    @csrf
                    @include('fund-transactions.partials.form', [
                        'organizationType' => 'madrassa',
                        'fundType'         => 'ramadan_zakat',
                        'showPersonField'  => true,
                        'showBoxField'     => false,
                        'showStudentField' => false,
                        'showGroupField'   => true,
                        'showDonationType' => true,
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
            <div class="card-header"><i class="fas fa-history me-2 text-muted"></i>Recent Ramadan / Zakat Entries</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Person</th>
                            <th>Type</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions ?? [] as $t)
                        <tr>
                            <td class="small text-muted">{{ $t->transaction_date->format('d M') }}</td>
                            <td class="small">{{ $t->donor_name }}{!! $t->is_secret ? ' <span class="badge bg-dark ms-1" title="Secret funder"><i class="fas fa-user-secret"></i></span>' : '' !!}</td>
                            <td class="small text-capitalize">{{ str_replace('_', ' ', $t->donation_type ?? '—') }}</td>
                            <td class="text-end amount small fw-semibold text-success">Rs. {{ number_format($t->amount, 0) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-3 small">No entries yet.</td></tr>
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
