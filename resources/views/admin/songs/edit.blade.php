<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Song: {{ $song->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('admin.songs.update', $song) }}">
                    @csrf
                    @method('PUT')

                    <!-- Song Title -->
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Song Title
                        </label>

                        <input type="text" id="title" name="title" value="{{ old('title', $song->title) }}"
                            required maxlength="255"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                   focus:border-indigo-500 focus:ring-indigo-500
                                   dark:bg-gray-900 dark:border-gray-700 dark:text-white">

                        @error('title')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Artist -->
                    <div class="mb-6">
                        <label for="artist" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Artist
                        </label>

                        <input type="text" id="artist" name="artist" value="{{ old('artist', $song->artist) }}"
                            maxlength="255"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm
                                   focus:border-indigo-500 focus:ring-indigo-500
                                   dark:bg-gray-900 dark:border-gray-700 dark:text-white">

                        @error('artist')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md
                                       hover:bg-indigo-700">
                            Save Changes
                        </button>

                        <a href="{{ route('admin.songs.index') }}"
                            class="px-4 py-2 bg-gray-500 text-white rounded-md
                                  hover:bg-gray-600">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
