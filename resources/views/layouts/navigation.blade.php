@php
    $isAdmin = (bool) Auth::user()?->is_admin;

    $icons = [
        'home' => 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
        'chart' => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z',
        'music' => 'M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z',
        'list' => 'M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z',
        'user' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
    ];

    $sections = [
        ['title' => null, 'links' => [
            ['route' => 'dashboard', 'active' => 'dashboard', 'label' => __('Dashboard'), 'icon' => 'home'],
        ]],
    ];

    if ($isAdmin) {
        $sections[] = ['title' => __('Administration'), 'links' => [
            ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => __('Admin Dashboard'), 'icon' => 'chart'],
            ['route' => 'admin.songs.index', 'active' => 'admin.songs.*', 'label' => __('Songs'), 'icon' => 'music'],
            ['route' => 'admin.playlists.index', 'active' => 'admin.playlists.*', 'label' => __('Playlists'), 'icon' => 'list'],
        ]];
    }

    $sections[] = ['title' => __('Account'), 'links' => [
        ['route' => 'profile.edit', 'active' => 'profile.*', 'label' => __('Profile'), 'icon' => 'user'],
    ]];
@endphp

<!-- Mobile overlay -->
<div
    x-show="sidebarOpen"
    x-cloak
    x-transition.opacity
    @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-gray-950/60 lg:hidden"
    aria-hidden="true"
></div>

<!-- Sidebar -->
<aside
    id="app-sidebar"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 start-0 z-50 flex w-64 -translate-x-full flex-col border-e border-gray-200 bg-white transition-transform duration-200 ease-out lg:translate-x-0 dark:border-gray-800 dark:bg-gray-900"
    aria-label="{{ __('Sidebar') }}"
>
    <!-- Branding -->
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-gray-200 px-5 dark:border-gray-800">
        <a href="{{ route($isAdmin ? 'admin.dashboard' : 'dashboard') }}" class="flex items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
            <x-application-logo class="h-8 w-auto fill-current text-brand-600 dark:text-brand-400" />
            <span class="leading-tight">
                <span class="block text-sm font-semibold tracking-wide text-gray-900 dark:text-white">CDR Group</span>
                <span class="block text-xs text-gray-500 dark:text-gray-400">{{ __('Radio Admin') }}</span>
            </span>
        </a>

        <button type="button" @click="sidebarOpen = false" class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600 lg:hidden dark:hover:bg-gray-800 dark:hover:text-gray-200">
            <span class="sr-only">{{ __('Close sidebar') }}</span>
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Links -->
    <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5" aria-label="{{ __('Main navigation') }}">
        @foreach ($sections as $section)
            <div>
                @if ($section['title'])
                    <p class="mb-2 px-3 text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">{{ $section['title'] }}</p>
                @endif

                <ul class="space-y-1">
                    @foreach ($section['links'] as $link)
                        @php $active = request()->routeIs($link['active']); @endphp
                        <li>
                            <a
                                href="{{ route($link['route']) }}"
                                @if ($active) aria-current="page" @endif
                                @class([
                                    'group flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500',
                                    'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-300' => $active,
                                    'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-gray-100' => ! $active,
                                ])
                            >
                                <svg @class([
                                    'h-5 w-5 shrink-0',
                                    'text-brand-600 dark:text-brand-400' => $active,
                                    'text-gray-400 group-hover:text-gray-500 dark:text-gray-500 dark:group-hover:text-gray-300' => ! $active,
                                ]) xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$link['icon']] }}" />
                                </svg>
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    <!-- Sidebar footer -->
    <div class="shrink-0 border-t border-gray-200 p-4 dark:border-gray-800">
        <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-100 text-sm font-semibold text-brand-700 dark:bg-brand-500/20 dark:text-brand-300" aria-hidden="true">
                {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-medium text-gray-900 dark:text-gray-100">{{ Auth::user()->name }}</p>
                <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
            </div>
        </div>

        <!-- Authentication -->
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-gray-100">
                <svg class="h-5 w-5 text-gray-400 dark:text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                </svg>
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</aside>

<!-- Top bar -->
<div class="sticky top-0 z-30 flex h-16 shrink-0 items-center gap-3 border-b border-gray-200 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8 dark:border-gray-800 dark:bg-gray-900/80">
    <!-- Hamburger -->
    <button
        type="button"
        @click="sidebarOpen = true"
        :aria-expanded="sidebarOpen.toString()"
        aria-controls="app-sidebar"
        class="-ms-1 rounded-lg p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 lg:hidden dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-gray-200"
    >
        <span class="sr-only">{{ __('Open sidebar') }}</span>
        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>

    <!-- Mobile branding -->
    <span class="text-sm font-semibold text-gray-900 lg:hidden dark:text-white">CDR Group</span>

    <div class="ms-auto flex items-center gap-2">
        @if ($isAdmin)
            <x-badge status="info" :label="__('Admin')" class="hidden sm:inline-flex" />
        @endif

        <x-theme-toggle />

        <!-- User dropdown -->
        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button class="inline-flex items-center gap-2 rounded-lg px-2 py-1.5 text-sm font-medium text-gray-600 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-100 text-xs font-semibold text-brand-700 dark:bg-brand-500/20 dark:text-brand-300" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <span class="hidden max-w-[10rem] truncate sm:block">{{ Auth::user()->name }}</span>
                    <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </x-slot>

            <x-slot name="content">
                <div class="border-b border-gray-100 px-4 py-2 dark:border-gray-700">
                    <p class="truncate text-sm font-medium text-gray-900 dark:text-gray-100">{{ Auth::user()->name }}</p>
                    <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                </div>

                <x-dropdown-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-dropdown-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>
    </div>
</div>
