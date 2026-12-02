@props(['active' => false, 'icon' => null])

<a {{ $attributes->class(['bk-nav-link', 'active' => $active]) }} @if ($active) aria-current="page" @endif>
    @if ($icon)
        <i class="bi {{ $icon }}"></i>
    @endif
    <span>{{ $slot }}</span>
</a>
