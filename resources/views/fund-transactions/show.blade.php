@extends('layouts.app')
@section('title', 'Transaction Detail')
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('fund-transactions.index') }}">Transactions</a></li>
            <li class="breadcrumb-item active">#{{ $transaction->id }}</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Transaction #{{ $transaction->id }}</h4>
        @if($transaction->is_voided)
            <span class="badge badge-inactive mt-1">Voided</span>
        @endif
    </div>
    <div class="d-flex gap-2">
        @if(!$transaction->is_voided && $transaction->whatsapp_url)
        <a href="{{ $transaction->whatsapp_url }}" target="_blank" rel="noopener" class="btn text-white" style="background:#25D366">
            <i class="fab fa-whatsapp me-1"></i>Send Receipt
        </a>
        @endif
        @if(!$transaction->is_voided)
        @can('edit fund_transactions')
        <a href="{{ route('fund-transactions.edit', $transaction) }}" class="btn btn-primary">
            <i class="fas fa-edit me-1"></i>Edit
        </a>
        @endcan
        @can('void fund_transactions')
        <form method="POST" action="{{ route('fund-transactions.void', $transaction) }}"
            onsubmit="return confirm('Are you sure you want to void this transaction? This cannot be undone.')">
            @csrf
            <button type="submit" class="btn btn-outline-danger"><i class="fas fa-ban me-1"></i>Void</button>
        </form>
        @endcan
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Transaction Details</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <th class="text-muted fw-normal small" style="width:40%">Organization</th>
                        <td>
                            <span class="badge {{ $transaction->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">
                                {{ ucfirst($transaction->organization_type) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal small">Fund Type</th>
                        <td class="fw-semibold">{{ $transaction->fund_type_label }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal small">Amount</th>
                        <td class="fw-bold text-success amount" style="font-size:1.1rem">Rs. {{ number_format($transaction->amount, 0) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal small">Received Via</th>
                        <td>{{ payment_method_label($transaction->payment_method) }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal small">Transaction Date</th>
                        <td>{{ $transaction->transaction_date->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal small">Month / Year</th>
                        <td>
                            {{ $transaction->month ? month_name($transaction->month) : '—' }}
                            {{ $transaction->year ? ' ' . $transaction->year : '' }}
                        </td>
                    </tr>
                    @if($transaction->donation_type)
                    <tr>
                        <th class="text-muted fw-normal small">Donation Type</th>
                        <td class="text-capitalize">{{ str_replace('_', ' ', $transaction->donation_type) }}</td>
                    </tr>
                    @endif
                    @if($transaction->notes)
                    <tr>
                        <th class="text-muted fw-normal small">Notes</th>
                        <td>{{ $transaction->notes }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th class="text-muted fw-normal small">Recorded By</th>
                        <td class="small">{{ optional($transaction->createdBy)->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted fw-normal small">Recorded At</th>
                        <td class="small">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Source / Contributor</div>
            <div class="card-body">
                @if($transaction->is_secret)
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-dark bg-opacity-10 d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                            <i class="fas fa-user-secret text-dark fa-lg"></i>
                        </div>
                        <div>
                            <p class="fw-bold mb-0">{{ $transaction->donor_name }}</p>
                            <span class="badge bg-dark">Secret Funder</span>
                        </div>
                    </div>
                @elseif($transaction->person)
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                            <i class="fas fa-user text-primary fa-lg"></i>
                        </div>
                        <div>
                            <p class="fw-bold mb-0">{{ $transaction->person->display_name }}</p>
                            <p class="text-muted small mb-0">{{ $transaction->person->phone_number ?? 'No phone' }}</p>
                            <a href="{{ route('persons.show', $transaction->person) }}" class="small">View Profile →</a>
                        </div>
                    </div>
                @elseif($transaction->manual_donor_name || $transaction->manual_donor_phone)
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                            <i class="fas fa-user text-success fa-lg"></i>
                        </div>
                        <div>
                            <p class="fw-bold mb-0">{{ $transaction->manual_donor_name ?: 'Unnamed donor' }}</p>
                            <p class="text-muted small mb-0">{{ $transaction->manual_donor_phone ?? 'No phone' }}</p>
                            <span class="badge bg-light text-dark border">Not registered</span>
                        </div>
                    </div>
                @elseif($transaction->boxLocation)
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                            <i class="fas fa-box text-warning fa-lg"></i>
                        </div>
                        <div>
                            <p class="fw-bold mb-0">{{ $transaction->boxLocation->box_name }}</p>
                            <p class="text-muted small mb-0">{{ $transaction->boxLocation->area ?? 'No area specified' }}</p>
                            <a href="{{ route('box-locations.show', $transaction->boxLocation) }}" class="small">View Box →</a>
                        </div>
                    </div>
                @elseif($transaction->student)
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-info bg-opacity-10 d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                            <i class="fas fa-user-graduate text-info fa-lg"></i>
                        </div>
                        <div>
                            <p class="fw-bold mb-0">{{ $transaction->student->student_name }}</p>
                            <p class="text-muted small mb-0">Guardian: {{ $transaction->student->guardian_name ?? '—' }}</p>
                            <a href="{{ route('students.show', $transaction->student) }}" class="small">View Student →</a>
                        </div>
                    </div>
                @else
                    <p class="text-muted mb-0">No linked source.</p>
                @endif

                @if($transaction->group)
                    <hr>
                    <p class="text-muted small mb-1">Group</p>
                    <a href="{{ route('groups.show', $transaction->group) }}" class="fw-semibold text-decoration-none">
                        <i class="fas fa-layer-group me-1"></i>{{ $transaction->group->name }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
