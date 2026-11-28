{{-- Fund Transaction Form Partial --}}
{{-- Variables expected: $persons, $groups, $students, $boxLocations --}}
{{-- Optional: $transaction (for edit), $organizationType, $fundType, $showPersonField, $showBoxField, $showStudentField, $showGroupField, $showDonationType --}}

@php
    $orgType = $organizationType ?? old('organization_type', $transaction->organization_type ?? '');
    $fType = $fundType ?? old('fund_type', $transaction->fund_type ?? '');
    $showPerson = $showPersonField ?? true;
    $showBox = $showBoxField ?? false;
    $showStudent = $showStudentField ?? false;
    $showGroup = $showGroupField ?? true;
    $showDonation = $showDonationType ?? false;
@endphp

<input type="hidden" name="organization_type" value="{{ $orgType }}">
<input type="hidden" name="fund_type" value="{{ $fType }}">

@if($showPerson)
<div class="mb-3" id="person-field">
    <label class="form-label fw-semibold small">
        Funder / Person <span class="text-muted fw-normal">(optional)</span>
    </label>
    <select name="person_id" id="person_id" class="form-select select2-person @error('person_id') is-invalid @enderror">
        <option value="">— Search by name —</option>
        @foreach($persons as $p)
            <option value="{{ $p->id }}" {{ old('person_id', $transaction->person_id ?? '') == $p->id ? 'selected' : '' }}>
                {{ $p->display_label }}
            </option>
        @endforeach
    </select>
    @error('person_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
{{-- Unregistered donor (used only when no person is selected above) --}}
<div class="row g-2 mb-3">
    <div class="col-md-7">
        <label class="form-label fw-semibold small">Donor Name <span class="text-muted fw-normal">(if not registered)</span></label>
        <input type="text" name="manual_donor_name" maxlength="150" class="form-control @error('manual_donor_name') is-invalid @enderror"
            value="{{ old('manual_donor_name', $transaction->manual_donor_name ?? '') }}" placeholder="Name of the donor">
        @error('manual_donor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-5">
        <label class="form-label fw-semibold small">Phone <span class="text-muted fw-normal">(optional)</span></label>
        <input type="text" name="manual_donor_phone" maxlength="30" class="form-control @error('manual_donor_phone') is-invalid @enderror"
            value="{{ old('manual_donor_phone', $transaction->manual_donor_phone ?? '') }}" placeholder="03xx xxxxxxx">
        @error('manual_donor_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
@include('fund-transactions.partials.secret-funder')
@endif

@if($showGroup)
<div class="mb-3">
    <label class="form-label fw-semibold small">Group <span class="text-muted fw-normal">(optional)</span></label>
    <select name="group_id" class="form-select @error('group_id') is-invalid @enderror">
        <option value="">— No Group —</option>
        @foreach($groups as $g)
            <option value="{{ $g->id }}" {{ old('group_id', $transaction->group_id ?? '') == $g->id ? 'selected' : '' }}>
                {{ $g->name }}
            </option>
        @endforeach
    </select>
    @error('group_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@endif

@if($showBox)
<div class="mb-3">
    <label class="form-label fw-semibold small">Box Location <span class="text-danger">*</span></label>
    <select name="box_location_id" class="form-select @error('box_location_id') is-invalid @enderror" required>
        <option value="">— Select Box —</option>
        @foreach($boxLocations as $box)
            <option value="{{ $box->id }}" {{ old('box_location_id', $transaction->box_location_id ?? '') == $box->id ? 'selected' : '' }}>
                {{ $box->box_name }} {{ $box->area ? "— {$box->area}" : '' }}
            </option>
        @endforeach
    </select>
    @error('box_location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@endif

@if($showStudent)
<div class="mb-3">
    <label class="form-label fw-semibold small">Student <span class="text-danger">*</span></label>
    <select name="student_id" id="student_id" class="form-select select2-student @error('student_id') is-invalid @enderror" required>
        <option value="">— Select Student —</option>
        @foreach($students as $s)
            <option value="{{ $s->id }}" {{ old('student_id', $transaction->student_id ?? '') == $s->id ? 'selected' : '' }}>
                {{ $s->student_name }} {{ $s->guardian_name ? "({$s->guardian_name})" : '' }}
            </option>
        @endforeach
    </select>
    @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@endif

@if($showDonation)
<div class="mb-3">
    <label class="form-label fw-semibold small">Donation Type <span class="text-muted fw-normal">(optional)</span></label>
    <select name="donation_type" class="form-select @error('donation_type') is-invalid @enderror">
        <option value="">— Select Type —</option>
        @foreach(['zakat' => 'Zakat', 'sadaqah' => 'Sadaqah', 'fitrana' => 'Fitrana', 'ramadan_donation' => 'Ramadan Donation', 'other' => 'Other'] as $val => $label)
            <option value="{{ $val }}" {{ old('donation_type', $transaction->donation_type ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    @error('donation_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@endif

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label fw-semibold small">Amount (Rs.) <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text">Rs.</span>
                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror"
                    value="{{ old('amount', $transaction->amount ?? '') }}" required min="1" step="1" placeholder="0">
            </div>
            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label fw-semibold small">Transaction Date <span class="text-danger">*</span></label>
            <input type="date" name="transaction_date" class="form-control @error('transaction_date') is-invalid @enderror"
                value="{{ old('transaction_date', optional($transaction->transaction_date ?? null)->format('Y-m-d') ?? date('Y-m-d')) }}" required>
            @error('transaction_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold small">Received Via <span class="text-danger">*</span></label>
    <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
        @foreach(payment_methods() as $val => $label)
            <option value="{{ $val }}" {{ old('payment_method', $transaction->payment_method ?? 'cash') === $val ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label fw-semibold small">Month <span class="text-danger">*</span></label>
            <select name="month" class="form-select @error('month') is-invalid @enderror" required>
                <option value="">— Select Month —</option>
                @foreach(range(1,12) as $m)
                    <option value="{{ $m }}" {{ old('month', $transaction->month ?? now()->month) == $m ? 'selected' : '' }}>
                        {{ month_name($m) }}
                    </option>
                @endforeach
            </select>
            @error('month')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label class="form-label fw-semibold small">Year <span class="text-danger">*</span></label>
            <input type="number" name="year" class="form-control @error('year') is-invalid @enderror"
                value="{{ old('year', $transaction->year ?? now()->year) }}" required min="2000" max="2100">
            @error('year')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold small">Notes <span class="text-muted fw-normal">(optional)</span></label>
    <textarea name="notes" class="form-control" rows="2" placeholder="Any additional notes">{{ old('notes', $transaction->notes ?? '') }}</textarea>
</div>
