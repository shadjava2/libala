<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">{{ $invitation->bride_name }} & {{ $invitation->groom_name }}</h2>
            <a href="{{ route('invitations.edit', $invitation) }}" class="rounded-full border px-5 py-2 text-sm">Modifier</a>
        </div>
    </x-slot>

    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-10 lg:grid-cols-[1fr_360px]">
        <div class="space-y-6">
            @if (session('status'))
                <div class="rounded-2xl bg-green-50 p-4 text-sm text-green-700">{{ session('status') }}</div>
            @endif

            @if (! $invitation->hasAllPagesInDatabase())
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">
                    <p class="font-semibold">Visuels d&rsquo;invitation incomplets</p>
                    <p class="mt-1 text-amber-900/90">
                        T&eacute;l&eacute;versez les <strong>3 pages</strong> depuis
                        <a href="{{ route('invitations.edit', $invitation) }}" class="font-medium underline">Modifier l&rsquo;invitation</a> :
                        l&rsquo;URL publique n&rsquo;affichera que les fichiers enregistr&eacute;s (sinon aper&ccedil;us neutres le temps d&rsquo;uploader toutes les pages).
                    </p>
                </div>
            @endif

            <section class="rounded-3xl bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold">Lien public et QR code</h3>
                <p class="mt-2 break-all text-sm text-gray-500">{{ $publicUrl }}</p>
                <div class="mt-4 inline-block rounded-2xl border bg-white p-4">{!! $qrCode !!}</div>
                <div class="mt-4 flex gap-3">
                    <a href="{{ $publicUrl }}" target="_blank" class="rounded-full bg-black px-5 py-2 text-sm text-white">Voir la page publique</a>
                    <a href="{{ route('public.rsvp.create', $invitation->slug) }}" target="_blank" class="rounded-full border px-5 py-2 text-sm">Formulaire RSVP</a>
                </div>
            </section>

            <section class="rounded-3xl bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h3 class="text-lg font-semibold">Liste des confirmations</h3>
                    <a
                        href="{{ route('invitations.confirmations.pdf', [$invitation] + request()->query()) }}"
                        class="rounded-full bg-black px-5 py-2 text-sm font-semibold text-white"
                    >
                        Exporter PDF
                    </a>
                </div>

                <form method="get" class="mt-4 grid gap-3 md:grid-cols-[1fr_220px_auto]">
                    <input
                        type="text"
                        name="q"
                        value="{{ $confirmationFilters['q'] }}"
                        placeholder="Rechercher nom, phone, email, message"
                        class="w-full rounded-xl border-stone-300"
                    >
                    <select name="attendance" class="w-full rounded-xl border-stone-300">
                        <option value="">Toutes les presences</option>
                        <option value="yes" @selected($confirmationFilters['attendance'] === 'yes')>Oui</option>
                        <option value="no" @selected($confirmationFilters['attendance'] === 'no')>Non</option>
                    </select>
                    <div class="flex gap-2">
                        <button class="rounded-full bg-black px-5 py-2 text-sm font-semibold text-white">Filtrer</button>
                        <a href="{{ route('invitations.show', $invitation) }}" class="rounded-full border px-5 py-2 text-sm">Reset</a>
                    </div>
                </form>

                <div class="mt-5 overflow-hidden rounded-2xl border border-stone-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-stone-200 text-sm">
                            <thead class="bg-stone-50 text-left text-xs uppercase tracking-wide text-stone-500">
                                <tr>
                                    <th class="px-4 py-3">Invite</th>
                                    <th class="px-4 py-3">Presence</th>
                                    <th class="px-4 py-3">Pers.</th>
                                    <th class="px-4 py-3">Boisson</th>
                                    <th class="px-4 py-3">Contact</th>
                                    <th class="px-4 py-3">Message</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @forelse ($guests as $guest)
                                    <tr class="align-top">
                                        <td class="px-4 py-3 font-semibold text-stone-900">{{ $guest->full_name }}</td>
                                        <td class="px-4 py-3">
                                            @if ($guest->attendance === 'yes')
                                                <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">Oui</span>
                                            @else
                                                <span class="rounded-full bg-rose-100 px-2.5 py-1 text-xs font-semibold text-rose-800">Non</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">{{ $guest->people_count }}</td>
                                        <td class="px-4 py-3 text-stone-600">{{ $guest->drinkLabel() }}</td>
                                        <td class="px-4 py-3 text-stone-600">
                                            <div>{{ $guest->phone ?: '—' }}</div>
                                            <div class="text-xs text-stone-400">{{ $guest->email ?: '—' }}</div>
                                        </td>
                                        <td class="px-4 py-3 text-stone-600">{{ $guest->message ?: '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-stone-500">Aucune confirmation pour ce filtre.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-4">{{ $guests->links() }}</div>
            </section>

            <section class="rounded-3xl bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold">Ajouter une section visuelle</h3>
                <form method="post" action="{{ route('invitations.sections.store', $invitation) }}" enctype="multipart/form-data" class="mt-4 grid gap-4">
                    @csrf
                    <input name="title" placeholder="Titre" class="rounded-xl border-gray-300" required>
                    <textarea name="body" rows="3" placeholder="Texte" class="rounded-xl border-gray-300"></textarea>
                    <input type="file" name="image" accept="image/*" class="rounded-xl border border-gray-300 p-3">
                    <input type="number" name="sort_order" placeholder="Ordre" class="rounded-xl border-gray-300">
                    <button class="rounded-full bg-black px-5 py-2 text-sm text-white">Ajouter</button>
                </form>
                <div class="mt-6 divide-y">
                    @foreach ($invitation->sections as $section)
                        <div class="py-3">
                            <p class="font-semibold">{{ $section->title }}</p>
                            <p class="text-sm text-gray-500">{{ $section->body }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-3xl bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold">Programme</h3>
                <form method="post" action="{{ route('invitations.programs.store', $invitation) }}" class="mt-4 grid gap-4 md:grid-cols-2">
                    @csrf
                    <input name="title" placeholder="Civil, Benediction, Soiree..." class="rounded-xl border-gray-300" required>
                    <input type="datetime-local" name="starts_at" class="rounded-xl border-gray-300">
                    <input name="location" placeholder="Lieu" class="rounded-xl border-gray-300">
                    <input type="number" name="sort_order" placeholder="Ordre" class="rounded-xl border-gray-300">
                    <textarea name="description" rows="3" placeholder="Description" class="rounded-xl border-gray-300 md:col-span-2"></textarea>
                    <button class="rounded-full bg-black px-5 py-2 text-sm text-white md:col-span-2">Ajouter au programme</button>
                </form>
                <div class="mt-6 divide-y">
                    @foreach ($invitation->programs as $program)
                        <div class="py-3">
                            <p class="font-semibold">{{ $program->title }}</p>
                            <p class="text-sm text-gray-500">{{ $program->starts_at?->format('d/m/Y H:i') }} · {{ $program->location }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-3xl bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold">Galerie</h3>
                <form method="post" action="{{ route('invitations.assets.store', $invitation) }}" enctype="multipart/form-data" class="mt-4 grid gap-4">
                    @csrf
                    <input type="file" name="asset" accept="image/*" class="rounded-xl border border-gray-300 p-3" required>
                    <input name="caption" placeholder="Legende" class="rounded-xl border-gray-300">
                    <button class="rounded-full bg-black px-5 py-2 text-sm text-white">Ajouter une image</button>
                </form>
                <div class="mt-6 grid grid-cols-2 gap-4">
                    @foreach ($invitation->assets as $asset)
                        <x-image-with-loader
                            :src="Storage::url($asset->path)"
                            alt=""
                            class="aspect-square w-full rounded-2xl"
                            img-class="h-full w-full object-cover"
                            :loadLabelShort="$loop->first ? 'Galerie en chargement…' : 'Chargement…'"
                        />
                    @endforeach
                </div>
            </section>
        </div>

        <aside class="space-y-4">
            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold">Resume RSVP</h3>
                <div class="mt-4 grid gap-3">
                    <div class="rounded-2xl bg-stone-50 p-3">
                        <p class="text-xs uppercase tracking-wide text-stone-500">Total reponses</p>
                        <p class="mt-1 text-2xl font-semibold text-stone-900">{{ $confirmationStats['total'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-emerald-50 p-3">
                        <p class="text-xs uppercase tracking-wide text-emerald-700">Presence oui</p>
                        <p class="mt-1 text-2xl font-semibold text-emerald-900">{{ $confirmationStats['yes'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-rose-50 p-3">
                        <p class="text-xs uppercase tracking-wide text-rose-700">Presence non</p>
                        <p class="mt-1 text-2xl font-semibold text-rose-900">{{ $confirmationStats['no'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-amber-50 p-3">
                        <p class="text-xs uppercase tracking-wide text-amber-700">Personnes attendues</p>
                        <p class="mt-1 text-2xl font-semibold text-amber-900">{{ $confirmationStats['people'] }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <h3 class="text-base font-semibold">Actions</h3>
                <div class="mt-3 grid gap-2">
                    <a
                        href="{{ route('invitations.confirmations.pdf', [$invitation] + request()->query()) }}"
                        class="rounded-full bg-black px-4 py-2 text-center text-sm font-semibold text-white"
                    >
                        Telecharger PDF
                    </a>
                </div>
            </div>
        </aside>
    </div>
</x-app-layout>
