<x-appp-layout>
    <x-slot name="header">{{ __('Employee Dashboard') }}</x-slot>

    <x-dashboard-overview :counts="$counts" :admin="false" />
</x-appp-layout>
