@csrf
<div class="grid gap-5 md:grid-cols-2">
    <label class="block">
        <span class="text-sm font-medium">Nom de la mariee</span>
        <input name="bride_name" value="{{ old('bride_name', $invitation?->bride_name ?? '') }}" class="mt-1 w-full rounded-xl border-gray-300" required>
    </label>
    <label class="block">
        <span class="text-sm font-medium">Nom du marie</span>
        <input name="groom_name" value="{{ old('groom_name', $invitation?->groom_name ?? '') }}" class="mt-1 w-full rounded-xl border-gray-300" required>
    </label>
    <label class="block">
        <span class="text-sm font-medium">Date du mariage</span>
        <input type="date" name="wedding_date" value="{{ old('wedding_date', $invitation?->wedding_date?->format('Y-m-d') ?? '') }}" class="mt-1 w-full rounded-xl border-gray-300" required>
    </label>
    <label class="block">
        <span class="text-sm font-medium">Lieu</span>
        <input name="venue_name" value="{{ old('venue_name', $invitation?->venue_name ?? '') }}" class="mt-1 w-full rounded-xl border-gray-300">
    </label>
    <label class="block md:col-span-2">
        <span class="text-sm font-medium">Adresse</span>
        <input name="venue_address" value="{{ old('venue_address', $invitation?->venue_address ?? '') }}" class="mt-1 w-full rounded-xl border-gray-300">
    </label>
    <label class="block md:col-span-2">
        <span class="text-sm font-medium">Texte d'invitation</span>
        <textarea name="intro_text" rows="4" class="mt-1 w-full rounded-xl border-gray-300">{{ old('intro_text', $invitation?->intro_text ?? '') }}</textarea>
    </label>
    <label class="block md:col-span-2">
        <span class="text-sm font-medium">Dress code</span>
        <textarea name="dress_code" rows="3" class="mt-1 w-full rounded-xl border-gray-300">{{ old('dress_code', $invitation?->dress_code ?? '') }}</textarea>
    </label>
    <div class="md:col-span-2 rounded-2xl border border-rose-200/60 bg-rose-50/40 p-4">
        <p class="text-sm font-semibold text-wedding-900">Visuels de l&rsquo;invitation (3 pages, tout le contenu y figure)</p>
        <p class="mt-1 text-xs text-stone-500">
            Ces fichiers d&eacute;finissent l&rsquo;affichage de la page <strong>publique</strong> (fichiers enregistr&eacute;s sur le serveur, aper&ccedil;u ci-dessous en modification).
        </p>
        @if (! $invitation)
            <p class="mt-1 text-xs font-medium text-rose-900/90">Cr&eacute;ation : t&eacute;l&eacute;versez les <strong>3</strong> visuels (obligatoire).</p>
        @else
            <p class="mt-1 text-xs text-stone-600">Ne choisissez un fichier que pour <strong>remplacer</strong> la page concern&eacute;e.</p>
        @endif
        <div class="mt-3 grid gap-3 sm:grid-cols-3">
            @foreach (['1' => 'Page 1', '2' => 'Page 2', '3' => 'Page 3'] as $n => $label)
                <div class="rounded-xl border border-rose-100/80 bg-white/90 p-2">
                    <span class="text-xs font-medium text-stone-700">{{ $label }}</span>
                    @if ($invitation?->{"page_{$n}_path"})
                        <p class="mt-1 text-[0.65rem] text-stone-500">Actuelle en ligne</p>
                        <div class="mt-1 aspect-[3/4] w-full overflow-hidden rounded-lg border border-stone-200 bg-stone-100">
                            <img
                                src="{{ Storage::url($invitation->{"page_{$n}_path"}) }}"
                                alt="Aperçu page {{ $n }}"
                                class="h-full w-full object-cover"
                                loading="lazy"
                            >
                        </div>
                    @endif
                    <label class="mt-2 block">
                        <span class="sr-only">Nouveau visuel page {{ $n }}</span>
                        <input
                            type="file"
                            name="page_{{ $n }}"
                            accept="image/*"
                            class="w-full text-xs file:me-2 file:rounded file:border-0 file:bg-wedding-800 file:px-2 file:py-1.5 file:text-white"
                        >
                    </label>
                </div>
            @endforeach
        </div>
    </div>
    <label class="block md:col-span-2">
        <span class="text-sm font-medium">Ancienne image couverture (optionnel)</span>
        <input type="file" name="main_image" accept="image/*" class="mt-1 w-full rounded-xl border border-gray-300 p-3">
    </label>
    <label class="flex items-center gap-2 md:col-span-2">
        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $invitation?->is_published ?? true)) class="rounded border-gray-300">
        <span class="text-sm">Publier l'invitation</span>
    </label>
</div>
@if ($errors->any())
    <div class="mt-5 rounded-xl bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>
@endif
<button class="mt-6 rounded-full bg-black px-6 py-3 text-sm font-semibold text-white">Enregistrer</button>
