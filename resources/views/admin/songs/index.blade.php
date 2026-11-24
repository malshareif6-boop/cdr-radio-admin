<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Songs Management
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                        All Songs
                    </h3>

                    <a href="{{ route('admin.songs.create') }}"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        + Upload Song
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-md">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($songs->isEmpty())
                    <div class="text-center py-10 text-gray-500 dark:text-gray-400">
                        No songs uploaded yet.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-medium">#</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Title</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Artist</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Duration</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">File Size</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Status</th>
                                    <th class="px-4 py-3 text-left text-sm font-medium">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @foreach ($songs as $song)
                                    <tr>
                                        <td class="px-4 py-3">
                                            {{ $songs->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-4 py-3 font-medium">
                                            {{ $song->title }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $song->artist ?? 'Unknown' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $song->duration_seconds ? gmdate('i:s', $song->duration_seconds) : 'Unknown' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $song->file_size ? number_format($song->file_size / 1048576, 2) . ' MB' : 'Unknown' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            @if ($song->is_active)
                                                <span class="text-green-600 font-medium">Active</span>
                                            @else
                                                <span class="text-red-600 font-medium">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <a href="{{ route('admin.songs.edit', $song) }}"
                                                class="px-3 py-1 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                                Edit
                                            </a>
                                            <form method="POST"
                                                action="{{ route('admin.songs.toggle-status', $song) }}" class="inline">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="px-3 py-1 rounded-md text-white
        {{ $song->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }}">
                                                    {{ $song->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.songs.destroy', $song) }}"
                                                class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this song?');">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="px-3 py-1 bg-red-700 text-white rounded-md hover:bg-red-800">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $songs->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
