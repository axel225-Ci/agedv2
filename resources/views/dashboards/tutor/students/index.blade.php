<x-tutor-layout>
    <div class="space-y-8 w-full max-w-6xl mx-auto">

        <!-- ========================================================================= -->
        <!-- EN-TÊTE : MES ÉLÈVES ACTIFS                                               -->
        <!-- ========================================================================= -->
        <div class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 md:p-6 shadow-subtle flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-3">
                    <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold">Mes Élèves Actifs</h1>
                    <span class="inline-flex items-center gap-1 rounded-full bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 px-2.5 py-0.5 text-xs font-semibold text-tertiary">
                        <x-icon name="verified" class="w-3.5 h-3.5" aria-hidden="true" />
                        <span>{{ $bookings->count() }} Forfait{{ $bookings->count() > 1 ? 's' : '' }} Actif{{ $bookings->count() > 1 ? 's' : '' }}</span>
                    </span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Consultez les fiches pédagogiques de vos élèves et les coordonnées directes des familles pour vos interventions à domicile.
                </p>
            </div>

            <div class="flex items-center gap-2 text-xs font-medium text-tertiary bg-tertiary-50 dark:bg-tertiary/10 px-3.5 py-2 rounded-xl border border-tertiary/20 self-start md:self-auto flex-shrink-0">
                <x-icon name="lock_open" class="w-4.5 h-4.5" aria-hidden="true" />
                <span>Coordonnées Parents Débloquées</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- ALERTE DE CONFIDENTIALITÉ LEVÉE (SÉQUESTRE VALIDÉ)                         -->
        <!-- ========================================================================= -->
        <div class="bg-primary/5 border border-primary/20 rounded-2xl p-4 md:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                    <x-icon name="home_pin" class="w-5.5 h-5.5" aria-hidden="true" />
                </div>
                <div>
                    <h2 class="font-bold text-sm text-on-surface">Organisation des séances à domicile</h2>
                    <p class="text-xs text-on-surface-variant mt-0.5 leading-relaxed">
                        Le forfait mensuel ayant été réglé sous séquestre par la famille, la confidentialité est levée. Vous pouvez contacter le parent directement par téléphone ou email et vous rendre à l'adresse indiquée pour démarrer les cours.
                    </p>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- LISTE DES CARTES ÉLÈVES & PARENTS                                         -->
        <!-- ========================================================================= -->
        @if($bookings->isNotEmpty())
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch">
                @foreach($bookings as $booking)
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-subtle hover:shadow-elevated transition-all duration-default flex flex-col justify-between overflow-hidden">
                        
                        <!-- Section supérieure : Élève & Matière -->
                        <div class="p-5 md:p-6 space-y-5">
                            
                            <!-- En-tête Élève -->
                            <div class="flex items-start justify-between gap-3 pb-4 border-b border-outline-variant/60">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-12 h-12 rounded-xl bg-primary-50 dark:bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0 font-bold text-base shadow-xs">
                                        {{ strtoupper(substr($booking->student->first_name ?? '?', 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="font-bold text-base text-on-surface truncate">
                                            {{ $booking->student->full_name ?? 'Élève' }}
                                        </h3>
                                        <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                                            <x-badge variant="primary" size="sm" icon="school">
                                                {{ $booking->student->grade_level ?? 'Classe non renseignée' }}
                                            </x-badge>
                                            <span class="text-xs font-semibold text-primary">
                                                {{ $booking->subject }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex-shrink-0 text-right">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 px-2.5 py-1 text-xs font-bold text-tertiary">
                                        <x-icon name="lock" class="w-3.5 h-3.5" />
                                        <span>Séquestre Actif</span>
                                    </span>
                                </div>
                            </div>

                            <!-- Pédagogie : Difficultés & Créneaux -->
                            <div class="space-y-3 bg-surface-container-low/40 rounded-xl p-4 border border-outline-variant/60 text-xs">
                                @if($booking->student->academic_difficulties)
                                    <div>
                                        <span class="font-semibold text-on-surface flex items-center gap-1.5 mb-1">
                                            <x-icon name="psychology" class="w-4 h-4 text-secondary" />
                                            <span>Objectifs &amp; Difficultés constatées :</span>
                                        </span>
                                        <p class="text-on-surface-variant leading-relaxed pl-5">
                                            {{ $booking->student->academic_difficulties }}
                                        </p>
                                    </div>
                                @endif

                                @if($booking->schedule_details)
                                    <div class="{{ $booking->student->academic_difficulties ? 'pt-2.5 border-t border-outline-variant/50' : '' }}">
                                        <span class="font-semibold text-on-surface flex items-center gap-1.5 mb-1">
                                            <x-icon name="calendar_clock" class="w-4 h-4 text-primary" />
                                            <span>Créneaux &amp; Rythme convenus :</span>
                                        </span>
                                        <p class="text-on-surface-variant leading-relaxed pl-5">
                                            {{ $booking->schedule_details }}
                                        </p>
                                    </div>
                                @endif

                                <div class="pt-2 border-t border-outline-variant/50 flex items-center justify-between gap-2 text-on-surface-variant">
                                    <span>Forfait Mensuel :</span>
                                    <span class="font-bold text-on-surface text-sm">
                                        {{ number_format($booking->monthly_rate, 0, ',', ' ') }} FCFA
                                    </span>
                                </div>
                            </div>

                            <!-- Coordonnées Complètes du Responsable (Parent) -->
                            <div class="space-y-3 pt-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-on-surface uppercase tracking-wider">Coordonnées du Parent</span>
                                    <span class="text-[10px] text-tertiary bg-tertiary-50 dark:bg-tertiary/10 px-2 py-0.5 rounded font-medium border border-tertiary/20">Contact Direct</span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <!-- Nom du parent -->
                                    <div class="bg-surface-container-lowest p-3 rounded-xl border border-outline-variant flex items-center gap-2.5">
                                        <x-icon name="person" class="w-4.5 h-4.5 text-primary flex-shrink-0" />
                                        <div class="min-w-0 flex-1">
                                            <p class="text-[10px] text-on-surface-variant">Responsable légal</p>
                                            <p class="font-semibold text-on-surface truncate">{{ $booking->parent->name ?? 'Parent' }}</p>
                                        </div>
                                    </div>

                                    <!-- Téléphone -->
                                    <div class="bg-surface-container-lowest p-3 rounded-xl border border-outline-variant flex items-center justify-between gap-2">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <x-icon name="call" class="w-4.5 h-4.5 text-secondary flex-shrink-0" />
                                            <div class="min-w-0">
                                                <p class="text-[10px] text-on-surface-variant">Téléphone</p>
                                                <p class="font-semibold text-on-surface truncate">{{ $booking->parent->phone ?? '07 00 00 00 00' }}</p>
                                            </div>
                                        </div>
                                        @if($booking->parent->phone)
                                            <a href="tel:{{ $booking->parent->phone }}"
                                               class="p-1.5 rounded-lg bg-secondary/10 hover:bg-secondary/20 text-secondary transition-colors"
                                               title="Appeler le parent">
                                                <x-icon name="call" class="w-4 h-4" />
                                            </a>
                                        @endif
                                    </div>

                                    <!-- Email -->
                                    <div class="bg-surface-container-lowest p-3 rounded-xl border border-outline-variant flex items-center justify-between gap-2 sm:col-span-2">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <x-icon name="mail" class="w-4.5 h-4.5 text-outline flex-shrink-0" />
                                            <div class="min-w-0">
                                                <p class="text-[10px] text-on-surface-variant">Adresse email</p>
                                                <p class="font-semibold text-on-surface truncate">{{ $booking->parent->email }}</p>
                                            </div>
                                        </div>
                                        <a href="mailto:{{ $booking->parent->email }}"
                                           class="p-1.5 rounded-lg bg-surface-container-low hover:bg-surface-container text-on-surface transition-colors"
                                           title="Envoyer un email">
                                            <x-icon name="send" class="w-4 h-4" />
                                        </a>
                                    </div>

                                    <!-- Adresse Complète de Domicile -->
                                    <div class="bg-surface-container-lowest p-3 rounded-xl border border-outline-variant flex items-start gap-2.5 sm:col-span-2">
                                        <x-icon name="location_on" class="w-4.5 h-4.5 text-tertiary flex-shrink-0 mt-0.5" />
                                        <div class="min-w-0 flex-1">
                                            <p class="text-[10px] text-on-surface-variant">Lieu d'intervention (Cours à Domicile)</p>
                                            <p class="font-semibold text-on-surface">
                                                {{ $booking->parent->parentProfile->adresse ?? 'Adresse communiquée lors de la prise de contact' }}
                                            </p>
                                            <p class="text-xs text-on-surface-variant mt-0.5">
                                                {{ $booking->parent->parentProfile->commune ?? 'Abidjan' }}
                                                @if($booking->parent->parentProfile->quartier)
                                                    — Quartier {{ $booking->parent->parentProfile->quartier }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Pied de carte -->
                        <div class="p-4 border-t border-outline-variant/60 bg-surface-container-low/30 flex items-center justify-between text-xs text-on-surface-variant">
                            <span class="flex items-center gap-1.5">
                                <x-icon name="check_circle" class="w-4 h-4 text-tertiary" />
                                <span>Forfait réglé sous séquestre</span>
                            </span>
                            <a href="{{ route('tutor.payroll.index') }}" class="font-semibold text-primary hover:underline flex items-center gap-1">
                                <span>Voir ma paie</span>
                                <x-icon name="arrow_forward" class="w-3.5 h-3.5" />
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>
        @else
            <!-- État vide -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-8 md:p-16 text-center shadow-subtle">
                <x-empty-state
                    icon="groups"
                    title="Aucun élève actif pour le moment"
                    description="Dès qu'une famille effectue le règlement d'un forfait mensuel sous séquestre pour votre profil, les coordonnées complètes et la fiche de l'élève apparaîtront ici pour organiser vos cours."
                    actionUrl="{{ route('tutor.dashboard') }}"
                    actionLabel="Retourner au tableau de bord"
                    actionIcon="dashboard"
                    variant="primary"
                />
            </div>
        @endif

    </div>
</x-tutor-layout>
