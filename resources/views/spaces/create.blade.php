<x-app-layout>
    <x-slot name="header">{{ __('Create Space') }}</x-slot>

    <div class="bk-card bk-narrow">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('Space Information') }}</h2>
                <p class="bk-card-sub">{{ __('Fill in the details below to add a new space.') }}</p>
            </div>
        </div>

        <form action="{{ route('spaces.store') }}" method="POST">
            @csrf

            <div class="bk-card-body">
                <div class="row g-3">
                    <x-form-input name="name" label="Name" />
                    <x-form-input name="type" label="Type" />
                    <x-form-input name="description" label="Description" col="col-12" />
                    <x-form-input name="center_id" label="Center Id" type="number" col="col-md-4" />
                    <x-form-input name="maximum_capacity" label="Maximum Capacity" type="number" col="col-md-4" />
                    <x-form-input name="hourly_price" label="Hourly Price" type="number" step="any" col="col-md-4" />
                    <x-form-radios name="status" label="Status" selected="available"
                        :options="['available' => 'Available', 'maintenance' => 'Maintenance']" />
                </div>
            </div>

            <div class="bk-form-actions">
                <a href="{{ route('spaces.index') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> Create</button>
            </div>
        </form>
    </div>
</x-app-layout>
