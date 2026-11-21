<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Employees') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">



                <form class="mb-3" action="{{ route('employees.store') }}" method="POST">
                    @csrf

                    <label class="form-label fw-semibold" for="name">Name :</label>
                    <input class="form-control" type="text" name="name" id="name">
                    @error('name')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror


                    <label class="form-label fw-semibold" for="email">Email :</label>
                    <input class="form-control" type="text" name="email" id="email">
                    @error('email')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror
                    <label class="form-label fw-semibold" for="password">Password :</label>
                    <input class="form-control" type="password" name="password" id="password">
                    @error('password')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror
                    <label class="form-label fw-semibold" for="phone_number">Phone Number :</label>
                    <input class="form-control" type="text" name="phone_number" id="phone_number">
                    @error('phone_number')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror
                    <label class="form-label fw-semibold" for="address">Address :</label>
                    <input class="form-control" type="text" name="address" id="address">
                    @error('address')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror
                    <label class="form-label fw-semibold" for="job_title">Job Title :</label>
                    <input class="form-control" type="text" name="job_title" id="job_title">
                    @error('job_title')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror
                    <label class="form-label fw-semibold" for="hire_date">Hire Date :</label>
                    <input class="form-control" type="date" name="hire_date" id="hire_date">
                    @error('hire_date')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror



                    <button class="btn btn-primary" type="submit">create</button>
                </form>



            </div>
        </div>
    </div>



</x-app-layout>
