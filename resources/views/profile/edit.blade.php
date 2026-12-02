<x-app-layout>
    <x-slot name="header">{{ __('Profile') }}</x-slot>

    <div class="bk-narrow">
        <div class="bk-card">
            <div class="bk-card-body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="bk-card">
            <div class="bk-card-body">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="bk-card bk-danger-zone">
            <div class="bk-card-body">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
