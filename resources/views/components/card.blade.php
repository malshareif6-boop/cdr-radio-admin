@props(['padding' => true])

<div {{ $attributes->class([
    'overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900',
    'p-4 sm:p-6' => $padding,
]) }}>
    @isset($header)
        <div @class([
            'border-b border-gray-200 dark:border-gray-800',
            '-mx-4 -mt-4 mb-4 px-4 py-3 sm:-mx-6 sm:-mt-6 sm:mb-6 sm:px-6' => $padding,
            'px-4 py-3 sm:px-6' => ! $padding,
        ])>
            {{ $header }}
        </div>
    @endisset

    {{ $slot }}

    @isset($footer)
        <div @class([
            'border-t border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-950/40',
            '-mx-4 -mb-4 mt-4 px-4 py-3 sm:-mx-6 sm:-mb-6 sm:mt-6 sm:px-6' => $padding,
            'px-4 py-3 sm:px-6' => ! $padding,
        ])>
            {{ $footer }}
        </div>
    @endisset
</div>
