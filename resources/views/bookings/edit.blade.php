<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Bookings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">






                <form class="mb-3" action="{{ route('bookings.updateStatus', $booking->id) }}" method="POST">
                    @csrf
                    @method('PUT')





                    <label class="form-label fw-semibold" for="status">Status :</label>
                    <input class="form-control" type="text" name="status" id="status" value="{{ $booking->status }}">
                    @error('status')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror



                    <button class="btn btn-primary" type="submit">update</button>
                </form>



            </div>
        </div>
    </div>



</x-app-layout>
