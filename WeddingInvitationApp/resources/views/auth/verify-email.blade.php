<x-guest-layout>
    <header class="mb-6 text-center sm:text-left">
        <h1 class="font-display text-2xl sm:text-3xl text-wedding-950">Vérifiez votre e-mail</h1>
        <p class="mt-2 text-sm text-stone-500 leading-relaxed">
            Merci pour votre inscription. Cliquez sur le lien reçu par e-mail pour activer votre compte, ou demandez un nouvel envoi.
        </p>
    </header>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-wedding-800">
            Un nouveau lien de vérification vient d’être envoyé à l’adresse indiquée à l’inscription.
        </div>
    @endif

    <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                {{ __('Renvoyer l’e-mail de vérification') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full sm:w-auto text-sm text-wedding-800/90 hover:text-wedding-950 underline decoration-wedding-200">
                {{ __('Déconnexion') }}
            </button>
        </form>
    </div>
</x-guest-layout>
