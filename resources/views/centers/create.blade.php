<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Centers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">



                <form class="mb-3" action="{{ route('centers.store') }}" method="POST">
                    @csrf

                    <label class="form-label fw-semibold" for="name">Name :</label>
                    <input class="form-control" type="text" name="name" id="name">
                    @error('name')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror


                    <label class="form-label fw-semibold" for="description">Description :</label>
                    <input class="form-control" type="text" name="description" id="description">
                    @error('description')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror


                    <label class="form-label fw-semibold" for="address">Address :</label>
                    <input class="form-control" type="text" name="address" id="address">
                    @error('address')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror

                    <label class="form-label fw-semibold" for="city">City :</label>
                    <input class="form-control" type="text" name="city" id="city">
                    @error('city')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror

                    <label class="form-label fw-semibold" for="country">Country :</label>
                    <input class="form-control" type="text" name="country" id="country">
                    @error('country')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror







                    <label class="form-label fw-semibold" for="latitude">Latitude :</label>
                    <input class="form-control" type="text" name="latitude" id="latitude">
                    @error('latitude')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror


                    <label class="form-label fw-semibold" for="longitude">Longitude :</label>
                    <input class="form-control" type="text" name="longitude" id="longitude">
                    @error('longitude')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror



                    <label class="form-label fw-semibold" for="contact_number">Contact Number :</label>
                    <input class="form-control" type="text" name="contact_number" id="contact_number">
                    @error('contact_number')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror



                    {{-- ///// add for each later --}}



                    <label class="form-label fw-semibold" for="status">Status :</label>

                    <div>
                        <input type="radio" id="active_status" name="status" value="active" checked>
                        <label for="active_status">Active</label>
                    </div>

                    <div>
                        <input type="radio" id="inactive_status" name="status" value="inactive">
                        <label for="inactive_status">InActive</label>
                    </div>

                    @error('status')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror






                    <button class="btn btn-primary" type="submit">create</button>
                </form>



            </div>
        </div>
    </div>



</x-app-layout>
