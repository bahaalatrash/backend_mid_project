<x-app-layout>
    <x-slot name="header">{{ __('Centers') }}</x-slot>

    <div class="bk-card">
        <div class="bk-card-header">
            <div>
                <h2 class="bk-card-title">{{ __('All Centers') }}</h2>
                <p class="bk-card-sub">{{ __('Manage the centers that offer bookable spaces.') }}</p>
            </div>
            <a href="{{ route('centers.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Create Center
            </a>
        </div>

        <div class="table-responsive">
            <table class="table bk-table align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Contact Number</th>
                        <th>Status</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($centers as $center)
                        <tr>
                            <td>
                                <span class="cell-strong">{{ $center->name }}</span>
                                @if ($center->description)
                                    <span class="cell-sub" title="{{ $center->description }}">{{ $center->description }}</span>
                                @endif
                            </td>
                            <td class="cell-muted">{{ $center->address }}</td>
                            <td class="cell-nowrap">{{ $center->city }}</td>
                            <td class="cell-nowrap">{{ $center->country }}</td>
                            <td class="cell-nowrap">{{ $center->contact_number }}</td>
                            <td><x-status-badge :status="$center->status" /></td>
                            <td class="col-actions">
                                <div class="bk-actions">
                                    <a href="{{ route('centers.show', $center->id) }}" class="btn btn-sm btn-soft-primary">
                                        <i class="bi bi-eye"></i> Details
                                    </a>
                                    <a href="{{ route('centers.edit', $center->id) }}" class="btn btn-sm btn-soft-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('centers.destroy', $center->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this center?');">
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
                            <td colspan="7">
                                <div class="bk-empty">
                                    <i class="bi bi-building"></i>
                                    No centers found.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($centers->hasPages())
            <div class="bk-card-footer">{{ $centers->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</x-app-layout>
