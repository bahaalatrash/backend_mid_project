@props([
    'name',
    'label',
    'options' => [],
    'selected' => null,
    'col' => 'col-12',
])

@php
    $current = old($name, $selected);
@endphp

<div class="{{ $col }}">
    <label class="form-label d-block">{{ $label }}</label>
    <div class="bk-radio-group">
        @foreach ($options as $optionValue => $optionLabel)
            <div class="form-check">
                <input class="form-check-input @error($name) is-invalid @enderror" type="radio" name="{{ $name }}"
                    id="{{ $name }}_{{ $optionValue }}" value="{{ $optionValue }}"
                    {{ (string) $current === (string) $optionValue ? 'checked' : '' }}>
                <label class="form-check-label" for="{{ $name }}_{{ $optionValue }}">{{ $optionLabel }}</label>
            </div>
        @endforeach
    </div>
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
