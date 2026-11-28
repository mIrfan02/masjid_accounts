{{-- Secret donor setting on the person (set once; every donation of this person is then recorded as secret). Optional: $person --}}
@php $isSecret = (bool) old('is_secret', $person->is_secret ?? false); @endphp
<div class="border rounded-3 p-3 mb-3" style="background:#f4f4f5">
    <div class="form-check form-switch mb-0">
        <input type="hidden" name="is_secret" value="0">
        <input type="checkbox" class="form-check-input" name="is_secret" id="person_is_secret" value="1" {{ $isSecret ? 'checked' : '' }}>
        <label class="form-check-label fw-semibold" for="person_is_secret">
            <i class="fas fa-user-secret me-1"></i>Secret Donor
        </label>
        <div class="form-text">
            Donor wants to stay anonymous. Set the nickname once here — every donation of this person is recorded as secret automatically,
            and staff without Super Admin approval only ever see the nickname.
        </div>
    </div>
    <div id="person_secret_nickname_wrap" class="mt-2 {{ $isSecret ? '' : 'd-none' }}">
        <label class="form-label fw-semibold small">Nickname <span class="text-danger">*</span></label>
        <input type="text" name="secret_nickname" id="person_secret_nickname" maxlength="100"
            class="form-control @error('secret_nickname') is-invalid @enderror"
            value="{{ old('secret_nickname', $person->secret_nickname ?? '') }}" placeholder="e.g. A Well-wisher, Brother from Karachi">
        @error('secret_nickname')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

@push('scripts')
<script>
(function () {
    const box = document.getElementById('person_is_secret');
    const nick = document.getElementById('person_secret_nickname');
    const sync = () => {
        document.getElementById('person_secret_nickname_wrap').classList.toggle('d-none', !box.checked);
        nick.required = box.checked;
    };
    box.addEventListener('change', sync);
    sync();
})();
</script>
@endpush
