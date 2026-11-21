<nav x-data="{ open: false }" class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background: linear-gradient(110deg,#172554,#3157d5);">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('dashboard') }}">
            <x-application-logo class="d-block" style="height:34px;width:auto;" />
            <span>{{ config('app.name', 'Laravel') }}</span>
        </a>
        <button class="navbar-toggler" type="button" @click="open = !open" :aria-expanded="open.toString()" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" :class="{ 'show': open }">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item"><a class="nav-link px-3 rounded" href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                <li class="nav-item"><a class="nav-link px-3 rounded" href="{{ route('users.index') }}">{{ __('Users') }}</a></li>
                <li class="nav-item"><a class="nav-link px-3 rounded" href="{{ route('employees.index') }}">{{ __('Employees') }}</a></li>
                <li class="nav-item"><a class="nav-link px-3 rounded" href="{{ route('customers.index') }}">{{ __('Customers') }}</a></li>
                <li class="nav-item"><a class="nav-link px-3 rounded" href="{{ route('centers.index') }}">{{ __('Centers') }}</a></li>
                <li class="nav-item"><a class="nav-link px-3 rounded" href="{{ route('spaces.index') }}">{{ __('Spaces') }}</a></li>
                <li class="nav-item"><a class="nav-link px-3 rounded" href="{{ route('bookings.index') }}">{{ __('Bookings') }}</a></li>
            </ul>
            <div class="dropdown">
                <button class="btn btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">{{ Auth::user()->name }}</button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">{{ __('Profile') }}</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">{{ __('Log Out') }}</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <style>.navbar .nav-link{color:rgba(255,255,255,.82)}.navbar .nav-link:hover,.navbar .nav-link:focus{color:#fff;background:rgba(255,255,255,.12)}.navbar .navbar-brand{color:#fff}.navbar .navbar-toggler{border-color:rgba(255,255,255,.35)}</style>
</nav>
