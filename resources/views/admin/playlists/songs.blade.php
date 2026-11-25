<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200">
                Manage Playlist Songs: {{ $playlist->name }}
            </h2>

            <a href="{{ route('admin.playlists.index') }}"
                class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                Back to Playlists
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-md">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-md">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.playlists.songs.update', $playlist) }}">
                    @csrf
                    @method('PUT')

                    <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                        Select Songs
                    </h3>

                    <p class="text-sm text-gray-500 mb-4">
                        Select the songs you want in this playlist.
                        Selected songs are saved in the order shown below.
                    </p>

                    <p class="text-sm text-gray-500 mb-4">
                        Inactive songs stay attached to the playlist but are
                        excluded from the radio stream.
                    </p>

                    @php($selectedIds = old('songs', $playlist->songs->pluck('id')->all()))

                    <div class="space-y-3">
                        @forelse ($songs as $song)
                            <label class="flex items-center gap-3 p-3 border rounded-md dark:border-gray-600">
                                <input type="checkbox" name="songs[]" value="{{ $song->id }}"
                                    class="rounded border-gray-300"
                                    @checked(in_array($song->id, $selectedIds))>

                                <span class="text-gray-800 dark:text-gray-200">
                                    {{ $song->title }}
                                    @if ($song->artist)
                                        <span class="text-gray-500"> — {{ $song->artist }}</span>
                                    @endif
                                </span>

                                @unless ($song->is_active)
                                    <span class="ms-auto shrink-0 px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-200">
                                        Inactive — excluded from the stream
                                    </span>
                                @endunless
                            </label>
                        @empty
                            <p class="text-gray-500">
                                No songs available. Upload songs first.
                            </p>
                        @endforelse
                    </div>

                    <div class="mt-6 flex items-center gap-3">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Save Playlist Songs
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
