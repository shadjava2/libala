<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Toutes les invitations</h2></x-slot>
    <div class="mx-auto max-w-7xl px-4 py-10">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            @foreach ($invitations as $invitation)
                <div class="flex justify-between border-b py-3 last:border-0">
                    <a href="{{ route('invitations.show', $invitation) }}">{{ $invitation->bride_name }} & {{ $invitation->groom_name }}</a>
                    <span class="text-sm text-gray-500">{{ $invitation->user->email }}</span>
                </div>
            @endforeach
            <div class="mt-6">{{ $invitations->links() }}</div>
        </div>
    </div>
</x-app-layout>
