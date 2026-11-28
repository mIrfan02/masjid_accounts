@extends('layouts.app')
@section('title', 'Expense Detail')
@section('content')

<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="{{ route('expenses.index', ['org' => $expense->organization_type]) }}">{{ ucfirst($expense->organization_type) }} Expenses</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">Expense Detail</h4>
        @if($expense->is_voided)
            <span class="badge bg-secondary">Voided</span>
        @endif
    </div>
    <div class="d-flex gap-2">
        @if(!$expense->is_voided)
        @can('edit expenses')
        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-primary">
            <i class="fas fa-edit me-1"></i>Edit
        </a>
        @endcan
        @can('void expenses')
        <form method="POST" action="{{ route('expenses.void', $expense) }}"
            onsubmit="return confirm('Void this expense?')">
            @csrf
            <button type="submit" class="btn btn-outline-warning">
                <i class="fas fa-ban me-1"></i>Void
            </button>
        </form>
        @endcan
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header fw-semibold">Expense Information</div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted small" style="width:40%">Organization</td>
                        <td>
                            <span class="badge {{ $expense->organization_type === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }}">
                                {{ ucfirst($expense->organization_type) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Category</td>
                        <td class="fw-semibold">{{ $expense->category_label }}</td>
                    </tr>
                    @if($expense->subcategory_label)
                    <tr>
                        <td class="text-muted small">Subcategory</td>
                        <td>{{ $expense->subcategory_label }}</td>
                    </tr>
                    @endif
                    @if($expense->custom_description)
                    <tr>
                        <td class="text-muted small">Description</td>
                        <td>{{ $expense->custom_description }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="text-muted small">Amount</td>
                        <td class="fw-bold text-danger amount fs-5">Rs. {{ number_format($expense->amount, 0) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Expense Date</td>
                        <td>{{ $expense->expense_date->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Month / Year</td>
                        <td>{{ $expense->month_name }} {{ $expense->year }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Paid To</td>
                        <td>{{ $expense->paid_to ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Payment Method</td>
                        <td>{{ payment_method_label($expense->payment_method) }}</td>
                    </tr>
                    @if($expense->staff)
                    <tr>
                        <td class="text-muted small">Staff</td>
                        <td>
                            <a href="{{ route('staff.show', $expense->staff) }}">{{ $expense->staff->name }}</a>
                            @if($expense->staff->designation)<span class="text-muted small"> — {{ $expense->staff->designation }}</span>@endif
                        </td>
                    </tr>
                    @elseif($expense->person)
                    <tr>
                        <td class="text-muted small">Staff / Person</td>
                        <td>
                            <a href="{{ route('persons.show', $expense->person) }}">{{ $expense->person->display_name }}</a>
                        </td>
                    </tr>
                    @endif
                    @if($expense->salary_month_year)
                    <tr>
                        <td class="text-muted small">Salary Period</td>
                        <td>{{ $expense->salary_month_year }}</td>
                    </tr>
                    @endif
                    @if($expense->notes)
                    <tr>
                        <td class="text-muted small">Notes</td>
                        <td>{{ $expense->notes }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="text-muted small">Recorded By</td>
                        <td>{{ optional($expense->createdBy)->name ?? '—' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Recorded At</td>
                        <td class="small text-muted">{{ $expense->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-header fw-semibold">
                <i class="fas fa-paperclip me-2 text-muted"></i>Receipts & Attachments
                ({{ $expense->attachments->count() }})
            </div>
            <div class="card-body">
                @forelse($expense->attachments as $att)
                <div class="d-flex align-items-center gap-3 p-2 border rounded mb-2 bg-light">
                    @if($att->is_image)
                        <a href="{{ $att->url }}" target="_blank">
                            <img src="{{ $att->url }}" alt="{{ $att->original_name }}"
                                style="height:60px;width:80px;object-fit:cover;border-radius:4px">
                        </a>
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-white border rounded"
                             style="height:60px;width:80px;min-width:80px">
                            <i class="fas fa-file-pdf fa-2x text-danger"></i>
                        </div>
                    @endif
                    <div class="flex-grow-1 min-w-0">
                        <a href="{{ $att->url }}" target="_blank" class="fw-semibold small text-decoration-none d-block text-truncate">
                            {{ $att->original_name }}
                        </a>
                        <span class="text-muted" style="font-size:0.75rem">{{ $att->file_size_formatted }}</span>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ $att->url }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                        @if(!$expense->is_voided)
                        <form method="POST" action="{{ route('expenses.attachments.delete', $att) }}"
                            onsubmit="return confirm('Remove this attachment?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-muted small mb-0">No attachments uploaded.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
