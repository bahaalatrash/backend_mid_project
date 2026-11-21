<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Centers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">

                <!-- Create Center Button -->
                <div class="d-flex justify-content-end mb-4">
                    <a href="{{ route('centers.create') }}"
                        class="btn btn-success font-bold py-2 px-4 rounded">
                        Create Center
                    </a>
                </div>

                <!-- Centers Table -->
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0 min-w-full divide-y divide-gray-200">
                        <thead class="table-light">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Id</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">City</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Country</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact Number</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($centers as $center)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap" scope="row">{{ $center->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap fw-semibold">{{ $center->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-muted">{{ $center->address }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $center->city }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $center->country }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-success">{{ $center->contact_number }}</td>
                                    <td class="px-6 py-4 text-muted text-truncate" style="max-width: 150px;" title="{{ $center->description }}">
                                        {{ $center->description }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <!-- Dynamic Status Badge -->
                                        @php
                                            $statusBadge = match (strtolower($center->status)) {
                                                'active', 'open' => 'bg-success',
                                                'inactive', 'closed', 'maintenance' => 'bg-danger',
                                                'pending' => 'bg-warning text-dark',
                                                default => 'bg-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $statusBadge }} text-uppercase px-2.5 py-1">
                                            {{ $center->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="d-inline-flex align-items-center gap-2 flex-wrap justify-content-center">

                                            <!-- Details Button -->
                                            <a href="{{ route('centers.show', $center->id) }}"
                                                class="btn btn-warning btn-sm text-white font-bold px-3 py-1.5 rounded">
                                                Details
                                            </a>

                                            <!-- Edit Button -->
                                            <a href="{{ route('centers.edit', $center->id) }}"
                                                class="btn btn-primary btn-sm font-bold px-3 py-1.5 rounded">
                                                Edit
                                            </a>

                                            <!-- Delete Form -->
                                            <form action="{{ route('centers.destroy', $center->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this center?');"
                                                style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-danger btn-sm font-bold px-3 py-1.5 rounded">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
