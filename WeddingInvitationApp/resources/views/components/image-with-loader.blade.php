@props([
    'src' => null,
    'alt' => '',
    'imgClass' => 'block w-full h-auto max-w-full select-none object-top align-top',
    'loading' => 'lazy',
    'decoding' => 'async',
    'spinner' => true,
    'skeleton' => true,
    'loadLabel' => "Chargement de l'image…",
    'loadLabelShort' => 'Chargement…',
    'fetchpriority' => null,
])

@php
    $fetchpriority = in_array($fetchpriority, ['high', 'low', 'auto'], true) ? $fetchpriority : null;
@endphp

<div
    x-data="{
        loaded: false,
        error: false,
    }"
    x-init="$nextTick(() => {
        const i = $refs.imageEl
        if (i && i.complete && i.naturalWidth > 0) {
            loaded = true
        }
    })"
    x-bind:aria-busy="! loaded && ! error"
    data-image-loader
    {{ $attributes->class('image-with-loader group relative w-full min-h-0 overflow-hidden') }}
>
    <div
        x-cloak
        x-show="! loaded && ! error"
        x-transition:leave="transition ease-out duration-500"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3 bg-gradient-to-b from-rose-900/20 via-rose-950/25 to-zinc-950/40 p-4"
        role="status"
        aria-live="polite"
    >
        <span class="sr-only">{{ $loadLabel }}</span>
        @if ($skeleton)
            <div
                class="image-loader-skeleton pointer-events-none absolute inset-0 opacity-90"
                aria-hidden="true"
            ></div>
        @endif
        @if ($spinner)
            <div class="relative z-20 flex flex-col items-center gap-2">
                <div
                    class="h-10 w-10 rounded-full border-2 border-rose-200/25 border-t-rose-200/90 shadow-lg shadow-rose-950/30 motion-reduce:animate-none animate-[spin_0.85s_linear_infinite]"
                ></div>
                <p class="z-20 max-w-[14rem] text-center text-xs font-medium tracking-wide text-rose-100/85">
                    {{ $loadLabelShort }}
                </p>
            </div>
        @endif
    </div>

    <div
        x-cloak
        x-show="error"
        x-transition
        class="absolute inset-0 z-20 flex items-center justify-center bg-zinc-900/60 p-3 text-center text-sm text-rose-100/90"
    >
        <span>Image indisponible</span>
    </div>

    <img
        x-ref="imageEl"
        x-show="!error"
        src="{{ $src }}"
        alt="{{ $alt }}"
        loading="{{ $loading }}"
        decoding="{{ $decoding }}"
        @if ($fetchpriority)
            fetchpriority="{{ $fetchpriority }}"
        @endif
        class="{{ $imgClass }} transition-all duration-500 ease-out will-change-transform"
        :class="{
            'opacity-0 scale-[1.01]': ! loaded,
            'opacity-100 scale-100': loaded && ! error
        }"
        @if ($skeleton) style="min-height: 1px" @endif
        x-on:load="loaded = true; error = false"
        x-on:error="error = true; loaded = true"
        draggable="false"
        ondragstart="return false"
    />
</div>
