<x-app-layout>
    <x-slot name="header">{{ __('Edit Center') }}</x-slot>

    <div class="bk-card bk-narrow">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('Center Information') }}</h2>
                <p class="bk-card-sub">{{ __('Update the details of') }} {{ $center->name }}.</p>
            </div>
        </div>

        <form action="{{ route('centers.update', $center->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bk-card-body">
                <div class="row g-3">
                    <x-form-input name="name" label="Name" :value="$center->name" />
                    <x-form-input name="contact_number" label="Contact Number" :value="$center->contact_number" />
                    <x-form-input name="description" label="Description" col="col-12" :value="$center->description" />
                    <x-form-input name="address" label="Address" col="col-12" :value="$center->address" />
                    <x-form-input name="city" label="City" :value="$center->city" />
                    <x-form-input name="country" label="Country" :value="$center->country" />
                    <x-form-input name="latitude" label="Latitude" :value="$center->latitude" />
                    <x-form-input name="longitude" label="Longitude" :value="$center->longitude" />
                    <x-form-radios name="status" label="Status" :selected="$center->status"
                        :options="['active' => 'Active', 'inactive' => 'InActive']" />
                </div>
            </div>

            <div class="bk-form-actions">
                <a href="{{ route('centers.index') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
