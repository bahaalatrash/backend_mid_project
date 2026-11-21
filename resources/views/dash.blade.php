<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>


    <h3> centers counts:  = "{{ $counts['centers'] }}"</h3>
    <h3> spaces counts:  = "{{ $counts['spaces'] }}"</h3>
    <h3> employees counts:  = "{{ $counts['employees'] }}"</h3>
    <h3> customers counts:  = "{{ $counts['customers'] }}"</h3>
    <h3> pending_booking counts:  = "{{ $counts['pending_bookings'] }}"</h3>
    <h3> canceled_booking counts:  = "{{ $counts['canceled_bookings'] }}"</h3>
    <h3> confirmed_booking counts:  = "{{ $counts['confirmed_bookings'] }}"</h3>
    <h3> rejected_booking counts:  = "{{ $counts['rejected_bookings'] }}"</h3>
<h1>hallllllllo dashhshhskfjdkfjkdljfld</h1>
</x-app-layout>
