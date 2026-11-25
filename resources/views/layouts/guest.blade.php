<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Theme: dark by default, applied before paint to avoid a flash -->
        <script>
            (function () {
                try {
                    var t = localStorage.getItem('theme');
                    document.documentElement.classList.toggle('dark', t !== 'light');
                } catch (e) {
                    document.documentElement.classList.add('dark');
                }
            })();
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full font-sans text-gray-900 antialiased dark:text-gray-100">
        <div class="flex min-h-screen bg-gray-50 dark:bg-gray-950">
            <!-- Brand panel (large screens) -->
            <aside class="relative hidden w-1/2 flex-col justify-between overflow-hidden bg-gradient-to-br from-brand-600 via-brand-700 to-gray-900 p-12 text-white lg:flex">
                <a href="/" class="flex items-center gap-3">
                    <x-application-logo class="h-10 w-auto fill-current text-white" />
                    <span class="leading-tight">
                        <span class="block text-lg font-semibold tracking-wide">CDR Group</span>
                        <span class="block text-sm text-brand-100">{{ __('Radio Admin') }}</span>
                    </span>
                </a>

                <div class="relative max-w-md">
                    <h1 class="text-3xl font-bold tracking-tight">{{ __('Your station, in one place.') }}</h1>
                    <p class="mt-3 text-brand-100">{{ __('Manage songs, build playlists and control what goes on air for CDR Radio.') }}</p>
                </div>

                <p class="relative text-xs text-brand-200">&copy; {{ date('Y') }} CDR Group</p>

                <svg class="pointer-events-none absolute -bottom-16 -end-16 h-96 w-96 text-white/10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="0.75" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.348 14.651a3.75 3.75 0 010-5.303m5.304 0a3.75 3.75 0 010 5.303m-7.425 2.122a6.75 6.75 0 010-9.546m9.546 0a6.75 6.75 0 010 9.546M5.106 18.894c-3.808-3.808-3.808-9.98 0-13.789m13.788 0c3.808 3.808 3.808 9.981 0 13.79M12 12h.008v.007H12V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
            </aside>

            <!-- Form panel -->
            <main class="relative flex w-full flex-1 flex-col items-center justify-center px-4 py-12 sm:px-6 lg:w-1/2">
                <x-theme-toggle class="absolute end-4 top-4" />

                <div class="w-full max-w-md">
                    <!-- Mobile branding -->
                    <a href="/" class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                        <x-application-logo class="h-10 w-auto fill-current text-brand-600 dark:text-brand-400" />
                        <span class="leading-tight">
                            <span class="block text-lg font-semibold text-gray-900 dark:text-white">CDR Group</span>
                            <span class="block text-sm text-gray-500 dark:text-gray-400">{{ __('Radio Admin') }}</span>
                        </span>
                    </a>

                    @isset($title)
                        <div class="mb-6 text-center lg:text-start">
                            <h2 class="text-2xl font-semibold tracking-tight text-gray-900 dark:text-white">{{ $title }}</h2>
                            @isset($subtitle)
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $subtitle }}</p>
                            @endisset
                        </div>
                    @endisset

                    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8 dark:border-gray-800 dark:bg-gray-900">
                        {{ $slot }}
                    </div>

                    @isset($below)
                        <div class="mt-6 text-center text-sm text-gray-500 dark:text-gray-400">{{ $below }}</div>
                    @endisset
                </div>
            </main>
        </div>
    </body>
</html>
