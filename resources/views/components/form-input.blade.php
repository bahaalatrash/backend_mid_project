@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'col' => 'col-md-6',
    'id' => null,
])

@php
    $id = $id ?? $name;
    $fieldValue = $type === 'password' ? null : old($name, $value);
@endphp

<div class="{{ $col }}">
    <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}"
        @if ($fieldValue !== null) value="{{ $fieldValue }}" @endif
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($name)]) }}>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
