@props(['counts', 'admin' => false])

@php
    $isSuperAdmin = auth()->user()?->type === 'superadmin';

    $pending   = (int) ($counts['pending_bookings'] ?? 0);
    $confirmed = (int) ($counts['confirmed_bookings'] ?? 0);
    $canceled  = (int) ($counts['canceled_bookings'] ?? 0);
    $rejected  = (int) ($counts['rejected_bookings'] ?? 0);
    $total     = $pending + $confirmed + $canceled + $rejected;

    $pct = fn ($n) => $total > 0 ? round($n / $total * 100, 1) : 0;

    $breakdown = [
        ['name' => 'Confirmed', 'value' => $confirmed, 'color' => '#16a34a'],
        ['name' => 'Pending',   'value' => $pending,   'color' => '#f59e0b'],
        ['name' => 'Canceled',  'value' => $canceled,  'color' => '#94a3b8'],
        ['name' => 'Rejected',  'value' => $rejected,  'color' => '#dc2626'],
    ];
@endphp

<!-- Welcome banner -->
<div class="bk-welcome">
    <div>
        <h2>{{ __('Welcome back') }}, {{ Auth::user()->name }}</h2>
        <p>{{ __('Here is what is happening across your centers and bookings today.') }}</p>
    </div>
    <a href="{{ route('bookings.filters', 'pending') }}" class="btn btn-light">
        <i class="bi bi-hourglass-split"></i> {{ __('Review pending bookings') }}
    </a>
</div>

<!-- Summary cards -->
<div class="row g-3 mb-4">
    @if ($isSuperAdmin)
        <x-stat-card title="Employees" :count="$counts['employees']" color="primary" icon="bi-person-badge"
            linkText="Manage employees" :linkUrl="route('employees.index')" />

        <x-stat-card title="Customers" :count="$counts['customers']" color="info" icon="bi-people"
            linkText="Manage customers" :linkUrl="route('customers.index')" />
    @endif

    <x-stat-card title="Centers" :count="$counts['centers']" color="primary" icon="bi-building"
        linkText="Manage centers" :linkUrl="route('centers.index')" />

    <x-stat-card title="Spaces" :count="$counts['spaces']" color="success" icon="bi-grid"
        linkText="Manage spaces" :linkUrl="route('spaces.index')" />

    <x-stat-card title="Pending Bookings" :count="$counts['pending_bookings']" color="warning" icon="bi-hourglass-split"
        linkText="Review pending requests" :linkUrl="route('bookings.filters', 'pending')" />

    <x-stat-card title="Confirmed Bookings" :count="$counts['confirmed_bookings']" color="success" icon="bi-check-circle"
        linkText="View confirmed bookings" :linkUrl="route('bookings.filters', 'confirmed')" />

    <x-stat-card title="Canceled Bookings" :count="$counts['canceled_bookings']" color="secondary" icon="bi-x-circle"
        linkText="View canceled bookings" :linkUrl="route('bookings.filters', 'cancelled')" />

    <x-stat-card title="Rejected Bookings" :count="$counts['rejected_bookings']" color="danger" icon="bi-slash-circle"
        linkText="View rejected bookings" :linkUrl="route('bookings.filters', 'rejected')" />
</div>

<div class="row g-3">
    <!-- Bookings breakdown -->
    <div class="{{ $admin ? 'col-lg-8' : 'col-12' }}">
        <div class="bk-card h-100 mb-0">
            <div class="bk-card-header">
                <div>
                    <h2 class="bk-card-title">{{ __('Bookings overview') }}</h2>
                    <p class="bk-card-sub">{{ __('Distribution of bookings by status') }}</p>
                </div>
                <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-secondary">
                    {{ __('All bookings') }} <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="bk-card-body">
                <div class="d-flex align-items-baseline gap-2 mb-3">
                    <span class="fs-2 fw-bold" style="color: var(--bk-ink);">{{ $total }}</span>
                    <span class="text-secondary">{{ __('total bookings') }}</span>
                </div>

                <div class="bk-progress" role="img" aria-label="Bookings by status">
                    @if ($total > 0)
                        @foreach ($breakdown as $item)
                            <span style="width: {{ $pct($item['value']) }}%; background: {{ $item['color'] }};"
                                title="{{ $item['name'] }}: {{ $item['value'] }}"></span>
                        @endforeach
                    @endif
                </div>

                <ul class="bk-legend">
                    @foreach ($breakdown as $item)
                        <li>
                            <span class="dot" style="background: {{ $item['color'] }};"></span>
                            <span class="name">{{ $item['name'] }}</span>
                            <span class="num">{{ $item['value'] }}</span>
                            <span class="pct">{{ $pct($item['value']) }}%</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    @if ($admin)
        <!-- Quick actions -->
        <div class="col-lg-4">
            <div class="bk-card h-100 mb-0">
                <div class="bk-card-header">
                    <div>
                        <h2 class="bk-card-title">{{ __('Quick actions') }}</h2>
                        <p class="bk-card-sub">{{ __('Jump straight into common tasks') }}</p>
                    </div>
                </div>
                <div class="bk-card-body">
                    <a href="{{ route('centers.create') }}" class="bk-quick">
                        <i class="bi bi-building-add"></i> {{ __('Create a center') }} <i class="bi bi-chevron-right"></i>
                    </a>
                    <a href="{{ route('spaces.create') }}" class="bk-quick">
                        <i class="bi bi-grid-3x3-gap"></i> {{ __('Create a space') }} <i class="bi bi-chevron-right"></i>
                    </a>
                    <a href="{{ route('bookings.index') }}" class="bk-quick">
                        <i class="bi bi-calendar-check"></i> {{ __('Manage bookings') }} <i class="bi bi-chevron-right"></i>
                    </a>
                    @if ($isSuperAdmin)
                        <a href="{{ route('employees.create') }}" class="bk-quick">
                            <i class="bi bi-person-plus"></i> {{ __('Create an employee') }} <i class="bi bi-chevron-right"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
