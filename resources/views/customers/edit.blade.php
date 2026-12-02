<x-app-layout>
    <x-slot name="header">{{ __('Edit Customer') }}</x-slot>

    <div class="bk-card bk-narrow">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('Customer Information') }}</h2>
                <p class="bk-card-sub">{{ __('Update the details of') }} {{ $customer->user->name }}.</p>
            </div>
        </div>

        <form action="{{ route('customers.update', $customer) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bk-card-body">
                <div class="row g-3">
                    <x-form-input name="name" label="Name" :value="$customer->user->name" />
                    <x-form-input name="email" label="Email" :value="$customer->user->email" />
                    <x-form-input name="phone_number" label="Phone Number" :value="$customer->user->phone_number" />
                    <x-form-input name="address" label="Address" :value="$customer->user->address" />
                    <x-form-radios name="gender" label="Gender" :selected="$customer->gender"
                        :options="['male' => 'Male', 'female' => 'Female']" />
                </div>
            </div>

            <div class="bk-form-actions">
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
