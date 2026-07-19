<x-guest-layout>
    <header class="mb-6 text-center sm:text-left">
        <h1 class="font-display text-2xl sm:text-3xl text-wedding-950">Mot de passe oublié</h1>
        <p class="mt-2 text-sm text-stone-500 leading-relaxed">
            Indiquez votre adresse e-mail : nous vous enverrons un lien pour en choisir un nouveau.
        </p>
    </header>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('E-mail')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button>
                {{ __('Recevoir le lien par e-mail') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
