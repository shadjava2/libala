<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $invitation->bride_name }} & {{ $invitation->groom_name }}</title>
    <link
        rel="preload"
        as="image"
        href="{{ $slideUrls[0] ?? '' }}"
        fetchpriority="high"
    />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-[100dvh] overflow-x-hidden bg-zinc-950 antialiased">
    <x-invitation-ambience variant="red-velvet" class="fixed inset-0 z-0 h-full w-full" />

    <main
        class="relative z-10 mx-auto w-full max-w-md px-3 py-4 pb-12 sm:px-4 sm:py-6"
        role="main"
    >
        <div
            class="overflow-hidden rounded-2xl border border-rose-900/25 bg-white shadow-2xl shadow-rose-950/50"
        >
            @foreach ($slideUrls as $i => $url)
                <x-image-with-loader
                    :src="$url"
                    alt=""
                    :loading="$i === 0 ? 'eager' : 'lazy'"
                    :fetchpriority="$i === 0 ? 'high' : null"
                    :loadLabelShort="$i === 0 ? 'Invitation en chargement…' : 'Chargement…'"
                    class="w-full min-h-[30vh] sm:min-h-[35vh]"
                />
            @endforeach
        </div>

        <div class="mt-8 sm:mt-10">
            <a
                href="{{ route('public.rsvp.create', $invitation->slug) }}"
                class="group flex w-full items-center justify-center rounded-2xl border border-rose-500/30 bg-gradient-to-b from-rose-900/95 to-rose-950 px-6 py-4 text-center text-sm font-semibold uppercase tracking-widest text-white shadow-xl shadow-rose-950/60 transition hover:border-rose-400/50 hover:from-rose-800 active:scale-[0.99] sm:py-5"
            >
                <span
                    class="inline-flex items-center justify-center gap-2"
                >
                    <svg
                        class="h-5 w-5 text-rose-200 transition group-hover:scale-110"
                        viewBox="0 0 24 24"
                        fill="currentColor"
                        aria-hidden="true"
                    >
                        <path
                            d="M12 20.3l-1.45-1.32C5.4 13.8 2 10.6 2 6.7 2 4.1 3.8 2 6.2 2c1.4 0 2.7.6 3.5 1.6.8-1 2-1.6 3.5-1.6 2.4 0 4.2 2.1 4.2 4.6 0 3.9-3.4 7.1-8.6 12.1L12 20.3z" />
                    </svg>
                    Confirmer ma présence
                </span>
            </a>
        </div>
    </main>
</body>
</html>
