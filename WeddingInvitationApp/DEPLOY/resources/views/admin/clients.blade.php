<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Clients</h2></x-slot>
    <div class="mx-auto max-w-7xl px-4 py-10">
        <div class="rounded-3xl bg-white p-6 shadow-sm">
            @foreach ($clients as $client)
                <div class="flex justify-between border-b py-3 last:border-0"><span>{{ $client->name }}</span><span class="text-sm text-gray-500">{{ $client->email }}</span></div>
            @endforeach
            <div class="mt-6">{{ $clients->links() }}</div>
        </div>
    </div>
</x-app-layout>
