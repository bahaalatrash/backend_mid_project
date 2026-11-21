<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Spaces') }}
        </h2>
    </x-slot>

    <!-- تضمين مكتبة Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <div class="py-5 container">
        <div class="row justify-content-center">
            <div class="col-12">

                <!-- كارد عام يجمع خيارات التحكم والفلاتر -->
                <div class="card shadow-sm border-0 bg-dark text-white p-4 rounded-4 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                        <!-- زر إنشاء مساحة جديدة -->
                        <div>
                            <a href="{{ route('spaces.create') }}"
                                class="btn btn-primary px-4 py-2 rounded-pill fw-semibold shadow-sm">
                                + Create Space
                            </a>
                        </div>

                        <!-- قسم الفلاتر (Dropdown + Undo) -->


                        <div class="hidden sm:flex sm:items-center sm:ms-6">
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button
                                        class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150 btn btn-primary">
                                        <div> Filter By Center Name </div>

                                        <div class="ms-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    @foreach ($centers as $center)
                                        <x-dropdown-link :href="route('spaces.filter', $center->name)">
                                            {{ $center->name }}
                                        </x-dropdown-link>
                                    @endforeach



                                </x-slot>
                            </x-dropdown>


                            <a href="{{ route('spaces.index') }}">Undo Filtering</a>



                        </div>








                        <!-- جدول عرض المساحات -->
                        <div class="card shadow-sm border-0 bg-dark text-white rounded-4 overflow-hidden">
                            <div class="table-responsive">
                                <table class="table table-dark table-hover table-striped align-middle mb-0 text-center">
                                    <thead class="table-secondary text-dark text-uppercase fs-7">
                                        <tr>
                                            <th class="py-3">Id</th>
                                            <th class="py-3">Name</th>
                                            <th class="py-3">Type</th>
                                            <th class="py-3">Max Capacity</th>
                                            <th class="py-3">Hourly Price</th>
                                            <th class="py-3">Description</th>
                                            <th class="py-3">Status</th>
                                            <th class="py-3">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($spaces as $space)
                                            <tr>
                                                <td class="fw-bold" scope="row">{{ $space->id }}</td>
                                                <td>{{ $space->name }}</td>
                                                <td><span class="badge bg-info text-dark">{{ $space->type }}</span>
                                                </td>
                                                <td>{{ $space->maximum_capacity }}</td>
                                                <td class="text-success fw-bold">{{ $space->hourly_price }}</td>
                                                <td class="text-muted text-truncate" style="max-width: 150px;">
                                                    {{ $space->description }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $space->status == 'active' ? 'success' : 'warning' }}">
                                                        {{ $space->status }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <a href="{{ route('spaces.show', $space->id) }}"
                                                            class="btn btn-sm btn-warning text-dark fw-semibold px-3 rounded-pill">
                                                            Details
                                                        </a>

                                                        <a href="{{ route('spaces.edit', $space->id) }}"
                                                            class="btn btn-sm btn-info text-dark fw-semibold px-3 rounded-pill">
                                                            Edit
                                                        </a>

                                                        <form action="{{ route('spaces.destroy', $space->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-sm btn-danger px-3 rounded-pill"
                                                                onclick="return confirm('are you sure you want to delete this space?')">
                                                                >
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
            </div>

            <!-- تضمين سكريبت Bootstrap JavaScript لتفعيل القائمة المنسدلة -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>
