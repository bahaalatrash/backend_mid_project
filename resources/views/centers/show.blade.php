<x-app-layout>
    <x-slot name="header">{{ __('Center Details') }}</x-slot>

    <div class="bk-medium">
        <!-- Center summary -->
        <div class="bk-card">
            <div class="bk-hero">
                <div class="bk-hero-main">
                    <span class="bk-hero-icon"><i class="bi bi-building"></i></span>
                    <div>
                        <h2 class="bk-hero-title">{{ $center->name }}</h2>
                        <p class="bk-hero-sub"><i class="bi bi-geo-alt"></i> {{ $center->city }}, {{ $center->country }}</p>
                    </div>
                </div>
                <div class="bk-hero-side">
                    <x-status-badge class="bk-badge-lg" :status="$center->status" />
                    <a href="{{ route('centers.edit', $center->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="{{ route('centers.destroy', $center->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this center?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash3"></i> Delete
                        </button>
                    </form>
                </div>
            </div>

            <div class="bk-card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <dl class="bk-detail mb-0">
                            <dt>Description</dt>
                            <dd class="is-prose">{{ $center->description ?: 'No description available for this center.' }}</dd>
                        </dl>
                    </div>

                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>Address</dt><dd>{{ $center->address }}</dd></dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>Contact Number</dt><dd>{{ $center->contact_number }}</dd></dl>
                    </div>
                    <div class="col-md-4">
                        <dl class="bk-detail mb-0"><dt>City</dt><dd>{{ $center->city }}</dd></dl>
                    </div>
                    <div class="col-md-4">
                        <dl class="bk-detail mb-0"><dt>Country</dt><dd>{{ $center->country }}</dd></dl>
                    </div>
                    <div class="col-md-4">
                        <dl class="bk-detail mb-0">
                            <dt>Total Spaces</dt>
                            <dd>
                                @if (is_iterable($center->spaces))
                                    {{ count($center->spaces) }} Spaces
                                @else
                                    {{ $center->spaces }}
                                @endif
                            </dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>Latitude</dt><dd class="is-mono">{{ $center->latitude }}</dd></dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="bk-detail mb-0"><dt>Longitude</dt><dd class="is-mono">{{ $center->longitude }}</dd></dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Associated spaces -->
        <div class="bk-card">
            <div class="bk-card-header">
                <div>
                    <h3 class="bk-card-title">Spaces in this Center</h3>
                    <p class="bk-card-sub">All spaces that belong to {{ $center->name }}.</p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table bk-table align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Capacity</th>
                            <th>Hourly Price</th>
                            <th>Status</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($center->spaces as $space)
                            <tr>
                                <td class="cell-strong">{{ $space->name }}</td>
                                <td><span class="bk-chip">{{ $space->type }}</span></td>
                                <td class="cell-nowrap">{{ $space->maximum_capacity }} Persons</td>
                                <td class="cell-money">{{ $space->hourly_price }}</td>
                                <td><x-status-badge :status="$space->status" /></td>
                                <td class="col-actions">
                                    <div class="bk-actions">
                                        <a href="{{ route('spaces.show', $space->id) }}" class="btn btn-sm btn-soft-primary">
                                            <i class="bi bi-eye"></i> Details
                                        </a>
                                        <a href="{{ route('spaces.edit', $space->id) }}" class="btn btn-sm btn-soft-warning">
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
                                <td colspan="6">
                                    <div class="bk-empty">
                                        <i class="bi bi-grid"></i>
                                        No spaces found for this center.
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ route('centers.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Centers
        </a>
    </div>
</x-app-layout>
