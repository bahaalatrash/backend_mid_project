@props([
    'title',
    'count' => 0,
    'color' => 'primary',
    'icon' => null,
    'linkText' => null,
    'linkUrl' => null,
])

@php
    $allowed = ['primary', 'success', 'info', 'secondary', 'warning', 'danger'];
    $color = in_array($color, $allowed) ? $color : 'primary';
    $tag = $linkUrl ? 'a' : 'div';
@endphp

<div class="col-xl-3 col-md-4 col-sm-6">
    <{{ $tag }} @if ($linkUrl) href="{{ $linkUrl }}" @endif class="bk-stat bk-stat-{{ $color }}">
        <div class="bk-stat-top">
            <span class="bk-stat-label">{{ $title }}</span>
            @if ($icon)
                <span class="bk-stat-icon"><i class="bi {{ $icon }}"></i></span>
            @endif
        </div>

        <div class="bk-stat-value">{{ $count }}</div>

        @if ($linkText)
            <div class="bk-stat-link">{{ $linkText }} <i class="bi bi-arrow-right"></i></div>
        @endif
    </{{ $tag }}>
</div>
