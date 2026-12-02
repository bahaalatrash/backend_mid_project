<x-guest-layout>
    <h1 class="bk-auth-title">{{ __('Forgot password?') }}</h1>
    <p class="bk-auth-sub">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </p>

    <!-- Session Status -->
    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="vstack gap-3">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-100 py-2">
            {{ __('Email Password Reset Link') }}
        </x-primary-button>

        @if (Route::has('login'))
            <p class="text-center mb-0">
                <a class="bk-link" href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> {{ __('Back to sign in') }}</a>
            </p>
        @endif
    </form>
</x-guest-layout>
