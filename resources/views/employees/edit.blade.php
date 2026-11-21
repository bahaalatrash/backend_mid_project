<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Employees') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">



                <form class="mb-3" action="{{ route('employees.update', $employee->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label class="form-label fw-semibold" for="name">Name :</label>
                    <input class="form-control" type="text" name="name" id="name" value="{{ $employee->user->name }}">


                    <label class="form-label fw-semibold" for="email">Email :</label>
                    <input class="form-control" type="text" name="email" id="email" value="{{ $employee->user->email }}">

                    <label class="form-label fw-semibold" for="name">Phone Number :</label>
                    <input class="form-control" type="text" name="phone" id="phone" value="{{ $employee->user->phone_number }}">

                    <label class="form-label fw-semibold" for="name">Address :</label>
                    <input class="form-control" type="text" name="address" id="address" value="{{ $employee->user->address }}">

                    <label class="form-label fw-semibold" for="name">Job Title :</label>
                    <input class="form-control" type="text" name="job_title" id="job_title" value="{{ $employee->job_title }}">









                    <button class="btn btn-primary" type="submit">update</button>
                </form>



            </div>
        </div>
    </div>



</x-app-layout>
