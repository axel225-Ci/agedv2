<x-app-layout>
    <x-slot name="header">
        <h2 class="font-headline-md text-headline-md text-on-surface leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-lg">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-card variant="lowest" rounded="true" shadow="subtle">
                <div class="p-md text-on-surface">
                    {{ __("You're logged in!") }}
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
