@props(['label', 'name', 'type' => 'text', 'value' => '', 'required' => false, 'help' => null])
<div class="mb-3">
    <label for="{{ $name }}" class="form-label fw-semibold small">
        {{ $label }} @if($required)<span class="text-danger">*</span>@endif
    </label>
    <input type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge(['class' => 'form-control' . ($errors->has($name) ? ' is-invalid' : '')]) }}>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @if($help)<div class="form-text">{{ $help }}</div>@endif
</div>
