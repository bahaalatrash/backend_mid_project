<x-app-layout>
    <x-slot name="header">{{ __('Create Center') }}</x-slot>

    <div class="bk-card bk-narrow">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('Center Information') }}</h2>
                <p class="bk-card-sub">{{ __('Fill in the details below to add a new center.') }}</p>
            </div>
        </div>

        <form action="{{ route('centers.store') }}" method="POST">
            @csrf

            <div class="bk-card-body">
                <div class="row g-3">
                    <x-form-input name="name" label="Name" />
                    <x-form-input name="contact_number" label="Contact Number" />
                    <x-form-input name="description" label="Description" col="col-12" />
                    <x-form-input name="address" label="Address" col="col-12" />
                    <x-form-input name="city" label="City" />
                    <x-form-input name="country" label="Country" />
                    <x-form-input name="latitude" label="Latitude" />
                    <x-form-input name="longitude" label="Longitude" />
                    <x-form-radios name="status" label="Status" selected="active"
                        :options="['active' => 'Active', 'inactive' => 'InActive']" />
                </div>
            </div>

            <div class="bk-form-actions">
                <a href="{{ route('centers.index') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> Create</button>
            </div>
        </form>
    </div>
</x-app-layout>
