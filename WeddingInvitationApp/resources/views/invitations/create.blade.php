<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Creer une invitation</h2></x-slot>
    <div class="mx-auto max-w-4xl px-4 py-10">
        <form method="post" action="{{ route('invitations.store') }}" enctype="multipart/form-data" class="rounded-3xl bg-white p-6 shadow-sm">
            @include('invitations._form', ['invitation' => null])
        </form>
    </div>
</x-app-layout>
