<x-app-layout>
    <x-slot name="header">{{ __('Create Customer') }}</x-slot>

    <div class="bk-card bk-narrow">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('Customer Information') }}</h2>
                <p class="bk-card-sub">{{ __('Fill in the details below to add a new customer.') }}</p>
            </div>
        </div>

        <form action="{{ route('customers.store') }}" method="POST">
            @csrf

            <div class="bk-card-body">
                <div class="row g-3">
                    <x-form-input name="name" label="Name" />
                    <x-form-input name="email" label="Email" />
                    <x-form-input name="password" label="Password" type="password" />
                    <x-form-input name="phone_number" label="Phone Number" />
                    <x-form-input name="address" label="Address" col="col-12" />
                    <x-form-input name="gender" label="Gender" />
                    <x-form-input name="birth_date" label="Birth Date" type="date" />
                </div>
            </div>

            <div class="bk-form-actions">
                @if (Route::has('customers.index'))
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
                @endif
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> Create</button>
            </div>
        </form>
    </div>
</x-app-layout>
