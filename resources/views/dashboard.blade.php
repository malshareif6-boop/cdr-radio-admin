<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold tracking-tight text-gray-900 sm:text-2xl dark:text-white">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-card>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ __("You're logged in!") }}</p>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Welcome to CDR Group Radio, :name.', ['name' => Auth::user()->name]) }}</p>
                    </div>

                    @if (Auth::user()->is_admin)
                        <x-primary-button :href="route('admin.dashboard')">{{ __('Go to Admin Dashboard') }}</x-primary-button>
                    @endif
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
