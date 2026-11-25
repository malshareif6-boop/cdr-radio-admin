@props([
    'title' => __('Nothing here yet'),
    'description' => null,
    'actionUrl' => null,
    'actionLabel' => null,
])

<div {{ $attributes->class([
    'flex flex-col items-center justify-center rounded-lg border border-dashed border-gray-300 px-4 py-10 text-center sm:px-6 sm:py-14 dark:border-gray-600',
]) }}>
    @isset($icon)
        <div class="mb-4 text-gray-400 dark:text-gray-500" aria-hidden="true">
            {{ $icon }}
        </div>
    @else
        <svg class="mb-4 h-10 w-10 text-gray-400 dark:text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m6 4.125l2.25 2.25m0 0l2.25 2.25M12 13.875l2.25-2.25M12 13.875l-2.25 2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
        </svg>
    @endisset

    <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">{{ $title }}</h3>

    @if ($description)
        <p class="mt-1 max-w-md text-sm text-gray-600 dark:text-gray-400">{{ $description }}</p>
    @endif

    @if ($slot->isNotEmpty())
        <div class="mt-4">{{ $slot }}</div>
    @endif

    @if ($actionUrl && $actionLabel)
        <a
            href="{{ $actionUrl }}"
            class="mt-6 inline-flex items-center rounded-md bg-gray-800 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white dark:focus:ring-offset-gray-800"
        >
            {{ $actionLabel }}
        </a>
    @endif
</div>
