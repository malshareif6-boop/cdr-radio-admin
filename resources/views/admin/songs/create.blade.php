<x-app-layout>
    <x-slot name="header">
        <nav class="text-sm text-gray-500 dark:text-gray-400" aria-label="{{ __('Breadcrumb') }}">
            <a href="{{ route('admin.songs.index') }}" class="hover:text-gray-700 dark:hover:text-gray-200">{{ __('Songs') }}</a>
            <span class="mx-1" aria-hidden="true">/</span>
            <span>{{ __('Upload') }}</span>
        </nav>
        <h2 class="mt-1 text-xl font-semibold tracking-tight text-gray-900 sm:text-2xl dark:text-white">
            {{ __('Upload New Song') }}
        </h2>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            @if (request()->query('upload_error') === 'too_large')
                <div role="alert" class="mb-4 rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/20 dark:text-red-200">
                    The uploaded file is too large. Please choose an MP3 file no larger than 20 MB.
                </div>
            @endif

            <form id="song-upload-form" method="POST" action="{{ route('admin.songs.store') }}" enctype="multipart/form-data">
                @csrf

                <x-card>
                    <x-slot name="header">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('Song details') }}</h3>
                        <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">{{ __('Fields marked * are required.') }}</p>
                    </x-slot>

                    <div class="space-y-6">
                        <!-- Title -->
                        <div>
                            <x-input-label for="title" :value="__('Song Title')" :required="true" />
                            <x-text-input id="title" name="title" type="text" :value="old('title')" required maxlength="255"
                                class="mt-1.5 block w-full" autofocus
                                aria-describedby="{{ $errors->has('title') ? 'title-error' : '' }}"
                                :aria-invalid="$errors->has('title') ? 'true' : null" />
                            <x-input-error id="title-error" :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Artist -->
                        <div>
                            <x-input-label for="artist" :value="__('Artist')" />
                            <x-text-input id="artist" name="artist" type="text" :value="old('artist')" maxlength="255"
                                class="mt-1.5 block w-full"
                                aria-describedby="artist-help {{ $errors->has('artist') ? 'artist-error' : '' }}"
                                :aria-invalid="$errors->has('artist') ? 'true' : null" />
                            <p id="artist-help" class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">{{ __('Optional. Leave blank if unknown.') }}</p>
                            <x-input-error id="artist-error" :messages="$errors->get('artist')" class="mt-2" />
                        </div>

                        <!-- Audio file -->
                        <div>
                            <x-input-label for="audio_file" :value="__('MP3 Audio File')" :required="true" />
                            <input id="audio_file" name="audio_file" type="file" accept=".mp3,audio/mpeg" required
                                aria-describedby="audio_file-help {{ $errors->has('audio_file') ? 'audio_file-error' : '' }}"
                                @if ($errors->has('audio_file')) aria-invalid="true" @endif
                                class="mt-1.5 block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm text-gray-700 shadow-sm file:me-4 file:cursor-pointer file:border-0 file:border-e file:border-gray-300 file:bg-gray-50 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-gray-700 hover:file:bg-gray-100 focus:border-brand-500 focus:outline-none focus:ring-1 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 dark:file:border-gray-600 dark:file:bg-gray-800 dark:file:text-gray-200 dark:hover:file:bg-gray-700">
                            <p id="audio_file-help" class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">{{ __('MP3 files only. Maximum size: 20 MB.') }}</p>
                            <x-input-error id="audio_file-error" :messages="$errors->get('audio_file')" class="mt-2" />
                            <p id="audio_file-client-error" class="mt-2 text-sm text-red-600 dark:text-red-400" role="alert" aria-live="polite" hidden></p>
                        </div>
                    </div>

                    <x-slot name="footer">
                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <x-secondary-button :href="route('admin.songs.index')">{{ __('Cancel') }}</x-secondary-button>
                            <x-primary-button>
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                </svg>
                                {{ __('Upload Song') }}
                            </x-primary-button>
                        </div>
                    </x-slot>
                </x-card>
            </form>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('song-upload-form');
    const input = document.getElementById('audio_file');
    const clientError = document.getElementById('audio_file-client-error');
    const serverError = document.getElementById('audio_file-error');
    const largeUploadBanner = document.querySelector('[data-upload-too-large]');

    if (!form || !input || !clientError) return;

    const maxBytes = 20 * 1024 * 1024;

    function validateFile() {
        const file = input.files && input.files[0];

        clientError.textContent = '';
        clientError.hidden = true;

        if (serverError) {
            serverError.textContent = '';
            serverError.hidden = true;
        }

        if (largeUploadBanner) largeUploadBanner.hidden = true;

        if (!file) return true;

        if (!file.name.toLowerCase().endsWith('.mp3')) {
            clientError.textContent = 'Unsupported file format. Please choose an MP3 file only.';
            clientError.hidden = false;
            return false;
        }

        if (file.size > maxBytes) {
            clientError.textContent = 'The MP3 file is too large. Maximum allowed size is 20 MB.';
            clientError.hidden = false;
            return false;
        }

        return true;
    }

    input.addEventListener('change', validateFile);

    form.addEventListener('submit', (event) => {
        if (!validateFile()) {
            event.preventDefault();
            input.focus();
        }
    });
});
</script>
\n</x-app-layout>
