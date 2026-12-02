<!-- Sidebar navigation (administrators) -->
<aside id="bkSidebar" class="offcanvas offcanvas-start bk-sidebar" tabindex="-1" aria-label="Main navigation">
    <div class="bk-sidebar-top">
        <a href="{{ route('dashboard') }}" class="bk-brand">
            <span class="bk-brand-mark"><x-application-logo /></span>
            <span class="bk-brand-text">
                <strong>{{ config('app.name', 'BookingSystem') }}</strong>
                <small>Admin Console</small>
            </span>
        </a>
        <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas"
            data-bs-target="#bkSidebar" aria-label="Close"></button>
    </div>

    <nav class="bk-nav">
        <div class="bk-nav-label">{{ __('Overview') }}</div>
        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard*')" icon="bi-speedometer2">
            {{ __('Dashboard') }}
        </x-nav-link>

        <div class="bk-nav-label">{{ __('Management') }}</div>
        @if (auth()->user()?->type === 'superadmin')
            <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" icon="bi-people">
                {{ __('Users') }}
            </x-nav-link>
            {{-- <x-nav-link :href="route('employees.index')" :active="request()->routeIs('employees.*')" icon="bi-person-badge">
                {{ __('Employees') }}
            </x-nav-link>
            <x-nav-link :href="route('customers.index')" :active="request()->routeIs('customers.*')" icon="bi-person-lines-fill">
                {{ __('Customers') }}
            </x-nav-link> --}}
        @endif

        <x-nav-link :href="route('centers.index')" :active="request()->routeIs('centers.*')" icon="bi-building">
            {{ __('Centers') }}
        </x-nav-link>
        <x-nav-link :href="route('spaces.index')" :active="request()->routeIs('spaces.*')" icon="bi-grid">
            {{ __('Spaces') }}
        </x-nav-link>
        <x-nav-link :href="route('bookings.index')" :active="request()->routeIs('bookings.*')" icon="bi-calendar-check">
            {{ __('Bookings') }}
        </x-nav-link>
    </nav>

    <div class="bk-sidebar-footer">
        <div class="bk-user">
            <span class="bk-avatar">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
            <div class="bk-user-meta">
                <strong>{{ Auth::user()->name }}</strong>
                <small>{{ Auth::user()->type }}</small>
            </div>
        </div>
        <div class="bk-user-actions">
            <a href="{{ route('profile.edit') }}" class="bk-user-btn">
                <i class="bi bi-person-gear"></i> {{ __('Profile') }}
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bk-user-btn">
                    <i class="bi bi-box-arrow-right"></i> {{ __('Log Out') }}
                </button>
            </form>
        </div>
    </div>
</aside>
