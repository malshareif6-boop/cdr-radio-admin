<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Playlists Management
            </h2>

            <a href="{{ route('admin.playlists.create') }}"
                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                Create Playlist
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
                @if (session('error'))
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left">#</th>
                                <th class="px-4 py-3 text-left">Name</th>
                                <th class="px-4 py-3 text-left">Description</th>
                                <th class="px-4 py-3 text-left">Songs</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                <th class="px-4 py-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($playlists as $playlist)
                                <tr>
                                    <td class="px-4 py-3">
                                        {{ $playlists->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $playlist->name }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $playlist->description ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $playlist->songs_count }}
                                    </td>

                                    <td class="px-4 py-3">
                                        @if ($playlist->is_active)
                                            <span class="text-green-600 font-medium">Active</span>
                                        @else
                                            <span class="text-gray-500">Inactive</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.playlists.edit', $playlist) }}"
                                            class="text-indigo-600 hover:underline">
                                            Edit
                                        </a>

                                        <a href="{{ route('admin.playlists.songs', $playlist) }}"
                                            class="text-green-600 hover:underline ml-3">
                                            Manage Songs
                                        </a>
                                        <form method="POST" action="{{ route('admin.playlists.destroy', $playlist) }}"
                                            class="inline"
                                            onsubmit="return confirm('Are you sure you want to delete this playlist?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="text-red-600 hover:text-red-800 ml-3">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                        No playlists found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $playlists->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
