<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Centers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">




                <form class="mb-3" action="{{ route('centers.update', $center->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <label class="form-label fw-semibold" for="name">Name :</label>
                    <input class="form-control" type="text" name="name" id="name"
                        value="{{ $center->name }}">
                    @error('name')
                        <div style="color: red;">{{ $message }} </div>
                    @enderror


                    <label class="form-label fw-semibold" for="description">Description :</label>
                    <input class="form-control" type="text" name="description" id="description"
                        value="{{ $center->description }}">
                    @error('description')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror


                    <label class="form-label fw-semibold" for="address">Address :</label>
                    <input class="form-control" type="text" name="address" id="address"
                        value="{{ $center->address }}">
                    @error('address')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror

                    <label class="form-label fw-semibold" for="city">City :</label>
                    <input class="form-control" type="city" name="city" id="city"
                        value="{{ $center->city }}">
                    @error('city')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror

                    <label class="form-label fw-semibold" for="country">Country :</label>
                    <input class="form-control" type="text" name="country" id="country"
                        value="{{ $center->country }}">
                    @error('country')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror




                    <label class="form-label fw-semibold" for="latitude">Latitude :</label>
                    <input class="form-control" type="text" name="latitude" id="latitude"
                        value="{{ $center->latitude }}">
                    @error('latitude')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror


                    <label class="form-label fw-semibold" for="longitude">Longitude :</label>
                    <input class="form-control" type="text" name="longitude" id="longitude"
                        value="{{ $center->longitude }}">
                    @error('longitude')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror



                    <label class="form-label fw-semibold" for="contact_number">Contact Number :</label>
                    <input class="form-control" type="text" name="contact_number" id="contact_number"
                        value="{{ $center->contact_number }}">
                    @error('contact_number')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror


                    <label class="form-label fw-semibold" for="status">Status :</label>

                    <div>
                        <input type="radio" id="active_status" name="status" value="active" {{ $center->status == 'active' ? 'checked' : '' }} >
                        <label for="active_status">Active</label>
                    </div>

                    <div>
                        <input type="radio" id="inactive_status" name="status" value="inactive"    {{ $center->status == 'inactive' ? 'checked' : '' }}  >
                        <label for="inactive_status">InActive</label>
                    </div>

                    @error('status')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror





                    <button class="btn btn-primary" type="submit">update</button>
                </form>



            </div>
        </div>
    </div>



</x-app-layout>
