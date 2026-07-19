<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Merci - {{ $invitation->bride_name }} & {{ $invitation->groom_name }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600,700|lato:400,500&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-[100dvh] overflow-x-hidden bg-zinc-950 text-stone-100 antialiased">
    <x-invitation-ambience variant="red-velvet" class="fixed inset-0 z-0 h-full w-full" />

    <main class="relative z-10 mx-auto flex min-h-[100dvh] w-full max-w-md items-center justify-center px-3 py-12 sm:px-4">
        <div class="w-full overflow-hidden rounded-2xl border border-rose-200/35 bg-white/95 p-8 text-center text-stone-800 shadow-2xl shadow-rose-950/45 backdrop-blur-sm sm:p-10">
            <p class="text-xs font-medium uppercase tracking-[0.4em] text-wedding-700/75">Confirmation re&ccedil;ue</p>
            <h1 class="mt-4 font-display text-3xl sm:text-4xl text-wedding-950">Merci <span class="text-wedding-800">{{ $guest->full_name }}</span></h1>
            <p class="mt-5 leading-relaxed text-stone-600">
                Votre r&eacute;ponse a bien &eacute;t&eacute; enregistr&eacute;e pour le mariage de
                <span class="font-medium text-wedding-900">{{ $invitation->bride_name }} &amp; {{ $invitation->groom_name }}</span>.
            </p>
            <a
                href="{{ route('public.invitation.show', $invitation->slug) }}"
                class="mt-8 inline-flex w-full max-w-sm items-center justify-center rounded-2xl border border-wedding-800/30 bg-wedding-800 px-6 py-3.5 text-sm font-semibold uppercase tracking-widest text-white shadow-lg shadow-rose-950/35 transition hover:bg-wedding-900"
            >
                Retour &agrave; l&rsquo;invitation
            </a>
        </div>
    </main>
</body>
</html>
