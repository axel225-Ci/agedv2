<x-parent-layout>
    <div class="space-y-6 w-full" x-data="directoryDirectory()">

        <!-- ========================================================================= -->
        <!-- EN-TÊTE DU CATALOGUE                                                      -->
        <!-- ========================================================================= -->
        <div class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="font-headline-lg text-headline-lg text-on-surface">Catalogue des Répétiteurs</h1>
                    <span class="inline-flex items-center gap-1 rounded-full bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 px-2.5 py-0.5 text-xs font-semibold text-tertiary">
                        <x-icon name="verified" class="w-3.5 h-3.5" aria-hidden="true" />
                        <span>100% Profils Vérifiés</span>
                    </span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Sélectionnez un enseignant qualifié pour réserver un forfait mensuel avec protection sous séquestre.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-medium text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-lg border border-outline-variant/60 self-start md:self-auto flex-shrink-0">
                <x-icon name="lock" class="w-4 h-4 text-primary" aria-hidden="true" />
                <span>Paiement après acceptation</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- BARRE DE RECHERCHE ET FILTRES RAPIDES                                    -->
        <!-- ========================================================================= -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 md:p-5 shadow-subtle">

            <form method="GET"
                  action="{{ route('parent.directory') }}"
                  @submit.prevent="applyFilters({ search: $refs.searchInput.value })"
                  class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                
                <!-- Recherche libre -->
                <div class="lg:col-span-4 relative">
                    <x-icon name="search" class="w-4.5 h-4.5 absolute left-3.5 top-1/2 -translate-y-1/2 text-outline" aria-hidden="true" />
                    <input type="text"
                           name="search"
                           x-ref="searchInput"
                           value="{{ request('search') }}"
                           placeholder="Rechercher par nom, matière, commune..."
                           class="w-full h-11 pl-10 pr-3.5 text-xs rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors" />
                </div>

                <!-- Matière (filtrage réactif @change) -->
                <div class="lg:col-span-2">
                    <select name="subject"
                            @change="applyFilters({ subject: $event.target.value })"
                            class="w-full h-11 px-3 text-xs rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors">
                        <option value="">Toutes les matières</option>
                        @foreach($subjects as $subj)
                            <option value="{{ $subj->nom }}" {{ request('subject') === $subj->nom ? 'selected' : '' }}>
                                {{ $subj->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Commune (filtrage réactif @change) -->
                <div class="lg:col-span-2">
                    <select name="commune"
                            @change="applyFilters({ commune: $event.target.value })"
                            class="w-full h-11 px-3 text-xs rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors">
                        <option value="">Toutes les communes</option>
                        @foreach(['Cocody', 'Yopougon', 'Plateau', 'Abobo', 'Marcory', 'Koumassi', 'Port-Bouët', 'Treichville', 'Bingerville', 'Songon', 'Attécoubé', 'Adjamé'] as $com)
                            <option value="{{ $com }}" {{ request('commune') === $com ? 'selected' : '' }}>
                                {{ $com }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Boutons Filtrer / Géoloc / Réinitialiser -->
                <div class="lg:col-span-4 flex items-center gap-2 flex-wrap">
                    <button type="submit"
                            class="flex-1 sm:flex-none h-11 inline-flex items-center justify-center gap-1.5 px-4 text-xs font-semibold text-on-primary bg-primary hover:bg-primary-700 active:bg-primary-700 rounded-lg shadow-subtle transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50">
                        <x-icon name="tune" class="w-4 h-4" />
                        <span>Filtrer</span>
                    </button>

                    <!-- 📍 Bouton "Me localiser / Autour de moi" avec Alpine.js locateMe() -->
                    <button type="button"
                            @click="locateMe()"
                            :disabled="geoLoading"
                            class="h-11 inline-flex items-center justify-center gap-1.5 px-4 text-xs font-semibold rounded-lg border transition-all duration-default focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:ring-offset-2 {{ $nearbyMode ? 'text-on-secondary bg-secondary border-secondary hover:bg-secondary-700' : 'text-secondary bg-secondary-50 border-secondary/30 hover:bg-secondary-100' }}"
                            aria-label="Trouver les tuteurs autour de ma position GPS">
                        <template x-if="geoLoading">
                            <x-icon name="sync" class="w-4 h-4 animate-spin" />
                        </template>
                        <template x-if="!geoLoading">
                            <x-icon name="my_location" class="w-4 h-4" />
                        </template>
                        <span x-text="geoLoading ? 'Localisation en cours...' : '{{ $nearbyMode ? '📍 Mode Proximité actif' : 'Autour de moi' }}'"></span>
                    </button>

                    @if(request()->hasAny(['search', 'subject', 'commune', 'lat', 'lng']))
                        <button type="button"
                                @click="resetFilters()"
                                class="h-11 px-3 inline-flex items-center justify-center text-xs font-medium text-on-surface-variant hover:text-error bg-surface-container-low hover:bg-error-container/20 rounded-lg border border-outline-variant transition-colors"
                                title="Réinitialiser tous les filtres">
                            <x-icon name="clear" class="w-4.5 h-4.5" />
                        </button>
                    @endif
                </div>

            </form>

            <!-- Message d'erreur géolocalisation -->
            <div x-show="geoError" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="mt-3 flex items-start gap-2 px-3 py-2.5 rounded-lg bg-error-50 border border-error/20 text-xs text-error">
                <x-icon name="warning" class="w-4 h-4 shrink-0 mt-0.5" aria-hidden="true" />
                <span x-text="geoError" class="flex-1"></span>
                <button type="button" @click="geoError = ''" class="hover:opacity-75 focus:outline-none" aria-label="Fermer l'alerte">
                    <x-icon name="close" class="w-3.5 h-3.5" />
                </button>
            </div>

            <!-- Bandeau mode proximité actif avec désactivation Alpine -->
            @if($nearbyMode)
                <div class="mt-3 flex items-center gap-2 px-3 py-2.5 rounded-lg bg-secondary-50 border border-secondary/20 text-xs text-secondary font-medium">
                    <x-icon name="near_me" class="w-4 h-4" aria-hidden="true" />
                    <span>Mode proximité activé — Tuteurs dans un rayon de <strong>10 km</strong> autour de votre position, triés par distance.</span>
                    <button type="button"
                            @click="disableNearby()"
                            class="ml-auto underline hover:text-secondary-700 font-semibold focus:outline-none focus:ring-1 focus:ring-secondary rounded px-1">
                        Désactiver
                    </button>
                </div>
            @endif
        </div>

        <!-- ========================================================================= -->
        <!-- GRILLE RESPONSIVE DES TUTEURS (1 COL MOBILE, 2 TABLETTE, 3 DESKTOP)       -->
        <!-- ========================================================================= -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch">
            @forelse($tutors as $tutor)
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle hover:shadow-elevated transition-all duration-300 flex flex-col justify-between overflow-hidden h-full">
                    
                    <!-- Contenu supérieur -->
                    <div class="p-5 space-y-4 flex-1 flex flex-col">
                        
                        <!-- En-tête Tuteur : Avatar, Nom, Badge Vérifié, Commune & Distance -->
                        <div class="flex items-start gap-3.5">
                            <div class="flex-shrink-0">
                                <x-avatar :src="$tutor->user->avatar_url ?? null" :name="$tutor->user->name ?? 'Tuteur'" size="lg" variant="primary" class="w-12 h-12 rounded-xl" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <h3 class="font-bold text-sm text-on-surface truncate">
                                        {{ $tutor->user->name ?? 'Professeur AGED' }}
                                    </h3>
                                    <x-icon name="verified" class="w-4 h-4 text-tertiary flex-shrink-0" title="Profil vérifié par AGED" aria-hidden="true" />
                                </div>

                                <div class="flex items-center gap-2 mt-1 flex-wrap">
                                    @if($tutor->commune)
                                        <div class="flex items-center gap-1 text-[11px] text-on-surface-variant font-medium">
                                            <x-icon name="location_on" class="w-3.5 h-3.5 text-outline" />
                                            <span class="truncate">{{ $tutor->commune }}</span>
                                        </div>
                                    @endif

                                    {{-- 📍 Badge stylisé de distance géospatiale --}}
                                    @if(isset($tutor->distance_km) && $tutor->distance_km !== null)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-secondary-50 dark:bg-secondary/15 border border-secondary/30 px-2.5 py-0.5 text-[11px] font-semibold text-secondary shadow-xs">
                                            <x-icon name="near_me" class="w-3.5 h-3.5" aria-hidden="true" />
                                            <span>📍 À {{ number_format($tutor->distance_km, 1, ',', ' ') }} km</span>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Diplôme & Expérience -->
                        <div class="flex flex-wrap items-center gap-2 text-[11px] text-on-surface-variant">
                            @if($tutor->experience)
                                <span class="inline-flex items-center gap-1 bg-surface-container-low px-2.5 py-1 rounded-md border border-outline-variant/60 font-medium">
                                    <x-icon name="work_history" class="w-3.5 h-3.5 text-primary" />
                                    <span>{{ $tutor->experience }} an{{ $tutor->experience > 1 ? 's' : '' }} d'exp.</span>
                                </span>
                            @endif

                            @if($tutor->diploma_path || $tutor->diplome)
                                <span class="inline-flex items-center gap-1 bg-surface-container-low px-2.5 py-1 rounded-md border border-outline-variant/60 font-medium truncate max-w-[180px]" title="Diplôme vérifié">
                                    <x-icon name="school" class="w-3.5 h-3.5 text-secondary" />
                                    <span class="truncate">Diplômé certifié</span>
                                </span>
                            @endif
                        </div>

                        <!-- Badges (Pills) des Matières enseignées -->
                        @if($tutor->subjects && $tutor->subjects->isNotEmpty())
                            <div class="space-y-1.5 pt-1">
                                <p class="text-[11px] font-semibold text-on-surface">Matières enseignées :</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($tutor->subjects as $subj)
                                        <x-badge variant="primary" size="sm">
                                            {{ $subj->nom }}
                                        </x-badge>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Bio courte -->
                        @if($tutor->bio)
                            <p class="text-xs text-on-surface-variant line-clamp-2 leading-relaxed mt-auto pt-2">
                                {{ $tutor->bio }}
                            </p>
                        @endif

                    </div>

                    <!-- Pied de carte : Tarif & Bouton d'action primaire -->
                    <div class="p-4 border-t border-outline-variant/60 bg-surface-container-low/30 flex items-center justify-between gap-3 mt-auto">
                        <div>
                            <p class="text-[10px] uppercase font-semibold tracking-wider text-on-surface-variant">Forfait Mensuel</p>
                            <p class="text-sm font-bold text-primary">
                                {{ number_format($tutor->tarif ?: 50000, 0, ',', ' ') }} FCFA<span class="text-xs font-normal text-on-surface-variant">/mois</span>
                            </p>
                        </div>

                        <a href="{{ route('parent.bookings.create', $tutor->id) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 text-xs font-semibold text-on-primary bg-primary hover:bg-primary-700 active:bg-primary-700 rounded-xl shadow-subtle hover:shadow transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2">
                            <x-icon name="send" class="w-4 h-4" aria-hidden="true" />
                            <span>Faire une demande</span>
                        </a>
                    </div>

                </div>
            @empty
                {{-- ============================================================= --}}
                {{-- ÉTAT VIDE QUAND AUCUN TUTEUR N'EST TROUVÉ                     --}}
                {{-- ============================================================= --}}
                <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-surface-container-lowest border border-outline-variant rounded-xl p-8 md:p-12 text-center shadow-subtle">
                    <div class="max-w-md mx-auto flex flex-col items-center justify-center space-y-3">
                        <div class="w-16 h-16 rounded-2xl bg-surface-container-low border border-outline-variant flex items-center justify-center text-outline shadow-subtle">
                            <x-icon :name="$nearbyMode ? 'location_off' : 'person_search'" class="w-8 h-8" aria-hidden="true" />
                        </div>
                        <div class="space-y-1">
                            <h3 class="font-headline-sm text-base font-bold text-on-surface">
                                @if($nearbyMode)
                                    Aucun tuteur à proximité
                                @else
                                    Aucun répétiteur trouvé
                                @endif
                            </h3>
                            <p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">
                                @if($nearbyMode)
                                    Aucun enseignant n'a été trouvé dans un rayon de 10 km autour de votre position. Essayez d'élargir votre recherche par commune ou de réinitialiser vos filtres.
                                @else
                                    Aucun enseignant ne correspond à vos critères actuels. Essayez d'élargir votre recherche ou de réinitialiser vos filtres.
                                @endif
                            </p>
                        </div>
                        @if(request()->hasAny(['search', 'subject', 'commune', 'lat', 'lng']))
                            <button type="button"
                                    @click="resetFilters()"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50">
                                <x-icon name="restart_alt" class="w-4 h-4" />
                                <span>Afficher tous les tuteurs</span>
                            </button>
                        @endif
                    </div>
                </div>
            @endforelse
        </div>

    </div>

    <!-- ========================================================================= -->
    <!-- COMPOSANT JAVASCRIPT / ALPINE.JS : directoryDirectory()                   -->
    <!-- ========================================================================= -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('directoryDirectory', () => ({
                geoLoading: false,
                geoError: '',

                /**
                 * Localise l'utilisateur via l'API Geolocation du navigateur.
                 */
                locateMe() {
                    if (!navigator.geolocation) {
                        this.geoError = 'La géolocalisation n\'est pas supportée par votre navigateur.';
                        return;
                    }

                    this.geoLoading = true;
                    this.geoError = '';

                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const lat = position.coords.latitude.toFixed(8);
                            const lng = position.coords.longitude.toFixed(8);
                            this.applyFilters({ lat, lng });
                        },
                        (error) => {
                            this.geoLoading = false;
                            if (error.code === error.PERMISSION_DENIED) {
                                this.geoError = 'Activez la géolocalisation dans les paramètres de votre navigateur pour utiliser cette fonctionnalité.';
                            } else if (error.code === error.POSITION_UNAVAILABLE) {
                                this.geoError = 'Position indisponible. Vérifiez que le GPS est activé sur votre appareil.';
                            } else if (error.code === error.TIMEOUT) {
                                this.geoError = 'Délai d\'attente dépassé lors de la recherche du signal GPS. Veuillez réessayer.';
                            } else {
                                this.geoError = 'Impossible de récupérer votre position. Veuillez réessayer.';
                            }
                        },
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
                    );
                },

                /**
                 * Met à jour les paramètres de recherche dans l'URL de manière sécurisée (CWE-601).
                 * Modifie exclusivement `window.location.search` en préservant les paramètres existants.
                 *
                 * @param {Object} paramsList Paires clé-valeur à mettre à jour ou supprimer
                 */
                applyFilters(paramsList = {}) {
                    const params = new URLSearchParams(window.location.search);

                    for (const [key, value] of Object.entries(paramsList)) {
                        if (value === null || value === undefined || value === '') {
                            params.delete(key);
                        } else {
                            params.set(key, value);
                        }
                    }

                    const queryString = params.toString();
                    window.location.search = queryString ? '?' + queryString : '';
                },

                /**
                 * Désactive le mode proximité en supprimant les coordonnées lat/lng.
                 */
                disableNearby() {
                    this.applyFilters({ lat: null, lng: null });
                },

                /**
                 * Réinitialise l'ensemble des filtres de recherche.
                 */
                resetFilters() {
                    window.location.search = '';
                }
            }));
        });
    </script>
</x-parent-layout>
