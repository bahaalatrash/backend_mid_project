<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.header')
</head>

<body class="antialiased">
    <div class="bk-shell">
        @include('layouts.employeenav')

        <div class="bk-main">
            <!-- Top bar / Page heading -->
            <header class="bk-topbar">
                <button class="btn bk-menu-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#bkSidebar"
                    aria-controls="bkSidebar" aria-label="Toggle navigation">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="bk-topbar-title">
                    @isset($header)
                        {{ $header }}
                    @else
                        {{ config('app.name', 'BookingSystem') }}
                    @endisset
                </h1>
                <span class="bk-topbar-date"><i class="bi bi-calendar3 me-1"></i>{{ now()->format('D, M j, Y') }}</span>
            </header>

            <!-- Page Content -->
            <main class="bk-content">
                <x-flash-messages />

                {{ $slot }}
            </main>

            <footer class="bk-footer">
                &copy; {{ date('Y') }} {{ config('app.name', 'BookingSystem') }} &middot; Booking Management Dashboard
            </footer>
        </div>
    </div>

    @include('partials.footer')
</body>

</html>
