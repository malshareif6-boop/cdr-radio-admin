<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <nav class="text-sm text-gray-500 dark:text-gray-400" aria-label="{{ __('Breadcrumb') }}">
                    <a href="{{ route('admin.playlists.index') }}" class="hover:text-gray-700 dark:hover:text-gray-200">{{ __('Playlists') }}</a>
                    <span class="mx-1" aria-hidden="true">/</span>
                    <span>{{ __('Edit') }}</span>
                </nav>
                <h2 class="mt-1 flex flex-wrap items-center gap-2 text-xl font-semibold tracking-tight text-gray-900 sm:text-2xl dark:text-white">
                    <span class="truncate">{{ __('Edit Playlist') }}</span>
                    <x-badge :status="$playlist->is_active ? 'active' : 'inactive'" />
                </h2>
            </div>

            <x-secondary-button :href="route('admin.playlists.songs', $playlist)">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                </svg>
                {{ __('Manage Songs') }}
            </x-secondary-button>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.playlists.update', $playlist) }}">
                @csrf
                @method('PUT')

                <x-card>
                    <x-slot name="header">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('Playlist details') }}</h3>
                        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ __('Fields marked * are required.') }}</p>
                    </x-slot>

                    <div class="space-y-6">
                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Playlist Name')" :required="true" />
                            <x-text-input id="name" name="name" type="text" :value="old('name', $playlist->name)" required maxlength="255"
                                class="mt-1.5 block w-full"
                                aria-describedby="{{ $errors->has('name') ? 'name-error' : '' }}"
                                :aria-invalid="$errors->has('name') ? 'true' : null" />
                            <x-input-error id="name-error" :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" :value="__('Description')" />
                            <textarea id="description" name="description" rows="4"
                                aria-describedby="description-help {{ $errors->has('description') ? 'description-error' : '' }}"
                                @if ($errors->has('description')) aria-invalid="true" @endif
                                class="mt-1.5 block w-full rounded-lg border-gray-300 bg-white text-gray-900 placeholder-gray-400 shadow-sm focus:border-brand-500 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-100 dark:placeholder-gray-500">{{ old('description', $playlist->description) }}</textarea>
                            <p id="description-help" class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">{{ __('Optional. A short note about the playlist’s mood or schedule.') }}</p>
                            <x-input-error id="description-error" :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Active -->
                        <div class="rounded-lg border border-gray-200 p-4 dark:border-gray-800">
                            <div class="flex items-start gap-3">
                                <input id="is_active" name="is_active" type="checkbox" value="1"
                                    aria-describedby="is_active-help"
                                    class="mt-0.5 h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-800 dark:focus:ring-offset-gray-900"
                                    {{ (session()->hasOldInput() ? old('is_active') : $playlist->is_active) ? 'checked' : '' }}>
                                <div>
                                    <label for="is_active" class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ __('Set as active playlist') }}</label>
                                    <p id="is_active-help" class="text-xs text-gray-500 dark:text-gray-400">{{ __('The active playlist is the one broadcast on the radio stream.') }}</p>
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
                        </div>
                    </div>

                    <x-slot name="footer">
                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <x-secondary-button :href="route('admin.playlists.index')">{{ __('Cancel') }}</x-secondary-button>
                            <x-primary-button>{{ __('Update Playlist') }}</x-primary-button>
                        </div>
                    </x-slot>
                </x-card>
            </form>
        </div>
    </div>
</x-app-layout>
