{{-- Secret funder toggle. Optional: $transaction (for edit) --}}
@php $isSecret = (bool) old('is_secret', $transaction->is_secret ?? false); @endphp
<div class="border rounded-3 p-3 mb-3" style="background:#f4f4f5">
    <div class="form-check form-switch mb-0">
        <input type="checkbox" class="form-check-input" name="is_secret" id="is_secret" value="1" {{ $isSecret ? 'checked' : '' }}>
        <label class="form-check-label fw-semibold" for="is_secret">
            <i class="fas fa-user-secret me-1"></i>Secret Funder
        </label>
        <div class="form-text">Donor wants to stay anonymous — only the nickname will be shown in lists and reports.</div>
    </div>
    <div id="secret_nickname_wrap" class="mt-2 {{ $isSecret ? '' : 'd-none' }}">
        <label class="form-label fw-semibold small">Nickname <span class="text-danger">*</span></label>
        <input type="text" name="secret_nickname" id="secret_nickname" maxlength="100"
            class="form-control @error('secret_nickname') is-invalid @enderror"
            value="{{ old('secret_nickname', $transaction->secret_nickname ?? '') }}" placeholder="e.g. A Well-wisher, Brother from Karachi">
        @error('secret_nickname')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

@once
@push('scripts')
<script>
document.getElementById('is_secret').addEventListener('change', function () {
    document.getElementById('secret_nickname_wrap').classList.toggle('d-none', !this.checked);
    document.getElementById('secret_nickname').required = this.checked;
});
document.getElementById('secret_nickname').required = document.getElementById('is_secret').checked;
</script>
@endpush
@endonce
