<x-app-layout>
    <x-slot name="header">{{ __('Users') }}</x-slot>
    <x-error-summary />
    <div class="bk-card">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('All Users') }}</h2>
                <p class="bk-card-sub">{{ __('Employees and customers registered in the system.') }}</p>
            </div>

            <div class="bk-toolbar">
                <!-- Filter by type -->
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-funnel"></i> Filter By Type
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item {{ request()->url() === route('users.filter', 'employee') ? 'active' : '' }}"
                                href="{{ route('users.filter', 'employee') }}">
                                {{ __('Employee') }}
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ request()->url() === route('users.filter', 'customer') ? 'active' : '' }}"
                                href="{{ route('users.filter', 'customer') }}">
                                {{ __('Customer') }}
                            </a>
                        </li>
                    </ul>
                </div>

                <a href="{{ route('users.index') }}" class="btn btn-link-muted">
                    <i class="bi bi-x-circle"></i> Undo Filtering
                </a>

                <a href="{{ route('employees.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Create User-Employee
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table bk-table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Address</th>
                        <th>Type</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="cell-strong cell-nowrap">{{ $user->name }}</td>
                            <td class="cell-muted cell-nowrap">{{ $user->email }}</td>
                            <td class="cell-nowrap">{{ $user->phone_number }}</td>
                            <td class="cell-nowrap">{{ $user->address }}</td>
                            <td>
                                <span
                                    class="bk-badge {{ $user->type === 'employee' ? 'bk-badge-info' : 'bk-badge-secondary' }}">
                                    {{ $user->type }}
                                </span>
                            </td>
                            <td class="col-actions">
                                <div class="bk-actions">
                                    @if ($user->type !== 'superadmin')
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-soft-warning">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-soft-danger">
                                                <i class="bi bi-trash3"></i> Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="bk-empty">
                                    <i class="bi bi-people"></i>
                                    No users found.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="bk-card-footer">{{ $users->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</x-app-layout>
