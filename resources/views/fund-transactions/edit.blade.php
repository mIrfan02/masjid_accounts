@extends('layouts.app')
@section('title', 'Edit Transaction')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('fund-transactions.index') }}">Transactions</a></li>
            <li class="breadcrumb-item"><a href="{{ route('fund-transactions.show', $transaction) }}">#{{ $transaction->id }}</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Edit Transaction #{{ $transaction->id }}</h4>
        <span class="badge {{ $transaction->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }} mt-1">
            {{ ucfirst($transaction->organization_type) }}
        </span>
        <span class="badge bg-secondary ms-1">{{ $transaction->fund_type_label }}</span>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Edit Transaction Details</div>
            <div class="card-body">
                <form method="POST" action="{{ route('fund-transactions.update', $transaction) }}">
                    @csrf @method('PUT')

                    @php
                        $isMasjid = $transaction->organization_type === 'masjid';
                        $fundType = $transaction->fund_type;
                        $isBox = $fundType === 'box';
                        $isRamadan = $fundType === 'ramadan_zakat';
                    @endphp

                    @include('fund-transactions.partials.form', [
                        'organizationType' => $transaction->organization_type,
                        'fundType'         => $transaction->fund_type,
                        'showPersonField'  => !$isBox,
                        'showBoxField'     => $isBox,
                        'showStudentField' => false,
                        'showGroupField'   => !$isBox,
                        'showDonationType' => $isRamadan,
                    ])

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Transaction
                        </button>
                        <a href="{{ route('fund-transactions.show', $transaction) }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function() {
    $('.select2-person').select2({ theme: 'bootstrap-5', placeholder: '— Search by name —' });
    $('.select2-student').select2({ theme: 'bootstrap-5', placeholder: '— Select student —' });
});
</script>
@endpush
