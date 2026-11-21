<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Space Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 sm:p-8 text-gray-900 dark:text-gray-100">

                <!-- Header / Title Section -->
                <div class="d-flex justify-content-between align-items-center pb-4 mb-4 border-bottom flex-wrap gap-3">
                    <div>
                        <h3 class="fw-bold m-0 text-primary">{{ $space->name }}</h3>
                        <p class="text-muted small m-0 mt-1">
                            Center: <span class="fw-semibold text-dark dark:text-light">{{ $space->center->name }}</span>
                        </p>
                    </div>
                    <div>
                        <!-- Status Badge with Dynamic Color -->
                        @php
                            $statusBadge = match (strtolower($space->status)) {
                                'active', 'available' => 'bg-success',
                                'inactive', 'maintenance', 'busy' => 'bg-danger',
                                'pending' => 'bg-warning text-dark',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <span class="badge {{ $statusBadge }} text-uppercase px-3 py-2 fs-6">
                            {{ $space->status }}
                        </span>
                    </div>
                </div>

                <!-- Description Box -->
                <div class="mb-4 p-4 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700">
                    <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Description</span>
                    <p class="mb-0 text-secondary dark:text-gray-300">{{ $space->description ?: 'No description available for this space.' }}</p>
                </div>

                <!-- Details Grid Information -->
                <div class="row g-4">

                    <!-- Type -->
                    <div class="col-md-4">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Type</span>
                            <span class="fs-6 fw-bold text-dark dark:text-light text-uppercase">{{ $space->type }}</span>
                        </div>
                    </div>

                    <!-- Maximum Capacity -->
                    <div class="col-md-4">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Maximum Capacity</span>
                            <span class="fs-6 fw-bold text-info">{{ $space->maximum_capacity }} Persons</span>
                        </div>
                    </div>

                    <!-- Hourly Price -->
                    <div class="col-md-4">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Hourly Price</span>
                            <span class="fs-6 fw-bold text-success">{{ $space->hourly_price }}</span>
                        </div>
                    </div>

                </div>

                <!-- Back Button Footer -->
                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <a href="{{ route('spaces.index') }}" class="btn btn-secondary px-4 py-2">
                        Back to Spaces
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
