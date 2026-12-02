<x-app-layout>
    <x-slot name="header">{{ __('Edit Space') }}</x-slot>

    <div class="bk-card bk-narrow">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('Space Information') }}</h2>
                <p class="bk-card-sub">{{ __('Update the details of') }} {{ $space->name }}.</p>
            </div>
        </div>

        <form action="{{ route('spaces.update', $space->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bk-card-body">
                <div class="row g-3">
                    <x-form-input name="name" label="Name" :value="$space->name" />
                    <x-form-input name="type" label="Type" :value="$space->type" />
                    <x-form-input name="description" label="Description" col="col-12" :value="$space->description" />
                    <x-form-input name="maximum_capacity" label="Maximum Capacity" type="number" col="col-md-6"
                        :value="$space->maximum_capacity" />
                    <x-form-input name="hourly_price" label="Hourly Price" type="number" step="any" col="col-md-6"
                        :value="$space->hourly_price" />
                    <x-form-radios name="status" label="Status" :selected="$space->status"
                        :options="['available' => 'Available', 'maintenance' => 'Maintenance']" />
                </div>
            </div>

            <div class="bk-form-actions">
                <a href="{{ route('spaces.index') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
