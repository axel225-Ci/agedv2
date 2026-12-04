<x-parent-layout>
    <div class="space-y-8 w-full">

        <!-- ========================================================================= -->
        <!-- BANNIÈRE DE BIENVENUE ESPACE PARENT                                      -->
        <!-- ========================================================================= -->
        <section aria-labelledby="welcome-heading"
                 class="relative overflow-hidden rounded-2xl bg-primary bg-gradient-to-br from-primary-700 via-primary-600 to-primary text-on-primary p-6 md:p-8 shadow-elevated border border-primary-600/30">
            
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="space-y-2 max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-xs font-medium text-white/90 backdrop-blur-sm border border-white/15">
                        <x-icon name="verified_user" class="w-4 h-4 text-tertiary-300" aria-hidden="true" />
                        <span>Espace Famille Sécurisé — Option Séquestre AGED</span>
                    </div>
                    
                    <h1 id="welcome-heading" class="font-headline-lg text-headline-lg text-white font-bold tracking-tight">
                        Bonjour, {{ Auth::user()->name }}
                    </h1>
                    
                    <p class="font-body-md text-body-md text-white/80 leading-relaxed">
                        Suivez l'accompagnement pédagogique de vos enfants, vos forfaits mensuels et réservez des enseignants qualifiés et vérifiés à Abidjan.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 self-start md:self-auto flex-shrink-0">
                    <a href="{{ route('parent.directory') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-primary font-semibold text-xs shadow-default hover:bg-white/90 active:scale-[0.98] transition-all duration-default focus:outline-none focus:ring-2 focus:ring-white/50">
                        <x-icon name="search" class="w-4.5 h-4.5" aria-hidden="true" />
                        <span>Trouver un tuteur</span>
                    </a>
                </div>
            </div>

            <!-- Motifs décoratifs de fond -->
            <div class="absolute -right-12 -bottom-12 w-64 h-64 rounded-full bg-white/5 pointer-events-none blur-2xl"></div>
            <div class="absolute right-1/4 -top-12 w-48 h-48 rounded-full bg-secondary/10 pointer-events-none blur-xl"></div>
        </section>

        <!-- ========================================================================= -->
        <!-- CARTES KPI / STATISTIQUES RÉELLES (CONNECTÉES AUX MODÈLES ELOQUENT)       -->
        <!-- ========================================================================= -->
        <section aria-labelledby="kpi-heading" class="space-y-3">
            <h2 id="kpi-heading" class="sr-only">Statistiques de votre compte parent</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                
                <!-- 👦 KPI 1 : Enfants Inscrits (Connecté à Auth::user()->students()->count()) -->
                <div class="bg-surface-container-lowest border border-outline-variant/80 rounded-xl p-5 shadow-subtle hover:shadow transition-shadow duration-default flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                        <x-icon name="face" class="w-6 h-6" aria-hidden="true" />
                    </div>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant font-medium">Enfants Inscrits</p>
                        <p class="font-headline-md text-headline-md text-on-surface font-bold mt-0.5">
                            {{ Auth::user()->students()->count() }}
                        </p>
                    </div>
                </div>

                <!-- ⏳ KPI 2 : Demandes en cours (Statuts 'pending', 'accepted') -->
                <div class="bg-surface-container-lowest border border-outline-variant/80 rounded-xl p-5 shadow-subtle hover:shadow transition-shadow duration-default flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-secondary/10 border border-secondary/20 flex items-center justify-center text-secondary flex-shrink-0">
                        <x-icon name="hourglass_top" class="w-6 h-6" aria-hidden="true" />
                    </div>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant font-medium">Demandes en cours</p>
                        <p class="font-headline-md text-headline-md text-on-surface font-bold mt-0.5">
                            {{ Auth::user()->parentBookings()->whereIn('status', ['pending', 'accepted'])->count() }}
                        </p>
                    </div>
                </div>

                <!-- 📚 KPI 3 : Forfaits Actifs (Statuts 'paid', 'active') -->
                <div class="bg-surface-container-lowest border border-outline-variant/80 rounded-xl p-5 shadow-subtle hover:shadow transition-shadow duration-default flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0">
                        <x-icon name="school" class="w-6 h-6" aria-hidden="true" />
                    </div>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant font-medium">Forfaits Actifs</p>
                        <p class="font-headline-md text-headline-md text-on-surface font-bold mt-0.5">
                            {{ Auth::user()->parentBookings()->whereIn('status', ['paid', 'active'])->count() }}
                        </p>
                    </div>
                </div>

                <!-- 🔒 KPI 4 : Paiement Sécurisé (Option Séquestre) -->
                <div class="bg-surface-container-lowest border border-outline-variant/80 rounded-xl p-5 shadow-subtle hover:shadow transition-shadow duration-default flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 dark:bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                        <x-icon name="lock" class="w-6 h-6" aria-hidden="true" />
                    </div>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant font-medium">Paiement Sécurisé</p>
                        <p class="font-headline-sm text-sm font-bold text-tertiary mt-0.5">
                            Option Séquestre
                        </p>
                    </div>
                </div>

            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- SECTION CENTRALE : VOS DEMANDES & FORFAITS MENSUELS                       -->
        <!-- ========================================================================= -->
        <section aria-labelledby="requests-heading"
                 class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-subtle overflow-hidden">
            
            <!-- En-tête de la section -->
            <div class="p-5 md:p-6 border-b border-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-surface-container-low/30">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                        <x-icon name="assignment" class="w-5 h-5" aria-hidden="true" />
                    </div>
                    <div>
                        <h2 id="requests-heading" class="font-headline-md text-headline-md text-on-surface font-semibold">
                            Vos Demandes de Cours &amp; Forfaits Mensuels
                        </h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Suivi de vos réservations, des répétiteurs assignés et de la validation des cours.
                        </p>
                    </div>
                </div>

                <a href="{{ route('parent.directory') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-semibold text-primary bg-primary/5 hover:bg-primary/10 border border-primary/30 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50 self-start sm:self-auto">
                    <x-icon name="search" class="w-4 h-4" aria-hidden="true" />
                    <span>Nouveau cours</span>
                </a>
            </div>

            @php
                $userBookings = Auth::user()->parentBookings()->with(['student', 'teacher.user'])->latest()->get();
            @endphp

            @if($userBookings->isNotEmpty())
                <!-- Table des réservations réelles -->
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse" role="table" aria-label="Liste de vos réservations">
                        <thead>
                            <tr class="border-b border-outline-variant bg-surface-container-low/50 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                                <th scope="col" class="py-3.5 px-4 md:px-6">Élève &amp; Niveau</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Matière &amp; Tuteur</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Forfait Mensuel</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/60 font-body-sm text-body-sm text-on-surface">
                            @foreach($userBookings as $booking)
                                <tr class="hover:bg-surface-container-low/40 transition-colors duration-150">
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="font-semibold text-on-surface">{{ $booking->student->full_name ?? 'Élève' }}</div>
                                        <div class="text-xs text-on-surface-variant">{{ $booking->student->grade_level ?? '—' }}</div>
                                    </td>
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="font-semibold text-primary">{{ $booking->subject }}</div>
                                        <div class="text-xs text-on-surface-variant">{{ $booking->teacher->user->name ?? 'Tuteur assigné' }}</div>
                                    </td>
                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap font-bold text-on-surface">
                                        {{ number_format($booking->monthly_rate, 0, ',', ' ') }} FCFA/mois
                                    </td>
                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap">
                                        @if($booking->status === 'pending')
                                             <x-badge variant="secondary" size="sm" icon="hourglass_top">En attente tuteur</x-badge>
                                        @elseif($booking->status === 'accepted')
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <x-badge variant="primary" size="sm" icon="check">Accepté (À régler)</x-badge>
                                                <a href="{{ route('parent.payments.checkout', $booking) }}"
                                                   class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold text-on-primary bg-primary hover:bg-primary-700 rounded-lg shadow-subtle transition-all duration-default active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2">
                                                    <x-icon name="payment" class="w-3.5 h-3.5" aria-hidden="true" />
                                                    <span>Payer maintenant</span>
                                                </a>
                                            </div>
                                        @elseif($booking->status === 'paid' || $booking->status === 'active')
                                            <x-badge variant="tertiary" size="sm" icon="verified">Actif (Sous séquestre)</x-badge>
                                        @elseif($booking->status === 'completed')
                                            <x-badge variant="tertiary" size="sm" icon="task_alt">Terminé</x-badge>
                                        @else
                                            <x-badge variant="neutral" size="sm">{{ ucfirst($booking->status) }}</x-badge>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- Empty State Propre au centre de la page -->
                <div class="py-12 md:py-16 px-6">
                    <x-empty-state
                        icon="person_search"
                        title="Vous n'avez pas encore de demande en cours"
                        description="Parcourez notre catalogue d'enseignants certifiés à Abidjan pour trouver le répétiteur qui correspond parfaitement au niveau et aux matières de votre enfant."
                        actionUrl="{{ route('parent.directory') }}"
                        actionLabel="Trouver un répétiteur qualifié"
                        actionIcon="search"
                        variant="primary"
                    />
                </div>
            @endif

            <!-- Pied de section -->
            <div class="p-4 md:p-5 border-t border-outline-variant/60 bg-surface-container-low/20 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-on-surface-variant">
                <span>Encadrement pédagogique certifié AGED</span>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-tertiary"></span>
                    <span>Protection des fonds sous séquestre</span>
                </div>
            </div>

        </section>

    </div>
</x-parent-layout>
