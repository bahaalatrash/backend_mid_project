@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'bk-alert bk-alert-success', 'role' => 'status']) }}>
        <i class="bi bi-check-circle-fill"></i>
        <div>{{ $status }}</div>
    </div>
@endif
