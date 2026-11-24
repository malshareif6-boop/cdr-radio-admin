<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            CDR Group Radio - Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-2">
                        Welcome to CDR Radio!
                    </h3>
                    <p class="text-gray-600">
                        Manage your songs, playlists, and internet radio stream.
                    </p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h4 class="text-gray-500 text-sm">Total Songs</h4>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalSongs }}</p>
                    <p class="text-sm text-gray-400 mt-2">Songs in library</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h4 class="text-gray-500 text-sm">Total Playlists</h4>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalPlaylists }}</p>
                    <p class="text-sm text-gray-400 mt-2">Created playlists</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h4 class="text-gray-500 text-sm">Active Playlist</h4>
                    <p class="text-xl font-bold text-gray-800 mt-2">
                        {{ $activePlaylist?->name ?? 'No active playlist' }}
                    </p>
                    <p class="text-sm text-gray-400 mt-2">Current active playlist</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h4 class="text-gray-500 text-sm">Radio Stream</h4>
                    <p class="text-xl font-bold text-green-600 mt-2">Not checked</p>
                    <p class="text-sm text-gray-400 mt-2">Stream connection status</p>
                </div>

            </div>

            <!-- Quick Actions -->
            <div class="bg-white p-6 rounded-lg shadow-sm mt-8">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Quick Actions
                </h3>

                <div class="flex flex-wrap gap-4">
                    <button type="button" disabled
                        class="px-4 py-2 bg-gray-300 text-gray-600 rounded-md cursor-not-allowed">
                        Manage Songs
                    </button>

                    <button type="button" disabled
                        class="px-4 py-2 bg-gray-300 text-gray-600 rounded-md cursor-not-allowed">
                        Manage Playlists
                    </button>

                    <button type="button" disabled
                        class="px-4 py-2 bg-gray-300 text-gray-600 rounded-md cursor-not-allowed">
                        Stream Status
                    </button>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
