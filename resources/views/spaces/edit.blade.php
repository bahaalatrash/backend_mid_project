<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Spaces') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">




                <form class="mb-3" action="{{ route('spaces.update', $space->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <label class="form-label fw-semibold" for="name">Name :</label>
                    <input class="form-control" type="text" name="name" id="name" value="{{ $space->name }}">
                    @error('name')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror


                    <label class="form-label fw-semibold" for="description">Description :</label>
                    <input class="form-control" type="text" name="description" id="description" value="{{ $space->description }}">
                    @error('description')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror




                    <label class="form-label fw-semibold" for="type">Type :</label>
                    <input class="form-control" type="text" name="type" id="type" value="{{ $space->type }}">
                    @error('type')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror






                    <label class="form-label fw-semibold" for="maximum_capacity">Maximum Capacity :</label>
                    <input class="form-control" type="number" name="maximum_capacity" id="maximum_capacity" value="{{ $space->maximum_capacity }}">
                    @error('maximum_capacity')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror

                    <label class="form-label fw-semibold" for="hourly_price">Hourly Price :</label>
                    <input class="form-control" type="float" name="hourly_price" id="hourly_price" value="{{ $space->hourly_price }}">
                    @error('hourly_price')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror








                       <label class="form-label fw-semibold" for="status">Status :</label>

                    <div>
                        <input type="radio" id="available_status" name="status" value="available" {{ $space->status == 'available' ? 'checked' : '' }} >
                        <label for="available_status">Available</label>
                    </div>

                    <div>
                        <input type="radio" id="maintenance_status" name="status" value="maintenance"    {{ $space->status == 'maintenance' ? 'checked' : '' }}  >
                        <label for="maintenance_status">Maintenance</label>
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
