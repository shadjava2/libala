<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2.5 bg-wedding-800 border border-wedding-900/20 rounded-lg font-sans text-xs font-semibold text-white uppercase tracking-widest shadow-sm hover:bg-wedding-900 focus:outline-none focus:ring-2 focus:ring-wedding-500 focus:ring-offset-2 focus:ring-offset-rose-50/80 active:bg-wedding-950 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
