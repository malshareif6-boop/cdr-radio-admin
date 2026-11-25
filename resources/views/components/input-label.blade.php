@props(['value', 'required' => false])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-gray-700 dark:text-gray-200']) }}>
    {{ $value ?? $slot }}
    @if ($required)
        <span class="text-red-600 dark:text-red-400" aria-hidden="true">*</span>
    @endif
</label>
