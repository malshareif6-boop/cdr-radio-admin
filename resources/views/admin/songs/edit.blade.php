<x-app-layout>
    <x-slot name="header">
        <nav class="text-sm text-gray-500 dark:text-gray-400" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('admin.songs.index') }}" class="hover:text-gray-700 dark:hover:text-gray-200">{{ __('Songs') }}</a>
            <span class="mx-1" aria-hidden="true">/</span>
            <span>{{ __('Edit') }}</span>
        </nav>
        <h2 class="mt-1 flex flex-wrap items-center gap-2 text-xl font-semibold tracking-tight text-gray-900 sm:text-2xl dark:text-white">
            <span class="truncate">{{ __('Edit Song: :title', ['title' => $song->title]) }}</span>
            <x-badge :status="$song->is_active ? 'active' : 'inactive'" />
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.songs.update', $song) }}">
                @csrf
                @method('PUT')

                <x-card>
                    <x-slot name="header">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('Song details') }}</h3>
                        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ __('Update the title or artist. The audio file cannot be changed here.') }}</p>
                    </x-slot>

                    <div class="space-y-6">
                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Song Title')" :required="true" />
                            <x-text-input id="title" name="title" type="text" :value="old('title', $song->title)" required maxlength="255"
                                class="mt-1.5 block w-full"
                                aria-describedby="{{ $errors->has('title') ? 'title-error' : '' }}"
                                :aria-invalid="$errors->has('title') ? 'true' : null" />
                            <x-input-error id="title-error" :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Artist -->
                        <div>
                            <x-input-label for="artist" :value="__('Artist')" />
                            <x-text-input id="artist" name="artist" type="text" :value="old('artist', $song->artist)" maxlength="255"
                                class="mt-1.5 block w-full"
                                aria-describedby="artist-help {{ $errors->has('artist') ? 'artist-error' : '' }}"
                                :aria-invalid="$errors->has('artist') ? 'true' : null" />
                            <p id="artist-help" class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">{{ __('Optional. Leave blank if unknown.') }}</p>
                            <x-input-error id="artist-error" :messages="$errors->get('artist')" class="mt-2" />
                        </div>
                    </div>

                    <x-slot name="footer">
                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <x-secondary-button :href="route('admin.songs.index')">{{ __('Cancel') }}</x-secondary-button>
                            <x-primary-button>{{ __('Save Changes') }}</x-primary-button>
                        </div>
                    </x-slot>
                </x-card>
            </form>
        </div>
    </div>
</x-app-layout>
