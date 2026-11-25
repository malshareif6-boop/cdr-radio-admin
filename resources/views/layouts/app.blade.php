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
    <body class="h-full font-sans antialiased text-gray-900 dark:text-gray-100">
        <div
            x-data="{ sidebarOpen: false }"
            @keydown.escape.window="sidebarOpen = false"
            class="flex min-h-screen flex-col bg-gray-50 lg:ps-64 dark:bg-gray-950"
        >
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900/50">
                    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Flash Messages -->
            <x-flash class="mx-auto w-full max-w-7xl px-4 pt-6 sm:px-6 lg:px-8" />

            <!-- Page Content -->
            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="border-t border-gray-200 dark:border-gray-800">
                <div class="mx-auto max-w-7xl px-4 py-4 text-center text-xs text-gray-500 sm:px-6 lg:px-8 dark:text-gray-400">
                    &copy; {{ date('Y') }} CDR Group &middot; {{ config('app.name', 'Laravel') }}
                </div>
            </footer>
        </div>
    </body>
</html>
