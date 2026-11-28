@extends('layouts.app')
@section('title', 'Add ' . ucfirst($orgType) . ' Transaction')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <nav aria-label="breadcrumb"><ol class="breadcrumb mb-1">
            <li class="breadcrumb-item">
                <a href="{{ route('fund-transactions.funds-list', ['org' => $orgType]) }}">
                    {{ ucfirst($orgType) }} Funds
                </a>
            </li>
            <li class="breadcrumb-item active">Add Transaction</li>
        </ol></nav>
        <h4 class="fw-bold mb-0">
            <span class="badge {{ $orgType === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }} me-2 fs-6">
                <i class="fas fa-{{ $orgType === 'masjid' ? 'mosque' : 'book-open' }} me-1"></i>{{ ucfirst($orgType) }}
            </span>
            Add Transaction
        </h4>
        <p class="text-muted small mb-0">Record a new {{ $orgType }} funding entry</p>
    </div>
    <a href="{{ route('fund-transactions.funds-list', ['org' => $orgType]) }}" class="btn btn-outline-secondary">
        <i class="fas fa-list me-1"></i>View {{ ucfirst($orgType) }} Funds
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center gap-2">
                    {{-- Locked org badge --}}
                    <span class="badge {{ $orgType === 'masjid' ? 'badge-masjid' : 'badge-madrassa' }} px-3 py-2">
                        <i class="fas fa-{{ $orgType === 'masjid' ? 'mosque' : 'book-open' }} me-1"></i>
                        {{ ucfirst($orgType) }}
                    </span>
                    <span class="text-muted small">
                        <i class="fas fa-lock me-1"></i>Organization is fixed for this session.
                        @if($orgType === 'masjid')
                            <a href="{{ route('fund-transactions.create-unified', ['org' => 'madrassa']) }}" class="ms-1">Switch to Madrassa</a>
                        @else
                            <a href="{{ route('fund-transactions.create-unified', ['org' => 'masjid']) }}" class="ms-1">Switch to Masjid</a>
                        @endif
                    </span>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('fund-transactions.store') }}" id="transactionForm">
                    @csrf
                    {{-- Hidden org type --}}
                    <input type="hidden" name="organization_type" value="{{ $orgType }}">

                    {{-- Fund Type --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Fund Type <span class="text-danger">*</span></label>
                        <select name="fund_type" id="fund_type"
                            class="form-select form-select-lg @error('fund_type') is-invalid @enderror" required>
                            <option value="">— Select Fund Type —</option>
                            @if($orgType === 'masjid')
                                <option value="friday"  {{ old('fund_type') === 'friday'  ? 'selected' : '' }}>🌙 Friday Fund</option>
                                <option value="welfare" {{ old('fund_type') === 'welfare' ? 'selected' : '' }}>🤝 Welfare Fund</option>
                                <option value="box"     {{ old('fund_type') === 'box'     ? 'selected' : '' }}>📦 Box Fund</option>
                                <option value="other"   {{ old('fund_type') === 'other'   ? 'selected' : '' }}>💰 Other Fund</option>
                            @else
                                <option value="welfare"      {{ old('fund_type') === 'welfare'      ? 'selected' : '' }}>🤝 Welfare Fund</option>
                                <option value="box"          {{ old('fund_type') === 'box'          ? 'selected' : '' }}>📦 Box Fund</option>
                                <option value="other"        {{ old('fund_type') === 'other'        ? 'selected' : '' }}>💰 Other Fund</option>
                                <option value="ramadan_zakat" {{ old('fund_type') === 'ramadan_zakat' ? 'selected' : '' }}>🌙 Ramadan / Zakat</option>
                            @endif
                        </select>
                        @error('fund_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Friday info banner --}}
                    <div id="friday_info" class="alert alert-info border-0 mb-3 d-none py-2">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Friday Fund:</strong> Just enter the Friday date and total amount collected from Jumu'ah. No individual names required.
                    </div>

                    {{-- Person field (hidden for friday & box) --}}
                    <div id="field_person" class="mb-3 d-none">
                        <label class="form-label fw-semibold small">
                            Funder / Person <span class="text-muted fw-normal">(optional)</span>
                        </label>
                        <select name="person_id" id="person_id" class="form-select">
                            <option value="">— Select person (optional) —</option>
                            @foreach($persons as $p)
                                <option value="{{ $p->id }}"
                                    data-welfare="{{ $p->activeGroups->where('name','Welfare Group')->count() > 0 ? '1' : '0' }}"
                                    data-secret="{{ $p->is_secret ? '1' : '0' }}"
                                    data-nickname="{{ $p->is_secret ? $p->secret_nickname : '' }}"
                                    {{ old('person_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->display_label }}{{ $p->is_secret ? ' 🔒' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <div id="person_help" class="form-text text-muted">
                            Leave blank if the donor's name is not known.
                            <a href="#" id="toggle_manual_donor" class="ms-1">Donor not registered? Type the name</a>
                        </div>

                        {{-- Unregistered donor: name + optional phone (for the WhatsApp receipt) --}}
                        @php $manual = old('manual_donor_name') || old('manual_donor_phone'); @endphp
                        <div id="manual_donor_wrap" class="border rounded-3 p-3 mt-2 {{ $manual ? '' : 'd-none' }}" style="background:#f0fdf4">
                            <div class="row g-2">
                                <div class="col-md-7">
                                    <label class="form-label fw-semibold small">Donor Name</label>
                                    <input type="text" name="manual_donor_name" id="manual_donor_name" maxlength="150"
                                        class="form-control @error('manual_donor_name') is-invalid @enderror"
                                        value="{{ old('manual_donor_name') }}" placeholder="Name of the donor">
                                    @error('manual_donor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold small">Phone <span class="text-muted fw-normal">(optional, for receipt)</span></label>
                                    <input type="text" name="manual_donor_phone" maxlength="30"
                                        class="form-control @error('manual_donor_phone') is-invalid @enderror"
                                        value="{{ old('manual_donor_phone') }}" placeholder="03xx xxxxxxx">
                                    @error('manual_donor_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="form-text">Use this for a one-time donor who is not in the funders list.</div>
                        </div>
                        <div id="secret_person_note" class="alert alert-dark py-1 px-2 small mt-2 d-none">
                            <i class="fas fa-user-secret me-1"></i>This is a secret donor — the donation is recorded under the nickname automatically.
                        </div>
                        <div id="other_fund_note" class="alert alert-warning py-1 px-2 small mt-1 d-none">
                            <i class="fas fa-info-circle me-1"></i>
                            Welfare Group members are hidden. For group members use <strong>Welfare Fund</strong>.
                        </div>
                        <div class="mt-3">
                            @include('fund-transactions.partials.secret-funder')
                        </div>
                    </div>

                    {{-- Group field --}}
                    <div id="field_group" class="mb-3 d-none">
                        <label class="form-label fw-semibold small">Group <span class="text-muted fw-normal">(optional)</span></label>
                        <select name="group_id" class="form-select">
                            <option value="">— No Group —</option>
                            @foreach($groups as $g)
                                <option value="{{ $g->id }}" {{ old('group_id') == $g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Box Location field --}}
                    <div id="field_box" class="mb-3 d-none">
                        <label class="form-label fw-semibold small">Box Location <span class="text-danger">*</span></label>
                        <select name="box_location_id" class="form-select @error('box_location_id') is-invalid @enderror">
                            <option value="">— Select Box —</option>
                            @foreach($boxLocations as $box)
                                <option value="{{ $box->id }}" {{ old('box_location_id') == $box->id ? 'selected' : '' }}>
                                    {{ $box->box_name }} — {{ $box->location_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('box_location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Ramadan donation type --}}
                    <div id="field_donation_type" class="mb-3 d-none">
                        <label class="form-label fw-semibold small">Donation Type <span class="text-muted fw-normal">(optional)</span></label>
                        <select name="donation_type" class="form-select">
                            <option value="">— Select Type —</option>
                            <option value="zakat"            {{ old('donation_type') === 'zakat'            ? 'selected' : '' }}>Zakat</option>
                            <option value="sadaqah"          {{ old('donation_type') === 'sadaqah'          ? 'selected' : '' }}>Sadaqah</option>
                            <option value="fitrana"          {{ old('donation_type') === 'fitrana'          ? 'selected' : '' }}>Fitrana</option>
                            <option value="ramadan_donation" {{ old('donation_type') === 'ramadan_donation' ? 'selected' : '' }}>Ramadan Donation</option>
                            <option value="other"            {{ old('donation_type') === 'other'            ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <hr class="my-3">

                    {{-- Amount + how it was received --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold small">Amount (Rs.) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text fw-bold">Rs.</span>
                                <input type="number" name="amount"
                                    class="form-control @error('amount') is-invalid @enderror"
                                    value="{{ old('amount') }}" required min="1" step="1"
                                    placeholder="Enter amount">
                            </div>
                            @error('amount')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small">Received Via <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select form-select-lg @error('payment_method') is-invalid @enderror" required>
                                @foreach(payment_methods() as $val => $label)
                                    <option value="{{ $val }}" {{ old('payment_method', 'cash') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    {{-- Date + Month + Year row --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold small">
                                Date <span class="text-muted fw-normal">(defaults to today)</span>
                            </label>
                            <input type="date" name="transaction_date" class="form-control"
                                value="{{ old('transaction_date', date('Y-m-d')) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Month</label>
                            <select name="month" class="form-select">
                                <option value="">— Select —</option>
                                @foreach(range(1,12) as $m)
                                    <option value="{{ $m }}" {{ old('month', now()->month) == $m ? 'selected' : '' }}>
                                        {{ month_name($m) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold small">Year</label>
                            <input type="number" name="year" class="form-control"
                                value="{{ old('year', now()->year) }}" min="2000" max="2100">
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Notes <span class="text-muted fw-normal">(optional)</span></label>
                        <input type="text" name="notes" class="form-control"
                            value="{{ old('notes') }}" placeholder="Any additional notes...">
                    </div>

                    {{-- DUAL ORG: Same person donating to both Masjid & Madrassa --}}
                    <div class="border rounded-3 p-3 mb-3 bg-light" id="dual_org_section">
                        <div class="form-check form-switch mb-0">
                            <input type="checkbox" class="form-check-input" name="also_donate_to_other"
                                id="also_donate_to_other" value="1" {{ old('also_donate_to_other') ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="also_donate_to_other">
                                <i class="fas fa-plus-circle text-success me-1"></i>
                                Same person is also donating to
                                <strong>{{ $orgType === 'masjid' ? 'Madrassa' : 'Masjid' }}</strong>
                            </label>
                            <div class="form-text">Record both donations at the same time for this person.</div>
                        </div>
                        <div id="other_org_fields" class="mt-3 {{ old('also_donate_to_other') ? '' : 'd-none' }}">
                            <div class="row g-2">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold small">
                                        {{ ucfirst($orgType === 'masjid' ? 'Madrassa' : 'Masjid') }} Fund Type
                                    </label>
                                    <select name="other_org_fund_type" class="form-select form-select-sm">
                                        @if($orgType === 'masjid')
                                            <option value="welfare">Welfare Fund</option>
                                            <option value="box">Box Fund</option>
                                            <option value="other">Other Fund</option>
                                            <option value="ramadan_zakat">Ramadan/Zakat</option>
                                        @else
                                            <option value="welfare">Welfare Fund</option>
                                            <option value="friday">Friday Fund</option>
                                            <option value="box">Box Fund</option>
                                            <option value="other">Other Fund</option>
                                        @endif
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold small">Amount (Rs.)</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rs.</span>
                                        <input type="number" name="other_org_amount" class="form-control"
                                            value="{{ old('other_org_amount') }}" min="1" placeholder="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold small">Notes</label>
                                    <input type="text" name="other_org_notes" class="form-control form-control-sm"
                                        value="{{ old('other_org_notes') }}" placeholder="Optional">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success text-white px-4 py-2">
                            <i class="fas fa-save me-2"></i>Save Transaction
                        </button>
                        <button type="reset" class="btn btn-outline-secondary">
                            <i class="fas fa-redo me-1"></i>Clear
                        </button>
                        <a href="{{ route('fund-transactions.funds-list', ['org' => $orgType]) }}"
                           class="btn btn-outline-secondary ms-auto">Cancel</a>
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
    // Use local data (no AJAX) so list appears immediately on open
    $('#person_id').select2({
        theme: 'bootstrap-5',
        placeholder: '— Select or type to search —',
        allowClear: true,
        width: '100%'
        // No ajax — uses the <option> tags already in the DOM
    });

    const fundTypeSelect = document.getElementById('fund_type');

    function updateFields(initial) {
        const fund = fundTypeSelect.value;
        const showPerson = fund !== 'friday' && fund !== 'box' && fund !== '';
        toggle('field_person',        showPerson);
        toggle('field_group',         fund === 'welfare' || fund === 'other' || fund === 'ramadan_zakat');
        toggle('field_box',           fund === 'box');
        toggle('field_donation_type', fund === 'ramadan_zakat');
        toggle('friday_info',         fund === 'friday');

        // Friday/box collections have no individual donor, so a secret nickname makes no sense there
        if (!showPerson) {
            $('#is_secret').prop('checked', false).trigger('change');
        }

        // For 'other' fund: hide welfare group members, show notice
        if (fund === 'other') {
            filterPersonsForOther(true);
        } else {
            filterPersonsForOther(false);
        }

        // Reset person selection when fund type changes (but keep it on first load, e.g. after a validation error)
        if (initial !== true) $('#person_id').val(null).trigger('change');
    }

    // Secret donor: set once on the person, applied automatically here
    function applyPersonSecret() {
        const opt = $('#person_id').find(':selected');
        const secret = opt.length && opt.data('secret') == 1;
        toggle('secret_person_note', secret);
        if (secret) {
            $('#is_secret').prop('checked', true).trigger('change').data('auto', true);
            $('#secret_nickname').val(opt.data('nickname') || '').prop('readonly', true);
        } else {
            if ($('#is_secret').data('auto')) {
                // Undo what was filled in automatically for the previously chosen secret person
                $('#is_secret').prop('checked', false).trigger('change').data('auto', false);
                $('#secret_nickname').val('');
            }
            $('#secret_nickname').prop('readonly', false);
        }
        if (opt.val()) {
            // A registered person was chosen: manual name is not needed
            $('#manual_donor_wrap').addClass('d-none').find('input').val('');
        }
    }
    $('#person_id').on('change', applyPersonSecret);

    $('#toggle_manual_donor').on('click', function (e) {
        e.preventDefault();
        $('#person_id').val(null).trigger('change');
        $('#manual_donor_wrap').removeClass('d-none');
        $('#manual_donor_name').trigger('focus');
    });

    function filterPersonsForOther(hideWelfare) {
        // Show/hide options based on welfare group membership
        $('#person_id option').each(function() {
            const isWelfare = $(this).data('welfare') === 1 || $(this).data('welfare') === '1';
            if (hideWelfare && isWelfare && $(this).val() !== '') {
                $(this).prop('disabled', true).hide();
            } else {
                $(this).prop('disabled', false).show();
            }
        });
        // Refresh select2 to reflect DOM changes
        $('#person_id').trigger('change.select2');
        toggle('other_fund_note', hideWelfare);
    }

    function toggle(id, show) {
        const el = document.getElementById(id);
        if (el) el.classList.toggle('d-none', !show);
    }

    fundTypeSelect.addEventListener('change', updateFields);
    updateFields(true);
    applyPersonSecret();

    document.getElementById('transactionForm').addEventListener('submit', function() {
        const d = this.querySelector('[name="transaction_date"]');
        if (!d.value) d.value = new Date().toISOString().split('T')[0];
    });

    // Dual org toggle
    const dualOrgCheckbox = document.getElementById('also_donate_to_other');
    if (dualOrgCheckbox) {
        dualOrgCheckbox.addEventListener('change', function() {
            document.getElementById('other_org_fields').classList.toggle('d-none', !this.checked);
        });
    }
});
</script>
@endpush
