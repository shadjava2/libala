<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Modifier l'invitation</h2></x-slot>
    <div class="mx-auto max-w-4xl px-4 py-10">
        <form method="post" action="{{ route('invitations.update', $invitation) }}" enctype="multipart/form-data" class="rounded-3xl bg-white p-6 shadow-sm">
            @method('PUT')
            @include('invitations._form')
        </form>
    </div>
</x-app-layout>
