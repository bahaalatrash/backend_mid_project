<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Users') }}
        </h2>
    </x-slot>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div
                class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">

                <!-- Filter & Actions Bar -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                    <!-- Dropdown Filter -->
                    <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle px-3 py-2 text-sm font-medium" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Filter By Type
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('users.filter', 'employee') }}">
                                    {{ __('Employee') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('users.filter', 'customer') }}">
                                    {{ __('Customer') }}
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Undo Filtering & Create Button -->
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('users.index') }}" class="text-decoration-none text-muted fw-semibold">
                            Undo Filtering
                        </a>

                        <a href="{{ route('employees.create') }}" class="btn btn-success font-bold py-2 px-4 rounded">
                            Create User-Employee
                        </a>
                    </div>
                </div>

                <!-- Users Table -->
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
                                    Name</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Email</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Phone Number</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Address</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Type</th>
                                <th
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach ($users as $user)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap" scope="row">{{ $user->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap fw-semibold">{{ $user->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-muted">{{ $user->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $user->phone_number }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $user->address }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="badge {{ $user->type === 'employee' ? 'bg-info text-dark' : 'bg-secondary' }}">
                                            {{ $user->type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="d-inline-flex gap-2">
                                            <!-- Edit Button -->
                                            <a href="{{ route('users.edit', $user) }}"
                                                class="btn btn-warning btn-sm text-white font-bold px-3 py-1.5 rounded">
                                                Edit
                                            </a>

                                            <!-- Delete Form with Confirmation -->
                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this user?');"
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
