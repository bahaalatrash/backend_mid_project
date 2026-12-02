@props(['status'])

@php
    $label = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $key = strtolower($label);

    $variant = match (true) {
        in_array($key, ['confirmed', 'accepted', 'active', 'available', 'open']) => 'success',
        in_array($key, ['rejected', 'canceled', 'cancelled', 'inactive', 'closed']) => 'danger',
        in_array($key, ['pending', 'maintenance', 'busy']) => 'warning',
        default => 'secondary',
    };
@endphp

<span {{ $attributes->class(['bk-badge', 'bk-badge-' . $variant]) }}>{{ $label }}</span>
