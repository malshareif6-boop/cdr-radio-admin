<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-gray-900 sm:text-2xl dark:text-white">
                    {{ __('Playlists') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('Create playlists and choose what goes on air.') }}
                </p>
            </div>

            <x-primary-button :href="route('admin.playlists.create')">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                {{ __('Create Playlist') }}
            </x-primary-button>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-card :padding="false">
                <!-- Toolbar -->
                <div class="flex flex-col gap-3 border-b border-gray-200 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-gray-800">
                    <form method="GET" action="{{ route('admin.playlists.index') }}" class="flex w-full gap-2 sm:max-w-md" role="search">
                        <label for="playlist-search" class="sr-only">{{ __('Search playlists') }}</label>
                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute start-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <x-text-input
                                id="playlist-search"
                                type="search"
                                name="search"
                                :value="$search"
                                :placeholder="__('Search by name or description…')"
                                class="block w-full ps-9 text-sm"
                            />
                        </div>
                        <x-secondary-button type="submit">{{ __('Search') }}</x-secondary-button>
                        @if ($search !== '')
                            <x-secondary-button :href="route('admin.playlists.index')">{{ __('Clear') }}</x-secondary-button>
                        @endif
                    </form>

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        @if ($playlists->total() > 0)
                            {{ __('Showing :from–:to of :total', ['from' => $playlists->firstItem(), 'to' => $playlists->lastItem(), 'total' => $playlists->total()]) }}
                        @endif
                    </p>
                </div>

                @if ($playlists->isEmpty())
                    <div class="p-4 sm:p-6">
                        @if ($search !== '')
                            <x-empty-state
                                :title="__('No playlists match “:search”', ['search' => $search])"
                                :description="__('Try a different name or description, or clear the search.')"
                                :action-url="route('admin.playlists.index')"
                                :action-label="__('Clear search')"
                            />
                        @else
                            <x-empty-state
                                :title="__('No playlists yet')"
                                :description="__('Create a playlist, add songs, then activate it to go on air.')"
                                :action-url="route('admin.playlists.create')"
                                :action-label="__('Create Playlist')"
                            />
                        @endif
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                            <thead class="bg-gray-50 dark:bg-gray-950/40">
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    <th scope="col" class="hidden w-12 px-6 py-3 sm:table-cell">#</th>
                                    <th scope="col" class="px-4 py-3 sm:px-6">{{ __('Name') }}</th>
                                    <th scope="col" class="hidden px-6 py-3 lg:table-cell">{{ __('Description') }}</th>
                                    <th scope="col" class="hidden px-6 py-3 md:table-cell">{{ __('Songs') }}</th>
                                    <th scope="col" class="px-4 py-3 sm:px-6">{{ __('Status') }}</th>
                                    <th scope="col" class="px-4 py-3 text-right sm:px-6"><span class="sr-only">{{ __('Actions') }}</span></th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                                @foreach ($playlists as $playlist)
                                    <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                        <td class="hidden px-6 py-4 text-gray-400 tabular-nums sm:table-cell dark:text-gray-500">
                                            {{ $playlists->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-4 py-4 sm:px-6">
                                            <div class="font-medium text-gray-900 dark:text-white">{{ $playlist->name }}</div>
                                            <div class="text-gray-500 md:hidden dark:text-gray-400">
                                                {{ trans_choice(':count song|:count songs', $playlist->songs_count, ['count' => $playlist->songs_count]) }}
                                            </div>
                                        </td>

                                        <td class="hidden max-w-xs px-6 py-4 text-gray-600 lg:table-cell dark:text-gray-300">
                                            <span class="line-clamp-2" title="{{ $playlist->description }}">{{ $playlist->description ?? '—' }}</span>
                                        </td>

                                        <td class="hidden px-6 py-4 md:table-cell">
                                            <span class="inline-flex items-center gap-1.5 rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700 tabular-nums dark:bg-gray-800 dark:text-gray-300">
                                                <svg class="h-3.5 w-3.5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z" />
                                                </svg>
                                                {{ $playlist->songs_count }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-4 sm:px-6">
                                            <x-badge :status="$playlist->is_active ? 'active' : 'inactive'" />
                                        </td>

                                        <td class="px-4 py-4 sm:px-6">
                                            <div class="flex items-center justify-end gap-1">
                                                <!-- Manage Songs -->
                                                <a href="{{ route('admin.playlists.songs', $playlist) }}"
                                                   class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium text-brand-600 transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 dark:text-brand-400 dark:hover:bg-brand-500/10">
                                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                                                    </svg>
                                                    <span class="hidden sm:inline">{{ __('Manage Songs') }}</span>
                                                    <span class="sr-only sm:hidden">{{ __('Manage songs for :name', ['name' => $playlist->name]) }}</span>
                                                </a>

                                                <!-- Edit -->
                                                <a href="{{ route('admin.playlists.edit', $playlist) }}"
                                                   class="rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 hover:text-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-brand-400"
                                                   title="{{ __('Edit') }}">
                                                    <span class="sr-only">{{ __('Edit :name', ['name' => $playlist->name]) }}</span>
                                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                    </svg>
                                                </a>

                                                <!-- Delete -->
                                                <form method="POST" action="{{ route('admin.playlists.destroy', $playlist) }}"
                                                      onsubmit="return confirm('Are you sure you want to delete this playlist?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="rounded-lg p-2 text-gray-500 transition hover:bg-red-50 hover:text-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 dark:text-gray-400 dark:hover:bg-red-500/10 dark:hover:text-red-400"
                                                            title="{{ __('Delete') }}">
                                                        <span class="sr-only">{{ __('Delete :name', ['name' => $playlist->name]) }}</span>
                                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($playlists->hasPages())
                        <div class="border-t border-gray-200 px-4 py-3 sm:px-6 dark:border-gray-800">
                            {{ $playlists->links() }}
                        </div>
                    @endif
                @endif
            </x-card>
        </div>
    </div>
</x-app-layout>
