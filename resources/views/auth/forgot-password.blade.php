<x-guest-layout>
    <div class="mb-md text-body-sm text-on-surface-variant">
        Mot de passe oublié ? Pas de souci. Indiquez votre adresse e-mail et nous vous enverrons un lien pour en choisir un nouveau.
    </div>

    <!-- Statut de session -->
    <x-auth-session-status class="mb-md" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Adresse e-mail -->
        <div>
            <x-input-label for="email" value="Adresse e-mail" />
            <x-text-input id="email" class="block mt-xs w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-xs" />
        </div>

        <div class="flex items-center justify-end mt-sm">
            <x-primary-button>
                Envoyer le lien de réinitialisation
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
