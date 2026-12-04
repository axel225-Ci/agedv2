<x-tutor-layout>
    <div class="space-y-6 w-full max-w-5xl mx-auto">
        <!-- En-tête Espace Tuteur -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 md:p-6 shadow-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold">Espace Tuteur</h1>
                    @if($teacherProfile->isValidated())
                        <x-badge variant="tertiary" icon="check_circle" size="sm">Profil Validé</x-badge>
                    @elseif($teacherProfile->isSubmitted())
                        <x-badge variant="secondary" icon="pending" size="sm">Dossier en examen</x-badge>
                    @else
                        <x-badge variant="neutral" icon="edit_note" size="sm">Dossier à compléter</x-badge>
                    @endif
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Portail répétiteur AGED — Candidature, suivi pédagogique et forfaits actifs.
                </p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <a
                    href="{{ route('profile.edit') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-on-surface-variant bg-surface-container-low hover:bg-surface-container hover:text-primary rounded-lg border border-outline-variant transition-colors"
                >
                    <x-icon name="manage_accounts" class="w-4 h-4" />
                    <span>Mon Profil &amp; Compte</span>
                </a>
            </div>
        </div>

    <div x-data="{ currentTab: 'profile' }" class="space-y-6">

        {{-- Flash Notification Status --}}
        @if(session('status'))
            <x-alert type="success" :dismissible="true">
                {{ session('status') }}
            </x-alert>
        @endif

        {{-- ========================================================================= --}}
        {{-- BARRE DE NAVIGATION ESPACE TUTEUR (VERROUILLAGE SI NON VALIDÉ)             --}}
        {{-- ========================================================================= --}}
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-2 shadow-subtle overflow-x-auto">
            <nav class="flex items-center gap-2 min-w-max" aria-label="Navigation Espace Tuteur">
                {{-- Onglet 1 : Mon Profil Public (Toujours accessible) --}}
                <button
                    type="button"
                    @click="currentTab = 'profile'"
                    :class="currentTab === 'profile' ? 'bg-primary text-on-primary shadow-subtle' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-primary'"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-semibold transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50"
                >
                    <x-icon name="person" class="w-4.5 h-4.5" />
                    <span>Tableau de bord &amp; Profil</span>
                </button>

                @if($teacherProfile->isValidated())
                    {{-- Liens directs déverrouillés si profil validé --}}
                    <a
                        href="{{ route('tutor.students.index') }}"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50"
                    >
                        <x-icon name="groups" class="w-4.5 h-4.5" />
                        <span>Mes Élèves</span>
                    </a>
                    <a
                        href="{{ route('tutor.payroll.index') }}"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50"
                    >
                        <x-icon name="payments" class="w-4.5 h-4.5" />
                        <span>Rémunération &amp; Paie</span>
                    </a>
                    <button
                        type="button"
                        @click="currentTab = 'timesheet'"
                        :class="currentTab === 'timesheet' ? 'bg-primary text-on-primary shadow-subtle' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-primary'"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50"
                    >
                        <x-icon name="fact_check" class="w-4.5 h-4.5" />
                        <span>Pointage des Cours</span>
                    </button>
                    <button
                        type="button"
                        @click="currentTab = 'availabilities'"
                        :class="currentTab === 'availabilities' ? 'bg-primary text-on-primary shadow-subtle' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-primary'"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50"
                    >
                        <x-icon name="event_available" class="w-4.5 h-4.5" />
                        <span>Disponibilités</span>
                    </button>
                @else
                    {{-- Liens masqués / verrouillés tant que validation == false --}}
                    <div class="hidden sm:flex items-center gap-2 text-on-surface-variant/60 text-xs px-2 border-l border-outline-variant">
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container-low/60 text-on-surface-variant/70 cursor-not-allowed select-none" title="Module verrouillé jusqu'à la validation du profil">
                            <x-icon name="groups" class="w-4 h-4" />
                            <span>Mes Élèves</span>
                            <x-icon name="lock" class="w-3.5 h-3.5" />
                        </span>
                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-container-low/60 text-on-surface-variant/70 cursor-not-allowed select-none" title="Module verrouillé jusqu'à la validation du profil">
                            <x-icon name="payments" class="w-4 h-4" />
                            <span>Paie</span>
                            <x-icon name="lock" class="w-3.5 h-3.5" />
                        </span>
                    </div>
                @endif
            </nav>
        </div>

        {{-- ========================================================================= --}}
        {{-- CAS 1 : PROFIL VALIDÉ PAR L'ADMINISTRATION                                --}}
        {{-- ========================================================================= --}}
        @if($teacherProfile->isValidated())

            {{-- CARTES KPI TUTEUR (Connectées aux données réelles Booking) --}}
            <div x-show="currentTab === 'profile'" class="space-y-6">

                {{-- Bannière Profil Actif --}}
                <div class="bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary-200 dark:border-tertiary/30 rounded-xl p-5 md:p-6 shadow-subtle flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-xl bg-tertiary text-on-tertiary flex items-center justify-center flex-shrink-0 shadow-subtle">
                            <x-icon name="verified" class="w-7 h-7" aria-hidden="true" />
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="font-headline-sm text-headline-sm text-on-surface font-semibold">Profil Validé et Actif</h2>
                                <x-badge variant="tertiary" icon="check_circle">Profil Validé</x-badge>
                            </div>
                            <p class="font-body-md text-body-sm text-on-surface-variant mt-1">
                                Félicitations ! Votre profil est certifié par l'équipe pédagogique AGED. Vous êtes actuellement visible par les familles dans notre catalogue et recevez des demandes de cours.
                            </p>
                        </div>
                    </div>
                    <div class="self-stretch sm:self-auto flex sm:flex-col justify-end">
                        <a
                            href="{{ route('tutors.index') }}"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-sm font-semibold text-tertiary bg-surface-container-lowest dark:bg-surface-container rounded-lg border border-tertiary/40 hover:bg-tertiary-50 transition-colors shadow-subtle"
                        >
                            <x-icon name="visibility" class="w-4.5 h-4.5" />
                            <span>Voir le catalogue</span>
                        </a>
                    </div>
                </div>

                {{-- Grille KPIs Réelles --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6">
                    {{-- KPI 1 : Demandes en attente --}}
                    <div class="bg-surface-container-lowest border border-outline-variant/80 rounded-xl p-5 shadow-subtle hover:shadow transition-shadow duration-default flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-secondary/10 border border-secondary/20 flex items-center justify-center text-secondary flex-shrink-0">
                            <x-icon name="inbox" class="w-6 h-6" aria-hidden="true" />
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant font-medium">Demandes en attente</p>
                            <p class="font-headline-md text-headline-md text-on-surface font-bold mt-0.5">
                                {{ $pendingBookingsCount }}
                            </p>
                        </div>
                    </div>

                    {{-- KPI 2 : Élèves Actifs --}}
                    <div class="bg-surface-container-lowest border border-outline-variant/80 rounded-xl p-5 shadow-subtle hover:shadow transition-shadow duration-default flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0">
                            <x-icon name="groups" class="w-6 h-6" aria-hidden="true" />
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant font-medium">Élèves Actifs</p>
                            <p class="font-headline-md text-headline-md text-on-surface font-bold mt-0.5">
                                {{ $activeStudentsCount }}
                            </p>
                        </div>
                    </div>

                    {{-- KPI 3 : Revenus Mensuels Estimés --}}
                    <div class="bg-surface-container-lowest border border-outline-variant/80 rounded-xl p-5 shadow-subtle hover:shadow transition-shadow duration-default flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                            <x-icon name="payments" class="w-6 h-6" aria-hidden="true" />
                        </div>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant font-medium">Revenus Mensuels Estimés</p>
                            <p class="font-headline-md text-headline-md text-primary font-bold mt-0.5">
                                {{ number_format($estimatedMonthlyRevenue, 0, ',', ' ') }} <span class="text-xs text-on-surface-variant font-normal">FCFA</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- ============================================================= --}}
                {{-- SECTION « NOUVELLES DEMANDES DE COURS » (ÉTAPE 8.1)           --}}
                {{-- ============================================================= --}}
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden">
                    <div class="p-5 md:p-6 border-b border-outline-variant flex items-center justify-between gap-3 bg-surface-container-low/30">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-secondary/10 border border-secondary/20 flex items-center justify-center text-secondary flex-shrink-0">
                                <x-icon name="mail" class="w-5 h-5" aria-hidden="true" />
                            </div>
                            <div>
                                <h2 class="font-headline-md text-base font-bold text-on-surface">Nouvelles Demandes de Cours</h2>
                                <p class="text-xs text-on-surface-variant">Demandes reçues des familles — en attente de votre réponse</p>
                            </div>
                        </div>
                        @if($pendingBookingsCount > 0)
                            <span class="inline-flex items-center gap-1 rounded-full bg-secondary/10 border border-secondary/20 px-2.5 py-0.5 text-xs font-bold text-secondary">
                                {{ $pendingBookingsCount }} nouvelle{{ $pendingBookingsCount > 1 ? 's' : '' }}
                            </span>
                        @endif
                    </div>

                    @if($pendingBookings->isEmpty())
                        {{-- Empty State Encouragement --}}
                        <div class="p-8 md:p-12 text-center">
                            <div class="max-w-sm mx-auto flex flex-col items-center justify-center space-y-3">
                                <div class="w-16 h-16 rounded-2xl bg-surface-container-low border border-outline-variant flex items-center justify-center text-outline shadow-subtle">
                                    <x-icon name="mark_email_unread" class="w-8 h-8" aria-hidden="true" />
                                </div>
                                <div class="space-y-1">
                                    <h3 class="font-headline-sm text-base font-bold text-on-surface">
                                        Aucune demande en attente
                                    </h3>
                                    <p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">
                                        Votre profil est en ligne ! Vous recevrez bientôt vos premières demandes de parents. Assurez-vous que vos matières et disponibilités sont bien renseignées.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Liste des Cartes de Demandes Pending --}}
                        <div class="p-5 md:p-6 space-y-4">
                            @foreach($pendingBookings as $booking)
                                <div class="bg-surface-container-lowest border border-outline-variant/80 hover:border-secondary/40 rounded-xl p-4 md:p-5 shadow-subtle hover:shadow transition-all duration-default">
                                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">

                                        {{-- Informations de la demande --}}
                                        <div class="flex items-start gap-3.5 flex-1 min-w-0">
                                            {{-- Initiale de l'enfant --}}
                                            <div class="w-11 h-11 rounded-xl bg-primary-50 dark:bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0 font-bold text-base">
                                                {{ strtoupper(substr($booking->student->first_name ?? '?', 0, 1)) }}
                                            </div>

                                            <div class="flex-1 min-w-0 space-y-1.5">
                                                {{-- Prénom de l'enfant + Classe (Pas de nom de famille) --}}
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <h3 class="font-semibold text-sm text-on-surface">
                                                        {{ $booking->student->first_name ?? 'Élève' }}
                                                    </h3>
                                                    <x-badge variant="primary" size="sm" icon="school">
                                                        {{ $booking->student->grade_level ?? '—' }}
                                                    </x-badge>
                                                </div>

                                                {{-- Matière demandée --}}
                                                <div class="flex items-center gap-4 text-xs text-on-surface-variant flex-wrap">
                                                    <span class="inline-flex items-center gap-1">
                                                        <x-icon name="book" class="w-3.5 h-3.5 text-primary" aria-hidden="true" />
                                                        <span class="font-semibold text-primary">{{ $booking->subject }}</span>
                                                    </span>
                                                    <span class="inline-flex items-center gap-1">
                                                        <x-icon name="schedule" class="w-3.5 h-3.5 text-outline" aria-hidden="true" />
                                                        <span>Reçue le {{ $booking->created_at->translatedFormat('d M Y à H\hi') }}</span>
                                                    </span>
                                                </div>

                                                {{-- Horaires proposés par le parent --}}
                                                @if($booking->schedule_details)
                                                    <div class="mt-1.5 bg-surface-container-low/40 rounded-lg p-3 border border-outline-variant/60">
                                                        <div class="flex items-center gap-1.5 text-[11px] font-semibold text-on-surface mb-1">
                                                            <x-icon name="event_note" class="w-3.5 h-3.5 text-secondary" aria-hidden="true" />
                                                            <span>Disponibilités proposées :</span>
                                                        </div>
                                                        <p class="text-xs text-on-surface-variant leading-relaxed">
                                                            {{ $booking->schedule_details }}
                                                        </p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Tarif + Boutons d'action --}}
                                        <div class="flex flex-col sm:flex-row lg:flex-col items-stretch sm:items-center lg:items-end gap-3 flex-shrink-0">
                                            {{-- Tarif mensuel --}}
                                            <div class="text-center lg:text-right">
                                                <p class="text-[10px] uppercase font-semibold tracking-wider text-on-surface-variant">Forfait Mensuel</p>
                                                <p class="text-sm font-bold text-primary">
                                                    {{ number_format($booking->monthly_rate, 0, ',', ' ') }} <span class="text-xs font-normal text-on-surface-variant">FCFA</span>
                                                </p>
                                            </div>

                                            {{-- Boutons Accepter / Décliner --}}
                                            <div class="flex items-center gap-2">
                                                <form method="POST" action="{{ route('tutor.bookings.accept', $booking->id) }}">
                                                    @csrf
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-on-primary bg-tertiary hover:bg-tertiary/90 active:bg-tertiary/80 rounded-lg shadow-subtle transition-all focus:outline-none focus:ring-2 focus:ring-tertiary/50 focus:ring-offset-2">
                                                        <x-icon name="check_circle" class="w-4 h-4" aria-hidden="true" />
                                                        <span>Accepter</span>
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('tutor.bookings.reject', $booking->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir décliner cette demande ?')">
                                                    @csrf
                                                    <button type="submit"
                                                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-error bg-error-container/15 hover:bg-error-container/30 border border-error/30 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-error/50">
                                                        <x-icon name="cancel" class="w-4 h-4" aria-hidden="true" />
                                                        <span>Décliner</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Pied de section --}}
                    <div class="p-4 border-t border-outline-variant/60 bg-surface-container-low/20 flex items-center justify-between text-xs text-on-surface-variant">
                        <span>Confidentialité : les coordonnées du parent ne sont communiquées qu'après paiement sous séquestre</span>
                    </div>
                </div>

            </div>

            <!-- Tab: Mes Élèves -->
            <div x-show="currentTab === 'students'" x-cloak class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-subtle">
                <x-empty-state
                    icon="groups"
                    title="Aucun élève actif pour le moment"
                    description="Dès qu'une famille effectue une demande de cours validée avec votre profil, la liste de vos élèves et leurs fiches pédagogiques apparaîtront ici."
                    actionUrl="{{ route('tutors.index') }}"
                    actionLabel="Voir mon profil sur le catalogue"
                    actionIcon="visibility"
                    variant="primary"
                />
            </div>

            <!-- Tab: Pointage -->
            <div x-show="currentTab === 'timesheet'" x-cloak class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-subtle">
                <x-empty-state
                    icon="fact_check"
                    title="Aucune séance à pointer"
                    description="Le carnet de pointage numérique vous permettra d'enregistrer vos séances de cours dispensées à domicile et de les faire valider par les familles."
                    variant="secondary"
                />
            </div>

            <!-- Tab: Paie -->
            <div x-show="currentTab === 'payroll'" x-cloak class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-subtle">
                <x-empty-state
                    icon="payments"
                    title="Aucun virement en attente"
                    description="Vos forfaits mensuels sont calculés à chaque fin de mois selon vos accompagnements actifs. Les règlements sont reversés via Wave ou Orange Money."
                    variant="tertiary"
                />
            </div>

            <!-- Tab: Disponibilités -->
            <div x-show="currentTab === 'availabilities'" x-cloak class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-subtle">
                <x-empty-state
                    icon="event_available"
                    title="Plages de disponibilité"
                    description="Vos créneaux et communes d'intervention à Abidjan sont configurés via vos informations de profil pour organiser vos plannings de cours à domicile."
                    variant="primary"
                />
            </div>


        {{-- ========================================================================= --}}
        {{-- CAS 2 : DOSSIER SOUMIS — SALLE D'ATTENTE (LOCKING THE DASHBOARD)           --}}
        {{-- ========================================================================= --}}
        @elseif($teacherProfile->isSubmitted())
            <div class="space-y-6">
                {{-- Bannière Grand Format Salle d'Attente --}}
                <div class="bg-surface-container-lowest border-2 border-secondary/40 rounded-xl p-6 md:p-8 shadow-elevated relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-48 h-48 bg-secondary/10 rounded-full blur-3xl -mr-16 -mt-16 pointer-events-none"></div>

                    <div class="flex flex-col md:flex-row items-start md:items-center gap-6 relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-secondary text-on-secondary flex items-center justify-center flex-shrink-0 shadow-default">
                            <x-icon name="hourglass_top" class="w-10 h-10 animate-pulse" aria-hidden="true" />
                        </div>
                        <div class="flex-1 space-y-2">
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="font-headline-md text-headline-md text-on-surface font-bold">
                                    Dossier de candidature en cours d'examen
                                </h2>
                                <x-badge variant="secondary" icon="pending">En attente de validation</x-badge>
                            </div>
                            <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                                Merci pour votre confiance ! Votre dossier complet et vos pièces justificatives ont bien été transmis à la direction pédagogique d'<strong>AGED</strong>.
                            </p>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                Nos inspecteurs pédagogiques vérifient actuellement l'authenticité de vos diplômes et de votre pièce d'identité. 
                                Vous recevrez un <strong>e-mail de confirmation</strong> dès que votre profil sera validé pour commencer à recevoir des demandes d'élèves.
                            </p>
                        </div>
                    </div>

                    {{-- Stepper d'avancement --}}
                    <div class="mt-8 pt-6 border-t border-outline-variant">
                        <h3 class="font-semibold text-sm text-on-surface mb-4">Étapes de votre candidature :</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                            <div class="p-3 rounded-lg bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary-200 dark:border-tertiary/30">
                                <div class="flex items-center gap-2 text-tertiary font-semibold text-xs">
                                    <x-icon name="check_circle" class="w-4 h-4" />
                                    <span>1. Inscription</span>
                                </div>
                                <p class="text-[11px] text-on-surface-variant mt-1">Compte créé avec succès</p>
                            </div>
                            <div class="p-3 rounded-lg bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary-200 dark:border-tertiary/30">
                                <div class="flex items-center gap-2 text-tertiary font-semibold text-xs">
                                    <x-icon name="check_circle" class="w-4 h-4" />
                                    <span>2. Dépôt des pièces</span>
                                </div>
                                <p class="text-[11px] text-on-surface-variant mt-1">Documents transmis</p>
                            </div>
                            <div class="p-3 rounded-lg bg-secondary-50 dark:bg-secondary/10 border-2 border-secondary">
                                <div class="flex items-center gap-2 text-secondary font-bold text-xs">
                                    <x-icon name="sync" class="w-4 h-4 animate-spin" />
                                    <span>3. Examen AGED</span>
                                </div>
                                <p class="text-[11px] text-on-surface-variant mt-1 font-medium">Contrôle en cours (24-48h)</p>
                            </div>
                            <div class="p-3 rounded-lg bg-surface-container-low border border-outline-variant/60 opacity-70">
                                <div class="flex items-center gap-2 text-on-surface-variant font-semibold text-xs">
                                    <x-icon name="lock" class="w-4 h-4" />
                                    <span>4. Activation</span>
                                </div>
                                <p class="text-[11px] text-on-surface-variant mt-1">Mise en relation familles</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Récapitulatif du dossier soumis (Lecture seule / Verrouillé) --}}
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle space-y-6">
                    <div class="flex items-center justify-between border-b border-outline-variant pb-4">
                        <div class="flex items-center gap-2.5">
                            <x-icon name="inventory" class="w-5.5 h-5.5 text-primary" />
                            <h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold">
                                Récapitulatif de vos informations transmises
                            </h3>
                        </div>
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-on-surface-variant bg-surface-container-low px-2.5 py-1 rounded-md border border-outline-variant">
                            <x-icon name="lock" class="w-3.5 h-3.5" />
                            Dossier Verrouillé
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                        {{-- Matières --}}
                        <div class="p-4 rounded-xl bg-surface-container-low/40 border border-outline-variant space-y-1.5">
                            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Matières enseignées</span>
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                @forelse($teacherProfile->subjects as $sub)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-primary/10 text-primary border border-primary/20">
                                        {{ $sub->nom }}
                                    </span>
                                @empty
                                    <span class="text-xs text-on-surface-variant italic">Non renseigné</span>
                                @endforelse
                            </div>
                        </div>

                        {{-- Niveaux --}}
                        <div class="p-4 rounded-xl bg-surface-container-low/40 border border-outline-variant space-y-1.5">
                            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Niveaux scolaires</span>
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                @if(is_array($teacherProfile->niveaux) && count($teacherProfile->niveaux) > 0)
                                    @foreach($teacherProfile->niveaux as $niv)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-secondary/10 text-secondary border border-secondary/20">
                                            {{ $niv }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-xs text-on-surface-variant italic">Non renseigné</span>
                                @endif
                            </div>
                        </div>

                        {{-- Commune & Tarif --}}
                        <div class="p-4 rounded-xl bg-surface-container-low/40 border border-outline-variant space-y-1.5">
                            <span class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Zone & Tarif</span>
                            <p class="font-bold text-sm text-on-surface">
                                {{ $teacherProfile->commune ?? 'Abidjan' }} 
                                @if($teacherProfile->quartier)
                                    <span class="text-xs font-normal text-on-surface-variant">({{ $teacherProfile->quartier }})</span>
                                @endif
                            </p>
                            <p class="text-xs font-semibold text-primary">
                                {{ number_format($teacherProfile->tarif ?? 0, 0, ',', ' ') }} FCFA / mois
                            </p>
                        </div>
                    </div>

                    {{-- Documents téléversés --}}
                    <div class="space-y-3 pt-2">
                        <h4 class="font-semibold text-sm text-on-surface">Statut des pièces justificatives transmises :</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
                            {{-- Photo --}}
                            <div class="p-3 rounded-xl border border-outline-variant bg-surface-container-lowest flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <x-icon name="account_circle" class="w-5 h-5 text-primary" />
                                    <span class="text-xs font-semibold text-on-surface truncate">Photo de profil</span>
                                </div>
                                @if($teacherProfile->avatar_path)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-tertiary bg-tertiary-50 px-2 py-0.5 rounded-md">
                                        <x-icon name="check" class="w-3.5 h-3.5" /> Reçu
                                    </span>
                                @else
                                    <span class="text-[11px] text-on-surface-variant italic">Non fournie</span>
                                @endif
                            </div>

                            {{-- CNI --}}
                            <div class="p-3 rounded-xl border border-outline-variant bg-surface-container-lowest flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <x-icon name="badge" class="w-5 h-5 text-primary" />
                                    <span class="text-xs font-semibold text-on-surface truncate">Pièce d'identité</span>
                                </div>
                                @if($teacherProfile->id_card_path)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-tertiary bg-tertiary-50 px-2 py-0.5 rounded-md">
                                        <x-icon name="check" class="w-3.5 h-3.5" /> Reçu
                                    </span>
                                @else
                                    <span class="text-[11px] text-error font-semibold">Manquant</span>
                                @endif
                            </div>

                            {{-- Diplôme --}}
                            <div class="p-3 rounded-xl border border-outline-variant bg-surface-container-lowest flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <x-icon name="school" class="w-5 h-5 text-primary" />
                                    <span class="text-xs font-semibold text-on-surface truncate">Diplôme principal</span>
                                </div>
                                @if($teacherProfile->diploma_path)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-tertiary bg-tertiary-50 px-2 py-0.5 rounded-md">
                                        <x-icon name="check" class="w-3.5 h-3.5" /> Reçu
                                    </span>
                                @else
                                    <span class="text-[11px] text-error font-semibold">Manquant</span>
                                @endif
                            </div>

                            {{-- CV --}}
                            <div class="p-3 rounded-xl border border-outline-variant bg-surface-container-lowest flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <x-icon name="description" class="w-5 h-5 text-primary" />
                                    <span class="text-xs font-semibold text-on-surface truncate">CV professionnel</span>
                                </div>
                                @if($teacherProfile->cv_path)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-tertiary bg-tertiary-50 px-2 py-0.5 rounded-md">
                                        <x-icon name="check" class="w-3.5 h-3.5" /> Reçu
                                    </span>
                                @else
                                    <span class="text-[11px] text-on-surface-variant italic">Optionnel</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant text-xs text-on-surface-variant flex items-start gap-2.5">
                        <x-icon name="info" class="w-4.5 h-4.5 text-primary shrink-0 mt-0.5" />
                        <div>
                            <span>Vous ne pouvez pas modifier votre profil pendant son instruction par les équipes AGED. Si vous constatez une erreur dans votre dossier, vous pouvez contacter notre support à : </span>
                            <a href="mailto:agedivoire@gmail.com" class="font-semibold text-primary underline">agedivoire@gmail.com</a>.
                        </div>
                    </div>
                </div>
            </div>

        {{-- ========================================================================= --}}
        {{-- CAS 3 : DOSSIER NON SOUMIS — FORMULAIRE COMPLET AVEC UPLOAD DE FICHIERS    --}}
        {{-- ========================================================================= --}}
        @else
            <section aria-labelledby="profile-config-heading" class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden">
                {{-- En-tête de la carte --}}
                <div class="p-5 md:p-6 border-b border-outline-variant bg-surface-container-low/40">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-primary-50 dark:bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                            <x-icon name="upload_file" class="w-5.5 h-5.5" aria-hidden="true" />
                        </div>
                        <div>
                            <h2 id="profile-config-heading" class="font-headline-sm text-headline-sm text-on-surface font-semibold">
                                Dépôt de Candidature et Pièces Justificatives
                            </h2>
                            <p class="font-body-sm text-xs text-on-surface-variant mt-0.5">
                                Renseignez vos compétences et téléversez vos justificatifs pour que l'équipe AGED valide votre profil de répétiteur.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Formulaire avec multipart/form-data --}}
                <form method="POST" action="{{ route('tutor.profile.update') }}" enctype="multipart/form-data" class="p-5 md:p-8 space-y-8">
                    @csrf

                    {{-- ------------------------------------------------------------- --}}
                    {{-- BLOC 1 : MATIÈRES ENSEIGNÉES                                  --}}
                    {{-- ------------------------------------------------------------- --}}
                    <div class="space-y-3">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <label class="block font-semibold text-base text-on-surface">
                                Matières enseignées <span class="text-error" aria-hidden="true">*</span>
                            </label>
                            <span class="text-xs text-on-surface-variant">Sélectionnez au moins une matière</span>
                        </div>

                        @php
                            $subjectIcons = [
                                'Mathématiques' => 'calculate',
                                'Physique-Chimie' => 'science',
                                'Français' => 'menu_book',
                                'Anglais' => 'translate',
                                'Philosophie' => 'psychology',
                                'SVT' => 'biotech',
                            ];
                        @endphp

                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3" role="group" aria-label="Matières enseignées">
                            @foreach($allSubjects as $subject)
                                @php
                                    $isChecked = in_array($subject->id, old('subjects', $selectedSubjectIds));
                                    $icon = $subjectIcons[$subject->nom] ?? 'school';
                                @endphp
                                <label
                                    class="relative flex items-start gap-3 p-3.5 rounded-xl border transition-all duration-200 cursor-pointer select-none
                                           hover:border-primary hover:bg-primary-50/30 dark:hover:bg-primary/5
                                           focus-within:ring-2 focus-within:ring-primary focus-within:ring-offset-2
                                           {{ $isChecked ? 'border-primary bg-primary-50/40 dark:bg-primary/10 shadow-subtle' : 'border-outline-variant bg-surface-container-lowest' }}"
                                >
                                    <input
                                        type="checkbox"
                                        name="subjects[]"
                                        value="{{ $subject->id }}"
                                        class="mt-0.5 rounded text-primary focus:ring-primary border-outline-variant cursor-pointer"
                                        {{ $isChecked ? 'checked' : '' }}
                                    >
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-1.5">
                                            <x-icon :name="$icon" class="w-4.5 h-4.5 text-primary" aria-hidden="true" />
                                            <span class="font-semibold text-sm text-on-surface">{{ $subject->nom }}</span>
                                        </div>
                                        @if($subject->description)
                                            <p class="font-body-sm text-xs text-on-surface-variant mt-0.5 line-clamp-2">
                                                {{ $subject->description }}
                                            </p>
                                        @endif
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('subjects')" class="mt-1.5" />
                    </div>

                    <div class="border-t border-outline-variant/60"></div>

                    {{-- ------------------------------------------------------------- --}}
                    {{-- BLOC 2 : NIVEAUX SCOLAIRES                                    --}}
                    {{-- ------------------------------------------------------------- --}}
                    <div class="space-y-3">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <label class="block font-semibold text-base text-on-surface">
                                Niveaux scolaires pris en charge <span class="text-error" aria-hidden="true">*</span>
                            </label>
                            <span class="text-xs text-on-surface-variant">Cochez un ou plusieurs cycles</span>
                        </div>

                        @php
                            $niveauxDetails = [
                                'Primaire' => [
                                    'icon' => 'backpack',
                                    'subtitle' => 'CP1 à CM2, Entrée en 6ème',
                                    'desc' => 'Bases fondamentales, lecture, calcul et éveil',
                                ],
                                'Collège' => [
                                    'icon' => 'school',
                                    'subtitle' => '6ème à 3ème, Préparation BEPC',
                                    'desc' => 'Approfondissement des matières et méthodologie',
                                ],
                                'Lycée' => [
                                    'icon' => 'workspace_premium',
                                    'subtitle' => '2nde à Terminale (A, C, D), Préparation BAC',
                                    'desc' => 'Excellence académique et préparation intensive',
                                ],
                            ];
                        @endphp

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3" role="group" aria-label="Niveaux scolaires">
                            @foreach($niveauxOptions as $niveau)
                                @php
                                    $isNiveauChecked = in_array($niveau, old('niveaux', $selectedNiveaux));
                                    $info = $niveauxDetails[$niveau] ?? ['icon' => 'school', 'subtitle' => '', 'desc' => ''];
                                @endphp
                                <label
                                    class="relative flex items-start gap-3 p-4 rounded-xl border transition-all duration-200 cursor-pointer select-none
                                           hover:border-primary hover:bg-primary-50/30 dark:hover:bg-primary/5
                                           focus-within:ring-2 focus-within:ring-primary focus-within:ring-offset-2
                                           {{ $isNiveauChecked ? 'border-primary bg-primary-50/40 dark:bg-primary/10 shadow-subtle' : 'border-outline-variant bg-surface-container-lowest' }}"
                                >
                                    <input
                                        type="checkbox"
                                        name="niveaux[]"
                                        value="{{ $niveau }}"
                                        class="mt-0.5 rounded text-primary focus:ring-primary border-outline-variant cursor-pointer"
                                        {{ $isNiveauChecked ? 'checked' : '' }}
                                    >
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-1.5">
                                            <x-icon :name="$info['icon']" class="w-5 h-5 text-primary" aria-hidden="true" />
                                            <span class="font-semibold text-sm text-on-surface">{{ $niveau }}</span>
                                        </div>
                                        <p class="font-medium text-xs text-primary mt-1">
                                            {{ $info['subtitle'] }}
                                        </p>
                                        <p class="font-body-sm text-[11px] text-on-surface-variant mt-0.5">
                                            {{ $info['desc'] }}
                                        </p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('niveaux')" class="mt-1.5" />
                    </div>

                    <div class="border-t border-outline-variant/60"></div>

                    {{-- ------------------------------------------------------------- --}}
                    {{-- BLOC 3 : ZONES GÉOGRAPHIQUES & TARIF                          --}}
                    {{-- ------------------------------------------------------------- --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <x-input-label for="commune" class="font-semibold text-sm">
                                <span>Commune principale d'intervention (Abidjan)</span>
                                <span class="text-error" aria-hidden="true">*</span>
                            </x-input-label>
                            
                            <select
                                id="commune"
                                name="commune"
                                class="w-full border-outline-variant text-on-surface bg-surface-container-lowest focus:border-primary-container focus:ring-primary-container focus:ring-1 focus:outline-none rounded-lg shadow-subtle transition-colors duration-default ease-in-out py-2.5 px-3"
                                required
                            >
                                <option value="" disabled {{ old('commune', $teacherProfile->commune) ? '' : 'selected' }}>
                                    Sélectionnez votre commune
                                </option>
                                @foreach($communes as $commune)
                                    <option
                                        value="{{ $commune }}"
                                        {{ old('commune', $teacherProfile->commune) === $commune ? 'selected' : '' }}
                                    >
                                        {{ $commune }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('commune')" class="mt-1" />
                        </div>

                        <div class="space-y-2">
                            <x-input-label for="quartier" value="Quartier / Précision (Optionnel)" class="font-semibold text-sm" />
                            <x-text-input
                                id="quartier"
                                name="quartier"
                                type="text"
                                class="w-full"
                                placeholder="Ex: Riviera 3, Angré 8ème Tranche, Niangon..."
                                value="{{ old('quartier', $teacherProfile->quartier) }}"
                            />
                            <x-input-error :messages="$errors->get('quartier')" class="mt-1" />
                        </div>
                    </div>

                    {{-- Bloc Géolocalisation GPS --}}
                    <div class="mt-4" x-data="{
                        geoLoading: false,
                        geoSuccess: false,
                        geoError: '',
                        latitude: '{{ old('latitude', $teacherProfile->latitude ?? '') }}',
                        longitude: '{{ old('longitude', $teacherProfile->longitude ?? '') }}',
                        capturePosition() {
                            if (!navigator.geolocation) {
                                this.geoError = 'La géolocalisation n\'est pas supportée par votre navigateur.';
                                return;
                            }
                            this.geoLoading = true;
                            this.geoError = '';
                            this.geoSuccess = false;
                            navigator.geolocation.getCurrentPosition(
                                (position) => {
                                    this.latitude = position.coords.latitude.toFixed(8);
                                    this.longitude = position.coords.longitude.toFixed(8);
                                    this.geoLoading = false;
                                    this.geoSuccess = true;
                                },
                                (error) => {
                                    this.geoLoading = false;
                                    if (error.code === error.PERMISSION_DENIED) {
                                        this.geoError = 'Vous avez refusé l\'accès à votre position. Activez la géolocalisation dans les paramètres de votre navigateur.';
                                    } else if (error.code === error.POSITION_UNAVAILABLE) {
                                        this.geoError = 'Position indisponible. Vérifiez que le GPS est activé sur votre appareil.';
                                    } else {
                                        this.geoError = 'Impossible de récupérer votre position. Veuillez réessayer.';
                                    }
                                },
                                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                            );
                        }
                    }">
                        <input type="hidden" name="latitude" :value="latitude">
                        <input type="hidden" name="longitude" :value="longitude">

                        <div class="p-4 rounded-xl border border-outline-variant bg-surface-container-low/30 space-y-3">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <div class="flex items-center gap-2">
                                    <x-icon name="my_location" class="w-5 h-5 text-primary" aria-hidden="true" />
                                    <span class="font-semibold text-sm text-on-surface">Position GPS</span>
                                    <span class="text-xs text-on-surface-variant">(Optionnel — recommandé)</span>
                                </div>

                                <button
                                    type="button"
                                    @click="capturePosition()"
                                    :disabled="geoLoading"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg border transition-all duration-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                                    :class="geoSuccess
                                        ? 'text-tertiary bg-tertiary-50 border-tertiary/30 hover:bg-tertiary-100'
                                        : 'text-primary bg-primary-50 border-primary/30 hover:bg-primary-100'"
                                >
                                    <template x-if="geoLoading">
                                        <x-icon name="sync" class="w-4 h-4 animate-spin" />
                                    </template>
                                    <template x-if="!geoLoading && !geoSuccess">
                                        <x-icon name="my_location" class="w-4 h-4" />
                                    </template>
                                    <template x-if="!geoLoading && geoSuccess">
                                        <x-icon name="check_circle" class="w-4 h-4" />
                                    </template>
                                    <span x-text="geoLoading ? 'Détection...' : (geoSuccess ? 'Position enregistrée' : 'Partager ma position')"></span>
                                </button>
                            </div>

                            <p class="text-xs text-on-surface-variant leading-relaxed">
                                En partageant votre position, les familles proches de chez vous pourront vous trouver plus facilement via la recherche « autour de moi ».
                            </p>

                            {{-- Message de succès --}}
                            <div x-show="geoSuccess" x-cloak
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 -translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="flex items-center gap-2 px-3 py-2 rounded-lg bg-tertiary-50 border border-tertiary/20 text-xs text-tertiary font-medium">
                                <x-icon name="check_circle" class="w-4 h-4" aria-hidden="true" />
                                <span>Position détectée avec succès. Elle sera enregistrée lors de la soumission du formulaire.</span>
                            </div>

                            {{-- Message d'erreur --}}
                            <div x-show="geoError" x-cloak
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 -translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 class="flex items-start gap-2 px-3 py-2 rounded-lg bg-error-50 border border-error/20 text-xs text-error">
                                <x-icon name="warning" class="w-4 h-4 shrink-0 mt-0.5" aria-hidden="true" />
                                <span x-text="geoError"></span>
                            </div>

                            {{-- Coordonnées affichées (debug discret) --}}
                            <div x-show="latitude && longitude" x-cloak class="flex items-center gap-3 text-[11px] text-on-surface-variant">
                                <span class="inline-flex items-center gap-1">
                                    <span class="font-semibold">Lat:</span>
                                    <span x-text="latitude"></span>
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <span class="font-semibold">Lng:</span>
                                    <span x-text="longitude"></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <x-input-label for="tarif" class="font-semibold text-sm">
                                <span>Tarif Mensuel de base (FCFA / mois)</span>
                                <span class="text-error" aria-hidden="true">*</span>
                            </x-input-label>
                            
                            <div class="relative rounded-lg shadow-subtle">
                                <x-text-input
                                    id="tarif"
                                    name="tarif"
                                    type="number"
                                    step="5000"
                                    min="10000"
                                    max="1000000"
                                    class="w-full pr-28"
                                    placeholder="50000"
                                    value="{{ old('tarif', $teacherProfile->tarif ? (int)$teacherProfile->tarif : 50000) }}"
                                    required
                                />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-xs font-semibold text-on-surface-variant bg-surface-container-low px-3 rounded-r-lg border-l border-outline-variant">
                                    FCFA / mois
                                </div>
                            </div>
                            <p class="text-xs text-on-surface-variant">Recommandé : entre 25 000 et 100 000 FCFA/mois selon les matières et la fréquence.</p>
                            <x-input-error :messages="$errors->get('tarif')" class="mt-1" />
                        </div>

                        <div class="space-y-2">
                            <x-input-label for="experience" value="Expérience dans l'enseignement (Années)" class="font-semibold text-sm" />
                            <div class="relative rounded-lg shadow-subtle">
                                <x-text-input
                                    id="experience"
                                    name="experience"
                                    type="number"
                                    min="0"
                                    max="50"
                                    class="w-full pr-24"
                                    placeholder="3"
                                    value="{{ old('experience', $teacherProfile->experience ?? 1) }}"
                                />
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-xs font-semibold text-on-surface-variant bg-surface-container-low px-3 rounded-r-lg border-l border-outline-variant">
                                    années
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('experience')" class="mt-1" />
                        </div>
                    </div>

                    <div class="border-t border-outline-variant/60"></div>

                    {{-- ------------------------------------------------------------- --}}
                    {{-- BLOC 4 : DOCUMENTS JUSTIFICATIFS (OBLIGATOIRE POUR VALIDATION) --}}
                    {{-- ------------------------------------------------------------- --}}
                    <div class="space-y-4">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface font-semibold flex items-center gap-2">
                                    <x-icon name="verified_user" class="w-5 h-5 text-primary" />
                                    <span>Documents Justificatifs</span>
                                    <span class="text-xs font-semibold bg-error/10 text-error border border-error/20 px-2 py-0.5 rounded-full">
                                        Obligatoire pour validation
                                    </span>
                                </h3>
                                <p class="text-xs text-on-surface-variant mt-0.5">
                                    Formats acceptés : PDF, JPG, PNG (Taille max : 2 Mo par fichier).
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            {{-- Champ 1 : Photo de profil --}}
                            <div class="p-4 rounded-xl border border-outline-variant bg-surface-container-low/30 space-y-2">
                                <div class="flex items-center justify-between">
                                    <x-input-label for="avatar" class="font-semibold text-sm flex items-center gap-1.5">
                                        <x-icon name="account_circle" class="w-4.5 h-4.5 text-primary" />
                                        <span>Photo de Profil</span>
                                    </x-input-label>
                                    @if($teacherProfile->avatar_path)
                                        <span class="text-[11px] font-semibold text-tertiary bg-tertiary-50 px-2 py-0.5 rounded">Déjà fourni ✓</span>
                                    @endif
                                </div>
                                <input
                                    id="avatar"
                                    name="avatar"
                                    type="file"
                                    accept="image/png,image/jpeg,image/jpg"
                                    class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary hover:file:bg-primary/90 cursor-pointer border border-outline-variant rounded-lg p-1 bg-surface-container-lowest"
                                />
                                <p class="text-[11px] text-on-surface-variant">Photo nette et professionnelle (format carré recommandé).</p>
                                <x-input-error :messages="$errors->get('avatar')" class="mt-1" />
                            </div>

                            {{-- Champ 2 : Pièce d'identité CNI --}}
                            <div class="p-4 rounded-xl border border-outline-variant bg-surface-container-low/30 space-y-2">
                                <div class="flex items-center justify-between">
                                    <x-input-label for="id_card" class="font-semibold text-sm flex items-center gap-1.5">
                                        <x-icon name="badge" class="w-4.5 h-4.5 text-primary" />
                                        <span>Pièce d'Identité (CNI / Passeport)</span>
                                        <span class="text-error" aria-hidden="true">*</span>
                                    </x-input-label>
                                    @if($teacherProfile->id_card_path)
                                        <span class="text-[11px] font-semibold text-tertiary bg-tertiary-50 px-2 py-0.5 rounded">Déjà fourni ✓</span>
                                    @endif
                                </div>
                                <input
                                    id="id_card"
                                    name="id_card"
                                    type="file"
                                    accept="application/pdf,image/png,image/jpeg,image/jpg"
                                    class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary hover:file:bg-primary/90 cursor-pointer border border-outline-variant rounded-lg p-1 bg-surface-container-lowest"
                                    {{ $teacherProfile->id_card_path ? '' : 'required' }}
                                />
                                <p class="text-[11px] text-on-surface-variant">CNI recto/verso ou passeport en cours de validité.</p>
                                <x-input-error :messages="$errors->get('id_card')" class="mt-1" />
                            </div>

                            {{-- Champ 3 : Diplôme principal --}}
                            <div class="p-4 rounded-xl border border-outline-variant bg-surface-container-low/30 space-y-2">
                                <div class="flex items-center justify-between">
                                    <x-input-label for="diploma" class="font-semibold text-sm flex items-center gap-1.5">
                                        <x-icon name="school" class="w-4.5 h-4.5 text-primary" />
                                        <span>Diplôme le plus élevé</span>
                                        <span class="text-error" aria-hidden="true">*</span>
                                    </x-input-label>
                                    @if($teacherProfile->diploma_path)
                                        <span class="text-[11px] font-semibold text-tertiary bg-tertiary-50 px-2 py-0.5 rounded">Déjà fourni ✓</span>
                                    @endif
                                </div>
                                <input
                                    id="diploma"
                                    name="diploma"
                                    type="file"
                                    accept="application/pdf,image/png,image/jpeg,image/jpg"
                                    class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary hover:file:bg-primary/90 cursor-pointer border border-outline-variant rounded-lg p-1 bg-surface-container-lowest"
                                    {{ $teacherProfile->diploma_path ? '' : 'required' }}
                                />
                                <p class="text-[11px] text-on-surface-variant">Baccalauréat, Licence, Master ou attestation d'admissibilité.</p>
                                <x-input-error :messages="$errors->get('diploma')" class="mt-1" />
                            </div>

                            {{-- Champ 4 : CV Professionnel --}}
                            <div class="p-4 rounded-xl border border-outline-variant bg-surface-container-low/30 space-y-2">
                                <div class="flex items-center justify-between">
                                    <x-input-label for="cv" class="font-semibold text-sm flex items-center gap-1.5">
                                        <x-icon name="description" class="w-4.5 h-4.5 text-primary" />
                                        <span>Curriculum Vitae (CV)</span>
                                    </x-input-label>
                                    @if($teacherProfile->cv_path)
                                        <span class="text-[11px] font-semibold text-tertiary bg-tertiary-50 px-2 py-0.5 rounded">Déjà fourni ✓</span>
                                    @endif
                                </div>
                                <input
                                    id="cv"
                                    name="cv"
                                    type="file"
                                    accept="application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,image/png,image/jpeg,image/jpg"
                                    class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary hover:file:bg-primary/90 cursor-pointer border border-outline-variant rounded-lg p-1 bg-surface-container-lowest"
                                />
                                <p class="text-[11px] text-on-surface-variant">CV actualisé détaillant votre parcours scolaire et expérience.</p>
                                <x-input-error :messages="$errors->get('cv')" class="mt-1" />
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-outline-variant/60"></div>

                    {{-- ------------------------------------------------------------- --}}
                    {{-- BLOC 5 : PRÉSENTATION & PÉDAGOGIE                             --}}
                    {{-- ------------------------------------------------------------- --}}
                    <div class="space-y-2">
                        <x-input-label for="bio" value="Présentation pédagogique & Méthode d'enseignement (Optionnel)" class="font-semibold text-sm" />
                        <textarea
                            id="bio"
                            name="bio"
                            rows="3"
                            class="w-full border-outline-variant text-on-surface bg-surface-container-lowest focus:border-primary-container focus:ring-primary-container focus:ring-1 focus:outline-none rounded-lg shadow-subtle transition-colors duration-default ease-in-out p-3 font-body-md"
                            placeholder="Présentez votre parcours académique, vos réussites pédagogiques et la manière dont vous accompagnez vos élèves vers l'excellence..."
                        >{{ old('bio', $teacherProfile->bio) }}</textarea>
                        <p class="text-xs text-on-surface-variant">Un descriptif soigné valorise votre dossier lors de l'examen par les inspecteurs AGED.</p>
                        <x-input-error :messages="$errors->get('bio')" class="mt-1" />
                    </div>

                    {{-- ------------------------------------------------------------- --}}
                    {{-- BOUTON DE SOUMISSION DU DOSSIER                               --}}
                    {{-- ------------------------------------------------------------- --}}
                    <div class="pt-4 border-t border-outline-variant flex flex-col sm:flex-row items-center justify-between gap-4">
                        <p class="text-xs text-on-surface-variant order-2 sm:order-1 text-center sm:text-left">
                            En soumettant votre dossier, vous certifiez sur l'honneur l'exactitude des documents transmis.
                        </p>
                        <x-button type="submit" variant="primary" size="large" class="w-full sm:w-auto gap-2 shadow-default order-1 sm:order-2">
                            <x-icon name="send" class="w-5 h-5" aria-hidden="true" />
                            <span>Soumettre mon dossier de candidature</span>
                        </x-button>
                    </div>
                </form>
            </section>
        @endif

    </div>
    </div>
</x-tutor-layout>
