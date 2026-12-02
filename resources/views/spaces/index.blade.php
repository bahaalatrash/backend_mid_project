<x-app-layout>
    <x-slot name="header">{{ __('Spaces') }}</x-slot>
    <x-error-summary />
    <div class="bk-card">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('All Spaces') }}</h2>
                <p class="bk-card-sub">{{ __('Rooms and areas that customers can book.') }}</p>
            </div>

            <div class="bk-toolbar">
                <!-- Filter by center -->
                <div class="dropdown">
                    <button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-funnel"></i> Filter By Center Name
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @foreach ($centers as $center)
                            <li>
                                <a class="dropdown-item {{ request()->url() === route('spaces.filter', $center->name) ? 'active' : '' }}"
                                    href="{{ route('spaces.filter', $center->id) }}">
                                    {{ $center->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <a href="{{ route('spaces.index') }}" class="btn btn-link-muted">
                    <i class="bi bi-x-circle"></i> Undo Filtering
                </a>

                <a href="{{ route('spaces.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Create Space
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table bk-table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Hourly Price</th>
                        <th>Status</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($spaces as $space)
                        <tr>
                            <td class="cell-strong">{{ $space->name }}</td>
                            <td><span class="bk-chip">{{ $space->type }}</span></td>
                            <td class="cell-money">{{ $space->hourly_price }}</td>
                            <td><x-status-badge :status="$space->status" /></td>
                            <td class="col-actions">
                                <div class="bk-actions">
                                    <a href="{{ route('spaces.show', $space->id) }}"
                                        class="btn btn-sm btn-soft-primary">
                                        <i class="bi bi-eye"></i> Details
                                    </a>
                                    <a href="{{ route('spaces.edit', $space->id) }}"
                                        class="btn btn-sm btn-soft-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('spaces.destroy', $space->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this space?');">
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
                            <td colspan="5">
                                <div class="bk-empty">
                                    <i class="bi bi-grid"></i>
                                    No spaces found.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($spaces->hasPages())
            <div class="bk-card-footer">{{ $spaces->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</x-app-layout>
