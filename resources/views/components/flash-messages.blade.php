@php
    $flashTypes = [
        'success' => 'bi-check-circle-fill',
        'error'   => 'bi-exclamation-octagon-fill',
        'warning' => 'bi-exclamation-triangle-fill',
        'info'    => 'bi-info-circle-fill',
    ];
@endphp

@foreach ($flashTypes as $type => $icon)
    @if (session($type))
        <div class="alert bk-alert bk-alert-{{ $type }} alert-dismissible fade show" role="alert">
            <i class="bi {{ $icon }}"></i>
            <div>{{ session($type) }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
@endforeach
