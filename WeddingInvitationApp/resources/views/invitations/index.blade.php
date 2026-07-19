<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold">Invitations</h2>
            <a href="{{ route('invitations.create') }}" class="rounded-full bg-black px-5 py-2 text-sm text-white">Creer</a>
        </div>
    </x-slot>
    <div class="mx-auto max-w-7xl px-4 py-10">
        <div class="grid gap-5 md:grid-cols-3">
            @forelse ($invitations as $invitation)
                <a href="{{ route('invitations.show', $invitation) }}" class="overflow-hidden rounded-3xl bg-white shadow-sm">
                    <div class="h-48 overflow-hidden bg-stone-100/80">
                        @if ($invitation->main_image_path)
                            <x-image-with-loader
                                :src="Storage::url($invitation->main_image_path)"
                                alt=""
                                class="h-full w-full"
                                img-class="h-full w-full object-cover"
                                :skeleton="true"
                                :spinner="true"
                                load-label-short="Chargement…"
                            />
                        @endif
                    </div>
                    <div class="p-5">
                        <p class="font-semibold">{{ $invitation->bride_name }} & {{ $invitation->groom_name }}</p>
                        <p class="mt-1 text-sm text-gray-500">{{ $invitation->wedding_date->format('d/m/Y') }} · {{ $invitation->guests_count }} RSVP</p>
                    </div>
                </a>
            @empty
                <p class="text-gray-500">Aucune invitation.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $invitations->links() }}</div>
    </div>
</x-app-layout>
