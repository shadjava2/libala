@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-rose-200/90 bg-rose-50/30 text-stone-900 placeholder:text-stone-400 focus:border-wedding-500 focus:ring-wedding-500/30 rounded-lg shadow-sm']) }}>
