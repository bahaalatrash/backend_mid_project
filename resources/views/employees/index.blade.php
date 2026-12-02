<x-app-layout>
    <x-slot name="header">{{ __('Employees') }}</x-slot>

    <div class="bk-card">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('All Employees') }}</h2>
                <p class="bk-card-sub">{{ __('Staff members who manage centers, spaces and bookings.') }}</p>
            </div>
            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Create Employee
            </a>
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
                        <th>Job Title</th>
                        <th>Hire Date</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td class="cell-muted" scope="row">#{{ $employee->id }}</td>
                            <td class="cell-strong cell-nowrap">{{ $employee->user->name }}</td>
                            <td class="cell-muted cell-nowrap">{{ $employee->user->email }}</td>
                            <td class="cell-nowrap">{{ $employee->user->phone_number }}</td>
                            <td class="cell-nowrap">{{ $employee->user->address }}</td>
                            <td class="cell-nowrap">{{ $employee->job_title }}</td>
                            <td class="cell-nowrap">{{ $employee->hire_date }}</td>
                            <td class="col-actions">
                                <div class="bk-actions">
                                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-soft-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this employee?');">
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
                                    <i class="bi bi-person-badge"></i>
                                    No employees found.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
