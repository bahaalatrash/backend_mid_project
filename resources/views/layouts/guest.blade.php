<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.header')
</head>

<body class="bk-guest antialiased">
    <div class="bk-guest-wrap">
        <a href="/" class="bk-guest-brand">
            <span class="bk-brand-mark"><x-application-logo /></span>
            <span>{{ config('app.name', 'BookingSystem') }}</span>
        </a>

        <div class="bk-guest-card">
            {{ $slot }}
        </div>

        <p class="bk-guest-foot">&copy; {{ date('Y') }} {{ config('app.name', 'BookingSystem') }} &middot; Booking Management Dashboard</p>
    </div>

    @include('partials.footer')
</body>

</html>
