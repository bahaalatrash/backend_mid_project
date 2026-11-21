<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Booking Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 sm:p-8 text-gray-900 dark:text-gray-100">

                <!-- Header / Title Section -->
                <div class="d-flex justify-content-between align-items-center pb-4 mb-4 border-bottom">
                    <div>
                        <h3 class="fw-bold m-0 text-primary">Booking #{{ $booking->id }}</h3>
                        <p class="text-muted small m-0 mt-1">Detailed information about this reservation</p>
                    </div>
                    <div>
                        <!-- Status Badge with Dynamic Color -->
                        @php
                            $statusBadge = match (strtolower($booking->status)) {
                                'confirmed', 'accepted' => 'bg-success',
                                'rejected', 'canceled' => 'bg-danger',
                                'pending' => 'bg-warning text-dark',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <span class="badge {{ $statusBadge }} text-uppercase px-3 py-2 fs-6">
                            {{ $booking->status }}
                        </span>
                    </div>
                </div>

                <!-- Details Grid Information -->
                <div class="row g-4">

                    <!-- Customer Name -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Customer Name</span>
                            <span class="fs-5 fw-bold text-dark dark:text-light">{{ $booking->customer->user->name }}</span>
                        </div>
                    </div>

                    <!-- Space Name -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Space</span>
                            <span class="fs-5 fw-bold text-dark dark:text-light">{{ $booking->space->name }}</span>
                        </div>
                    </div>

                    <!-- Booking Date -->
                    <div class="col-md-4">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Booking Date</span>
                            <span class="fw-semibold">{{ $booking->booking_date }}</span>
                        </div>
                    </div>

                    <!-- Start Time -->
                    <div class="col-md-4">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Start Time</span>
                            <span class="fw-semibold text-info">{{ $booking->start_time }}</span>
                        </div>
                    </div>

                    <!-- End Time -->
                    <div class="col-md-4">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">End Time</span>
                            <span class="fw-semibold text-danger">{{ $booking->end_time }}</span>
                        </div>
                    </div>

                    <!-- People Number -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">People Number</span>
                            <span class="fs-5 fw-bold">{{ $booking->people_number }} Persons</span>
                        </div>
                    </div>

                    <!-- Total Price -->
                    <div class="col-md-6">
                        <div class="p-3 bg-light dark:bg-gray-900 rounded-3 border dark:border-gray-700 h-100">
                            <span class="d-block text-muted small fw-semibold text-uppercase mb-1">Total Price</span>
                            <span class="fs-5 fw-bold text-success">{{ $booking->total_price }}</span>
                        </div>
                    </div>

                </div>

                <!-- Back Button Footer -->
                <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <a href="{{ route('bookings.index') }}" class="btn btn-secondary px-4 py-2">
                        Back to Bookings
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
