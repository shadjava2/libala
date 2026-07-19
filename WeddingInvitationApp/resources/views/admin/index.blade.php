<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Administration</h2></x-slot>
    <div class="mx-auto max-w-7xl px-4 py-10">
        <div class="grid gap-5 md:grid-cols-3">
            <a href="{{ route('admin.clients') }}" class="rounded-3xl bg-white p-6 shadow-sm"><p class="text-sm text-gray-500">Clients</p><p class="mt-3 text-4xl font-semibold">{{ $clientsCount }}</p></a>
            <a href="{{ route('admin.invitations') }}" class="rounded-3xl bg-white p-6 shadow-sm"><p class="text-sm text-gray-500">Invitations</p><p class="mt-3 text-4xl font-semibold">{{ $invitationsCount }}</p></a>
            <a href="{{ route('admin.confirmations') }}" class="rounded-3xl bg-white p-6 shadow-sm"><p class="text-sm text-gray-500">Confirmations</p><p class="mt-3 text-4xl font-semibold">{{ $confirmationsCount }}</p></a>
        </div>
        <a href="{{ route('admin.templates') }}" class="mt-6 inline-block rounded-full border px-5 py-2 text-sm">Gerer les templates</a>
    </div>
</x-app-layout>
