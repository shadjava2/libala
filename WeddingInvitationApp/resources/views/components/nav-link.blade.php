@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-wedding-500 text-sm font-medium leading-5 text-wedding-900 focus:outline-none focus:border-wedding-600 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-stone-500 hover:text-wedding-800 hover:border-rose-200/80 focus:outline-none focus:text-wedding-900 focus:border-rose-200/80 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
