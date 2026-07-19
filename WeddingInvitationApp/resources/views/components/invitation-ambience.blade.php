@props(['variant' => 'soft'])
{{-- soft, full, over-photo, red-velvet --}}

@php
    $isRedVelvet = $variant === 'red-velvet';
    $onPhoto = $variant === 'over-photo';
    $isSoft = $variant === 'soft';
@endphp

<div {{ $attributes->class(['amb-animate pointer-events-none overflow-hidden', $isRedVelvet || $onPhoto || $isSoft ? '' : 'absolute inset-0']) }} aria-hidden="true">
    @if ($isRedVelvet)
        <div
            class="absolute inset-0 bg-gradient-to-br from-zinc-950 via-rose-950/90 to-zinc-950"
        ></div>
        <div
            class="absolute -left-1/4 -top-1/4 h-[min(120vw,44rem)] w-[min(120vw,44rem)] rounded-full bg-red-600/30 blur-[72px] animate-amb-drift-1"
        ></div>
        <div
            class="absolute -right-1/3 top-1/4 h-[min(100vw,36rem)] w-[min(100vw,36rem)] rounded-full bg-rose-700/35 blur-[68px] animate-amb-drift-2"
        ></div>
        <div
            class="absolute bottom-[-20%] left-[-5%] h-96 w-96 rounded-full bg-red-900/40 blur-[64px] animate-amb-drift-3 [animation-delay:0.5s]"
        ></div>
        <div
            class="absolute top-1/2 left-1/2 h-80 w-80 -translate-x-1/2 -translate-y-1/2 rounded-full bg-red-500/15 blur-[56px] animate-velvet-glow [animation-delay:0.2s]"
        ></div>
        <div
            class="absolute right-[-8%] bottom-[15%] h-72 w-72 rounded-full bg-rose-600/25 blur-[50px] animate-amb-drift-1 [animation-delay:1.2s]"
        ></div>
    @elseif (! $onPhoto)
        <div
            class="absolute -left-[20%] -top-[25%] h-[min(100vw,32rem)] w-[min(100vw,32rem)] rounded-full bg-rose-300/35 blur-[64px] animate-amb-drift-1"
        ></div>
        <div
            class="absolute -right-[15%] top-[20%] h-[min(90vw,28rem)] w-[min(90vw,28rem)] rounded-full bg-amber-200/40 blur-[56px] animate-amb-drift-2"
        ></div>
        <div
            class="absolute bottom-[-20%] left-[10%] h-[min(85vw,24rem)] w-[min(85vw,24rem)] rounded-full bg-rose-200/45 blur-[52px] animate-amb-drift-3"
        ></div>
        @if (! $isSoft)
            <div
                class="absolute bottom-[-10%] right-[5%] h-72 w-72 rounded-full bg-fuchsia-100/30 blur-[48px] animate-amb-drift-1 [animation-delay:2s]"
            ></div>
        @endif
    @endif

    @if ($onPhoto)
        <svg
            class="absolute left-6 top-20 h-7 w-7 text-white/30 animate-float-gentle drop-shadow-md"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
        <svg
            class="absolute right-7 top-44 h-5 w-5 text-white/25 animate-float-gentle-delayed"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
        <svg
            class="absolute bottom-40 right-5 h-6 w-6 text-amber-100/35 animate-heart-tap [animation-delay:0.3s]"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
    @elseif ($isRedVelvet)
        <svg
            class="absolute left-[10%] top-[16%] h-4 w-4 text-red-300/50 animate-float-gentle [animation-delay:0s]"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
        <svg
            class="absolute right-[8%] top-[22%] h-5 w-5 text-rose-200/45 animate-float-gentle-delayed [animation-delay:0.2s]"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
        <svg
            class="absolute left-[12%] top-[52%] h-3.5 w-3.5 text-red-400/40 animate-heart-tap [animation-delay:0.3s]"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
        <svg
            class="absolute right-[10%] top-[48%] h-4 w-4 text-rose-300/45 animate-heart-tap-delay [animation-delay:0.15s]"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
        <svg
            class="absolute left-[7%] bottom-[24%] h-5 w-5 text-rose-200/40 animate-float-gentle [animation-delay:0.4s]"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
        <svg
            class="absolute right-[8%] top-[30%] h-6 w-6 text-rose-200/35 animate-heart-tap-delay [animation-delay:0.1s]"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
    @else
        <svg
            class="absolute left-[6%] top-[22%] h-6 w-6 text-wedding-500/45 animate-float-gentle"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
        <svg
            class="absolute right-[10%] top-[38%] h-4 w-4 text-amber-500/50 animate-float-gentle-delayed"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
        <svg
            class="absolute bottom-[32%] left-[15%] h-5 w-5 text-rose-400/50 animate-heart-tap [animation-delay:0.2s]"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
        <svg
            class="absolute right-[20%] bottom-[28%] h-4 w-4 text-wedding-500/40 animate-heart-tap-delay [animation-delay:0.5s]"
            viewBox="0 0 24 24"
            fill="currentColor"
        >
            <path
                d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
        </svg>
    @endif

    @if ($onPhoto)
        <div class="absolute left-6 top-24 w-20 text-white/25 animate-icon-sway">
            <x-wedding-mark class="h-16 w-16" />
        </div>
        <div class="absolute right-5 top-40 w-16 text-amber-100/30 animate-icon-sway-rev">
            <x-wedding-mark class="h-12 w-12" />
        </div>
    @elseif ($isRedVelvet)
        <div class="absolute left-4 top-24 w-20 text-rose-300/40 animate-icon-sway">
            <x-wedding-mark class="h-16 w-16" />
        </div>
        <div class="absolute right-4 top-40 w-16 text-red-200/30 animate-icon-sway-rev [animation-delay:0.5s]">
            <x-wedding-mark class="h-12 w-12" />
        </div>
        <div class="absolute bottom-1/3 left-6 w-12 text-rose-200/25 animate-icon-sway [animation-delay:0.2s]">
            <x-wedding-mark class="h-10 w-10" />
        </div>
    @elseif ($isSoft)
        <div class="absolute bottom-16 left-8 w-14 text-wedding-700/25 animate-icon-sway">
            <x-wedding-mark class="h-12 w-12" />
        </div>
        <div class="absolute right-8 top-1/3 w-12 text-amber-700/20 animate-icon-sway-rev [animation-delay:0.4s]">
            <x-wedding-mark class="h-10 w-10" />
        </div>
    @else
        <div
            class="absolute left-1/2 top-14 w-20 -translate-x-1/2 text-wedding-800/30 animate-icon-sway sm:left-10 sm:translate-x-0 lg:top-20"
        >
            <x-wedding-mark class="h-16 w-20" />
        </div>
        <div class="absolute right-6 top-[38%] hidden w-16 text-wedding-800/25 sm:block animate-icon-sway-rev">
            <x-wedding-mark class="h-14 w-14" />
        </div>
    @endif
</div>
