<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Center Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <!-- Main Center Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 sm:p-8 text-gray-900 dark:text-gray-100 mb-6">

                <!-- Header / Title Section -->
                <div class="d-flex justify-content-between align-items-center pb-4 mb-4 border-bottom flex-wrap gap-3">
                    <div>
                        <h3 class="fw-bold m-0 text-primary">{{ $center->name }}</h3>
                        <p class="text-muted small m-0 mt-1">
                            Location: <span class="fw-semibold text-dark dark:text-light">{{ $center->city }}, {{ $center->country }}</span>
                        </p>
                    </div>
                    <div>
                        <!-- Status Badge with Dynamic Color -->
                        @php
                            $statusBadge = match (strtolower($center->status)) {
                                'active', 'open' => 'bg-success',
                                'inactive', 'closed', 'maintenance' => 'bg-danger',
                                'pending' => 'bg-warning text-dark',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <span class="badge {{ $statusBadge }} text-uppercase px-3 py-2 fs-6">
                            {{ $center->status }}
                        </span>
                    </div>
                </div>

                <!-- Description Box -->
                <div class="mb-4 p-4 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700">
                    <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Description</span>
                    <p class="mb-0 text-secondary dark:text-gray-300">{{ $center->description ?: 'No description available for this center.' }}</p>
                </div>

                <!-- Details Grid Information -->
                <div class="row g-4">

                    <!-- Address -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Address</span>
                            <span class="fw-semibold text-dark dark:text-light">{{ $center->address }}</span>
                        </div>
                    </div>

                    <!-- Contact Number -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Contact Number</span>
                            <span class="fw-semibold text-success">{{ $center->contact_number }}</span>
                        </div>
                    </div>

                    <!-- City -->
                    <div class="col-md-4">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">City</span>
                            <span class="fw-semibold">{{ $center->city }}</span>
                        </div>
                    </div>

                    <!-- Country -->
                    <div class="col-md-4">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Country</span>
                            <span class="fw-semibold">{{ $center->country }}</span>
                        </div>
                    </div>

                    <!-- Spaces Count -->
                    <div class="col-md-4">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Total Spaces</span>
                            <span class="fw-bold text-info">
                                @if(is_iterable($center->spaces))
                                    {{ count($center->spaces) }} Spaces
                                @else
                                    {{ $center->spaces }}
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Latitude -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Latitude</span>
                            <span class="text-muted small font-monospace">{{ $center->latitude }}</span>
                        </div>
                    </div>

                    <!-- Longitude -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Longitude</span>
                            <span class="text-muted small font-monospace">{{ $center->longitude }}</span>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Associated Spaces Section (Table Card) -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 sm:p-8 text-gray-900 dark:text-gray-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold m-0 text-dark dark:text-light">Spaces in this Center</h4>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-4">Name</th>
                                <th class="py-3 px-4">Type</th>
                                <th class="py-3 px-4">Capacity</th>
                                <th class="py-3 px-4">Hourly Price</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($center->spaces as $space)
                                <tr>
                                    <td class="py-3 px-4 fw-semibold">{{ $space->name }}</td>
                                    <td class="py-3 px-4 text-uppercase">{{ $space->type }}</td>
                                    <td class="py-3 px-4">{{ $space->maximum_capacity }} Persons</td>
                                    <td class="py-3 px-4 text-success fw-bold">{{ $space->hourly_price }}</td>
                                    <td class="py-3 px-4">
                                        @php
                                            $spaceBadge = match (strtolower($space->status)) {
                                                'active', 'available' => 'bg-success',
                                                'inactive', 'maintenance', 'busy' => 'bg-danger',
                                                'pending' => 'bg-warning text-dark',
                                                default => 'bg-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $spaceBadge }} text-uppercase">
                                            {{ $space->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <a href="{{ route('spaces.show', $space->id) }}" class="btn btn-sm btn-warning text-white fw-bold px-3">
                                            Details
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        No spaces found for this center.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Back Button Footer -->
            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('centers.index') }}" class="btn btn-secondary px-4 py-2">
                    Back to Centers
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
