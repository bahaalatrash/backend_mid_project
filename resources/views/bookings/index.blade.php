<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Bookings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Error Alert -->
            {{-- @if (!empty($error))
                <div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm" role="alert">
                    {{ $error }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif --}}
            
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4 shadow-sm" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $errorMessage)
                            <li>{{ $errorMessage }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">

                <!-- Filter & Actions Header Bar -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                    <!-- Status Filter Dropdown -->
                    <div class="dropdown">
                        <button
                            class="btn btn-primary dropdown-toggle px-3 py-2 text-sm font-medium d-inline-flex align-items-center gap-1"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span>Filter By Status</span>
                        </button>
                        <ul class="dropdown-menu">
                            @foreach ($statuses as $status)
                                <li>
                                    <a class="dropdown-item" href="{{ route('bookings.filters', $status->value) }}">
                                        {{ $status->value }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Undo Filtering -->
                    <div>
                        <a href="{{ route('bookings.index') }}"
                            class="text-decoration-none text-muted fw-semibold hover:underline">
                            Undo Filtering
                        </a>
                    </div>
                </div>

                <!-- Bookings Table -->
                <div class="table-responsive">
                    <table
                        class="table table-hover table-striped align-middle mb-0 min-w-full divide-y divide-gray-200">
                        <thead class="table-light">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Id</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Customer Name</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Customer Id</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Booking Date</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Start Time</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    End Time</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    People Number</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total Price</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status</th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($bookings as $booking)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap" scope="row">{{ $booking->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap fw-semibold">
                                        {{ $booking->customer->user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-muted">{{ $booking->customer->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->booking_date }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->start_time }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->end_time }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">{{ $booking->people_number }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap fw-bold text-success">
                                        {{ $booking->total_price }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <!-- الألوان التلقائية بحسب الحالة -->
                                        @php
                                            $statusBadge = match (strtolower($booking->status)) {
                                                'confirmed', 'accepted' => 'bg-success',
                                                'rejected', 'canceled' => 'bg-danger',
                                                'pending' => 'bg-warning text-dark',
                                                default => 'bg-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $statusBadge }} text-uppercase px-2.5 py-1">
                                            {{ $booking->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div
                                            class="d-inline-flex align-items-center gap-2 flex-wrap justify-content-center">

                                            {{-- <!-- Status Update Dropdown (Inside Table Actions) -->
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Status
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        {{-- <a class="dropdown-item" href="{{ route('bookings.updateStatus', [$booking->id, 'confirmed']) }}">
                                                            {{ __('Confirm') }}
                                                        </a>


                                                           <form action="{{ route('bookings.updateStatus') }}">
                                                            <input>
                                                            <button></button>
                                                           </form>


                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('bookings.updateStatus', [$booking->id, 'rejected']) }}">
                                                            {{ __('Reject') }}
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div> --}}


                                            <!-- Status Update Dropdown (Inside Table Actions) -->
                                            <form action="{{ route('bookings.updateStatus', $booking) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')



                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-primary dropdown-toggle"
                                                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        Status
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <button type="submit" name="status" value="confirmed"
                                                                class="dropdown-item">
                                                                {{ __('Confirm') }}
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button type="submit" name="status" value="rejected"
                                                                class="dropdown-item">
                                                                {{ __('Reject') }}
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </form>



                                            <!-- Details Button -->
                                            <a href="{{ route('bookings.show', $booking->id) }}"
                                                class="btn btn-warning btn-sm text-white font-bold px-3 py-1.5 rounded">
                                                Details
                                            </a>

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
