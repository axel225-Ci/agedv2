<footer class="bg-surface-container-low dark:bg-surface-container-lowest w-full pt-lg pb-md border-t border-outline-variant/70 mt-auto transition-colors">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto">
        {{-- Colonne 1 : Identité & Marque --}}
        <div class="space-y-sm">
            <a href="{{ route('home') }}" class="inline-block rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 dark:focus:ring-offset-surface-container-lowest" aria-label="AGED — Accueil">
                <img src="{{ asset('img/aged-logo.svg') }}" alt="AGED" class="h-10 md:h-11 w-auto object-contain dark:brightness-125">
            </a>
            <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Excellence académique à domicile en Côte d'Ivoire. Accompagnement rigoureux, bienveillant et certifié.
            </p>
            <div class="flex items-center gap-1.5 text-xs text-on-surface-variant">
                <x-icon name="location_on" class="w-4 h-4 text-primary" aria-hidden="true" />
                <span>Abidjan, Côte d'Ivoire</span>
            </div>
        </div>

        {{-- Colonne 2 : Liens Rapides --}}
        <div class="space-y-sm">
            <h4 class="font-label-md text-label-md font-semibold text-on-background">Navigation</h4>
            <nav class="flex flex-col space-y-sm items-start" aria-label="Liens rapides footer">
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-all duration-subtle hover:translate-x-0.5 motion-reduce:transform-none focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg py-0.5" href="{{ route('home') }}">Accueil</a>
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-all duration-subtle hover:translate-x-0.5 motion-reduce:transform-none focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg py-0.5" href="{{ route('tutors.index') }}">Trouver un tuteur</a>
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-all duration-subtle hover:translate-x-0.5 motion-reduce:transform-none focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg py-0.5" href="{{ route('services') }}">Nos services</a>
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-all duration-subtle hover:translate-x-0.5 motion-reduce:transform-none focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg py-0.5" href="{{ route('a-propos') }}">À propos</a>
            </nav>
        </div>

        {{-- Colonne 3 : Espaces Utilisateurs --}}
        <div class="space-y-sm">
            <h4 class="font-label-md text-label-md font-semibold text-on-background">Espaces</h4>
            <nav class="flex flex-col space-y-sm items-start" aria-label="Espaces AGED footer">
                @auth
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-all duration-subtle hover:translate-x-0.5 motion-reduce:transform-none focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg py-0.5" href="{{ Auth::user()->dashboardRoute() }}">Mon Tableau de bord</a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-all duration-subtle hover:translate-x-0.5 motion-reduce:transform-none focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg py-0.5" href="{{ route('profile.edit') }}">Mon Compte</a>
                @else
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-all duration-subtle hover:translate-x-0.5 motion-reduce:transform-none focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg py-0.5" href="{{ route('login') }}">Espace Famille (Connexion)</a>
                    <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-all duration-subtle hover:translate-x-0.5 motion-reduce:transform-none focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg py-0.5" href="{{ route('register') }}">Devenir Répétiteur (Candidature)</a>
                @endauth
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-primary transition-all duration-subtle hover:translate-x-0.5 motion-reduce:transform-none focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg py-0.5" href="{{ route('tutors.index') }}">Catalogue des enseignants</a>
            </nav>
        </div>

        {{-- Colonne 4 : Assistance & Contact --}}
        <div class="space-y-sm">
            <h4 class="font-label-md text-label-md font-semibold text-on-background">Assistance &amp; Sécurité</h4>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Besoin d'aide ? Écrivez-nous directement pour vos démarches :</p>
            <div x-data="{ copied: false }" class="inline-flex items-center">
                <a
                    href="mailto:agedivoire@gmail.com"
                    @click="
                        if (navigator.clipboard) {
                            navigator.clipboard.writeText('agedivoire@gmail.com');
                            copied = true;
                            setTimeout(() => copied = false, 3000);
                        }
                        window.open('https://mail.google.com/mail/?view=cm&fs=1&to=agedivoire@gmail.com', '_blank');
                    "
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 text-primary hover:text-primary-700 dark:hover:text-primary-400 font-label-md text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg transition-colors py-1"
                    title="Cliquer pour ouvrir Gmail ou copier l'adresse"
                >
                    <span x-show="!copied" class="flex items-center justify-center"><x-icon name="mail" class="w-4 h-4" aria-hidden="true" /></span><span x-show="copied" x-cloak class="flex items-center justify-center text-tertiary"><x-icon name="check" class="w-4 h-4" aria-hidden="true" /></span>
                    <span x-text="copied ? 'Email copié !' : 'agedivoire@gmail.com'">agedivoire@gmail.com</span>
                </a>
            </div>
            <div class="pt-1">
                <div class="inline-flex items-center gap-1.5 text-xs text-on-surface-variant bg-surface-container/60 dark:bg-surface-container px-2.5 py-1 rounded-full border border-outline-variant/60">
                    <x-icon name="verified_user" class="w-3.5 h-3.5 text-tertiary" aria-hidden="true" />
                    <span>Paiements sécurisés sous séquestre</span>
                </div>
            </div>
        </div>

        {{-- Ligne inférieure : Copyright & Mentions --}}
        <div class="col-span-1 sm:col-span-2 lg:col-span-4 mt-lg pt-md border-t border-outline-variant/60 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                © {{ date('Y') }} AGED. Tous droits réservés.
            </p>
            <p class="font-body-sm text-body-sm text-on-surface-variant/80">
                Plateforme EdTech pour la réussite scolaire en Côte d'Ivoire.
            </p>
        </div>
    </div>
</footer>
