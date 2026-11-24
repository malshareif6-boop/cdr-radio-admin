<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Playlist
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('admin.playlists.update', $playlist) }}">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Playlist Name
                        </label>

                        <input id="name" name="name" type="text" value="{{ old('name', $playlist->name) }}"
                            required maxlength="255" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">

                        @error('name')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <label for="description" class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Description
                        </label>

                        <textarea id="description" name="description" rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $playlist->description) }}</textarea>

                        @error('description')
                            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-4 flex items-center gap-2">
                        <input id="is_active" name="is_active" type="checkbox" value="1"
                            {{ old('is_active', $playlist->is_active) ? 'checked' : '' }}>

                        <label for="is_active" class="text-sm text-gray-700 dark:text-gray-300">
                            Set as active playlist
                        </label>
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Update Playlist
                        </button>

                        <a href="{{ route('admin.playlists.index') }}" class="text-gray-600 dark:text-gray-300">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
