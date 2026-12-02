<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.header')
</head>

<body class="bk-guest antialiased">
    <div class="bk-guest-wrap text-center">
        <span class="bk-brand-mark mb-3" style="width: 64px; height: 64px; border-radius: 18px;">
            <x-application-logo style="width: 36px; height: 36px;" />
        </span>

        <h1 class="bk-auth-title" style="font-size: 1.9rem;">{{ config('app.name', 'BookingSystem') }}</h1>
        <p class="bk-auth-sub mb-4" style="max-width: 440px;">
            Booking Management Dashboard. Manage centers, spaces, customers and bookings from one place.
        </p>

        @if (Route::has('login'))
            <div class="d-flex flex-wrap justify-content-center gap-2">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary px-4">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary px-4">
                        <i class="bi bi-box-arrow-in-right"></i> Log in
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-secondary px-4">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        @endif

        <p class="bk-guest-foot">&copy; {{ date('Y') }} {{ config('app.name', 'BookingSystem') }}</p>
    </div>

    @include('partials.footer')
</body>

</html>
