<x-guest-layout>
    <h1 class="bk-auth-title">{{ __('Verify your email') }}</h1>
    <p class="bk-auth-sub">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="bk-alert bk-alert-success" role="status">
            <i class="bi bi-check-circle-fill"></i>
            <div>{{ __('A new verification link has been sent to the email address you provided during registration.') }}</div>
        </div>
    @endif

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="bk-link">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
