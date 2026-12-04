<x-app-layout>
    <x-slot name="header">
        <h1 class="font-headline-lg text-headline-lg text-on-surface">Espace Administration</h1>
    </x-slot>

    <div class="py-lg max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop space-y-lg"
         x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
        <!-- Welcome Banner Card -->
        <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
             class="transform transition-all duration-700 ease-out bg-surface-container-lowest border border-outline-variant rounded-xl p-lg shadow-sm hover:shadow-md transition-shadow">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-md border-b border-outline-variant pb-md mb-md">
                <div>
                    <h2 class="font-headline-md text-headline-md text-on-surface">Bonjour, {{ Auth::user()->name }} 👋</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                        Rôle : <span class="inline-block bg-error-container text-on-error-container text-xs font-label-md px-2 py-0.5 rounded-full capitalize">{{ Auth::user()->role }}</span>
                    </p>
                </div>
            </div>

            <p class="font-body-md text-body-md text-on-surface-variant">
                Bienvenue dans l'espace Administration de la plateforme AGED. Vous disposez d'un contrôle global sur les utilisateurs et la plateforme.
            </p>
        </div>

        <!-- Dashboard Stat Cards Placeholders -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter">
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                 class="transform transition-all duration-700 ease-out delay-150 bg-surface-container-low border border-outline-variant p-md rounded-xl hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="font-headline-sm text-headline-sm text-primary font-bold mb-xs">0</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Parents inscrits</div>
            </div>
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                 class="transform transition-all duration-700 ease-out delay-300 bg-surface-container-low border border-outline-variant p-md rounded-xl hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="font-headline-sm text-headline-sm text-secondary font-bold mb-xs">0</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tuteurs validés</div>
            </div>
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                 class="transform transition-all duration-700 ease-out delay-500 bg-surface-container-low border border-outline-variant p-md rounded-xl hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="font-headline-sm text-headline-sm text-tertiary font-bold mb-xs">0</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Candidatures en attente</div>
            </div>
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                 class="transform transition-all duration-700 ease-out delay-700 bg-surface-container-low border border-outline-variant p-md rounded-xl hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="font-headline-sm text-headline-sm text-on-surface font-bold mb-xs">0 FCFA</div>
                <div class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Volume des transactions</div>
            </div>
        </div>
    </div>
</x-app-layout>
