<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Upload New Song
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('admin.songs.store') }}" enctype="multipart/form-data">

                    @csrf

                    <div class="mb-5">
                        <label for="title" class="block text-sm font-medium mb-2">
                            Song Title *
                        </label>

                        <input id="title" name="title" type="text" value="{{ old('title') }}" required
                            maxlength="255"
                            class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">

                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label for="artist" class="block text-sm font-medium mb-2">
                            Artist
                        </label>

                        <input id="artist" name="artist" type="text" value="{{ old('artist') }}" maxlength="255"
                            class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">

                        @error('artist')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="audio_file" class="block text-sm font-medium mb-2">
                            MP3 Audio File *
                        </label>

                        <input id="audio_file" name="audio_file" type="file" accept=".mp3,audio/mpeg" required
                            class="w-full rounded-md border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-2">

                        <p class="text-sm text-gray-500 mt-2">
                            MP3 files only. Maximum size: 20 MB.
                        </p>

                        @error('audio_file')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Upload Song
                        </button>

                        <a href="{{ route('admin.songs.index') }}"
                            class="px-5 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
