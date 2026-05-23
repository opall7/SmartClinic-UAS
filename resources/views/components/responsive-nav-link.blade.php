@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full px-4 py-3 rounded-xl text-start text-base font-bold text-blue-700 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 transition duration-150 ease-in-out shadow-sm'
            : 'block w-full px-4 py-3 rounded-xl text-start text-base font-medium text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
