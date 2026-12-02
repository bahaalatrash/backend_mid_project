@props(['align' => 'right', 'width' => '48', 'contentClasses' => ''])

@php
$alignmentClasses = match ($align) {
    'left' => 'is-left',
    'top' => 'is-left',
    default => 'is-right',
};

$width = match ($width) {
    '48' => '12rem',
    default => $width,
};
@endphp

<div class="bk-dropdown" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open"
            x-transition.opacity.duration.150ms
            class="bk-dropdown-panel {{ $alignmentClasses }}"
            style="display: none; min-width: {{ $width }};"
            @click="open = false">
        <div class="bk-dropdown-content {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
