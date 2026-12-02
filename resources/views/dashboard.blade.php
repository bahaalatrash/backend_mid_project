<x-app-layout>
    <x-slot name="header">{{ __('Dashboard') }}</x-slot>

    <x-dashboard-overview :counts="$counts" :admin="true" />
</x-app-layout>
