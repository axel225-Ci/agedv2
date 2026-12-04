<x-admin-layout>
    <x-slot name="title">
        Journal d'Audit
    </x-slot>

    <div class="space-y-6 max-w-7xl mx-auto w-full">

        <!-- ========================================================================= -->
        <!-- EN-TÊTE DU JOURNAL D'AUDIT                                                -->
        <!-- ========================================================================= -->
        <div class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-on-surface">Journal d'Audit &amp; Activités</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Historique en temps réel des actions administrateur, modifications système et changements de statuts.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-medium text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-lg border border-outline-variant/60 self-start sm:self-auto flex-shrink-0">
                <x-icon name="history" class="w-4 h-4 text-primary" aria-hidden="true" />
                <span>{{ number_format($stats['total_logs'], 0, ',', ' ') }} événement(s) enregistré(s)</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- CARTES DE STATISTIQUES RAPIDES                                            -->
        <!-- ========================================================================= -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 shadow-subtle">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-on-surface-variant">Total Événements</span>
                    <span class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                        <x-icon name="receipt_long" class="w-4.5 h-4.5" />
                    </span>
                </div>
                <div class="mt-2 text-xl font-bold text-on-surface">{{ number_format($stats['total_logs'], 0, ',', ' ') }}</div>
                <div class="text-[11px] text-on-surface-variant mt-0.5">Historique global</div>
            </div>

            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 shadow-subtle">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-on-surface-variant">Aujourd'hui</span>
                    <span class="w-8 h-8 rounded-lg bg-secondary/10 flex items-center justify-center text-secondary">
                        <x-icon name="today" class="w-4.5 h-4.5" />
                    </span>
                </div>
                <div class="mt-2 text-xl font-bold text-on-surface">{{ number_format($stats['today_logs'], 0, ',', ' ') }}</div>
                <div class="text-[11px] text-on-surface-variant mt-0.5">Dernières 24 heures</div>
            </div>

            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 shadow-subtle">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-on-surface-variant">Modifs Paramètres</span>
                    <span class="w-8 h-8 rounded-lg bg-tertiary/10 flex items-center justify-center text-tertiary">
                        <x-icon name="tune" class="w-4.5 h-4.5" />
                    </span>
                </div>
                <div class="mt-2 text-xl font-bold text-on-surface">{{ number_format($stats['settings_logs'], 0, ',', ' ') }}</div>
                <div class="text-[11px] text-on-surface-variant mt-0.5">Configuration système</div>
            </div>

            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 shadow-subtle">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-on-surface-variant">Actions Tuteurs</span>
                    <span class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                        <x-icon name="school" class="w-4.5 h-4.5" />
                    </span>
                </div>
                <div class="mt-2 text-xl font-bold text-on-surface">{{ number_format($stats['tutors_logs'], 0, ',', ' ') }}</div>
                <div class="text-[11px] text-on-surface-variant mt-0.5">Validations &amp; Profils</div>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- BARRE DE FILTRES ET RECHERCHE (CLIENT-SIDE SECURE QUERY PARAMS)           -->
        <!-- ========================================================================= -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 shadow-subtle"
             x-data="{
                 applyFilter(key, value) {
                     const params = new URLSearchParams(window.location.search);
                     if (value && value.trim() !== '') {
                         params.set(key, value.trim());
                     } else {
                         params.delete(key);
                     }
                     params.delete('page');
                     window.location.search = params.toString();
                 }
             }">
            <form method="GET" action="{{ route('admin.logs') }}" @submit.prevent="applyFilter('search', $refs.searchInput.value)" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Filtre Catégorie -->
                <div>
                    <label for="filter_log_name" class="block font-label-sm text-[11px] text-on-surface-variant mb-1">Catégorie</label>
                    <select id="filter_log_name"
                            name="log_name"
                            @change="applyFilter('log_name', $event.target.value)"
                            class="w-full h-9 px-3 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface text-xs focus:ring-2 focus:ring-primary/50 focus:border-primary">
                        <option value="">Toutes les catégories</option>
                        <option value="settings" {{ request('log_name') === 'settings' ? 'selected' : '' }}>Paramètres (settings)</option>
                        <option value="user" {{ request('log_name') === 'user' ? 'selected' : '' }}>Utilisateurs (user)</option>
                        <option value="tutor" {{ request('log_name') === 'tutor' ? 'selected' : '' }}>Tuteurs (tutor)</option>
                        <option value="booking" {{ request('log_name') === 'booking' ? 'selected' : '' }}>Réservations (booking)</option>
                    </select>
                </div>

                <!-- Filtre Événement -->
                <div>
                    <label for="filter_event" class="block font-label-sm text-[11px] text-on-surface-variant mb-1">Type d'Action</label>
                    <select id="filter_event"
                            name="event"
                            @change="applyFilter('event', $event.target.value)"
                            class="w-full h-9 px-3 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface text-xs focus:ring-2 focus:ring-primary/50 focus:border-primary">
                        <option value="">Tous les événements</option>
                        <option value="created" {{ request('event') === 'created' ? 'selected' : '' }}>Création (created)</option>
                        <option value="updated" {{ request('event') === 'updated' ? 'selected' : '' }}>Mise à jour (updated)</option>
                        <option value="deleted" {{ request('event') === 'deleted' ? 'selected' : '' }}>Suppression (deleted)</option>
                    </select>
                </div>

                <!-- Recherche par mot-clé -->
                <div>
                    <label for="filter_search" class="block font-label-sm text-[11px] text-on-surface-variant mb-1">Recherche</label>
                    <input type="text"
                           id="filter_search"
                           name="search"
                           x-ref="searchInput"
                           value="{{ request('search') }}"
                           placeholder="Mot-clé dans la description..."
                           class="w-full h-9 px-3 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface text-xs focus:ring-2 focus:ring-primary/50 focus:border-primary" />
                </div>

                <!-- Boutons d'action -->
                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="flex-1 h-9 inline-flex items-center justify-center gap-1.5 px-3 rounded-lg text-xs font-semibold text-on-primary bg-primary hover:bg-primary/90 transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50">
                        <x-icon name="search" class="w-4 h-4" />
                        <span>Filtrer</span>
                    </button>
                    @if(request()->hasAny(['log_name', 'event', 'search']))
                        <a href="{{ route('admin.logs') }}"
                           class="h-9 inline-flex items-center justify-center px-3 rounded-lg text-xs font-medium text-on-surface-variant hover:bg-surface-container-low transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50"
                           title="Réinitialiser les filtres">
                            <x-icon name="restart_alt" class="w-4 h-4" />
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- ========================================================================= -->
        <!-- TABLEAU DES LOGS D'ACTIVITÉ                                               -->
        <!-- ========================================================================= -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden">
            
            <div class="p-4 border-b border-outline-variant/60 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <x-icon name="list_alt" class="w-5 h-5 text-primary" aria-hidden="true" />
                    <h2 class="font-semibold text-sm text-on-surface">Événements enregistrés</h2>
                </div>
                <span class="text-xs text-on-surface-variant">{{ $logs->total() }} résultat(s)</span>
            </div>

            @if($logs->isEmpty())
                <!-- État vide -->
                <div class="p-12 text-center">
                    <div class="w-12 h-12 rounded-xl bg-surface-container-low text-on-surface-variant flex items-center justify-center mx-auto mb-3">
                        <x-icon name="history_toggle_off" class="w-7 h-7" />
                    </div>
                    <h3 class="font-semibold text-sm text-on-surface">Aucune activité enregistrée</h3>
                    <p class="text-xs text-on-surface-variant mt-1 max-w-sm mx-auto">
                        Les futures modifications de paramètres, statuts de tuteurs ou données système apparaîtront automatiquement ici.
                    </p>
                    @if(request()->hasAny(['log_name', 'event', 'search']))
                        <a href="{{ route('admin.logs') }}" class="inline-flex items-center gap-1.5 mt-4 text-xs font-semibold text-primary hover:underline">
                            <x-icon name="clear_all" class="w-4 h-4" />
                            <span>Effacer les filtres</span>
                        </a>
                    @endif
                </div>
            @else
                <!-- Tableau des enregistrements -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-surface-container-low/50 text-on-surface-variant border-b border-outline-variant/60 uppercase tracking-wider font-semibold text-[10px]">
                            <tr>
                                <th scope="col" class="py-3 px-4">Date &amp; Heure</th>
                                <th scope="col" class="py-3 px-4">Auteur</th>
                                <th scope="col" class="py-3 px-4">Action</th>
                                <th scope="col" class="py-3 px-4">Entité / Cible</th>
                                <th scope="col" class="py-3 px-4">Détails des modifications</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/40">
                            @foreach($logs as $log)
                                @php
                                    $changes = $log->attribute_changes?->toArray() ?? $log->properties?->toArray() ?? [];
                                    $attributes = $changes['attributes'] ?? (!isset($changes['old']) ? $changes : []);
                                    $old = $changes['old'] ?? [];
                                    
                                    $eventColor = match($log->event) {
                                        'created' => 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 border-green-200',
                                        'updated' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300 border-blue-200',
                                        'deleted' => 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300 border-red-200',
                                        default => 'bg-surface-container text-on-surface-variant border-outline-variant',
                                    };

                                    $eventLabel = match($log->event) {
                                        'created' => 'Création',
                                        'updated' => 'Modification',
                                        'deleted' => 'Suppression',
                                        default => ucfirst($log->event ?? 'Action'),
                                    };

                                    $subjectType = class_basename($log->subject_type ?? 'Système');
                                @endphp
                                <tr class="hover:bg-surface-container-low/30 transition-colors" x-data="{ expanded: false }">
                                    
                                    <!-- Date & Heure -->
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <div class="font-medium text-on-surface">{{ $log->created_at->translatedFormat('d M Y, H:i:s') }}</div>
                                        <div class="text-[10px] text-on-surface-variant">{{ $log->created_at->diffForHumans() }}</div>
                                    </td>

                                    <!-- Auteur -->
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        @if($log->causer)
                                            <div class="flex items-center gap-2">
                                                <x-avatar :src="$log->causer->avatar_url" :name="$log->causer->name" size="xs" variant="primary" />
                                                <div class="min-w-0">
                                                    <div class="font-semibold text-on-surface truncate">{{ $log->causer->name }}</div>
                                                    <div class="text-[10px] text-on-surface-variant uppercase tracking-wider">{{ $log->causer->role }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="flex items-center gap-1.5 text-on-surface-variant">
                                                <x-icon name="smart_toy" class="w-4 h-4" />
                                                <span class="italic text-[11px]">Système automatique</span>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Action -->
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $eventColor }}">
                                            <span>{{ $eventLabel }}</span>
                                        </span>
                                        @if($log->log_name)
                                            <span class="block text-[10px] text-on-surface-variant font-mono mt-0.5">{{ $log->log_name }}</span>
                                        @endif
                                    </td>

                                    <!-- Entité / Sujet -->
                                    <td class="py-3 px-4 whitespace-nowrap">
                                        <div class="font-medium text-on-surface">{{ $subjectType }}</div>
                                        @if($log->subject_id)
                                            <div class="text-[10px] text-on-surface-variant font-mono">ID #{{ $log->subject_id }}</div>
                                        @endif
                                    </td>

                                    <!-- Détails / Modifications -->
                                    <td class="py-3 px-4">
                                        @if(!empty($attributes) || !empty($old))
                                            <div>
                                                <button type="button"
                                                        @click="expanded = !expanded"
                                                        class="inline-flex items-center gap-1 text-[11px] font-semibold text-primary hover:underline focus:outline-none">
                                                    <x-icon name="expand_more" class="w-3.5 h-3.5" x-text="expanded ? 'expand_less' : 'expand_more'" />
                                                    <span x-text="expanded ? 'Masquer détails' : 'Voir modifications ({{ count($attributes) }})'"></span>
                                                </button>

                                                <!-- Panneau déroulant de diff -->
                                                <div x-show="expanded" x-cloak class="mt-2 p-2.5 rounded-lg bg-surface-container-low border border-outline-variant/60 text-[11px] space-y-1.5 max-w-lg">
                                                    @foreach($attributes as $key => $newValue)
                                                        @php
                                                            $oldValue = $old[$key] ?? null;
                                                            $displayOld = is_bool($oldValue) ? ($oldValue ? 'true' : 'false') : (is_array($oldValue) ? json_encode($oldValue) : $oldValue);
                                                            $displayNew = is_bool($newValue) ? ($newValue ? 'true' : 'false') : (is_array($newValue) ? json_encode($newValue) : $newValue);
                                                        @endphp
                                                        <div class="flex flex-col sm:flex-row sm:items-baseline gap-1 font-mono text-[10px]">
                                                            <span class="font-semibold text-on-surface">{{ $key }}:</span>
                                                            @if($oldValue !== null)
                                                                <span class="text-error line-through">{{ $displayOld }}</span>
                                                                <span class="text-on-surface-variant">→</span>
                                                            @endif
                                                            <span class="text-green-600 font-semibold">{{ $displayNew }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-on-surface-variant italic text-[11px]">{{ $log->description ?? 'Aucun détail' }}</span>
                                        @endif
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($logs->hasPages())
                    <div class="p-4 border-t border-outline-variant/60 bg-surface-container-lowest">
                        {{ $logs->links() }}
                    </div>
                @endif
            @endif

        </div>

    </div>
</x-admin-layout>
