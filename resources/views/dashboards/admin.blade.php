<x-admin-layout>
    <x-slot name="title">
        Vue d'ensemble
    </x-slot>

    <div class="space-y-6 w-full">

        {{-- Message Flash de succès (ex: après approbation d'un tuteur) --}}
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/30 text-tertiary"
                 role="alert"
                 x-data="{ show: true }" x-show="show" x-cloak x-init="setTimeout(() => show = false, 6000)"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2">
                <x-icon name="check_circle" class="w-5 h-5 flex-shrink-0" aria-hidden="true" />
                <p class="font-body-sm text-sm font-medium flex-1">{{ session('success') }}</p>
                <button type="button" @click="show = false"
                        class="p-1 rounded-lg hover:bg-tertiary/10 transition-colors focus:outline-none focus:ring-2 focus:ring-tertiary/50"
                        aria-label="Fermer la notification">
                    <x-icon name="close" class="w-4 h-4" aria-hidden="true" />
                </button>
            </div>
        @endif

        {{-- Message Flash d'avertissement / rejet --}}
        @if(session('warning'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-secondary-50 dark:bg-secondary/10 border border-secondary/30 text-secondary"
                 role="alert"
                 x-data="{ show: true }" x-show="show" x-cloak x-init="setTimeout(() => show = false, 6000)"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2">
                <x-icon name="warning" class="w-5 h-5 flex-shrink-0" aria-hidden="true" />
                <p class="font-body-sm text-sm font-medium flex-1">{{ session('warning') }}</p>
                <button type="button" @click="show = false"
                        class="p-1 rounded-lg hover:bg-secondary/10 transition-colors focus:outline-none focus:ring-2 focus:ring-secondary/50"
                        aria-label="Fermer la notification">
                    <x-icon name="close" class="w-4 h-4" aria-hidden="true" />
                </button>
            </div>
        @endif

        <!-- ========================================================================= -->
        <!-- BANNIÈRE DE BIENVENUE ADMIN                                               -->
        <!-- ========================================================================= -->
        <div class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="font-headline-lg text-headline-lg text-on-surface">Bonjour, {{ Auth::user()->name }} 👋</h1>
                    <span class="inline-flex items-center gap-1 rounded-full bg-primary/10 border border-primary/20 px-2.5 py-0.5 text-xs font-semibold text-primary">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                        Admin AGED
                    </span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Supervision globale de la plateforme AGED, gestion des utilisateurs, validation pédagogique et comptabilité.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-medium text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-lg border border-outline-variant/60 self-start sm:self-auto flex-shrink-0">
                <x-icon name="calendar_today" class="w-4 h-4 text-primary" aria-hidden="true" />
                <span>{{ now()->translatedFormat('d F Y') }}</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- SECTION 1 : CARTES DE STATISTIQUES (GRID 3 COLONNES)                      -->
        <!-- ========================================================================= -->
        <section aria-labelledby="stats-heading" class="w-full">
            <h2 id="stats-heading" class="sr-only">Statistiques globales</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Carte 1 : Familles Inscrites -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle hover:shadow-elevated transition-all duration-300 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 dark:bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                        <x-icon name="groups" class="w-6 h-6" aria-hidden="true" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="font-display text-display text-primary font-bold leading-none tabular-nums">
                            {{ $parentsCount }}
                        </div>
                        <div class="font-semibold text-base text-on-surface leading-snug mt-1.5">
                            Familles Inscrites
                        </div>
                        <p class="font-body-sm text-xs text-on-surface-variant mt-0.5">
                            Parents & élèves accompagnés
                        </p>
                    </div>
                </div>

                <!-- Carte 2 : Répétiteurs Actifs -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle hover:shadow-elevated transition-all duration-300 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0">
                        <x-icon name="school" class="w-6 h-6" aria-hidden="true" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="font-display text-display text-tertiary font-bold leading-none tabular-nums">
                            {{ $activeTutorsCount }}
                        </div>
                        <div class="font-semibold text-base text-on-surface leading-snug mt-1.5">
                            Répétiteurs Actifs
                        </div>
                        <p class="font-body-sm text-xs text-on-surface-variant mt-0.5">
                            Profils certifiés & disponibles
                        </p>
                    </div>
                </div>

                <!-- Carte 3 : En attente de validation (Alerte douce Orange / Secondary) -->
                <div class="bg-surface-container-lowest border border-secondary/30 rounded-xl p-5 md:p-6 shadow-subtle hover:shadow-elevated transition-all duration-300 flex items-center gap-4 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-20 h-20 bg-secondary/5 rounded-bl-full pointer-events-none" aria-hidden="true"></div>
                    <div class="w-12 h-12 rounded-xl bg-secondary-50 dark:bg-secondary/10 border border-secondary/30 flex items-center justify-center text-secondary flex-shrink-0">
                        <x-icon name="pending_actions" class="w-6 h-6" aria-hidden="true" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="font-display text-display text-secondary font-bold leading-none tabular-nums">
                            {{ $pendingTutorsCount }}
                        </div>
                        <div class="font-semibold text-base text-on-surface leading-snug mt-1.5">
                            En attente
                        </div>
                        <p class="font-body-sm text-xs text-on-surface-variant mt-0.5">
                            Candidatures à vérifier
                        </p>
                    </div>
                </div>

            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- SECTION 2 : TABLEAU DES TUTEURS EN ATTENTE (PLEINE LARGEUR)               -->
        <!-- ========================================================================= -->
        <section aria-labelledby="pending-tutors-heading" class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden">
            
            <!-- En-tête de section -->
            <div class="p-5 md:p-6 border-b border-outline-variant/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-surface-container-low/30">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                        <x-icon name="how_to_reg" class="w-5 h-5" aria-hidden="true" />
                    </div>
                    <div>
                        <h2 id="pending-tutors-heading" class="font-headline-md text-headline-md text-on-surface">
                            Nouvelles inscriptions à vérifier
                        </h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Dossiers pédagogiques et profils tuteurs récemment soumis pour validation.
                        </p>
                    </div>
                </div>
                <div>
                    <x-badge variant="secondary" size="md" icon="hourglass_top">
                        {{ $pendingTutorsCount }} dossier{{ $pendingTutorsCount > 1 ? 's' : '' }}
                    </x-badge>
                </div>
            </div>

            <!-- Conteneur responsive pour la table pleine largeur -->
            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse" role="table" aria-label="Liste des tuteurs en attente de vérification">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low/50 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                            <th scope="col" class="py-3.5 px-4 md:px-6">Nom & Spécialité</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6">Contact & Commune</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6">Date de soumission</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6">Statut</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60 font-body-sm text-body-sm text-on-surface">
                        @if($pendingTutors->isEmpty())
                            <tr>
                                <td colspan="5" class="py-12 px-4 text-center bg-surface-container-lowest">
                                    <div class="flex flex-col items-center justify-center max-w-sm mx-auto space-y-3">
                                        <div class="w-12 h-12 rounded-full bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary">
                                            <x-icon name="task_alt" class="w-7 h-7" aria-hidden="true" />
                                        </div>
                                        <div class="space-y-1">
                                            <p class="font-headline-sm text-base font-semibold text-on-surface">
                                                Aucune candidature en attente.
                                            </p>
                                            <p class="text-body-sm text-xs text-on-surface-variant">
                                                Tous les dossiers ont été traités.
                                            </p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @else
                            @foreach($pendingTutors as $tutor)
                                <tr class="hover:bg-surface-container-low/40 transition-colors duration-150">
                                    <!-- Nom & Spécialité -->
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="flex items-center gap-3">
                                            <x-avatar :name="$tutor->user->name ?? 'Tuteur AGED'" size="md" variant="primary" />
                                            <div>
                                                <div class="font-semibold text-on-surface hover:text-primary transition-colors">
                                                    {{ $tutor->user->name ?? 'Tuteur AGED' }}
                                                </div>
                                                <div class="text-xs text-on-surface-variant flex items-center gap-1 mt-0.5">
                                                    <x-icon name="menu_book" class="w-3.5 h-3.5 text-primary" aria-hidden="true" />
                                                    <span>{{ $tutor->subjects->pluck('nom')->implode(', ') ?: 'Matières générales' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Email & Commune -->
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="text-on-surface font-medium">{{ $tutor->user->email ?? '—' }}</div>
                                        <div class="text-xs text-on-surface-variant flex items-center gap-1 mt-0.5">
                                            <x-icon name="location_on" class="w-3.5 h-3.5 text-outline" aria-hidden="true" />
                                            <span>{{ $tutor->commune ?? 'Abidjan' }}</span>
                                        </div>
                                    </td>

                                    <!-- Date de soumission -->
                                    <td class="py-4 px-4 md:px-6 text-on-surface-variant whitespace-nowrap">
                                        <div class="flex items-center gap-1.5">
                                            <x-icon name="schedule" class="w-4 h-4 text-outline" aria-hidden="true" />
                                            <span>
                                                @if($tutor->submitted_at)
                                                    {{ $tutor->submitted_at->translatedFormat('d M Y à H:i') }}
                                                @elseif($tutor->created_at)
                                                    {{ $tutor->created_at->translatedFormat('d M Y à H:i') }}
                                                @else
                                                    —
                                                @endif
                                            </span>
                                        </div>
                                    </td>

                                    <!-- Statut -->
                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap">
                                        <x-badge variant="secondary" size="sm" icon="pending">
                                            En attente
                                        </x-badge>
                                    </td>

                                    <!-- Action -->
                                    <td class="py-4 px-4 md:px-6 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.tutors.show', $tutor->id) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-primary bg-surface-container-lowest hover:bg-primary/10 active:bg-primary/20 border border-primary/40 rounded-lg shadow-subtle hover:shadow transition-all duration-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                                           aria-label="Examiner le dossier de {{ $tutor->user->name ?? 'ce tuteur' }}">
                                            <span>Examiner</span>
                                            <x-icon name="arrow_forward" class="w-4 h-4" aria-hidden="true" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Pied de table -->
            <div class="p-4 md:p-5 border-t border-outline-variant/60 bg-surface-container-low/20 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-on-surface-variant">
                <div>
                    Affichage de <span class="font-semibold text-on-surface">{{ $pendingTutors->count() }}</span> candidature{{ $pendingTutors->count() > 1 ? 's' : '' }} en attente
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-secondary"></span>
                    <span>Validation requise avant publication du profil public</span>
                </div>
            </div>

        </section>

    </div>
</x-admin-layout>
