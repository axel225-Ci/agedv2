<x-tutor-layout>
    <div class="space-y-6 w-full">

        <!-- ========================================================================= -->
        <!-- EN-TÊTE DE PAGE & STATISTIQUES                                            -->
        <!-- ========================================================================= -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 md:p-6 shadow-subtle flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="font-headline-lg text-headline-lg text-on-surface">Demandes de Cours</h1>
                    @if($bookings->where('status', 'pending')->count() > 0)
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 dark:bg-amber-950/30 border border-amber-300/40 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:text-amber-300 animate-pulse">
                            <x-icon name="pending_actions" class="w-3.5 h-3.5" />
                            <span>{{ $bookings->where('status', 'pending')->count() }} en attente</span>
                        </span>
                    @endif
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Gérez les demandes reçues des parents et confirmez vos nouveaux créneaux de répétition.
                </p>
            </div>

            <!-- Compteurs Rapides -->
            <div class="flex items-center gap-2 flex-wrap">
                <div class="px-3.5 py-2 rounded-xl bg-surface-container-low border border-outline-variant/60 text-center">
                    <p class="text-[10px] uppercase font-semibold text-on-surface-variant">En attente</p>
                    <p class="text-sm font-bold text-amber-600 dark:text-amber-400">{{ $bookings->where('status', 'pending')->count() }}</p>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-surface-container-low border border-outline-variant/60 text-center">
                    <p class="text-[10px] uppercase font-semibold text-on-surface-variant">Acceptées</p>
                    <p class="text-sm font-bold text-emerald-600 dark:text-emerald-400">{{ $bookings->where('status', 'accepted')->count() }}</p>
                </div>
                <div class="px-3.5 py-2 rounded-xl bg-surface-container-low border border-outline-variant/60 text-center">
                    <p class="text-[10px] uppercase font-semibold text-on-surface-variant">Total</p>
                    <p class="text-sm font-bold text-on-surface">{{ $bookings->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Messages Flash de notification -->
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-300/40 text-xs text-emerald-800 dark:text-emerald-300 flex items-center gap-2.5 shadow-xs">
                <x-icon name="check_circle" class="w-4.5 h-4.5 text-emerald-600 shrink-0" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('status'))
            <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant text-xs text-on-surface flex items-center gap-2.5 shadow-xs">
                <x-icon name="info" class="w-4.5 h-4.5 text-primary shrink-0" />
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <!-- ========================================================================= -->
        <!-- LISTE DES DEMANDES DE COURS                                               -->
        <!-- ========================================================================= -->
        <div class="space-y-4">
            @forelse($bookings as $booking)
                <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 md:p-6 shadow-subtle hover:shadow-elevated transition-all duration-300 flex flex-col lg:flex-row lg:items-start justify-between gap-5">
                    
                    <!-- Section Principale : Infos Parent, Élève, Matière, Message & Horaires -->
                    <div class="space-y-3.5 flex-1 min-w-0">
                        
                        <!-- En-tête de la carte : Avatar Parent + Nom + Date -->
                        <div class="flex items-start gap-3">
                            <x-avatar :name="$booking->user->name ?? $booking->parent->name ?? 'Parent'" size="md" variant="primary" class="w-10 h-10 rounded-xl text-xs shrink-0" />
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h2 class="font-bold text-sm text-on-surface">
                                        {{ $booking->user->name ?? $booking->parent->name ?? 'Famille AGED' }}
                                    </h2>
                                    <span class="text-[11px] text-on-surface-variant">
                                        • {{ $booking->created_at->diffForHumans() }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-2 mt-1 flex-wrap">
                                    <!-- Badge Matière -->
                                    <x-badge variant="primary" size="sm">
                                        {{ $booking->subject }}
                                    </x-badge>

                                    <!-- Élève concerné (Confidentialité respectée : prénom seul) -->
                                    @if($booking->student)
                                        <span class="inline-flex items-center gap-1 rounded-md bg-surface-container-low px-2.5 py-0.5 text-[11px] font-semibold text-on-surface border border-outline-variant/60">
                                            <x-icon name="person" class="w-3.5 h-3.5 text-secondary" />
                                            <span>Élève : {{ $booking->student->first_name }}</span>
                                            @if($booking->student->grade_level)
                                                <span class="text-on-surface-variant font-normal">({{ $booking->student->grade_level }})</span>
                                            @endif
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Préférences Horaires et Disponibilités -->
                        @if($booking->schedule_preferences || $booking->schedule_details)
                            <div class="flex items-start gap-2 text-xs text-on-surface-variant bg-surface-container-low/60 p-3 rounded-xl border border-outline-variant/40">
                                <x-icon name="schedule" class="w-4 h-4 text-primary shrink-0 mt-0.5" />
                                <div>
                                    <span class="font-semibold text-on-surface">Créneaux souhaités : </span>
                                    <span>{{ $booking->schedule_preferences ?? $booking->schedule_details }}</span>
                                </div>
                            </div>
                        @endif

                        <!-- Message du Parent -->
                        @if($booking->message)
                            <div class="flex items-start gap-2 text-xs text-on-surface-variant bg-surface-container-low/40 p-3 rounded-xl border border-outline-variant/40">
                                <x-icon name="chat" class="w-4 h-4 text-outline shrink-0 mt-0.5" />
                                <div>
                                    <span class="font-semibold text-on-surface">Message du parent : </span>
                                    <span class="italic">"{{ $booking->message }}"</span>
                                </div>
                            </div>
                        @endif

                    </div>

                    <!-- Section Droite : Tarif, Statut et Actions -->
                    <div class="lg:text-right flex flex-row lg:flex-col items-center lg:items-end justify-between lg:justify-start gap-3 pt-3 lg:pt-0 border-t lg:border-t-0 border-outline-variant/60 shrink-0">
                        
                        <div>
                            <p class="text-[10px] uppercase font-semibold tracking-wider text-on-surface-variant">Forfait convenu</p>
                            <p class="text-base font-bold text-primary">
                                {{ number_format($booking->monthly_rate ?: 50000, 0, ',', ' ') }} FCFA<span class="text-xs font-normal text-on-surface-variant">/mois</span>
                            </p>
                        </div>

                        <!-- Badges de Statut Visuels -->
                        <div>
                            @if($booking->status === 'pending')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 dark:bg-amber-950/30 text-amber-700 dark:text-amber-300 border border-amber-300/40">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-ping"></span>
                                    <span>En attente de votre réponse</span>
                                </span>
                            @elseif($booking->status === 'accepted')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/30 text-emerald-700 dark:text-emerald-300 border border-emerald-300/40">
                                    <x-icon name="check_circle" class="w-3.5 h-3.5" />
                                    <span>Accepté (En attente du paiement)</span>
                                </span>
                            @elseif($booking->status === 'paid' || $booking->status === 'active')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 dark:bg-blue-950/30 text-blue-700 dark:text-blue-300 border border-blue-300/40">
                                    <x-icon name="verified" class="w-3.5 h-3.5" />
                                    <span>Actif • Sous séquestre</span>
                                </span>
                            @elseif($booking->status === 'rejected' || $booking->status === 'cancelled')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 dark:bg-rose-950/30 text-rose-700 dark:text-rose-300 border border-rose-300/40">
                                    <x-icon name="cancel" class="w-3.5 h-3.5" />
                                    <span>Refusé / Annulé</span>
                                </span>
                            @elseif($booking->status === 'completed')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-surface-container-low text-on-surface-variant border border-outline-variant">
                                    <x-icon name="task_alt" class="w-3.5 h-3.5" />
                                    <span>Terminé</span>
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-surface-container-low text-on-surface-variant">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            @endif
                        </div>

                        <!-- Boutons d'action pour les demandes PENDING (avec @method('PUT')) -->
                        @if($booking->status === 'pending')
                            <div class="flex items-center gap-2 pt-1 flex-wrap">
                                <!-- Bouton Accepter (Vert) -->
                                <form method="POST" action="{{ route('tutor.bookings.accept', $booking->id) }}" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-xl shadow-subtle hover:shadow transition-all duration-default focus:outline-none focus:ring-2 focus:ring-emerald-500/50">
                                        <x-icon name="check_circle" class="w-4 h-4" />
                                        <span>Accepter</span>
                                    </button>
                                </form>

                                <!-- Bouton Refuser (Rouge) -->
                                <form method="POST" action="{{ route('tutor.bookings.reject', $booking->id) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir refuser cette demande ?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/20 rounded-xl border border-rose-200 dark:border-rose-800/40 transition-colors focus:outline-none focus:ring-2 focus:ring-rose-500/50">
                                        <x-icon name="cancel" class="w-4 h-4" />
                                        <span>Refuser</span>
                                    </button>
                                </form>
                            </div>
                        @endif

                    </div>

                </div>
            @empty
                <!-- ============================================================= -->
                <!-- ÉTAT VIDE : AUCUNE DEMANDE REÇUE                             -->
                <!-- ============================================================= -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-8 md:p-12 text-center shadow-subtle">
                    <div class="max-w-md mx-auto flex flex-col items-center justify-center space-y-3">
                        <div class="w-16 h-16 rounded-2xl bg-surface-container-low border border-outline-variant flex items-center justify-center text-outline shadow-subtle">
                            <x-icon name="inbox" class="w-8 h-8" aria-hidden="true" />
                        </div>
                        <div class="space-y-1">
                            <h3 class="font-headline-sm text-base font-bold text-on-surface">Aucune demande de cours pour le moment</h3>
                            <p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">
                                Les nouvelles demandes des familles apparaîtront directement ici. Dès qu'un parent formule un souhait de cours, vous pourrez consulter son message et accepter le forfait.
                            </p>
                        </div>
                        <a href="{{ route('tutor.dashboard') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 rounded-lg transition-colors">
                            <x-icon name="dashboard" class="w-4 h-4" />
                            <span>Retour au tableau de bord</span>
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

    </div>
</x-tutor-layout>
