<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Employees') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">


                <div class="mb-4">
                    <a href="{{ route('employees.create') }}"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded btn">
                        Create Employee
                    </a>
                </div>


                <div class="table-responsive"><table class="min-w-full divide-y divide-gray-200 table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Id</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Name</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Email</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Phone Number</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Address</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Job Title</th>
                            <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Hire Date</th>
                                <th
                                class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($employees as $employee)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap" scope="row">{{ $employee->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $employee->user->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $employee->user->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $employee->user->phone_number }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $employee->user->address }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $employee->job_title }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $employee->hire_date }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('employees.edit', $employee->id) }}"
                                        class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                                        Edit
                                    </a>





                                    <form class="mb-3" action="{{ route('employees.destroy', $employee->id) }}" method="POST"
                                        style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded btn btn-primary"
                                            onclick="return confirm('are you sure you want to delete this employee?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table></div>

            </div>
        </div>
    </div>



</x-app-layout>
