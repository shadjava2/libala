<x-guest-layout>
    <header class="mb-8 text-center sm:text-left">
        <h1 class="font-display text-2xl sm:text-3xl text-wedding-950">Connexion</h1>
        <p class="mt-1 text-sm text-stone-500">Accédez à votre espace pour gérer vos invitations et RSVP.</p>
    </header>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('E-mail')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Mot de passe')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-rose-300 text-wedding-700 shadow-sm focus:ring-wedding-500" name="remember" />
                <span class="ms-2 text-sm text-stone-600">{{ __('Se souvenir de moi') }}</span>
            </label>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 mt-6">
            @if (Route::has('password.request'))
                <a class="text-center sm:text-left text-sm text-wedding-800/90 hover:text-wedding-950 underline decoration-wedding-300/80 underline-offset-2" href="{{ route('password.request') }}">
                    {{ __('Mot de passe oublié ?') }}
                </a>
            @endif
            <x-primary-button class="w-full sm:w-auto justify-center">
                {{ __('Se connecter') }}
            </x-primary-button>
        </div>
    </form>

    @if (Route::has('register'))
        <p class="mt-8 text-center text-sm text-stone-500">
            Pas encore de compte ?
            <a class="font-medium text-wedding-800 hover:text-wedding-950 underline decoration-wedding-200 underline-offset-2" href="{{ route('register') }}">Créer un compte</a>
        </p>
    @endif
</x-guest-layout>
