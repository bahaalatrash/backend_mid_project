<x-guest-layout>
    <h1 class="bk-auth-title">{{ __('Confirm password') }}</h1>
    <p class="bk-auth-sub">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="vstack gap-3">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-100 py-2">
            {{ __('Confirm') }}
        </x-primary-button>
    </form>
</x-guest-layout>
