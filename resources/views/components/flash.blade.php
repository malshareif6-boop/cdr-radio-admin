@props(['validation' => false])

@php
    $messages = array_filter([
        'success' => session('success'),
        'error' => session('error'),
    ]);
    $validationErrors = $validation && isset($errors) ? $errors->all() : [];
@endphp

@if (! empty($messages) || ! empty($validationErrors))
    <div {{ $attributes->merge(['class' => 'space-y-3']) }}>
        @foreach ($messages as $type => $message)
            @php $isSuccess = $type === 'success'; @endphp
            <div
                x-data="{ show: true }"
                x-show="show"
                x-transition.opacity
                role="{{ $isSuccess ? 'status' : 'alert' }}"
                aria-live="{{ $isSuccess ? 'polite' : 'assertive' }}"
                @class([
                    'flex items-start gap-3 rounded-md border p-4 text-sm',
                    'border-green-200 bg-green-50 text-green-800 dark:border-green-800 dark:bg-green-900/30 dark:text-green-200' => $isSuccess,
                    'border-red-200 bg-red-50 text-red-800 dark:border-red-800 dark:bg-red-900/30 dark:text-red-200' => ! $isSuccess,
                ])
            >
                @if ($isSuccess)
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                @else
                    <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                @endif

                <p class="flex-1">{{ $message }}</p>

                <button
                    type="button"
                    @click="show = false"
                    class="shrink-0 rounded opacity-70 hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-current"
                    aria-label="{{ __('Dismiss') }}"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        @endforeach

        @if (! empty($validationErrors))
            <div
                x-data="{ show: true }"
                x-show="show"
                x-transition.opacity
                role="alert"
                aria-live="assertive"
                class="flex items-start gap-3 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-900/30 dark:text-red-200"
            >
                <svg class="h-5 w-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>

                <div class="flex-1">
                    <p class="font-medium">
                        {{ trans_choice('{1} There is :count problem with your submission.|[2,*] There are :count problems with your submission.', count($validationErrors), ['count' => count($validationErrors)]) }}
                    </p>
                    <ul class="mt-2 list-disc space-y-1 ps-5">
                        @foreach ($validationErrors as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

                <button
                    type="button"
                    @click="show = false"
                    class="shrink-0 rounded opacity-70 hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-current"
                    aria-label="{{ __('Dismiss') }}"
                >
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        @endif
    </div>
@endif
