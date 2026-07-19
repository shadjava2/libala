@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-wedding-500 text-start text-base font-medium text-wedding-900 bg-rose-50/80 focus:outline-none focus:text-wedding-950 focus:bg-rose-100/50 focus:border-wedding-600 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-stone-600 hover:text-wedding-900 hover:bg-rose-50/40 hover:border-rose-200/80 focus:outline-none focus:text-wedding-900 focus:bg-rose-50/40 focus:border-rose-200/80 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
