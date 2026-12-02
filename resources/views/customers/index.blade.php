<x-app-layout>
    <x-slot name="header">{{ __('Customers') }}</x-slot>

    <div class="bk-card">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('All Customers') }}</h2>
                <p class="bk-card-sub">{{ __('Customers who can place bookings.') }}</p>
            </div>
            @if (Route::has('customers.create'))
                <a href="{{ route('customers.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Create Customer
                </a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table bk-table align-middle">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Address</th>
                        <th>Gender</th>
                        <th>Birth Date</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td class="cell-muted" scope="row">#{{ $customer->id }}</td>
                            <td class="cell-strong cell-nowrap">{{ $customer->user->name }}</td>
                            <td class="cell-muted cell-nowrap">{{ $customer->user->email }}</td>
                            <td class="cell-nowrap">{{ $customer->user->phone_number }}</td>
                            <td class="cell-nowrap">{{ $customer->user->address }}</td>
                            <td class="text-capitalize">{{ $customer->gender }}</td>
                            <td class="cell-nowrap">{{ $customer->birth_date }}</td>
                            <td class="col-actions">
                                <div class="bk-actions">
                                    <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-soft-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('customers.destroy', $customer->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this customer?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger">
                                            <i class="bi bi-trash3"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="bk-empty">
                                    <i class="bi bi-people"></i>
                                    No customers found.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
