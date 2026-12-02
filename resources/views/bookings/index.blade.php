<x-app-layout>
    <x-slot name="header">{{ __('Bookings') }}</x-slot>

    <x-error-summary />

    <div class="bk-card">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('All Bookings') }}</h2>
                <p class="bk-card-sub">{{ __('Review, confirm or reject booking requests.') }}</p>
            </div>

            <div class="bk-toolbar">
                <!-- Status filter -->
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-funnel"></i> Filter By Status
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @foreach ($statuses as $status)
                            <li>
                                <a class="dropdown-item is-capitalized {{ request()->url() === route('bookings.filters', $status->value) ? 'active' : '' }}"
                                    href="{{ route('bookings.filters', $status->value) }}">
                                    {{ $status->value }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Undo Filtering -->
                <a href="{{ route('bookings.index') }}" class="btn btn-link-muted">
                    <i class="bi bi-x-circle"></i> Undo Filtering
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table bk-table align-middle">
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Booking Date</th>
                        <th>People Number</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="cell-strong cell-nowrap">{{ $booking->customer->user->name }}</td>
                            <td class="cell-nowrap">{{ $booking->booking_date }}</td>
                            <td class="cell-nowrap">{{ $booking->people_number }}</td>
                            <td class="cell-money">{{ $booking->total_price }}</td>
                            <td><x-status-badge :status="$booking->status" /></td>
                            <td class="col-actions">
                                <div class="bk-actions">
                                    <!-- Status update -->
                                    <form action="{{ route('bookings.updateStatus', $booking) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="btn-group" role="group" aria-label="Update status">
                                            <button type="submit" name="status" value="confirmed"
                                                class="btn btn-sm btn-soft-success">
                                                <i class="bi bi-check-lg"></i> {{ __('Confirm') }}
                                            </button>
                                            <button type="submit" name="status" value="rejected"
                                                class="btn btn-sm btn-soft-danger">
                                                <i class="bi bi-x-lg"></i> {{ __('Reject') }}
                                            </button>
                                        </div>
                                    </form>

                                    <!-- Details -->
                                    <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-soft-primary">
                                        <i class="bi bi-eye"></i> Details
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="bk-empty">
                                    <i class="bi bi-calendar-x"></i>
                                    No bookings found.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($bookings->hasPages())
            <div class="bk-card-footer">{{ $bookings->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</x-app-layout>
