<x-admin-layout>
    <x-slot name="title">
        Comptabilité &amp; Paie Mensuelle
    </x-slot>

    <div class="space-y-6 w-full">

        {{-- Notifications Flash --}}
        @if(session('success'))
            <x-alert type="success" :dismissible="true">
                {{ session('success') }}
            </x-alert>
        @endif

        @if(session('error'))
            <x-alert type="error" :dismissible="true">
                {{ session('error') }}
            </x-alert>
        @endif

        <!-- ========================================================================= -->
        <!-- EN-TÊTE FINANCIER & MOIS COURANT                                          -->
        <!-- ========================================================================= -->
        <div class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold">Comptabilité &amp; Paie Mensuelle</h1>
                    <span class="inline-flex items-center gap-1 rounded-full bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 px-2.5 py-0.5 text-xs font-semibold text-tertiary">
                        <x-icon name="calendar_month" class="w-3.5 h-3.5" />
                        <span>{{ $currentMonth }}</span>
                    </span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Gestion des fonds sous séquestre, calcul des marges AGED (15%) et libération des virements aux tuteurs (85%).
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-surface-container-low text-on-surface-variant border border-outline-variant">
                    <x-icon name="verified_user" class="w-4 h-4 text-tertiary" />
                    <span>Agrément Séquestre Actif</span>
                </span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- CARTES FINANCIÈRES RÉCAPITULATIVES (@dashboard-ux-design)                 -->
        <!-- ========================================================================= -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6">
            
            <!-- 1. Total Fonds sous Séquestre -->
            <div class="bg-surface-container-lowest border-2 border-primary/40 rounded-xl p-5 shadow-subtle flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0 mt-0.5">
                    <x-icon name="lock" class="w-5.5 h-5.5" aria-hidden="true" />
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-2xl md:text-3xl font-extrabold text-primary leading-tight tabular-nums">
                        {{ number_format($stats['total_escrow'], 0, ',', ' ') }} <span class="text-xs font-semibold">FCFA</span>
                    </div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-primary mt-1">FONDS SOUS SÉQUESTRE</div>
                    <div class="font-medium text-xs text-on-surface-variant mt-0.5">{{ $pendingPayouts->count() }} forfait{{ $pendingPayouts->count() > 1 ? 's' : '' }} en attente</div>
                </div>
            </div>

            <!-- 2. Part Tuteurs à Décaisser (85%) -->
            <div class="bg-surface-container-lowest border border-secondary/30 rounded-xl p-5 shadow-subtle flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-secondary/10 border border-secondary/20 flex items-center justify-center text-secondary flex-shrink-0 mt-0.5">
                    <x-icon name="account_balance_wallet" class="w-5.5 h-5.5" aria-hidden="true" />
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-2xl md:text-3xl font-bold text-secondary leading-tight tabular-nums">
                        {{ number_format($stats['tutor_pending_amount'], 0, ',', ' ') }} <span class="text-xs font-semibold">FCFA</span>
                    </div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-secondary mt-1">À REVERSER TUTEURS (85%)</div>
                    <div class="font-medium text-xs text-on-surface-variant mt-0.5">Masse nette à décaisser</div>
                </div>
            </div>

            <!-- 3. CA AGED en attente (15%) -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-subtle flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-primary-100/40 dark:bg-primary/20 border border-primary/30 flex items-center justify-center text-primary flex-shrink-0 mt-0.5">
                    <x-icon name="percent" class="w-5.5 h-5.5" aria-hidden="true" />
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-2xl md:text-3xl font-bold text-on-surface leading-tight tabular-nums">
                        {{ number_format($stats['aged_commission_pending'], 0, ',', ' ') }} <span class="text-xs font-semibold">FCFA</span>
                    </div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-outline mt-1">CA AGED ATTENDU (15%)</div>
                    <div class="font-medium text-xs text-on-surface-variant mt-0.5">Commission sur séquestre</div>
                </div>
            </div>

            <!-- 4. Déjà Reversé (Statut Completed) -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 shadow-subtle flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0 mt-0.5">
                    <x-icon name="task_alt" class="w-5.5 h-5.5" aria-hidden="true" />
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-display text-2xl md:text-3xl font-bold text-tertiary leading-tight tabular-nums">
                        {{ number_format($stats['tutor_released_amount'], 0, ',', ' ') }} <span class="text-xs font-semibold">FCFA</span>
                    </div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-tertiary mt-1">DÉJÀ REVERSÉ</div>
                    <div class="font-medium text-xs text-on-surface-variant mt-0.5">{{ $completedPayouts->count() }} virement{{ $completedPayouts->count() > 1 ? 's' : '' }} clôturé{{ $completedPayouts->count() > 1 ? 's' : '' }}</div>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- TABLEAU DES DÉCAISSEMENTS À EFFECTUER (STATUT PAID)                        -->
        <!-- ========================================================================= -->
        <section aria-labelledby="pending-payouts-heading" class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden">
            
            <div class="p-5 md:p-6 border-b border-outline-variant/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-surface-container-low/30">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                        <x-icon name="payments" class="w-5 h-5" aria-hidden="true" />
                    </div>
                    <div>
                        <h2 id="pending-payouts-heading" class="font-headline-md text-headline-md text-on-surface font-semibold">
                            Décaissements à effectuer (Fonds sous Séquestre)
                        </h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Réservations payées par les familles — à libérer vers les comptes Mobile Money des tuteurs.
                        </p>
                    </div>
                </div>
                @if($pendingPayouts->isNotEmpty())
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-primary/10 text-primary border border-primary/20">
                        {{ $pendingPayouts->count() }} virement{{ $pendingPayouts->count() > 1 ? 's' : '' }} en attente
                    </span>
                @endif
            </div>

            @if($pendingPayouts->isNotEmpty())
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse" role="table" aria-label="Tableau des décaissements en attente">
                        <thead>
                            <tr class="border-b border-outline-variant bg-surface-container-low/50 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                                <th scope="col" class="py-3.5 px-4 md:px-6">Tuteur</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Élève &amp; Matière</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Montant Brut</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Part Tuteur (85%)</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Marge AGED (15%)</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Mode de versement</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/60 font-body-sm text-body-sm text-on-surface">
                            @foreach($pendingPayouts as $booking)
                                @php
                                    $gross = $booking->monthly_rate;
                                    $net = (int) round($gross * 0.85);
                                    $margin = $gross - $net;
                                @endphp
                                <tr class="hover:bg-surface-container-low/40 transition-colors duration-150">
                                    <!-- Tuteur -->
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="flex items-center gap-3">
                                            <x-avatar :src="$booking->teacherProfile->user->avatar_url ?? null" :name="$booking->teacherProfile->user->name ?? 'Tuteur'" size="md" variant="primary" />
                                            <div class="min-w-0">
                                                <div class="font-semibold text-on-surface truncate">{{ $booking->teacherProfile->user->name ?? 'Tuteur' }}</div>
                                                <div class="text-xs text-on-surface-variant truncate">{{ $booking->teacherProfile->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Élève & Matière -->
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="font-medium text-on-surface">{{ $booking->student->full_name ?? 'Élève' }}</div>
                                        <div class="text-xs text-primary font-medium">{{ $booking->subject }} ({{ $booking->student->grade_level ?? '—' }})</div>
                                    </td>

                                    <!-- Montant Brut -->
                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap font-semibold text-on-surface">
                                        {{ number_format($gross, 0, ',', ' ') }} FCFA
                                    </td>

                                    <!-- Part Tuteur (85%) -->
                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap">
                                        <div class="font-bold text-secondary text-base">
                                            {{ number_format($net, 0, ',', ' ') }} FCFA
                                        </div>
                                        <div class="text-[10px] text-on-surface-variant font-medium">85% net</div>
                                    </td>

                                    <!-- Marge AGED (15%) -->
                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap">
                                        <div class="font-semibold text-primary">
                                            {{ number_format($margin, 0, ',', ' ') }} FCFA
                                        </div>
                                        <div class="text-[10px] text-outline font-medium">15% plateforme</div>
                                    </td>

                                    <!-- Mode de versement -->
                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-surface-container text-xs font-medium text-on-surface border border-outline-variant/60">
                                            <x-icon name="account_balance_wallet" class="w-4 h-4 text-primary" aria-hidden="true" />
                                            <span>Wave / OM</span>
                                        </span>
                                    </td>

                                    <!-- Action : Libérer les fonds -->
                                    <td class="py-4 px-4 md:px-6 text-right whitespace-nowrap">
                                        <form method="POST" action="{{ route('admin.payroll.release', $booking->id) }}" onsubmit="return confirm('Confirmez-vous le virement de {{ number_format($net, 0, ',', ' ') }} FCFA vers {{ $booking->teacherProfile->user->name ?? 'le tuteur' }} ?')">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-on-primary bg-primary hover:bg-primary-700 active:bg-primary-700 rounded-lg shadow-subtle hover:shadow transition-all duration-default active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-primary/50">
                                                <x-icon name="check_circle" class="w-4 h-4" aria-hidden="true" />
                                                <span>Libérer les fonds</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- Empty State si aucun décaissement en attente -->
                <div class="py-12 md:py-16 px-6 text-center">
                    <div class="max-w-md mx-auto flex flex-col items-center justify-center space-y-4">
                        <div class="w-16 h-16 rounded-2xl bg-surface-container-low border border-outline-variant flex items-center justify-center text-outline shadow-subtle">
                            <x-icon name="savings" class="w-8 h-8" aria-hidden="true" />
                        </div>
                        <div class="space-y-1">
                            <h3 class="font-headline-sm text-base font-bold text-on-surface">
                                Aucun décaissement en attente
                            </h3>
                            <p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">
                                Tous les forfaits sous séquestre ont été traités ou aucune réservation n'est actuellement en attente de versement.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="p-4 md:p-5 border-t border-outline-variant/60 bg-surface-container-low/20 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-on-surface-variant">
                <div>
                    La libération des fonds clôture le mois de cours et crédite le compte Mobile Money du répétiteur.
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-tertiary"></span>
                    <span>Conformité Séquestre AGED</span>
                </div>
            </div>

        </section>

        <!-- ========================================================================= -->
        <!-- HISTORIQUE DES DÉCAISSEMENTS EFFECTUÉS (STATUT COMPLETED)                 -->
        <!-- ========================================================================= -->
        @if($completedPayouts->isNotEmpty())
            <section aria-labelledby="completed-payouts-heading" class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden">
                
                <div class="p-5 md:p-6 border-b border-outline-variant/80 flex items-center justify-between gap-3 bg-surface-container-low/30">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0">
                            <x-icon name="task_alt" class="w-5 h-5" aria-hidden="true" />
                        </div>
                        <div>
                            <h2 id="completed-payouts-heading" class="font-headline-md text-base font-bold text-on-surface">
                                Historique des Décaissements Effectués
                            </h2>
                            <p class="text-xs text-on-surface-variant">Virements finalisés et mois de cours clôturés</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-tertiary-50 dark:bg-tertiary/10 text-tertiary border border-tertiary/20">
                        {{ $completedPayouts->count() }} virement{{ $completedPayouts->count() > 1 ? 's' : '' }} clôturé{{ $completedPayouts->count() > 1 ? 's' : '' }}
                    </span>
                </div>

                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse" role="table" aria-label="Tableau des décaissements effectués">
                        <thead>
                            <tr class="border-b border-outline-variant bg-surface-container-low/50 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                                <th scope="col" class="py-3.5 px-4 md:px-6">Tuteur</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Élève &amp; Matière</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Montant Brut</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Montant Reversé (85%)</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Marge AGED (15%)</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Date de libération</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6 text-right">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/60 font-body-sm text-body-sm text-on-surface">
                            @foreach($completedPayouts as $booking)
                                @php
                                    $gross = $booking->monthly_rate;
                                    $net = (int) round($gross * 0.85);
                                    $margin = $gross - $net;
                                @endphp
                                <tr class="hover:bg-surface-container-low/40 transition-colors duration-150">
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="flex items-center gap-3">
                                            <x-avatar :src="$booking->teacherProfile->user->avatar_url ?? null" :name="$booking->teacherProfile->user->name ?? 'Tuteur'" size="sm" variant="primary" />
                                            <span class="font-semibold text-on-surface">{{ $booking->teacherProfile->user->name ?? 'Tuteur' }}</span>
                                        </div>
                                    </td>

                                    <td class="py-4 px-4 md:px-6">
                                        <span class="font-medium text-on-surface">{{ $booking->student->full_name ?? 'Élève' }}</span>
                                        <span class="text-xs text-on-surface-variant block">{{ $booking->subject }}</span>
                                    </td>

                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap font-medium text-on-surface">
                                        {{ number_format($gross, 0, ',', ' ') }} FCFA
                                    </td>

                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap font-bold text-tertiary">
                                        {{ number_format($net, 0, ',', ' ') }} FCFA
                                    </td>

                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap font-medium text-primary">
                                        {{ number_format($margin, 0, ',', ' ') }} FCFA
                                    </td>

                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap text-xs text-on-surface-variant">
                                        {{ $booking->updated_at->translatedFormat('d M Y à H\hi') }}
                                    </td>

                                    <td class="py-4 px-4 md:px-6 text-right whitespace-nowrap">
                                        <x-badge variant="tertiary" size="sm" icon="check_circle">
                                            Fonds libérés
                                        </x-badge>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </section>
        @endif

    </div>
</x-admin-layout>
