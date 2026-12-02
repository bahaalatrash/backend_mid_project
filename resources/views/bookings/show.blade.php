<x-app-layout>
    <x-slot name="header">{{ __('Booking Details') }}</x-slot>

    <x-error-summary />

    <div class="bk-narrow">
        <div class="bk-card">
            <div class="bk-hero">
                <div class="bk-hero-main">
                    <span class="bk-hero-icon"><i class="bi bi-calendar-check"></i></span>
                    <div>
                        <h2 class="bk-hero-title">Booking </h2>
                        <p class="bk-hero-sub">Detailed information about this reservation</p>
                    </div>
                </div>
                <div class="bk-hero-side">
                    <x-status-badge class="bk-badge-lg" :status="$booking->status" />

                    <!-- Status update -->
                    <form action="{{ route('bookings.updateStatus', $booking) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="btn-group" role="group" aria-label="Update status">
                            <button type="submit" name="status" value="confirmed" class="btn btn-soft-success">
                                <i class="bi bi-check-lg"></i> {{ __('Confirm') }}
                            </button>
                            <button type="submit" name="status" value="rejected" class="btn btn-soft-danger">
                                <i class="bi bi-x-lg"></i> {{ __('Reject') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bk-card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>Customer Name</dt><dd>{{ $booking->customer->user->name }}</dd></dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>Space</dt><dd>{{ $booking->space->name }}</dd></dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>Center</dt><dd>{{ $booking->space->center->name }}</dd></dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>Booking Date</dt><dd>{{ $booking->booking_date }}</dd></dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>Start Time</dt><dd>{{ $booking->start_time }}</dd></dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>End Time</dt><dd>{{ $booking->end_time }}</dd></dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>People Number</dt><dd>{{ $booking->people_number }} Persons</dd></dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>Total Price</dt><dd class="is-money">{{ $booking->total_price }}</dd></dl>
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Bookings
        </a>
    </div>
</x-app-layout>
