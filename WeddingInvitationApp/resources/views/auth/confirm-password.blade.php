<x-guest-layout>
    <header class="mb-6 text-center sm:text-left">
        <h1 class="font-display text-2xl sm:text-3xl text-wedding-950">Confirmation</h1>
        <p class="mt-2 text-sm text-stone-500">
            Zone protégée : saisissez à nouveau votre mot de passe pour continuer.
        </p>
    </header>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Mot de passe')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-6">
            <x-primary-button>
                {{ __('Continuer') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
