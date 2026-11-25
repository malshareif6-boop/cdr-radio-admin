@php
    $icons = [
        'music' => 'M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z',
        'list' => 'M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z',
        'play' => 'M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z',
        'signal' => 'M9.348 14.651a3.75 3.75 0 010-5.303m5.304 0a3.75 3.75 0 010 5.303m-7.425 2.122a6.75 6.75 0 010-9.546m9.546 0a6.75 6.75 0 010 9.546M5.106 18.894c-3.808-3.808-3.808-9.98 0-13.789m13.788 0c3.808 3.808 3.808 9.981 0 13.79M12 12h.008v.007H12V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
        'plus' => 'M12 4.5v15m7.5-7.5h-15',
        'arrow' => 'M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3',
    ];

    $stats = [
        [
            'label' => __('Total Songs'),
            'value' => number_format($totalSongs),
            'hint' => __('Songs in library'),
            'icon' => 'music',
            'tone' => 'bg-brand-50 text-brand-600 ring-brand-600/10 dark:bg-brand-500/10 dark:text-brand-300 dark:ring-brand-400/20',
            'href' => route('admin.songs.index'),
        ],
        [
            'label' => __('Total Playlists'),
            'value' => number_format($totalPlaylists),
            'hint' => __('Created playlists'),
            'icon' => 'list',
            'tone' => 'bg-sky-50 text-sky-600 ring-sky-600/10 dark:bg-sky-500/10 dark:text-sky-300 dark:ring-sky-400/20',
            'href' => route('admin.playlists.index'),
        ],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-gray-900 sm:text-2xl dark:text-white">
                    {{ __('Admin Dashboard') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('CDR Group Radio') }} &middot; {{ now()->format('l, j F Y') }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <x-secondary-button :href="route('admin.playlists.create')">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['plus'] }}" />
                    </svg>
                    {{ __('New Playlist') }}
                </x-secondary-button>
                <x-primary-button :href="route('admin.songs.create')">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['plus'] }}" />
                    </svg>
                    {{ __('Add Song') }}
                </x-primary-button>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            <!-- Welcome banner -->
            <div class="relative overflow-hidden rounded-xl bg-gradient-to-br from-brand-600 to-brand-800 p-6 text-white shadow-sm sm:p-8 dark:from-brand-700 dark:to-gray-900 dark:ring-1 dark:ring-inset dark:ring-white/10">
                <div class="relative max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-widest text-brand-100">CDR Group</p>
                    <h3 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">{{ __('Welcome to CDR Radio!') }}</h3>
                    <p class="mt-2 text-sm text-brand-100 sm:text-base">
                        {{ __('Manage your songs, playlists, and internet radio stream.') }}
                    </p>
                </div>
                <svg class="pointer-events-none absolute -end-6 -top-6 h-40 w-40 text-white/10 sm:h-56 sm:w-56" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['signal'] }}" />
                </svg>
            </div>

            <!-- Statistics -->
            <section aria-labelledby="stats-heading">
                <h3 id="stats-heading" class="sr-only">{{ __('Statistics') }}</h3>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($stats as $stat)
                        <a href="{{ $stat['href'] }}" class="group block rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
                            <x-card class="h-full transition group-hover:border-brand-300 dark:group-hover:border-brand-500/40">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $stat['label'] }}</p>
                                    <span class="rounded-lg p-2 ring-1 ring-inset {{ $stat['tone'] }}" aria-hidden="true">
                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$stat['icon']] }}" />
                                        </svg>
                                    </span>
                                </div>
                                <p class="mt-3 text-3xl font-semibold tracking-tight text-gray-900 dark:text-white">{{ $stat['value'] }}</p>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $stat['hint'] }}</p>
                            </x-card>
                        </a>
                    @endforeach

                    <!-- Active Playlist -->
                    <x-card class="h-full">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Active Playlist') }}</p>
                            <span class="rounded-lg bg-emerald-50 p-2 text-emerald-600 ring-1 ring-inset ring-emerald-600/10 dark:bg-emerald-500/10 dark:text-emerald-300 dark:ring-emerald-400/20" aria-hidden="true">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['play'] }}" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-3 truncate text-xl font-semibold tracking-tight text-gray-900 dark:text-white" title="{{ $activePlaylist?->name }}">
                            {{ $activePlaylist?->name ?? __('No active playlist') }}
                        </p>
                        <div class="mt-2 flex items-center gap-2">
                            @if ($activePlaylist)
                                <x-badge status="active" />
                            @else
                                <x-badge status="warning" :label="__('None')" />
                            @endif
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ __('Current active playlist') }}</span>
                        </div>
                    </x-card>

                    <!-- Radio Stream -->
                    <x-card class="h-full">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Radio Stream') }}</p>
                            <span class="rounded-lg bg-gray-100 p-2 text-gray-500 ring-1 ring-inset ring-gray-500/10 dark:bg-gray-800 dark:text-gray-400 dark:ring-gray-400/20" aria-hidden="true">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['signal'] }}" />
                                </svg>
                            </span>
                        </div>
                        <p class="mt-3 text-xl font-semibold tracking-tight text-gray-900 dark:text-white">{{ __('Not checked') }}</p>
                        <div class="mt-2 flex items-center gap-2">
                            <x-badge status="neutral" :label="__('Unknown')" />
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ __('Stream connection status') }}</span>
                        </div>
                    </x-card>
                </div>
            </section>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Quick Actions -->
                <x-card class="lg:col-span-2">
                    <x-slot name="header">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('Quick Actions') }}</h3>
                    </x-slot>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach ([
                            ['href' => route('admin.songs.index'), 'icon' => 'music', 'title' => __('Manage Songs'), 'text' => __('Add, edit and activate songs')],
                            ['href' => route('admin.playlists.index'), 'icon' => 'list', 'title' => __('Manage Playlists'), 'text' => __('Create playlists and order songs')],
                        ] as $action)
                            <a href="{{ $action['href'] }}"
                               class="group flex items-center gap-4 rounded-lg border border-gray-200 p-4 transition hover:border-brand-300 hover:bg-brand-50/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 dark:border-gray-800 dark:hover:border-brand-500/40 dark:hover:bg-brand-500/5">
                                <span class="rounded-lg bg-brand-50 p-2 text-brand-600 dark:bg-brand-500/10 dark:text-brand-300" aria-hidden="true">
                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$action['icon']] }}" />
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block font-medium text-gray-900 dark:text-white">{{ $action['title'] }}</span>
                                    <span class="block text-sm text-gray-500 dark:text-gray-400">{{ $action['text'] }}</span>
                                </span>
                                <svg class="h-4 w-4 text-gray-400 transition group-hover:translate-x-0.5 group-hover:text-brand-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['arrow'] }}" />
                                </svg>
                            </a>
                        @endforeach

                        <div class="flex items-center gap-4 rounded-lg border border-dashed border-gray-300 p-4 sm:col-span-2 dark:border-gray-700" aria-disabled="true">
                            <span class="rounded-lg bg-gray-100 p-2 text-gray-400 dark:bg-gray-800 dark:text-gray-500" aria-hidden="true">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['signal'] }}" />
                                </svg>
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-medium text-gray-500 dark:text-gray-400">{{ __('Stream Status') }}</span>
                                <span class="block text-sm text-gray-400 dark:text-gray-500">{{ __('Coming soon') }}</span>
                            </span>
                        </div>
                    </div>
                </x-card>

                <!-- Now On Air -->
                <x-card>
                    <x-slot name="header">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('Now On Air') }}</h3>
                            @if ($activePlaylist)
                                <span class="relative flex h-2.5 w-2.5" aria-hidden="true">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60 motion-reduce:hidden"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                </span>
                            @endif
                        </div>
                    </x-slot>

                    @if ($activePlaylist)
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Active playlist') }}</p>
                        <p class="mt-1 break-words text-lg font-semibold text-gray-900 dark:text-white">{{ $activePlaylist->name }}</p>
                        <x-secondary-button :href="route('admin.playlists.songs', $activePlaylist)" class="mt-5 w-full">
                            {{ __('Manage playlist songs') }}
                        </x-secondary-button>
                    @else
                        <x-empty-state
                            :title="__('No active playlist')"
                            :description="__('Activate a playlist to start broadcasting.')"
                            :action-url="route('admin.playlists.index')"
                            :action-label="__('Go to Playlists')"
                        />
                    @endif
                </x-card>
            </div>

        </div>
    </div>
</x-app-layout>
