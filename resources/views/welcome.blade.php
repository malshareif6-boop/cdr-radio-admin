<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="CDR Group Internet Radio — one centrally managed music stream for every restaurant branch.">

        <title>CDR Group Internet Radio</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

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
    <body class="min-h-full bg-gray-50 font-sans text-gray-900 antialiased dark:bg-gray-950 dark:text-gray-100">
        @php
            $icons = [
                'signal' => 'M9.348 14.651a3.75 3.75 0 010-5.303m5.304 0a3.75 3.75 0 010 5.303m-7.425 2.122a6.75 6.75 0 010-9.546m9.546 0a6.75 6.75 0 010 9.546M5.106 18.894c-3.808-3.808-3.808-9.98 0-13.789m13.788 0c3.808 3.808 3.808 9.981 0 13.79M12 12h.008v.007H12V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
                'building' => 'M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z',
                'shield' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
                'list' => 'M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z',
                'clock' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z',
                'music' => 'M9 9l10.5-3m0 6.553v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 11-.99-3.467l2.31-.66a2.25 2.25 0 001.632-2.163zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 01-1.632 2.163l-1.32.377a1.803 1.803 0 01-.99-3.467l2.31-.66A2.25 2.25 0 009 15.553z',
            ];

            $benefits = [
                ['icon' => 'building', 'title' => __('Consistent in every branch'), 'text' => __('Every restaurant plays the same approved music, so guests get the same CDR Group atmosphere wherever they dine.')],
                ['icon' => 'shield', 'title' => __('Centrally controlled'), 'text' => __('Head office manages songs and playlists in one place. No USB sticks, personal phones or unapproved content in branches.')],
                ['icon' => 'clock', 'title' => __('Saves staff time'), 'text' => __('Branch teams simply open the stream. Music updates reach every location instantly, with nothing to set up on site.')],
            ];

            $steps = [
                ['icon' => 'music', 'title' => __('Upload songs'), 'text' => __('Admins upload approved MP3s to the central music library.')],
                ['icon' => 'list', 'title' => __('Build a playlist'), 'text' => __('Songs are organised into ordered playlists for each mood or time of day.')],
                ['icon' => 'signal', 'title' => __('Go on air'), 'text' => __('Activate a playlist and it streams to every connected branch.')],
            ];
        @endphp

        <!-- Header -->
        <header class="sticky top-0 z-30 border-b border-gray-200/80 bg-white/80 backdrop-blur dark:border-gray-800/80 dark:bg-gray-950/80">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="/" class="flex items-center gap-3">
                    <x-application-logo class="h-8 w-auto fill-current text-brand-600 dark:text-brand-400" />
                    <span class="leading-tight">
                        <span class="block text-sm font-semibold tracking-wide text-gray-900 dark:text-white">CDR Group</span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400">{{ __('Internet Radio') }}</span>
                    </span>
                </a>

                <nav class="flex items-center gap-2" aria-label="{{ __('Account') }}">
                    <x-theme-toggle />

                    @if (Route::has('login'))
                        @auth
                            <x-primary-button :href="url('/dashboard')">{{ __('Dashboard') }}</x-primary-button>
                        @else
                            <a href="{{ route('login') }}" class="hidden rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 sm:inline-flex dark:text-gray-200 dark:hover:bg-gray-800 dark:hover:text-white">
                                {{ __('Log in') }}
                            </a>
                            @if (Route::has('register'))
                                <x-primary-button :href="route('register')" class="hidden sm:inline-flex">{{ __('Register') }}</x-primary-button>
                            @endif
                            <x-primary-button :href="route('login')" class="sm:hidden">{{ __('Log in') }}</x-primary-button>
                        @endauth
                    @endif
                </nav>
            </div>
        </header>

        <main>
            <!-- Hero -->
            <section class="relative overflow-hidden">
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-brand-50 to-transparent dark:from-brand-500/10" aria-hidden="true"></div>
                <svg class="pointer-events-none absolute -end-24 -top-24 h-[28rem] w-[28rem] text-brand-500/10 dark:text-brand-400/10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="0.6" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['signal'] }}" />
                </svg>

                <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-2 lg:px-8">
                    <div class="text-center lg:text-start">
                        <span class="inline-flex items-center gap-2 rounded-full bg-brand-100 px-3 py-1 text-xs font-semibold text-brand-700 dark:bg-brand-500/15 dark:text-brand-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
                            {{ __('For CDR Group restaurant branches') }}
                        </span>

                        <h1 class="mt-6 text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl dark:text-white">
                            {{ __('One radio station for') }}
                            <span class="text-brand-600 dark:text-brand-400">{{ __('every branch') }}</span>
                        </h1>

                        <p class="mx-auto mt-5 max-w-xl text-base text-gray-600 sm:text-lg lg:mx-0 dark:text-gray-300">
                            {{ __('CDR Group Internet Radio is a centralized music service. Head office curates the music once, and every restaurant streams the same approved playlist — simple, consistent and fully under control.') }}
                        </p>

                        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row lg:justify-start">
                            @auth
                                <x-primary-button :href="url('/dashboard')" class="px-6 py-3">{{ __('Go to Dashboard') }}</x-primary-button>
                            @else
                                @if (Route::has('login'))
                                    <x-primary-button :href="route('login')" class="px-6 py-3">{{ __('Log in') }}</x-primary-button>
                                @endif
                                @if (Route::has('register'))
                                    <x-secondary-button :href="route('register')" class="px-6 py-3">{{ __('Create an account') }}</x-secondary-button>
                                @endif
                            @endauth
                        </div>
                    </div>

                    <!-- Visual: now-playing card -->
                    <div class="mx-auto w-full max-w-md" aria-hidden="true">
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-xl shadow-brand-900/5 dark:border-gray-800 dark:bg-gray-900 dark:shadow-black/30">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Now on air') }}</span>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ __('Live') }}
                                </span>
                            </div>

                            <div class="mt-5 flex items-center gap-4">
                                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-white">
                                    <svg class="h-8 w-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons['music'] }}" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-gray-900 dark:text-white">{{ __('CDR Group Radio') }}</p>
                                    <p class="truncate text-sm text-gray-500 dark:text-gray-400">{{ __('Approved playlist · All branches') }}</p>
                                </div>
                            </div>

                            <!-- Static equaliser bars -->
                            <div class="mt-6 flex h-12 items-end gap-1">
                                @foreach ([40, 70, 55, 90, 65, 80, 45, 75, 60, 95, 50, 70, 40, 85, 55, 65, 35, 75, 50, 60] as $h)
                                    <span class="flex-1 rounded-sm bg-brand-500/70 dark:bg-brand-400/60" style="height: {{ $h }}%"></span>
                                @endforeach
                            </div>

                            <div class="mt-6 grid grid-cols-3 gap-3 border-t border-gray-200 pt-5 text-center dark:border-gray-800">
                                <div>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">1</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Stream') }}</p>
                                </div>
                                <div>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('All') }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Branches') }}</p>
                                </div>
                                <div>
                                    <p class="text-lg font-semibold text-gray-900 dark:text-white">1</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Library') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Benefits -->
            <section class="border-t border-gray-200 py-16 sm:py-20 dark:border-gray-800" aria-labelledby="benefits-heading">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-2xl text-center">
                        <h2 id="benefits-heading" class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl dark:text-white">{{ __('Why a central radio for our restaurants?') }}</h2>
                        <p class="mt-3 text-gray-600 dark:text-gray-400">{{ __('A single, managed stream gives every branch the right music without the day-to-day effort.') }}</p>
                    </div>

                    <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
                        @foreach ($benefits as $benefit)
                            <x-card class="h-full">
                                <span class="inline-flex rounded-lg bg-brand-50 p-2.5 text-brand-600 ring-1 ring-inset ring-brand-600/10 dark:bg-brand-500/10 dark:text-brand-300 dark:ring-brand-400/20" aria-hidden="true">
                                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$benefit['icon']] }}" />
                                    </svg>
                                </span>
                                <h3 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">{{ $benefit['title'] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-gray-400">{{ $benefit['text'] }}</p>
                            </x-card>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- How it works -->
            <section class="border-t border-gray-200 bg-white py-16 sm:py-20 dark:border-gray-800 dark:bg-gray-900/40" aria-labelledby="how-heading">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <h2 id="how-heading" class="text-center text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl dark:text-white">{{ __('How it works') }}</h2>

                    <ol class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-3">
                        @foreach ($steps as $step)
                            <li class="text-center">
                                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-brand-600 text-white shadow-sm dark:bg-brand-500" aria-hidden="true">
                                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icons[$step['icon']] }}" />
                                    </svg>
                                </span>
                                <p class="mt-4 text-xs font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-400">{{ __('Step :n', ['n' => $loop->iteration]) }}</p>
                                <h3 class="mt-1 text-lg font-semibold text-gray-900 dark:text-white">{{ $step['title'] }}</h3>
                                <p class="mx-auto mt-2 max-w-xs text-sm text-gray-600 dark:text-gray-400">{{ $step['text'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </section>

            <!-- Call to action -->
            @guest
                <section class="py-16 sm:py-20">
                    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                        <div class="rounded-2xl bg-gradient-to-br from-brand-600 to-brand-800 px-6 py-10 text-center text-white shadow-sm sm:px-12 dark:from-brand-700 dark:to-gray-900 dark:ring-1 dark:ring-inset dark:ring-white/10">
                            <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">{{ __('Ready to manage the station?') }}</h2>
                            <p class="mx-auto mt-3 max-w-xl text-brand-100">{{ __('Sign in to the admin panel to manage songs and playlists for every branch.') }}</p>
                            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                                @if (Route::has('login'))
                                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-lg bg-white px-6 py-3 text-sm font-semibold text-brand-700 shadow-sm transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-brand-700">
                                        {{ __('Log in') }}
                                    </a>
                                @endif
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-lg px-6 py-3 text-sm font-semibold text-white ring-1 ring-inset ring-white/40 transition hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                                        {{ __('Register') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>
            @endguest
        </main>

        <footer class="border-t border-gray-200 dark:border-gray-800">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-6 text-xs text-gray-500 sm:flex-row sm:px-6 lg:px-8 dark:text-gray-400">
                <p>&copy; {{ date('Y') }} CDR Group. {{ __('All rights reserved.') }}</p>
                <p>{{ __('CDR Group Internet Radio') }}</p>
            </div>
        </footer>
    </body>
</html>
