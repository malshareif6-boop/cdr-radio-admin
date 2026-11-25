@props([
    'status' => 'neutral',
    'label' => null,
])

@php
    $styles = [
        'active' => 'bg-green-100 text-green-800 ring-green-600/20 dark:bg-green-900/40 dark:text-green-300 dark:ring-green-400/30',
        'inactive' => 'bg-gray-100 text-gray-700 ring-gray-500/20 dark:bg-gray-700/60 dark:text-gray-300 dark:ring-gray-400/30',
        'warning' => 'bg-yellow-100 text-yellow-800 ring-yellow-600/20 dark:bg-yellow-900/40 dark:text-yellow-300 dark:ring-yellow-400/30',
        'danger' => 'bg-red-100 text-red-800 ring-red-600/20 dark:bg-red-900/40 dark:text-red-300 dark:ring-red-400/30',
        'info' => 'bg-blue-100 text-blue-800 ring-blue-600/20 dark:bg-blue-900/40 dark:text-blue-300 dark:ring-blue-400/30',
        'neutral' => 'bg-gray-100 text-gray-800 ring-gray-500/20 dark:bg-gray-700/60 dark:text-gray-200 dark:ring-gray-400/30',
    ];

    $defaultLabels = [
        'active' => __('Active'),
        'inactive' => __('Inactive'),
        'warning' => __('Warning'),
        'danger' => __('Error'),
    ];

    $classes = $styles[$status] ?? $styles['neutral'];
    $text = $slot->isNotEmpty() ? $slot : ($label ?? ($defaultLabels[$status] ?? ucfirst($status)));
@endphp

<span {{ $attributes->class([
    'inline-flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset',
    $classes,
]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $text }}
</span>
