<x-admin-layout>
    <x-slot name="title">
        Gestion des Tuteurs
    </x-slot>

    <div class="space-y-6 w-full">

        {{-- Message Flash de succès --}}
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/30 text-tertiary"
                 role="alert"
                 x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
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
                 x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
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
        <!-- EN-TÊTE & ACTIONS                                                         -->
        <!-- ========================================================================= -->
        <div class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-on-surface">Gestion des Tuteurs</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Supervisez les enseignants certifiés, examinez les candidatures et gérez les profils pédagogiques.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('tutors.index') }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50">
                    <x-icon name="visibility" class="w-4.5 h-4.5" aria-hidden="true" />
                    <span>Voir annuaire public</span>
                </a>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- CARTES STATISTIQUES TUTEURS (DONNÉES RÉELLES)                             -->
        <!-- ========================================================================= -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <!-- Total -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-subtle flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-primary-50 dark:bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                    <x-icon name="school" class="w-6 h-6" aria-hidden="true" />
                </div>
                <div>
                    <div class="font-display text-display text-primary font-bold leading-none tabular-nums">{{ $stats['total'] }}</div>
                    <div class="font-semibold text-sm text-on-surface mt-1">Total Tuteurs</div>
                    <p class="font-body-sm text-xs text-on-surface-variant mt-0.5">Inscrits sur la plateforme</p>
                </div>
            </div>

            <!-- Actifs -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-subtle flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0">
                    <x-icon name="verified" class="w-6 h-6" aria-hidden="true" />
                </div>
                <div>
                    <div class="font-display text-display text-tertiary font-bold leading-none tabular-nums">{{ $stats['active'] }}</div>
                    <div class="font-semibold text-sm text-on-surface mt-1">Tuteurs Actifs</div>
                    <p class="font-body-sm text-xs text-on-surface-variant mt-0.5">Profils validés et visibles</p>
                </div>
            </div>

            <!-- En attente -->
            <div class="bg-surface-container-lowest border border-secondary/30 rounded-xl p-5 shadow-subtle flex items-center gap-4 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-20 h-20 bg-secondary/5 rounded-bl-full pointer-events-none" aria-hidden="true"></div>
                <div class="w-12 h-12 rounded-xl bg-secondary-50 dark:bg-secondary/10 border border-secondary/30 flex items-center justify-center text-secondary flex-shrink-0">
                    <x-icon name="hourglass_top" class="w-6 h-6" aria-hidden="true" />
                </div>
                <div>
                    <div class="font-display text-display text-secondary font-bold leading-none tabular-nums">{{ $stats['pending'] }}</div>
                    <div class="font-semibold text-sm text-on-surface mt-1">En attente</div>
                    <p class="font-body-sm text-xs text-on-surface-variant mt-0.5">Dossiers à vérifier</p>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- TABLEAU DES TUTEURS                                                       -->
        <!-- ========================================================================= -->
        <section class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden" aria-labelledby="tutors-table-heading">
            <h2 id="tutors-table-heading" class="sr-only">Liste des tuteurs</h2>
            
            <!-- Barre de filtre & recherche -->
            <div class="p-4 md:p-5 border-b border-outline-variant/80 flex flex-col md:flex-row items-center justify-between gap-4 bg-surface-container-low/30">
                <form method="GET" action="{{ route('admin.tutors') }}" class="w-full md:w-80 relative flex items-center">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <x-icon name="search" class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-outline" aria-hidden="true" />
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Rechercher par nom, email, commune..."
                           class="w-full pl-10 pr-4 py-2 text-xs rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors" />
                </form>

                <div class="flex items-center gap-2 self-start md:self-auto overflow-x-auto w-full md:w-auto">
                    <a href="{{ route('admin.tutors', array_filter(['search' => request('search')])) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-150 {{ !request('status') ? 'bg-primary text-on-primary shadow-subtle' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low border border-outline-variant' }}">
                        Tous
                    </a>
                    <a href="{{ route('admin.tutors', array_filter(['status' => 'active', 'search' => request('search')])) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-150 {{ request('status') === 'active' ? 'bg-primary text-on-primary shadow-subtle' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low border border-outline-variant' }}">
                        Actifs
                    </a>
                    <a href="{{ route('admin.tutors', array_filter(['status' => 'pending', 'search' => request('search')])) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-all duration-150 {{ request('status') === 'pending' ? 'bg-primary text-on-primary shadow-subtle' : 'bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low border border-outline-variant' }}">
                        En attente
                    </a>
                </div>
            </div>

            <!-- Table -->
            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse" role="table" aria-label="Liste complète des tuteurs">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface-container-low/50 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                            <th scope="col" class="py-3.5 px-4 md:px-6">Tuteur & Matières</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6">Contact & Commune</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6">Tarif mensuel</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6">Statut</th>
                            <th scope="col" class="py-3.5 px-4 md:px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60 font-body-sm text-body-sm text-on-surface">
                        @forelse($tutors as $tutor)
                            <tr class="hover:bg-surface-container-low/40 transition-colors duration-150">
                                <!-- Nom & Matières -->
                                <td class="py-4 px-4 md:px-6">
                                    <div class="flex items-center gap-3">
                                        <x-avatar :name="$tutor->user->name ?? 'Tuteur AGED'" size="md" variant="primary" />
                                        <div>
                                            <div class="font-semibold text-on-surface">{{ $tutor->user->name ?? 'Tuteur AGED' }}</div>
                                            <div class="text-xs text-on-surface-variant flex flex-wrap gap-1 mt-0.5">
                                                @forelse($tutor->subjects as $subject)
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-surface-container text-on-surface-variant text-[11px]">
                                                        {{ $subject->nom }}
                                                    </span>
                                                @empty
                                                    <span class="text-on-surface-variant/70 italic text-[11px]">Matières non renseignées</span>
                                                @endforelse
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Contact & Commune -->
                                <td class="py-4 px-4 md:px-6">
                                    <div class="text-on-surface font-medium text-xs">{{ $tutor->user->email ?? '—' }}</div>
                                    <div class="text-xs text-outline flex items-center gap-1 mt-1">
                                        <x-icon name="location_on" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <span>{{ $tutor->commune ?? 'Abidjan' }}</span>
                                    </div>
                                </td>

                                <!-- Tarif mensuel -->
                                <td class="py-4 px-4 md:px-6 whitespace-nowrap font-semibold text-primary">
                                    @if($tutor->tarif)
                                        {{ number_format($tutor->tarif, 0, ',', ' ') }} FCFA/mois
                                    @else
                                        <span class="text-on-surface-variant font-normal text-xs">—</span>
                                    @endif
                                </td>

                                <!-- Statut -->
                                <td class="py-4 px-4 md:px-6 whitespace-nowrap">
                                    @if($tutor->isValidated())
                                        <x-badge variant="tertiary" size="sm" icon="check_circle">Actif</x-badge>
                                    @elseif($tutor->submitted_at)
                                        <x-badge variant="secondary" size="sm" icon="hourglass_top">En attente</x-badge>
                                    @else
                                        <x-badge variant="neutral" size="sm" icon="edit_note">Brouillon</x-badge>
                                    @endif
                                </td>

                                <!-- Actions : Œil unique relié à la vue détail -->
                                <td class="py-4 px-4 md:px-6 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.tutors.show', $tutor->id) }}"
                                       class="inline-flex items-center justify-center p-2 rounded-lg text-primary bg-surface-container-lowest hover:bg-primary/10 active:bg-primary/20 border border-primary/40 rounded-lg shadow-subtle hover:shadow transition-all duration-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                                       title="Examiner le dossier de {{ $tutor->user->name ?? 'ce tuteur' }}"
                                       aria-label="Examiner le dossier de {{ $tutor->user->name ?? 'ce tuteur' }}">
                                        <x-icon name="visibility" class="w-4.5 h-4.5" aria-hidden="true" />
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-4 text-center bg-surface-container-lowest">
                                    <div class="flex flex-col items-center justify-center max-w-sm mx-auto space-y-3">
                                        <div class="w-12 h-12 rounded-full bg-surface-container-low border border-outline-variant flex items-center justify-center text-outline">
                                            <x-icon name="search_off" class="w-7 h-7" aria-hidden="true" />
                                        </div>
                                        <div class="space-y-1">
                                            <p class="font-headline-sm text-base font-semibold text-on-surface">
                                                Aucun tuteur trouvé
                                            </p>
                                            <p class="text-body-sm text-xs text-on-surface-variant">
                                                @if(request('search') || request('status'))
                                                    Aucun profil ne correspond aux critères de recherche actuels.
                                                @else
                                                    Aucun profil tuteur n'est encore enregistré en base de données.
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pied de table -->
            <div class="p-4 md:p-5 border-t border-outline-variant/60 bg-surface-container-low/20 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-on-surface-variant">
                <div>
                    Affichage de <span class="font-semibold text-on-surface">{{ $tutors->count() }}</span> tuteur{{ $tutors->count() > 1 ? 's' : '' }}
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-tertiary"></span>
                    <span>Données synchronisées en direct</span>
                </div>
            </div>

        </section>

    </div>
</x-admin-layout>
