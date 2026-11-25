@php
    $selectedIds = array_map('intval', (array) old('songs', $playlist->songs->pluck('id')->all()));
    $attachedCount = $playlist->songs->count();

    // Controller orders songs as: attached (pivot position) first, then available.
    // DOM order below must stay the same, because checkbox order defines saved positions.
    $attachedSongs = $songs->take($attachedCount);
    $availableSongs = $songs->slice($attachedCount);
    $inactiveAttached = $attachedSongs->where('is_active', false)->count();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <nav class="text-sm text-gray-500 dark:text-gray-400" aria-label="{{ __('Breadcrumb') }}">
                    <a href="{{ route('admin.playlists.index') }}" class="hover:text-gray-700 dark:hover:text-gray-200">{{ __('Playlists') }}</a>
                    <span class="mx-1" aria-hidden="true">/</span>
                    <span>{{ __('Manage Songs') }}</span>
                </nav>
                <h2 class="mt-1 flex flex-wrap items-center gap-2 text-xl font-semibold tracking-tight text-gray-900 sm:text-2xl dark:text-white">
                    <span class="truncate">{{ $playlist->name }}</span>
                    <x-badge :status="$playlist->is_active ? 'active' : 'inactive'" />
                </h2>
            </div>

            <x-secondary-button :href="route('admin.playlists.index')">
                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                {{ __('Back to Playlists') }}
            </x-secondary-button>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-200">
                    <ul class="list-disc space-y-1 ps-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Info -->
            <div class="flex gap-3 rounded-xl border border-gray-200 bg-white p-4 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                </svg>
                <div class="space-y-1">
                    <p>{{ __('Tick the songs you want in this playlist, then save. Selected songs are saved in the order shown.') }}</p>
                    <p>{{ __('Inactive songs stay attached to the playlist but are excluded from the radio stream.') }}</p>
                </div>
            </div>

            @if ($songs->isEmpty())
                <x-card>
                    <x-empty-state
                        :title="__('No songs available')"
                        :description="__('Upload and activate songs first, then add them to this playlist.')"
                        :action-url="route('admin.songs.create')"
                        :action-label="__('Upload Song')"
                    />
                </x-card>
            @else
                <form method="POST" action="{{ route('admin.playlists.songs.update', $playlist) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Attached songs -->
                    <x-card :padding="false">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-4 py-3 sm:px-6 dark:border-gray-800">
                            <div>
                                <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('In this playlist') }}</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Untick to remove. Use the arrows to reorder.') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                @if ($inactiveAttached > 0)
                                    <x-badge status="warning" :label="trans_choice(':count inactive|:count inactive', $inactiveAttached, ['count' => $inactiveAttached])" />
                                @endif
                                <span class="rounded-md bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-700 tabular-nums dark:bg-brand-500/10 dark:text-brand-300">
                                    {{ trans_choice(':count song|:count songs', $attachedCount, ['count' => $attachedCount]) }}
                                </span>
                            </div>
                        </div>

                        @if ($attachedSongs->isEmpty())
                            <div class="p-4 sm:p-6">
                                <x-empty-state
                                    :title="__('No songs in this playlist yet')"
                                    :description="__('Select songs from the list below and save.')"
                                />
                            </div>
                        @else
                            <ol class="divide-y divide-gray-200 dark:divide-gray-800">
                                @foreach ($attachedSongs as $song)
                                    <li @class([
                                        'flex items-center gap-3 px-4 py-3 sm:px-6',
                                        'bg-amber-50/60 dark:bg-amber-500/5' => ! $song->is_active,
                                    ])>
                                        <span class="w-6 shrink-0 text-center text-xs font-medium text-gray-400 tabular-nums dark:text-gray-500">{{ $loop->iteration }}</span>

                                        <label class="flex min-w-0 flex-1 cursor-pointer items-center gap-3">
                                            <input type="checkbox" name="songs[]" value="{{ $song->id }}"
                                                class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-800 dark:focus:ring-offset-gray-900"
                                                @checked(in_array($song->id, $selectedIds, true))>

                                            <span class="min-w-0">
                                                <span @class([
                                                    'block truncate font-medium',
                                                    'text-gray-900 dark:text-white' => $song->is_active,
                                                    'text-gray-500 dark:text-gray-400' => ! $song->is_active,
                                                ])>{{ $song->title }}</span>
                                                @if ($song->artist)
                                                    <span class="block truncate text-sm text-gray-500 dark:text-gray-400">{{ $song->artist }}</span>
                                                @endif
                                            </span>
                                        </label>

                                        @unless ($song->is_active)
                                            <span class="hidden shrink-0 sm:inline-flex">
                                                <x-badge status="warning" :label="__('Inactive — excluded from the stream')" />
                                            </span>
                                            <span class="shrink-0 sm:hidden">
                                                <x-badge status="warning" :label="__('Inactive')" title="{{ __('Excluded from the stream') }}" />
                                            </span>
                                        @endunless

                                        <!-- Move controls -->
                                        <div class="flex shrink-0 gap-1">
                                            <button type="submit" form="move-song-form" name="direction" value="up"
                                                formaction="{{ route('admin.playlists.songs.move', [$playlist, $song]) }}"
                                                class="rounded-lg p-1.5 text-gray-500 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 disabled:cursor-not-allowed disabled:opacity-30 disabled:hover:bg-transparent dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white"
                                                title="{{ __('Move Up') }}"
                                                @disabled($loop->first)>
                                                <span class="sr-only">{{ __('Move :title up', ['title' => $song->title]) }}</span>
                                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
                                                </svg>
                                            </button>

                                            <button type="submit" form="move-song-form" name="direction" value="down"
                                                formaction="{{ route('admin.playlists.songs.move', [$playlist, $song]) }}"
                                                class="rounded-lg p-1.5 text-gray-500 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 disabled:cursor-not-allowed disabled:opacity-30 disabled:hover:bg-transparent dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white"
                                                title="{{ __('Move Down') }}"
                                                @disabled($loop->last)>
                                                <span class="sr-only">{{ __('Move :title down', ['title' => $song->title]) }}</span>
                                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                                </svg>
                                            </button>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </x-card>

                    <!-- Available songs -->
                    <x-card :padding="false">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-4 py-3 sm:px-6 dark:border-gray-800">
                            <div>
                                <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('Available songs') }}</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Active songs not in this playlist. Ticked songs are added to the end.') }}</p>
                            </div>
                            <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700 tabular-nums dark:bg-gray-800 dark:text-gray-300">
                                {{ trans_choice(':count song|:count songs', $availableSongs->count(), ['count' => $availableSongs->count()]) }}
                            </span>
                        </div>

                        @if ($availableSongs->isEmpty())
                            <div class="p-4 sm:p-6">
                                <x-empty-state
                                    :title="__('All active songs are already in this playlist')"
                                    :description="__('Upload more songs to add them here.')"
                                    :action-url="route('admin.songs.create')"
                                    :action-label="__('Upload Song')"
                                />
                            </div>
                        @else
                            <ul class="divide-y divide-gray-200 dark:divide-gray-800">
                                @foreach ($availableSongs as $song)
                                    <li>
                                        <label class="flex cursor-pointer items-center gap-3 px-4 py-3 transition hover:bg-gray-50 sm:px-6 dark:hover:bg-gray-800/40">
                                            <input type="checkbox" name="songs[]" value="{{ $song->id }}"
                                                class="h-4 w-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500 dark:border-gray-600 dark:bg-gray-800 dark:focus:ring-offset-gray-900"
                                                @checked(in_array($song->id, $selectedIds, true))>

                                            <span class="min-w-0">
                                                <span class="block truncate font-medium text-gray-900 dark:text-white">{{ $song->title }}</span>
                                                @if ($song->artist)
                                                    <span class="block truncate text-sm text-gray-500 dark:text-gray-400">{{ $song->artist }}</span>
                                                @endif
                                            </span>
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </x-card>

                    <!-- Actions -->
                    <div class="sticky bottom-0 -mx-4 flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50/90 px-4 py-4 backdrop-blur sm:mx-0 sm:rounded-xl sm:border sm:px-6 dark:border-gray-800 dark:bg-gray-950/90">
                        <x-secondary-button :href="route('admin.playlists.index')">{{ __('Cancel') }}</x-secondary-button>
                        <x-primary-button>{{ __('Save Playlist Songs') }}</x-primary-button>
                    </div>
                </form>
            @endif

            {{-- Shared target for Move Up / Move Down buttons (forms cannot be nested). --}}
            <form id="move-song-form" method="POST" class="hidden">
                @csrf
                @method('PATCH')
            </form>

        </div>
    </div>
</x-app-layout>
