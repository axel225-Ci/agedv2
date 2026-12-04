<x-parent-layout>
    <div class="max-w-4xl mx-auto space-y-6 w-full">

        <!-- ========================================================================= -->
        <!-- BOUTON RETOUR & BADGE DE SÉCURITÉ                                         -->
        <!-- ========================================================================= -->
        <div class="flex items-center justify-between gap-4 flex-wrap">
            <a href="{{ route('parent.dashboard') }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-on-surface-variant hover:text-on-surface bg-surface-container-low hover:bg-surface-container rounded-xl border border-outline-variant transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50">
                <x-icon name="arrow_back" class="w-4 h-4" />
                <span>Retour au tableau de bord</span>
            </a>

            <div class="flex items-center gap-2 text-xs font-semibold text-tertiary bg-tertiary-50 dark:bg-tertiary/10 px-3.5 py-1.5 rounded-xl border border-tertiary/30 shadow-xs">
                <x-icon name="verified_user" class="w-4 h-4" />
                <span>Paiement Sécurisé sous Séquestre AGED</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- NOTIFICATIONS FLASH (ERREURS / SUCCÈS)                                     -->
        <!-- ========================================================================= -->
        @if(session('error'))
            <div class="p-4 rounded-2xl bg-error-50 dark:bg-error-950/40 border border-error-200 dark:border-error-800/50 flex items-start gap-3 text-sm text-error shadow-subtle animate-fade-in" role="alert">
                <x-icon name="error" class="w-5.5 h-5.5 text-error shrink-0 mt-0.5" aria-hidden="true" />
                <div class="flex-1 space-y-1">
                    <span class="font-bold block text-sm">Échec de l'initialisation du paiement</span>
                    <p class="text-xs opacity-90 leading-relaxed">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800/50 flex items-start gap-3 text-sm text-emerald-800 dark:text-emerald-300 shadow-subtle animate-fade-in" role="status">
                <x-icon name="check_circle" class="w-5.5 h-5.5 text-emerald-600 shrink-0 mt-0.5" aria-hidden="true" />
                <div class="flex-1 space-y-1">
                    <span class="font-bold block text-sm">Opération réussie</span>
                    <p class="text-xs opacity-90 leading-relaxed">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- ========================================================================= -->
        <!-- FACTURE / RÉCAPITULATIF ÉPURÉ DU CHECKOUT                                 -->
        <!-- ========================================================================= -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Colonne Gauche (7 COL) : Facture Détaillée -->
            <div class="lg:col-span-7 space-y-5">
                <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 md:p-8 shadow-subtle space-y-6">
                    
                    <!-- En-tête Facture -->
                    <div class="border-b border-outline-variant/80 pb-5 flex items-start justify-between gap-4">
                        <div>
                            <span class="text-[10px] uppercase font-bold tracking-wider text-primary block">Récapitulatif de Réservation • Facture #BK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <h1 class="font-headline-md text-xl md:text-2xl font-bold text-on-surface mt-1">Forfait Mensuel de Cours</h1>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300 border border-emerald-300/40">
                                <x-icon name="check_circle" class="w-3.5 h-3.5" />
                                <span>Tuteur Confirmé</span>
                            </span>
                        </div>
                    </div>

                    <!-- Encart Répétiteur Assigné -->
                    <div class="flex items-start gap-4 p-4 rounded-xl bg-surface-container-low/50 border border-outline-variant/60">
                        <x-avatar :src="$booking->teacherProfile->user->avatar_url ?? $booking->teacher->user->avatar_url ?? null"
                                  :name="$booking->teacherProfile->user->name ?? $booking->teacher->user->name ?? 'Tuteur AGED'"
                                  size="lg"
                                  variant="primary"
                                  class="w-12 h-12 rounded-xl shrink-0" />
                        <div class="min-w-0 flex-1">
                            <p class="text-[11px] text-on-surface-variant font-medium">Professeur particulier</p>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="font-bold text-sm text-on-surface truncate">
                                    {{ $booking->teacherProfile->user->name ?? $booking->teacher->user->name ?? 'Professeur AGED' }}
                                </span>
                                <x-icon name="verified" class="w-4 h-4 text-tertiary shrink-0" title="Profil vérifié" aria-hidden="true" />
                            </div>
                            <p class="text-xs text-on-surface-variant mt-0.5 flex items-center gap-1">
                                <x-icon name="location_on" class="w-3.5 h-3.5 text-outline" />
                                <span>{{ $booking->teacherProfile->commune ?? $booking->teacher->commune ?? 'Abidjan' }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- Tableau des Postes de Facturation -->
                    <div class="space-y-3 text-xs">
                        <div class="flex items-center justify-between py-2 border-b border-outline-variant/40">
                            <span class="text-on-surface-variant flex items-center gap-2">
                                <x-icon name="face" class="w-4 h-4 text-secondary" />
                                <span>Élève concerné</span>
                            </span>
                            <span class="font-semibold text-on-surface">
                                {{ $booking->student->first_name ?? 'Élève' }} {{ $booking->student->last_name ?? '' }} 
                                @if($booking->student->grade_level)
                                    <span class="text-on-surface-variant font-normal">({{ $booking->student->grade_level }})</span>
                                @endif
                            </span>
                        </div>

                        <div class="flex items-center justify-between py-2 border-b border-outline-variant/40">
                            <span class="text-on-surface-variant flex items-center gap-2">
                                <x-icon name="menu_book" class="w-4 h-4 text-primary" />
                                <span>Matière demandée</span>
                            </span>
                            <span class="font-semibold text-on-surface">{{ $booking->subject }}</span>
                        </div>

                        @if($booking->schedule_preferences || $booking->schedule_details)
                            <div class="flex items-center justify-between py-2 border-b border-outline-variant/40">
                                <span class="text-on-surface-variant flex items-center gap-2">
                                    <x-icon name="schedule" class="w-4 h-4 text-outline" />
                                    <span>Créneaux convenus</span>
                                </span>
                                <span class="font-semibold text-on-surface text-right max-w-[200px] truncate">
                                    {{ $booking->schedule_preferences ?? $booking->schedule_details }}
                                </span>
                            </div>
                        @endif

                        <div class="flex items-center justify-between py-2 border-b border-outline-variant/40">
                            <span class="text-on-surface-variant flex items-center gap-2">
                                <x-icon name="shield" class="w-4 h-4 text-tertiary" />
                                <span>Garantie séquestre &amp; Frais plateforme</span>
                            </span>
                            <span class="font-semibold text-tertiary">Offert (0 FCFA)</span>
                        </div>
                    </div>

                    <!-- Total Général de la Facture -->
                    <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/80 flex items-center justify-between">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant block">Montant Total à Placer sous Séquestre</span>
                            <span class="text-[11px] text-tertiary font-semibold">1 mois complet de cours</span>
                        </div>
                        <div class="text-right">
                            <span class="font-headline-lg text-2xl md:text-3xl font-extrabold text-primary tabular-nums">
                                {{ number_format($booking->monthly_rate ?: 50000, 0, ',', ' ') }}
                            </span>
                            <span class="text-xs font-bold text-primary ml-0.5">FCFA</span>
                        </div>
                    </div>

                </div>

                <!-- Encart de Réassurance Séquestre -->
                <div class="bg-surface-container-low/60 border border-outline-variant rounded-2xl p-4 md:p-5 text-xs text-on-surface space-y-2">
                    <div class="flex items-center gap-2 font-bold text-on-surface">
                        <x-icon name="verified" class="w-5 h-5 text-tertiary" />
                        <span>Paiement sécurisé sous séquestre</span>
                    </div>
                    <p class="text-on-surface-variant leading-relaxed">
                        Vos fonds sont conservés en toute sécurité sur un compte tiers de confiance. Le répétiteur dispense les séances chaque semaine et n'est rémunéré qu'à l'issue du mois de cours après validation mutuelle.
                    </p>
                </div>
            </div>

            <!-- Colonne Droite (5 COL) : Action de Paiement Sandbox -->
            <div class="lg:col-span-5 space-y-5">
                
                <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-subtle p-6 space-y-6">
                    
                    <div class="border-b border-outline-variant/80 pb-4">
                        <div class="w-10 h-10 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary mb-3">
                            <x-icon name="lock" class="w-5.5 h-5.5" />
                        </div>
                        <h2 class="font-headline-sm text-base font-bold text-on-surface">Paiement Sécurisé en Ligne</h2>
                        <p class="text-xs text-on-surface-variant mt-1">Passerelle de Paiement Sécurisée (Mobile Money & Carte)</p>
                    </div>

                    <!-- Détails Passerelle de Paiement Sécurisée -->
                    <div class="rounded-xl bg-surface-container-low/70 border border-outline-variant/60 p-4 space-y-2 text-xs">
                        <div class="flex items-center gap-2 font-bold text-on-surface">
                            <x-icon name="verified_user" class="w-4.5 h-4.5 text-primary" />
                            <span>Passerelle de Paiement Sécurisée</span>
                        </div>
                        <p class="text-on-surface-variant text-[11px] leading-relaxed">
                            Réglez en toute sécurité via Wave, Orange Money, MTN MoMo, Moov Money ou carte bancaire. Vos fonds sont placés sur le compte séquestre AGED jusqu'à confirmation des cours.
                        </p>
                    </div>

                    <!-- Formulaire de Paiement Sécurisé -->
                    <form action="{{ route('parent.payments.process', $booking->id) }}"
                          method="POST"
                          x-data="{ isSubmitting: false }"
                          x-on:submit="isSubmitting = true"
                          class="space-y-4">
                        @csrf

                        <button type="submit"
                                :class="{ 'opacity-75 cursor-wait pointer-events-none': isSubmitting }"
                                class="w-full h-14 inline-flex items-center justify-center gap-2.5 px-6 text-sm md:text-base font-bold text-white bg-primary hover:bg-primary/90 active:bg-primary/80 rounded-xl shadow-elevated hover:shadow-floating transition-all duration-default active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-primary/50">
                            
                            <svg x-show="isSubmitting" x-cloak class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>

                            <x-icon name="lock" class="w-5 h-5" x-show="!isSubmitting" aria-hidden="true" />
                            <span x-text="isSubmitting ? 'Redirection vers la passerelle sécurisée...' : 'Procéder au paiement sécurisé'">Procéder au paiement sécurisé</span>
                        </button>

                        <p class="text-[10px] text-center text-on-surface-variant">
                            En confirmant, vous serez redirigé vers l'interface de paiement sécurisée.
                        </p>
                    </form>

                    <!-- Signaux de Réassurance -->
                    <div class="pt-4 border-t border-outline-variant/60 grid grid-cols-2 gap-3 text-center text-[10px] text-on-surface-variant">
                        <div class="p-2.5 rounded-lg bg-surface-container-low border border-outline-variant/40 flex items-center justify-center gap-1.5">
                            <x-icon name="lock" class="w-4 h-4 text-tertiary" />
                            <span>Chiffrement TLS 256-bit</span>
                        </div>
                        <div class="p-2.5 rounded-lg bg-surface-container-low border border-outline-variant/40 flex items-center justify-center gap-1.5">
                            <x-icon name="verified" class="w-4 h-4 text-primary" />
                            <span>Paiement Garanti</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</x-parent-layout>
