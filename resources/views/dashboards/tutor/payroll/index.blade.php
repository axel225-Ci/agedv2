<x-tutor-layout>
    <div class="space-y-8 w-full max-w-6xl mx-auto">

        <!-- ========================================================================= -->
        <!-- EN-TÊTE : RÉMUNÉRATION & PAIE TUTEUR                                      -->
        <!-- ========================================================================= -->
        <div class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 md:p-6 shadow-subtle flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-3">
                    <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold">Rémunération &amp; Paie</h1>
                    <span class="inline-flex items-center gap-1 rounded-full bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 px-2.5 py-0.5 text-xs font-semibold text-tertiary">
                        <x-icon name="payments" class="w-3.5 h-3.5" aria-hidden="true" />
                        <span>Option Séquestre</span>
                    </span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Suivi de vos honoraires mensuels, répartition des commissions et déblocage de vos virements.
                </p>
            </div>

            <div class="flex items-center gap-2 text-xs font-medium text-tertiary bg-tertiary-50 dark:bg-tertiary/10 px-3.5 py-2 rounded-xl border border-tertiary/20 self-start md:self-auto flex-shrink-0">
                <x-icon name="security" class="w-4.5 h-4.5" aria-hidden="true" />
                <span>Fonds Sécurisés sous Séquestre</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- BANNIÈRE D'AVERTISSEMENT SÉQUESTRE                                        -->
        <!-- ========================================================================= -->
        <div class="bg-tertiary-50/60 dark:bg-tertiary/10 border border-tertiary/30 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-tertiary/20 border border-tertiary/30 flex items-center justify-center text-tertiary flex-shrink-0">
                    <x-icon name="lock_clock" class="w-5.5 h-5.5" aria-hidden="true" />
                </div>
                <div>
                    <h2 class="font-bold text-sm text-on-surface">Fonds sous séquestre — Libération en fin de mois</h2>
                    <p class="text-xs text-on-surface-variant mt-0.5 leading-relaxed">
                        Les familles ont déjà effectué le règlement intégral de leurs forfaits. Conformément à la charte de qualité AGED, les fonds sont libérés et reversés directement sur votre compte Mobile Money (Wave ou Orange Money) dès la fin de la période mensuelle de cours validée.
                    </p>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- CARTES KPI FINANCIÈRES (@dashboard-ux-design)                             -->
        <!-- ========================================================================= -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6">
            
            <!-- KPI 1 : Gains Nets du Mois (85%) -->
            <div class="bg-surface-container-lowest border-2 border-primary/40 rounded-2xl p-5 md:p-6 shadow-subtle flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <span class="font-label-sm text-xs font-bold text-primary uppercase tracking-wider">Gains Nets en Cours (85%)</span>
                    <div class="w-10 h-10 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                        <x-icon name="account_balance_wallet" class="w-5.5 h-5.5" aria-hidden="true" />
                    </div>
                </div>
                <div>
                    <div class="font-headline-lg text-2xl md:text-3xl font-extrabold text-primary tabular-nums">
                        {{ number_format($netRevenue, 0, ',', ' ') }} <span class="text-sm font-bold">FCFA</span>
                    </div>
                    <p class="text-xs text-on-surface-variant mt-1">
                        Montant net à percevoir en fin de mois
                    </p>
                </div>
            </div>

            <!-- KPI 2 : Commission AGED (15%) -->
            <div class="bg-surface-container-lowest border border-outline-variant/80 rounded-2xl p-5 md:p-6 shadow-subtle flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <span class="font-label-sm text-xs font-bold text-on-surface-variant uppercase tracking-wider">Commission AGED (15%)</span>
                    <div class="w-10 h-10 rounded-xl bg-surface-container-low border border-outline-variant flex items-center justify-center text-outline flex-shrink-0">
                        <x-icon name="percent" class="w-5.5 h-5.5" aria-hidden="true" />
                    </div>
                </div>
                <div>
                    <div class="font-headline-lg text-2xl md:text-3xl font-bold text-on-surface tabular-nums">
                        {{ number_format($agedCommission, 0, ',', ' ') }} <span class="text-sm font-semibold text-on-surface-variant">FCFA</span>
                    </div>
                    <p class="text-xs text-on-surface-variant mt-1">
                        Frais de gestion, mise en relation &amp; garantie séquestre
                    </p>
                </div>
            </div>

            <!-- KPI 3 : Revenus Bruts (100%) -->
            <div class="bg-surface-container-lowest border border-outline-variant/80 rounded-2xl p-5 md:p-6 shadow-subtle flex flex-col justify-between">
                <div class="flex items-center justify-between gap-3 mb-3">
                    <span class="font-label-sm text-xs font-bold text-tertiary uppercase tracking-wider">Total Forfaits (100%)</span>
                    <div class="w-10 h-10 rounded-xl bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0">
                        <x-icon name="paid" class="w-5.5 h-5.5" aria-hidden="true" />
                    </div>
                </div>
                <div>
                    <div class="font-headline-lg text-2xl md:text-3xl font-bold text-tertiary tabular-nums">
                        {{ number_format($grossRevenue, 0, ',', ' ') }} <span class="text-sm font-semibold text-tertiary">FCFA</span>
                    </div>
                    <p class="text-xs text-on-surface-variant mt-1">
                        {{ $bookings->count() }} forfait{{ $bookings->count() > 1 ? 's' : '' }} payé{{ $bookings->count() > 1 ? 's' : '' }} sous séquestre
                    </p>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- TABLEAU DÉTAILLÉ DES FORFAITS ET RÉMUNÉRATIONS EN COURS                   -->
        <!-- ========================================================================= -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-subtle overflow-hidden">
            
            <div class="p-5 md:p-6 border-b border-outline-variant/80 bg-surface-container-low/30 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                        <x-icon name="receipt" class="w-5 h-5" aria-hidden="true" />
                    </div>
                    <div>
                        <h2 class="font-headline-md text-base font-bold text-on-surface">Forfaits en Cours (Sous Séquestre)</h2>
                        <p class="text-xs text-on-surface-variant">Ventilation des forfaits mensuels pour la période active</p>
                    </div>
                </div>
            </div>

            @if($bookings->isNotEmpty())
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse" role="table" aria-label="Liste des forfaits et montants">
                        <thead>
                            <tr class="border-b border-outline-variant bg-surface-container-low/50 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                                <th scope="col" class="py-3.5 px-4 md:px-6">Élève &amp; Classe</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Matière</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Parent</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Forfait Brut</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Part Tuteur (85%)</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Statut Séquestre</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/60 font-body-sm text-body-sm text-on-surface">
                            @foreach($bookings as $booking)
                                @php
                                    $itemGross = $booking->monthly_rate;
                                    $itemNet = (int) round($itemGross * 0.85);
                                @endphp
                                <tr class="hover:bg-surface-container-low/40 transition-colors duration-150">
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="font-semibold text-on-surface">{{ $booking->student->full_name ?? 'Élève' }}</div>
                                        <div class="text-xs text-on-surface-variant">{{ $booking->student->grade_level ?? '—' }}</div>
                                    </td>

                                    <td class="py-4 px-4 md:px-6">
                                        <span class="font-medium text-primary">{{ $booking->subject }}</span>
                                    </td>

                                    <td class="py-4 px-4 md:px-6">
                                        <div class="font-medium text-on-surface">{{ $booking->parent->name ?? 'Parent' }}</div>
                                        <div class="text-xs text-on-surface-variant">{{ $booking->parent->email }}</div>
                                    </td>

                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap font-medium text-on-surface">
                                        {{ number_format($itemGross, 0, ',', ' ') }} FCFA
                                    </td>

                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap font-bold text-primary">
                                        {{ number_format($itemNet, 0, ',', ' ') }} FCFA
                                    </td>

                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-tertiary bg-tertiary-50 dark:bg-tertiary/10 px-2.5 py-1 rounded-md border border-tertiary/20">
                                            <x-icon name="lock" class="w-3.5 h-3.5" />
                                            <span>Garanti sous séquestre</span>
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 md:p-12 text-center">
                    <x-empty-state
                        icon="payments"
                        title="Aucun forfait actif pour ce mois"
                        description="Dès qu'une famille aura confirmé et payé une demande de cours avec vous, les gains prévisionnels et le détail de vos rémunérations apparaîtront ici."
                        actionUrl="{{ route('tutor.dashboard') }}"
                        actionLabel="Voir mes demandes en attente"
                        actionIcon="dashboard"
                        variant="primary"
                    />
                </div>
            @endif

            <div class="p-4 md:p-5 border-t border-outline-variant/60 bg-surface-container-low/20 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-on-surface-variant">
                <span>Paiements reversés par Wave ou Orange Money en fin de cycle</span>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-tertiary"></span>
                    <span>Séquestre audité AGED</span>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- HISTORIQUE DES PAIEMENTS REÇUS (STATUT COMPLETED)                         -->
        <!-- ========================================================================= -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-subtle overflow-hidden">
            
            <div class="p-5 md:p-6 border-b border-outline-variant/80 bg-surface-container-low/30 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0">
                        <x-icon name="task_alt" class="w-5 h-5" aria-hidden="true" />
                    </div>
                    <div>
                        <h2 class="font-headline-md text-base font-bold text-on-surface">Historique des paiements reçus</h2>
                        <p class="text-xs text-on-surface-variant">Mois de cours clôturés et honoraires transférés sur votre compte Mobile Money</p>
                    </div>
                </div>
                @if($completedBookings->isNotEmpty())
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-tertiary-50 dark:bg-tertiary/10 text-tertiary border border-tertiary/20">
                        Total perçu : {{ number_format($totalPaidOut, 0, ',', ' ') }} FCFA
                    </span>
                @endif
            </div>

            @if($completedBookings->isNotEmpty())
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse" role="table" aria-label="Historique des virements perçus">
                        <thead>
                            <tr class="border-b border-outline-variant bg-surface-container-low/50 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                                <th scope="col" class="py-3.5 px-4 md:px-6">Élève</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Matière</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Parent</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Forfait Brut</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Montant Reçu (85%)</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Date de transfert</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6 text-right">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/60 font-body-sm text-body-sm text-on-surface">
                            @foreach($completedBookings as $booking)
                                @php
                                    $itemGross = $booking->monthly_rate;
                                    $itemNet = (int) round($itemGross * 0.85);
                                @endphp
                                <tr class="hover:bg-surface-container-low/40 transition-colors duration-150">
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="font-semibold text-on-surface">{{ $booking->student->full_name ?? 'Élève' }}</div>
                                        <div class="text-xs text-on-surface-variant">{{ $booking->student->grade_level ?? '—' }}</div>
                                    </td>

                                    <td class="py-4 px-4 md:px-6">
                                        <span class="font-medium text-primary">{{ $booking->subject }}</span>
                                    </td>

                                    <td class="py-4 px-4 md:px-6">
                                        <div class="font-medium text-on-surface">{{ $booking->parent->name ?? 'Parent' }}</div>
                                    </td>

                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap font-medium text-on-surface">
                                        {{ number_format($itemGross, 0, ',', ' ') }} FCFA
                                    </td>

                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap font-bold text-tertiary">
                                        {{ number_format($itemNet, 0, ',', ' ') }} FCFA
                                    </td>

                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap text-xs text-on-surface-variant">
                                        {{ $booking->updated_at->translatedFormat('d M Y') }}
                                    </td>

                                    <td class="py-4 px-4 md:px-6 text-right whitespace-nowrap">
                                        <x-badge variant="tertiary" size="sm" icon="check_circle">
                                            Payé (Fonds transférés)
                                        </x-badge>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-8 md:p-12 text-center text-xs text-on-surface-variant">
                    <div class="max-w-sm mx-auto space-y-2">
                        <x-icon name="history" class="w-7 h-7 text-outline" />
                        <p class="font-medium text-on-surface">Aucun historique de paiement antérieur</p>
                        <p class="text-on-surface-variant">Vos virements complétés lors des cycles précédents apparaîtront ici après décaissement par l'administration.</p>
                    </div>
                </div>
            @endif

        </div>

    </div>
</x-tutor-layout>
