<x-admin-layout>
    <x-slot name="title">
        Familles &amp; Élèves
    </x-slot>

    <div class="space-y-6 w-full">

        <!-- ========================================================================= -->
        <!-- EN-TÊTE                                                                   -->
        <!-- ========================================================================= -->
        <div class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-on-surface">Familles &amp; Élèves</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Suivi des parents d'élèves inscrits, des enfants accompagnés et des réservations de forfaits mensuels.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-medium text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-lg border border-outline-variant/60 self-start sm:self-auto flex-shrink-0">
                <x-icon name="diversity_3" class="w-4 h-4 text-primary" aria-hidden="true" />
                <span>{{ $stats['total_families'] ?? 0 }} Famille{{ ($stats['total_families'] ?? 0) > 1 ? 's' : '' }} inscrite{{ ($stats['total_families'] ?? 0) > 1 ? 's' : '' }}</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- CARTES STATISTIQUES                                                       -->
        <!-- ========================================================================= -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6">
            <!-- Familles -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-subtle flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-primary-50 dark:bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0 mt-0.5">
                    <x-icon name="family_restroom" class="w-5.5 h-5.5" aria-hidden="true" />
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-2xl md:text-3xl font-bold text-primary leading-tight tabular-nums">
                        {{ $stats['total_families'] ?? 0 }}
                    </div>
                    <div class="font-semibold text-xs text-on-surface mt-1">Familles Inscrites</div>
                    <p class="font-body-sm text-[11px] text-on-surface-variant mt-0.5">Parents enregistrés</p>
                </div>
            </div>

            <!-- Élèves -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-subtle flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0 mt-0.5">
                    <x-icon name="face" class="w-5.5 h-5.5" aria-hidden="true" />
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-2xl md:text-3xl font-bold text-tertiary leading-tight tabular-nums">
                        {{ $stats['total_children'] ?? 0 }}
                    </div>
                    <div class="font-semibold text-xs text-on-surface mt-1">Élèves Accompagnés</div>
                    <p class="font-body-sm text-[11px] text-on-surface-variant mt-0.5">Profils d'apprenants</p>
                </div>
            </div>

            <!-- Demandes actives -->
            <div class="bg-surface-container-lowest border border-secondary/30 rounded-xl p-5 shadow-subtle flex items-start gap-4 relative overflow-hidden">
                <div class="w-11 h-11 rounded-xl bg-secondary-50 dark:bg-secondary/10 border border-secondary/30 flex items-center justify-center text-secondary flex-shrink-0 mt-0.5">
                    <x-icon name="assignment_turned_in" class="w-5.5 h-5.5" aria-hidden="true" />
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-2xl md:text-3xl font-bold text-secondary leading-tight tabular-nums">
                        {{ $stats['active_bookings'] ?? 0 }}
                    </div>
                    <div class="font-semibold text-xs text-on-surface mt-1">Demandes Actives</div>
                    <p class="font-body-sm text-[11px] text-on-surface-variant mt-0.5">Mises en relation en cours</p>
                </div>
            </div>

            <!-- Forfaits Actifs -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-subtle flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-primary-100/40 dark:bg-primary/20 border border-primary/30 flex items-center justify-center text-primary flex-shrink-0 mt-0.5">
                    <x-icon name="inventory_2" class="w-5.5 h-5.5" aria-hidden="true" />
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-2xl md:text-3xl font-bold text-primary leading-tight tabular-nums">
                        {{ $stats['active_packages'] ?? 0 }}
                    </div>
                    <div class="font-semibold text-xs text-on-surface mt-1">Forfaits Actifs</div>
                    <p class="font-body-sm text-[11px] text-on-surface-variant mt-0.5">Abonnements mensuels</p>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- SECTION PRINCIPALE : TABLEAU DU RÉPERTOIRE DES FAMILLES                   -->
        <!-- ========================================================================= -->
        <section aria-labelledby="families-heading" class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden">
            
            <!-- En-tête de section -->
            <div class="p-5 md:p-6 border-b border-outline-variant/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-surface-container-low/30">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                        <x-icon name="groups" class="w-5 h-5" aria-hidden="true" />
                    </div>
                    <div>
                        <h2 id="families-heading" class="font-headline-md text-headline-md text-on-surface font-semibold">
                            Répertoire des familles inscrites
                        </h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Gestion des parents, coordination des élèves et historique des forfaits mensuels.
                        </p>
                    </div>
                </div>
                <div>
                    <x-badge variant="primary" size="md" icon="family_restroom">
                        {{ $families->total() }} famille{{ $families->total() > 1 ? 's' : '' }}
                    </x-badge>
                </div>
            </div>

            <!-- Conteneur responsive pour la table -->
            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse" role="table" aria-label="Liste des familles inscrites">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low/50 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                            <th scope="col" class="py-3.5 px-4 md:px-6">Famille</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6">Localisation</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6">Inscription</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6">Statut</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60 font-body-sm text-body-sm text-on-surface">
                        @if($families->isEmpty())
                            <tr>
                                <td colspan="5" class="py-14 px-4 text-center bg-surface-container-lowest">
                                    <div class="flex flex-col items-center justify-center max-w-sm mx-auto space-y-3">
                                        <div class="w-12 h-12 rounded-full bg-primary/10 border border-primary/20 flex items-center justify-center text-primary">
                                            <x-icon name="groups" class="w-7 h-7" aria-hidden="true" />
                                        </div>
                                        <div class="space-y-1">
                                            <p class="font-headline-sm text-base font-semibold text-on-surface">
                                                Aucune famille inscrite pour le moment.
                                            </p>
                                            <p class="text-body-sm text-xs text-on-surface-variant">
                                                Les nouvelles familles enregistrées sur la plateforme apparaîtront automatiquement dans ce répertoire.
                                            </p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @else
                            @foreach($families as $family)
                                <tr class="hover:bg-surface-container-low/40 transition-colors duration-150">
                                    <!-- Famille (Avatar + Nom + Email + Enfants) -->
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="flex items-center gap-3">
                                            <x-avatar :name="$family->name" :src="$family->avatar_url" size="md" variant="primary" />
                                            <div class="min-w-0">
                                                <div class="font-semibold text-on-surface hover:text-primary transition-colors truncate">
                                                    {{ $family->name }}
                                                </div>
                                                <div class="text-xs text-on-surface-variant truncate">
                                                    {{ $family->email }}
                                                </div>
                                                <div class="text-[11px] text-primary flex items-center gap-1 mt-0.5 font-medium">
                                                    <x-icon name="child_care" class="w-3.5 h-3.5" aria-hidden="true" />
                                                    <span>{{ $family->students_count }} élève{{ $family->students_count > 1 ? 's' : '' }} rattaché{{ $family->students_count > 1 ? 's' : '' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Localisation (Commune & Quartier ou Non renseigné) -->
                                    <td class="py-4 px-4 md:px-6 text-on-surface-variant">
                                        @if($family->parentProfile && $family->parentProfile->commune)
                                            <div class="flex items-center gap-1.5 text-on-surface font-medium">
                                                <x-icon name="location_on" class="w-4 h-4 text-primary flex-shrink-0" aria-hidden="true" />
                                                <span>{{ $family->parentProfile->commune }}</span>
                                            </div>
                                            @if($family->parentProfile->quartier)
                                                <div class="text-xs text-on-surface-variant pl-5">
                                                    {{ $family->parentProfile->quartier }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="text-on-surface-variant/60 italic text-xs">Non renseigné</span>
                                        @endif
                                    </td>

                                    <!-- Inscription -->
                                    <td class="py-4 px-4 md:px-6 text-on-surface-variant whitespace-nowrap">
                                        <div class="flex items-center gap-1.5">
                                            <x-icon name="calendar_today" class="w-4 h-4 text-outline" aria-hidden="true" />
                                            <span>
                                                @if($family->created_at)
                                                    {{ $family->created_at->translatedFormat('d M Y') }}
                                                @else
                                                    —
                                                @endif
                                            </span>
                                        </div>
                                        @if($family->created_at)
                                            <div class="text-[11px] text-on-surface-variant/70 pl-5">
                                                {{ $family->created_at->diffForHumans() }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Statut -->
                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap">
                                        <x-badge variant="tertiary" size="sm" icon="check_circle">
                                            Actif
                                        </x-badge>
                                    </td>

                                    <!-- Actions -->
                                    <td class="py-4 px-4 md:px-6 text-right whitespace-nowrap">
                                        <button type="button"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-primary bg-surface-container-lowest hover:bg-primary/10 active:bg-primary/20 border border-primary/40 rounded-lg shadow-subtle hover:shadow transition-all duration-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                                                title="Consulter le profil de {{ $family->name }}"
                                                aria-label="Consulter le profil de {{ $family->name }}">
                                            <x-icon name="visibility" class="w-4 h-4" aria-hidden="true" />
                                            <span>Détails</span>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Pied de table & Pagination -->
            <div class="p-4 md:p-5 border-t border-outline-variant/60 bg-surface-container-low/20 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-on-surface-variant">
                    Affichage de <span class="font-semibold text-on-surface">{{ $families->count() }}</span> sur <span class="font-semibold text-on-surface">{{ $families->total() }}</span> famille{{ $families->total() > 1 ? 's' : '' }} inscrite{{ $families->total() > 1 ? 's' : '' }}
                </div>
                <div>
                    {{ $families->links() }}
                </div>
            </div>

        </section>

    </div>
</x-admin-layout>
