<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-display text-2xl text-wedding-950">Dashboard client</h2>
            <a href="{{ route('invitations.create') }}" class="rounded-full bg-wedding-800 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-wedding-900">Nouvelle invitation</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-5 md:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Invitations</p>
                    <p class="mt-3 text-4xl font-semibold">{{ $invitations->count() }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Confirmations recues</p>
                    <p class="mt-3 text-4xl font-semibold">{{ $invitations->sum('guests_count') }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Espace admin</p>
                    <a href="{{ route('admin.index') }}" class="mt-3 inline-block text-sm font-semibold text-black">Ouvrir si admin</a>
                </div>
            </div>

            <div class="mt-8 rounded-3xl bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold">Mes invitations</h3>
                    <a href="{{ route('invitations.index') }}" class="text-sm font-medium text-gray-600">Tout voir</a>
                </div>
                <div class="mt-5 divide-y">
                    @forelse ($invitations as $invitation)
                        <div class="flex items-center justify-between py-4">
                            <div>
                                <p class="font-semibold">{{ $invitation->bride_name }} & {{ $invitation->groom_name }}</p>
                                <p class="text-sm text-gray-500">{{ $invitation->wedding_date->format('d/m/Y') }} · {{ $invitation->guests_count }} RSVP</p>
                            </div>
                            <a href="{{ route('invitations.show', $invitation) }}" class="rounded-full border px-4 py-2 text-sm">Gerer</a>
                        </div>
                    @empty
                        <p class="py-8 text-center text-gray-500">Aucune invitation pour le moment.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
