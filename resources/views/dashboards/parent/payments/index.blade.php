<x-parent-layout>
    <div class="space-y-8 w-full">

        <!-- ========================================================================= -->
        <!-- EN-TÊTE DE LA PAGE PAIEMENTS & REÇUS                                      -->
        <!-- ========================================================================= -->
        <div class="w-full bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 md:p-6 shadow-subtle flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="space-y-1">
                <div class="flex items-center gap-3">
                    <h1 class="font-headline-lg text-headline-lg text-on-surface font-bold">Paiements &amp; Reçus</h1>
                    <span class="inline-flex items-center gap-1 rounded-full bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 px-2.5 py-0.5 text-xs font-semibold text-tertiary">
                        <x-icon name="lock" class="w-3.5 h-3.5" aria-hidden="true" />
                        <span>Option Séquestre Active</span>
                    </span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Historique de vos règlements de forfaits mensuels et suivi des fonds sécurisés sous séquestre.
                </p>
            </div>

            <div class="flex items-center gap-2 text-xs font-medium text-on-surface-variant bg-surface-container-low px-3.5 py-2 rounded-xl border border-outline-variant/60 self-start md:self-auto flex-shrink-0">
                <x-icon name="verified_user" class="w-4.5 h-4.5 text-tertiary" aria-hidden="true" />
                <span>Protection des fonds garantie à 100%</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- BANNIÈRE EXPLICATIVE DU SÉQUESTRE                                         -->
        <!-- ========================================================================= -->
        <div class="bg-primary/5 border border-primary/20 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                    <x-icon name="security" class="w-5.5 h-5.5" aria-hidden="true" />
                </div>
                <div>
                    <h2 class="font-bold text-sm text-on-surface">Comment fonctionne le paiement sous séquestre ?</h2>
                    <p class="text-xs text-on-surface-variant mt-0.5 leading-relaxed">
                        Lorsque vous réglez un forfait, le montant est mis en sécurité sur un compte séquestre AGED. Le tuteur dispense ses cours du mois, et n'est rémunéré qu'après validation et confirmation de la fin du mois.
                    </p>
                </div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- TABLEAU DES FORFAITS ET PAIEMENTS                                         -->
        <!-- ========================================================================= -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-subtle overflow-hidden">
            
            <div class="p-5 md:p-6 border-b border-outline-variant/80 bg-surface-container-low/30 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                        <x-icon name="receipt_long" class="w-5 h-5" aria-hidden="true" />
                    </div>
                    <div>
                        <h2 class="font-headline-md text-base font-bold text-on-surface">Vos transactions &amp; Forfaits</h2>
                        <p class="text-xs text-on-surface-variant">Suivi du statut de paiement de vos réservations acceptées et actives</p>
                    </div>
                </div>
            </div>

            @if($bookings->isNotEmpty())
                <div class="w-full overflow-x-auto">
                    <table class="w-full text-left border-collapse" role="table" aria-label="Historique des forfaits et paiements">
                        <thead>
                            <tr class="border-b border-outline-variant bg-surface-container-low/50 text-xs font-semibold text-on-surface-variant uppercase tracking-wider">
                                <th scope="col" class="py-3.5 px-4 md:px-6">Élève</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Matière &amp; Répétiteur</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Montant Forfait</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6">Statut de Règlement</th>
                                <th scope="col" class="py-3.5 px-4 md:px-6 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/60 font-body-sm text-body-sm text-on-surface">
                            @foreach($bookings as $booking)
                                <tr class="hover:bg-surface-container-low/40 transition-colors duration-150">
                                    <!-- Élève -->
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="font-semibold text-on-surface">{{ $booking->student->full_name ?? 'Élève' }}</div>
                                        <div class="text-xs text-on-surface-variant">{{ $booking->student->grade_level ?? '—' }}</div>
                                    </td>

                                    <!-- Matière & Répétiteur -->
                                    <td class="py-4 px-4 md:px-6">
                                        <div class="font-semibold text-primary">{{ $booking->subject }}</div>
                                        <div class="text-xs text-on-surface-variant flex items-center gap-1.5 mt-0.5">
                                            <span>{{ $booking->teacher->user->name ?? 'Tuteur assigné' }}</span>
                                        </div>
                                    </td>

                                    <!-- Montant -->
                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap">
                                        <div class="font-bold text-on-surface text-sm">
                                            {{ number_format($booking->monthly_rate, 0, ',', ' ') }} FCFA
                                        </div>
                                        <div class="text-[11px] text-on-surface-variant">Frais inclus</div>
                                    </td>

                                    <!-- Statut -->
                                    <td class="py-4 px-4 md:px-6 whitespace-nowrap">
                                        @if($booking->status === 'accepted')
                                            <x-badge variant="primary" size="sm" icon="schedule">En attente de paiement</x-badge>
                                        @elseif($booking->status === 'paid')
                                            <x-badge variant="tertiary" size="sm" icon="lock">Payé (Séquestre)</x-badge>
                                        @elseif($booking->status === 'active')
                                            <x-badge variant="tertiary" size="sm" icon="verified">Cours en cours</x-badge>
                                        @elseif($booking->status === 'completed')
                                            <x-badge variant="tertiary" size="sm" icon="task_alt">Forfait Clôturé</x-badge>
                                        @else
                                            <x-badge variant="neutral" size="sm">{{ ucfirst($booking->status) }}</x-badge>
                                        @endif
                                    </td>

                                    <!-- Action -->
                                    <td class="py-4 px-4 md:px-6 text-right whitespace-nowrap">
                                        @if($booking->status === 'accepted')
                                            <a href="{{ route('parent.payments.checkout', $booking) }}"
                                               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-semibold text-on-primary bg-primary hover:bg-primary-700 active:bg-primary-700 rounded-lg shadow-subtle transition-all duration-default active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-primary/50">
                                                <x-icon name="payment" class="w-4 h-4" aria-hidden="true" />
                                                <span>Régler</span>
                                            </a>
                                        @elseif($booking->status === 'paid' || $booking->status === 'active' || $booking->status === 'completed')
                                            <span class="inline-flex items-center gap-1 text-xs font-medium text-tertiary bg-tertiary-50 dark:bg-tertiary/10 px-2.5 py-1 rounded-md border border-tertiary/20">
                                                <x-icon name="check_circle" class="w-3.5 h-3.5" />
                                                <span>Règlement validé</span>
                                            </span>
                                        @else
                                            <span class="text-xs text-on-surface-variant">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- État vide -->
                <div class="py-12 md:py-16 px-6">
                    <x-empty-state
                        icon="receipt_long"
                        title="Aucun paiement en attente ou historique"
                        description="Lorsque vos demandes de répétiteurs seront acceptées, vous pourrez régler vos forfaits mensuels en toute sérénité avec la protection sous séquestre AGED."
                        actionUrl="{{ route('parent.directory') }}"
                        actionLabel="Parcourir les tuteurs disponibles"
                        actionIcon="search"
                        variant="primary"
                    />
                </div>
            @endif

            <div class="p-4 md:p-5 border-t border-outline-variant/60 bg-surface-container-low/20 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-on-surface-variant">
                <span>Paiements mobiles sécurisés via Wave, Orange Money et MTN MoMo</span>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-tertiary"></span>
                    <span>Agrément Séquestre AGED</span>
                </div>
            </div>
        </div>

    </div>
</x-parent-layout>
