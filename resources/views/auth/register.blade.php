<x-guest-layout>
    <h1 class="bk-auth-title">{{ __('Create an account') }}</h1>
    <p class="bk-auth-sub">{{ __('Fill in your details to get started.') }}</p>

    <form method="POST" action="{{ route('register') }}" class="vstack gap-3">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- User Number -->
        <div>
            <x-input-label for="phone_number" :value="__('User Number')" />
            <x-text-input id="phone_number" type="text" name="phone_number" :value="old('phone_number')" required autocomplete="tel" />
            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
        </div>

        <!-- User Address -->
        <div>
            <x-input-label for="address" :value="__('User Address')" />
            <x-text-input id="address" type="text" name="address" :value="old('address')" required autocomplete="street-address" />
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <!-- Job Title -->
        <div>
            <x-input-label for="job_title" :value="__('Job Title')" />
            <x-text-input id="job_title" type="text" name="job_title" :value="old('job_title')" required autocomplete="organization-title" />
            <x-input-error :messages="$errors->get('job_title')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-100 py-2">
            {{ __('Register') }}
        </x-primary-button>

        <p class="text-center mb-0 text-secondary">
            <a class="bk-link" href="{{ route('login') }}">{{ __('Already registered?') }}</a>
        </p>
    </form>
</x-guest-layout>
