<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="text-xl font-semibold">Toutes les confirmations</h2>
            <a
                href="{{ route('admin.confirmations.pdf', request()->query()) }}"
                class="rounded-full bg-black px-5 py-2 text-sm font-semibold text-white"
            >
                Exporter en PDF
            </a>
        </div>
    </x-slot>
    <div class="mx-auto max-w-7xl px-4 py-10">
        <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl bg-white p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-stone-500">Total reponses</p>
                <p class="mt-1 text-2xl font-semibold text-stone-900">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-2xl bg-emerald-50 p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-emerald-700">Presence oui</p>
                <p class="mt-1 text-2xl font-semibold text-emerald-900">{{ $stats['yes'] }}</p>
            </div>
            <div class="rounded-2xl bg-rose-50 p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-rose-700">Presence non</p>
                <p class="mt-1 text-2xl font-semibold text-rose-900">{{ $stats['no'] }}</p>
            </div>
            <div class="rounded-2xl bg-amber-50 p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-amber-700">Personnes attendues</p>
                <p class="mt-1 text-2xl font-semibold text-amber-900">{{ $stats['people'] }}</p>
            </div>
        </div>

        <div class="mb-6 rounded-3xl bg-white p-5 shadow-sm">
            <form method="get" class="grid gap-3 md:grid-cols-[1fr_220px_auto]">
                <input
                    type="text"
                    name="q"
                    value="{{ $filters['q'] }}"
                    placeholder="Nom, telephone, email, maries..."
                    class="w-full rounded-xl border-stone-300"
                >
                <select name="attendance" class="w-full rounded-xl border-stone-300">
                    <option value="">Toutes les presences</option>
                    <option value="yes" @selected($filters['attendance'] === 'yes')>Oui</option>
                    <option value="no" @selected($filters['attendance'] === 'no')>Non</option>
                </select>
                <div class="flex gap-2">
                    <button class="rounded-full bg-black px-5 py-2 text-sm font-semibold text-white">Filtrer</button>
                    <a href="{{ route('admin.confirmations') }}" class="rounded-full border px-5 py-2 text-sm">Reset</a>
                </div>
            </form>
        </div>

        <div class="overflow-hidden rounded-3xl bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="px-4 py-3">Invite</th>
                            <th class="px-4 py-3">Presence</th>
                            <th class="px-4 py-3">Pers.</th>
                            <th class="px-4 py-3">Boisson</th>
                            <th class="px-4 py-3">Invitation</th>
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
                                <td class="px-4 py-3 text-stone-600">{{ $guest->invitation->bride_name }} & {{ $guest->invitation->groom_name }}</td>
                                <td class="px-4 py-3 text-stone-600">
                                    <div>{{ $guest->phone ?: '—' }}</div>
                                    <div class="text-xs text-stone-400">{{ $guest->email ?: '—' }}</div>
                                </td>
                                <td class="px-4 py-3 text-stone-600">{{ $guest->message ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-stone-500">Aucune reponse pour ce filtre.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-stone-100 px-4 py-4">
                {{ $guests->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
