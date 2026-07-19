<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,500,600,700|lato:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-stone-800 antialiased bg-wedding-paper min-h-screen">
        <x-invitation-ambience variant="soft" class="fixed inset-0 -z-10 h-full w-full" />
        <div class="relative z-0 min-h-screen flex flex-col lg:grid lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)]">
            <aside
                class="relative flex flex-col items-center justify-center px-8 py-12 min-h-[30vh] lg:min-h-screen text-center lg:text-left lg:items-start
                    bg-gradient-to-br from-rose-100/95 via-rose-50/90 to-amber-50/85 border-b border-rose-200/40 lg:border-b-0 lg:border-r
                    overflow-hidden">
                <div class="absolute inset-0 pointer-events-none opacity-[0.35]" aria-hidden="true">
                    <div class="absolute -top-24 -left-24 w-64 h-64 rounded-full bg-rose-200/50 blur-3xl"></div>
                    <div class="absolute bottom-0 right-0 w-72 h-72 rounded-full bg-amber-200/40 blur-3xl"></div>
                </div>
                <div class="relative z-10 max-w-md mx-auto lg:mx-0 lg:pl-4">
                    <a href="{{ url('/') }}" class="inline-flex flex-col items-center lg:items-start group">
                        <x-wedding-mark class="h-12 w-12 text-wedding-800/90 group-hover:text-wedding-700 transition-colors" />
                        <span class="mt-3 font-display text-3xl sm:text-4xl text-wedding-950 tracking-tight">
                            {{ config('app.name', 'WeddingInvitation') }}
                        </span>
                    </a>
                    <p class="mt-4 text-sm sm:text-base text-wedding-900/75 leading-relaxed max-w-sm">
                        Créez et partagez vos invitations de mariage — RSVP, planning et suivi, dans un espace dédié.
                    </p>
                    <div class="mt-8 hidden sm:flex items-center gap-3 text-wedding-800/50">
                        <span class="h-px w-8 bg-wedding-400/60" aria-hidden="true"></span>
                        <span class="font-display text-lg italic">Avec tout notre cœur</span>
                    </div>
                </div>
            </aside>

            <div class="flex-1 flex flex-col justify-center items-center px-4 py-10 sm:px-8">
                <div
                    class="w-full max-w-md px-6 py-8 sm:px-8 sm:py-10 bg-white/90 backdrop-blur-sm shadow-xl shadow-wedding-900/5 border border-rose-100/80 rounded-2xl">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
