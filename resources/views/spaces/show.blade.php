<x-app-layout>
    <x-slot name="header">{{ __('Space Details') }}</x-slot>

    <div class="bk-narrow">
        <div class="bk-card">
            <div class="bk-hero">
                <div class="bk-hero-main">
                    <span class="bk-hero-icon"><i class="bi bi-grid"></i></span>
                    <div>
                        <h2 class="bk-hero-title">{{ $space->name }}</h2>
                        <p class="bk-hero-sub"><i class="bi bi-building"></i> Center: {{ $space->center->name }}</p>
                    </div>
                </div>
                <div class="bk-hero-side">
                    <x-status-badge class="bk-badge-lg" :status="$space->status" />
                    <a href="{{ route('spaces.edit', $space->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    <form action="{{ route('spaces.destroy', $space->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this space?');">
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
                            <dd class="is-prose">{{ $space->description ?: 'No description available for this space.' }}</dd>
                        </dl>
                    </div>

                    <div class="col-md-4">
                        <dl class="bk-detail mb-0"><dt>Type</dt><dd class="text-capitalize">{{ $space->type }}</dd></dl>
                    </div>
                    <div class="col-md-4">
                        <dl class="bk-detail mb-0"><dt>Maximum Capacity</dt><dd>{{ $space->maximum_capacity }} Persons</dd></dl>
                    </div>
                    <div class="col-md-4">
                        <dl class="bk-detail mb-0"><dt>Hourly Price</dt><dd class="is-money">{{ $space->hourly_price }}</dd></dl>
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('spaces.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Spaces
        </a>
    </div>
</x-app-layout>
