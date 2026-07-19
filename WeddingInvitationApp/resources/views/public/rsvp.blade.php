@php
    $pres = old('attendance', '');
    $pYes = $pres === 'yes';
    $pNo = $pres === 'no';
@endphp
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Confirmation - {{ $invitation->bride_name }} & {{ $invitation->groom_name }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600,700|lato:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-[100dvh] overflow-x-hidden bg-zinc-950 text-stone-800 antialiased">
    <x-invitation-ambience variant="red-velvet" class="fixed inset-0 z-0 h-full w-full" />

    <main
        class="relative z-10 mx-auto w-full max-w-md px-3 py-6 pb-16 sm:px-4 sm:py-10"
        x-data="{
            present: @js($pYes ? 'yes' : ($pNo ? 'no' : '')),
        }"
    >
        <a
            href="{{ route('public.invitation.show', $invitation->slug) }}"
            class="mb-5 inline-flex items-center gap-1.5 text-sm font-medium text-rose-200/90 transition hover:text-white"
        >
            <span aria-hidden="true">&larr;</span> Retour &agrave; l&rsquo;invitation
        </a>

        <div class="overflow-hidden rounded-2xl border border-rose-200/40 bg-white/95 p-5 shadow-2xl shadow-rose-950/40 backdrop-blur-sm sm:p-8">
            <p class="text-center text-xs font-medium uppercase tracking-[0.4em] text-wedding-700/80">RSVP</p>
            <h1 class="mt-2 text-center font-display text-2xl sm:text-3xl text-wedding-950">
                {{ $invitation->bride_name }} <span class="text-wedding-600/90">&</span> {{ $invitation->groom_name }}
            </h1>
            <p class="mt-1 text-center text-sm text-stone-500">R&eacute;pondez en quelques clics *</p>

            <form method="post" action="{{ route('public.rsvp.store', $invitation->slug) }}" class="mt-7 space-y-5">
                @csrf

                <fieldset class="space-y-2">
                    <legend class="text-sm font-semibold text-wedding-900">Confirmer ma pr&eacute;sence *</legend>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">
                        <label class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border-2 border-rose-200/80 bg-rose-50/40 px-3 py-3 text-sm font-medium text-stone-800 transition has-[:checked]:border-wedding-600 has-[:checked]:bg-wedding-100/50 has-[:checked]:text-wedding-950">
                            <input
                                type="radio"
                                name="attendance"
                                value="yes"
                                class="h-4 w-4 border-rose-300 text-wedding-800 focus:ring-wedding-500"
                                x-model="present"
                                @checked($pYes)
                                required
                            />
                            <span>Oui</span>
                        </label>
                        <label class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border-2 border-rose-200/80 bg-rose-50/40 px-3 py-3 text-sm font-medium text-stone-800 transition has-[:checked]:border-wedding-800 has-[:checked]:bg-rose-100/60 has-[:checked]:text-wedding-950">
                            <input
                                type="radio"
                                name="attendance"
                                value="no"
                                class="h-4 w-4 border-rose-300 text-wedding-800 focus:ring-wedding-500"
                                x-model="present"
                                @checked($pNo)
                            />
                            <span>Non</span>
                        </label>
                    </div>
                </fieldset>

                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-stone-600">Votre nom complet *</span>
                    <input
                        name="full_name"
                        value="{{ old('full_name') }}"
                        class="w-full rounded-xl border border-rose-200/90 bg-rose-50/50 px-4 py-2.5 text-stone-900 shadow-sm placeholder:text-stone-400 focus:border-wedding-500 focus:outline-none focus:ring-2 focus:ring-wedding-500/30"
                        required
                    />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-stone-600">T&eacute;l&eacute;phone *</span>
                    <input
                        name="phone"
                        value="{{ old('phone') }}"
                        class="w-full rounded-xl border border-rose-200/90 bg-rose-50/50 px-4 py-2.5 text-stone-900 shadow-sm focus:border-wedding-500 focus:outline-none focus:ring-2 focus:ring-wedding-500/30"
                        required
                    />
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-stone-600">E-mail (facultatif)</span>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="w-full rounded-xl border border-rose-200/90 bg-rose-50/50 px-4 py-2.5 text-stone-900 shadow-sm focus:border-wedding-500 focus:outline-none focus:ring-2 focus:ring-wedding-500/30"
                    />
                </label>

                <template x-if="present === 'no'">
                    <div>
                        <input type="hidden" name="people_count" value="0" />
                    </div>
                </template>
                <template x-if="present === 'yes'">
                    <div class="space-y-5">
                        <div>
                            <label class="block" for="people_count_in">
                                <span class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-stone-600">Nombre de personnes (vous inclus) *</span>
                            </label>
                            <input
                                id="people_count_in"
                                name="people_count"
                                type="number"
                                min="1"
                                max="20"
                                value="{{ old('people_count', 1) }}"
                                class="w-full rounded-xl border border-rose-200/90 bg-rose-50/50 px-4 py-2.5 text-stone-900 shadow-sm focus:border-wedding-500 focus:outline-none focus:ring-2 focus:ring-wedding-500/30"
                            />
                        </div>
                        <div class="space-y-2">
                            <p class="text-sm font-semibold text-wedding-900">Votre boisson *</p>
                            <label for="drink_id" class="text-xs text-stone-500">Liste par cat&eacute;gorie ; &laquo; Autre &raquo; = pr&eacute;cisez en dessous.</label>
                            <select
                                id="drink_id"
                                name="drink_id"
                                class="w-full rounded-xl border border-rose-200/90 bg-rose-50/50 px-3 py-2.5 text-stone-900 shadow-sm focus:border-wedding-500 focus:outline-none focus:ring-2 focus:ring-wedding-500/30"
                            >
                                <option value="">&mdash; S&eacute;lectionnez &mdash;</option>
                                <optgroup label="Boissons alcoolis&eacute;es">
                                    @foreach ($drinksAlcohol as $d)
                                        <option value="{{ $d->id }}" @selected((string) old('drink_id') === (string) $d->id)>{{ $d->name }}</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Boissons non alcoolis&eacute;es">
                                    @foreach ($drinksNoAlcohol as $d)
                                        <option value="{{ $d->id }}" @selected((string) old('drink_id') === (string) $d->id)>{{ $d->name }}</option>
                                    @endforeach
                                </optgroup>
                            </select>
                            <label for="drink_custom_in" class="mt-2 block text-xs text-stone-500">Si <strong>Autre</strong> (obligatoire)</label>
                            <input
                                id="drink_custom_in"
                                name="drink_custom"
                                value="{{ old('drink_custom') }}"
                                class="w-full rounded-xl border border-rose-200/90 bg-rose-50/50 px-4 py-2.5 text-stone-900 shadow-sm focus:border-wedding-500 focus:outline-none focus:ring-2 focus:ring-wedding-500/30"
                                placeholder="Saisie libre pour l&rsquo;option Autre"
                            />
                        </div>
                        <div class="space-y-4 border-t border-rose-200/50 pt-4">
                            <p class="text-sm font-medium text-wedding-900/90">Cadeau &amp; d&eacute;tails (optionnel)</p>
                            <label class="block">
                                <span class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-stone-600">Cadeau</span>
                                <select name="gift_type" class="w-full rounded-xl border border-rose-200/90 bg-rose-50/50 px-3 py-2.5 text-stone-900 shadow-sm focus:border-wedding-500 focus:outline-none focus:ring-2 focus:ring-wedding-500/30" required>
                                    <option value="none" @selected(old('gift_type', 'none') === 'none')>Aucun cadeau</option>
                                    <option value="money" @selected(old('gift_type') === 'money')>Argent</option>
                                    <option value="physical" @selected(old('gift_type') === 'physical')>Cadeau physique</option>
                                </select>
                            </label>
                            <label class="block">
                                <span class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-stone-600">Description du cadeau</span>
                                <textarea name="gift_description" rows="2" class="w-full rounded-xl border border-rose-200/90 bg-rose-50/50 px-4 py-2.5 text-stone-900 shadow-sm focus:border-wedding-500 focus:outline-none focus:ring-2 focus:ring-wedding-500/30">{{ old('gift_description') }}</textarea>
                            </label>
                            <label class="block">
                                <span class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-stone-600">Chanson d&rsquo;entr&eacute;e (remise de cadeau)</span>
                                <input name="gift_song" value="{{ old('gift_song') }}" class="w-full rounded-xl border border-rose-200/90 bg-rose-50/50 px-4 py-2.5 text-stone-900 shadow-sm focus:border-wedding-500 focus:outline-none focus:ring-2 focus:ring-wedding-500/30" />
                            </label>
                        </div>
                    </div>
                </template>

                <label class="block">
                    <span class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-stone-600">Message pour les mari&eacute;s (facultatif)</span>
                    <textarea name="message" rows="3" class="w-full rounded-xl border border-rose-200/90 bg-rose-50/50 px-4 py-2.5 text-stone-900 shadow-sm focus:border-wedding-500 focus:outline-none focus:ring-2 focus:ring-wedding-500/30" placeholder="Remerciement, explication si vous ne venez pas&hellip;">{{ old('message') }}</textarea>
                </label>

                @if ($errors->any())
                    <div class="rounded-xl border border-red-400/50 bg-rose-950/25 p-4 text-sm text-rose-100" role="alert">
                        <ul class="list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <button
                    type="submit"
                    class="mt-2 w-full rounded-2xl border border-wedding-800/30 bg-wedding-800 py-3.5 text-sm font-semibold uppercase tracking-widest text-white shadow-lg shadow-rose-950/40 transition hover:bg-wedding-900 focus:outline-none focus:ring-2 focus:ring-wedding-400 focus:ring-offset-2 focus:ring-offset-rose-50/50"
                >
                    Envoyer
                </button>
            </form>
        </div>
    </main>
</body>
</html>
