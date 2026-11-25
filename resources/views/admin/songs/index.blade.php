<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-gray-900 sm:text-2xl dark:text-white">
                    {{ __('Songs') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('Manage the CDR Radio music library.') }}
                </p>
            </div>

            <x-primary-button :href="route('admin.songs.create')">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
                {{ __('Upload Song') }}
            </x-primary-button>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-card :padding="false">
                <!-- Toolbar -->
                <div class="flex flex-col gap-3 border-b border-gray-200 p-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-gray-800">
                    <form method="GET" action="{{ route('admin.songs.index') }}" class="flex w-full gap-2 sm:max-w-md" role="search">
                        <label for="song-search" class="sr-only">{{ __('Search songs') }}</label>
                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute start-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                            <x-text-input
                                id="song-search"
                                type="search"
                                name="search"
                                :value="$search"
                                :placeholder="__('Search by title or artist…')"
                                class="block w-full ps-9 text-sm"
                            />
                        </div>
                        <x-secondary-button type="submit">{{ __('Search') }}</x-secondary-button>
                        @if ($search !== '')
                            <x-secondary-button :href="route('admin.songs.index')">
                                {{ __('Clear') }}
                            </x-secondary-button>
                        @endif
                    </form>

                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        @if ($songs->total() > 0)
                            {{ __('Showing :from–:to of :total', ['from' => $songs->firstItem(), 'to' => $songs->lastItem(), 'total' => $songs->total()]) }}
                        @endif
                    </p>
                </div>

                @if ($songs->isEmpty())
                    <div class="p-4 sm:p-6">
                        @if ($search !== '')
                            <x-empty-state
                                :title="__('No songs match “:search”', ['search' => $search])"
                                :description="__('Try a different title or artist, or clear the search.')"
                                :action-url="route('admin.songs.index')"
                                :action-label="__('Clear search')"
                            />
                        @else
                            <x-empty-state
                                :title="__('No songs uploaded yet')"
                                :description="__('Upload your first song to start building playlists.')"
                                :action-url="route('admin.songs.create')"
                                :action-label="__('Upload Song')"
                            />
                        @endif
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                            <thead class="bg-gray-50 dark:bg-gray-950/40">
                                <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    <th scope="col" class="hidden w-12 px-6 py-3 sm:table-cell">#</th>
                                    <th scope="col" class="px-4 py-3 sm:px-6">{{ __('Title') }}</th>
                                    <th scope="col" class="hidden px-6 py-3 md:table-cell">{{ __('Artist') }}</th>
                                    <th scope="col" class="hidden px-6 py-3 lg:table-cell">{{ __('Duration') }}</th>
                                    <th scope="col" class="hidden px-6 py-3 lg:table-cell">{{ __('File Size') }}</th>
                                    <th scope="col" class="px-4 py-3 sm:px-6">{{ __('Status') }}</th>
                                    <th scope="col" class="px-4 py-3 text-right sm:px-6"><span class="sr-only">{{ __('Actions') }}</span></th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                                @foreach ($songs as $song)
                                    <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                        <td class="hidden px-6 py-4 text-gray-400 tabular-nums sm:table-cell dark:text-gray-500">
                                            {{ $songs->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-4 py-4 sm:px-6">
                                            <div class="font-medium text-gray-900 dark:text-white">{{ $song->title }}</div>
                                            <div class="text-gray-500 md:hidden dark:text-gray-400">{{ $song->artist ?? __('Unknown') }}</div>
                                        </td>

                                        <td class="hidden px-6 py-4 text-gray-600 md:table-cell dark:text-gray-300">
                                            {{ $song->artist ?? __('Unknown') }}
                                        </td>

                                        <td class="hidden px-6 py-4 text-gray-600 tabular-nums lg:table-cell dark:text-gray-300">
                                            {{ $song->duration_seconds ? gmdate('i:s', $song->duration_seconds) : __('Unknown') }}
                                        </td>

                                        <td class="hidden px-6 py-4 text-gray-600 tabular-nums lg:table-cell dark:text-gray-300">
                                            {{ $song->file_size ? number_format($song->file_size / 1048576, 2) . ' MB' : __('Unknown') }}
                                        </td>

                                        <td class="px-4 py-4 sm:px-6">
                                            <x-badge :status="$song->is_active ? 'active' : 'inactive'" />
                                        </td>

                                        <td class="px-4 py-4 sm:px-6">
                                            <div class="flex items-center justify-end gap-1">
                                                <!-- Edit -->
                                                <a href="{{ route('admin.songs.edit', $song) }}"
                                                   class="rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 hover:text-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-brand-400"
                                                   title="{{ __('Edit') }}">
                                                    <span class="sr-only">{{ __('Edit :title', ['title' => $song->title]) }}</span>
                                                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                    </svg>
                                                </a>

                                                <!-- Activate / Deactivate -->
                                                <form method="POST" action="{{ route('admin.songs.toggle-status', $song) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                            @class([
                                                                'rounded-lg p-2 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500',
                                                                'text-gray-500 hover:bg-amber-50 hover:text-amber-600 dark:text-gray-400 dark:hover:bg-amber-500/10 dark:hover:text-amber-400' => $song->is_active,
                                                                'text-gray-500 hover:bg-emerald-50 hover:text-emerald-600 dark:text-gray-400 dark:hover:bg-emerald-500/10 dark:hover:text-emerald-400' => ! $song->is_active,
                                                            ])
                                                            title="{{ $song->is_active ? __('Deactivate') : __('Activate') }}">
                                                        <span class="sr-only">{{ ($song->is_active ? __('Deactivate') : __('Activate')) . ' ' . $song->title }}</span>
                                                        @if ($song->is_active)
                                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25v13.5m-7.5-13.5v13.5" />
                                                            </svg>
                                                        @else
                                                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z" />
                                                            </svg>
                                                        @endif
                                                    </button>
                                                </form>

                                                <!-- Delete -->
                                                <form method="POST" action="{{ route('admin.songs.destroy', $song) }}"
                                                      onsubmit="return confirm('Are you sure you want to delete this song?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="rounded-lg p-2 text-gray-500 transition hover:bg-red-50 hover:text-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 dark:text-gray-400 dark:hover:bg-red-500/10 dark:hover:text-red-400"
                                                            title="{{ __('Delete') }}">
                                                        <span class="sr-only">{{ __('Delete :title', ['title' => $song->title]) }}</span>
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

                    @if ($songs->hasPages())
                        <div class="border-t border-gray-200 px-4 py-3 sm:px-6 dark:border-gray-800">
                            {{ $songs->links() }}
                        </div>
                    @endif
                @endif
            </x-card>
        </div>
    </div>
</x-app-layout>
