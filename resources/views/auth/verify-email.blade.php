<x-guest-layout>
    <div class="mb-md text-body-sm text-on-surface-variant">
        Merci pour votre inscription ! Avant de commencer, veuillez vérifier votre adresse e-mail en cliquant sur le lien que nous venons de vous envoyer. Si vous n'avez pas reçu cet e-mail, nous vous en enverrons volontiers un autre.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-md font-medium text-body-sm text-tertiary">
            Un nouveau lien de vérification a été envoyé à l'adresse e-mail que vous avez indiquée lors de votre inscription.
        </div>
    @endif

    <div class="mt-sm flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    Renvoyer l'e-mail de vérification
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-body-sm text-on-surface-variant hover:text-on-surface rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-container">
                Se déconnecter
            </button>
        </form>
    </div>
</x-guest-layout>
