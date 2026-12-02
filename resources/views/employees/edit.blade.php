<x-app-layout>
    <x-slot name="header">{{ __('Edit Employee') }}</x-slot>

    <div class="bk-card bk-narrow">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('Employee Information') }}</h2>
                <p class="bk-card-sub">{{ __('Update the details of') }} {{ $employee->user->name }}.</p>
            </div>
        </div>

        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="bk-card-body">
                <div class="row g-3">
                    <x-form-input name="name" label="Name" :value="$employee->user->name" />
                    <x-form-input name="email" label="Email" :value="$employee->user->email" />
                    <x-form-input name="phone" label="Phone Number" :value="$employee->user->phone_number" />
                    <x-form-input name="address" label="Address" :value="$employee->user->address" />
                    <x-form-input name="job_title" label="Job Title" col="col-12" :value="$employee->job_title" />
                </div>
            </div>

            <div class="bk-form-actions">
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
                <button class="btn btn-primary" type="submit"><i class="bi bi-check2-circle"></i> Update</button>
            </div>
        </form>
    </div>
</x-app-layout>
