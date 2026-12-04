@php
    // Récupération des tuteurs réels ou fallback réaliste
    if (isset($tutors) && $tutors instanceof \Illuminate\Support\Collection && $tutors->isNotEmpty()) {
        $mappedTutors = $tutors->map(function($t) {
            return [
                'id' => $t->id,
                'name' => $t->user?->name ?? 'Tuteur Certifié',
                'avatar' => $t->avatar_path ? asset('storage/' . $t->avatar_path) : null,
                'gender' => 'Tous',
                'badge' => 'Certifié AGED',
                'subjects' => $t->subjects->pluck('nom')->toArray() ?: ['Matières générales'],
                'levels' => is_array($t->niveaux) ? $t->niveaux : ['Collège', 'Lycée'],
                'city' => 'Abidjan',
                'commune' => $t->commune ?? 'Cocody',
                'rating' => (float)($t->note ?? 4.9),
                'reviews_count' => 24,
                'students_count' => 15,
                'experience' => (int)($t->experience ?? 5),
                'monthly_rate' => (int)($t->tarif ? $t->tarif : 50000),
                'bio' => $t->bio ?? "Enseignant passionné avec une solide expérience dans l'accompagnement pédagogique à domicile.",
                'availability' => 'Semaine & Week-end',
                'modes' => ['À domicile'],
            ];
        })->toArray();
    } else {
        $mappedTutors = is_array($tutors ?? null) ? $tutors : [];
    }

    if (empty($mappedTutors)) {
        $mappedTutors = [
            [
                'id' => 1,
                'name' => 'Kouassi Jean',
                'avatar' => 'https://images.unsplash.com/photo-1531384441138-2736e62e0919?auto=format&fit=crop&q=80&w=256',
                'gender' => 'Homme',
                'badge' => 'Certifié AGED',
                'subjects' => ['Mathématiques', 'Physique-Chimie'],
                'levels' => ['Collège', 'Lycée'],
                'city' => 'Abidjan',
                'commune' => 'Cocody',
                'rating' => 4.9,
                'reviews_count' => 32,
                'students_count' => 45,
                'experience' => 6,
                'monthly_rate' => 60000,
                'bio' => 'Professeur certifié avec 6 ans d\'expérience dans l\'enseignement secondaire. Méthode pédagogique active axée sur la rigueur et la confiance.',
                'availability' => 'Semaine & Week-end',
                'modes' => ['À domicile'],
            ],
            [
                'id' => 2,
                'name' => 'Konan Marie',
                'avatar' => 'https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&q=80&w=256',
                'gender' => 'Femme',
                'badge' => 'Certifié AGED',
                'subjects' => ['Français', 'Philosophie', 'Littérature'],
                'levels' => ['Collège', 'Lycée', 'Terminale'],
                'city' => 'Abidjan',
                'commune' => 'Marcory',
                'rating' => 5.0,
                'reviews_count' => 18,
                'students_count' => 28,
                'experience' => 5,
                'monthly_rate' => 50000,
                'bio' => 'Diplômée en Lettres Modernes, spécialiste de la préparation méthodologique au BAC et BEPC avec un accompagnement individualisé.',
                'availability' => 'Soirée & Week-end',
                'modes' => ['À domicile'],
            ],
            [
                'id' => 3,
                'name' => 'Yao Hermann',
                'avatar' => 'https://images.unsplash.com/photo-1522529599102-193c0d76b5b6?auto=format&fit=crop&q=80&w=256',
                'gender' => 'Homme',
                'badge' => 'Certifié AGED',
                'subjects' => ['Anglais', 'SVT'],
                'levels' => ['Primaire', 'Collège'],
                'city' => 'Abidjan',
                'commune' => 'Yopougon',
                'rating' => 4.8,
                'reviews_count' => 27,
                'students_count' => 34,
                'experience' => 4,
                'monthly_rate' => 45000,
                'bio' => 'Tuteur bilingue passionné. J\'aide les élèves à progresser rapidement en anglais et à maîtriser les concepts clés de SVT.',
                'availability' => 'Mercredi & Samedi',
                'modes' => ['À domicile'],
            ],
            [
                'id' => 4,
                'name' => 'Diallo Fatou',
                'avatar' => 'https://images.unsplash.com/photo-1589156280159-27698a70f29e?auto=format&fit=crop&q=80&w=256',
                'gender' => 'Femme',
                'badge' => 'Certifié AGED',
                'subjects' => ['SVT', 'Chimie', 'Biologie'],
                'levels' => ['Lycée (Séries C, D)'],
                'city' => 'Abidjan',
                'commune' => 'Angré',
                'rating' => 4.9,
                'reviews_count' => 19,
                'students_count' => 22,
                'experience' => 5,
                'monthly_rate' => 50000,
                'bio' => 'Master en Biochimie, formatrice certifiée AGED. Pédagogie structurée pour consolider les bases scientifiques et réussir les examens.',
                'availability' => 'Semaine (soirée)',
                'modes' => ['À domicile'],
            ],
        ];
    }
    $tutors = $mappedTutors;

    $subjectsList = ['Toutes les matières', 'Mathématiques', 'Physique-Chimie', 'Français', 'Anglais', 'SVT', 'Histoire-Géographie', 'Philosophie', 'Économie', 'Chimie'];
    $citiesList = ['Toutes les villes', 'Abidjan', 'Bouaké', 'Yamoussoukro', 'San-Pédro', 'Korhogo', 'Daloa'];
    $communesList = ['Toutes les communes', 'Cocody', 'Marcory', 'Yopougon', 'Plateau', 'Angré', 'Riviera', 'Koumassi', 'Port-Bouët', 'Abobo'];
@endphp

<x-app-layout>
    {{-- ======================================================== --}}
    {{-- Racine Alpine.js — état partagé Sidebar + Drawer Mobile  --}}
    {{-- ======================================================== --}}
    <div
        x-data="{
            openFilters: false,
            selectedSubject: '',
            selectedLevels: [],
            selectedCity: '',
            selectedCommune: '',
            selectedGender: 'all',
            maxPrice: 100000,
            selectedExperience: 'all',
            selectedRating: 'all',
            availabilities: [],
            sortBy: 'recommended',
            isFiltering: false,
            filterTimeout: null,

            get activeCount() {
                let n = 0;
                if (this.selectedSubject) n++;
                if (this.selectedLevels.length > 0) n++;
                if (this.selectedCity) n++;
                if (this.selectedCommune) n++;
                if (this.selectedGender !== 'all') n++;
                if (this.maxPrice !== 100000) n++;
                if (this.selectedExperience !== 'all') n++;
                if (this.selectedRating !== 'all') n++;
                if (this.availabilities.length > 0) n++;
                return n;
            },

            triggerFilterFeedback() {
                this.isFiltering = true;
                clearTimeout(this.filterTimeout);
                this.filterTimeout = setTimeout(() => {
                    this.isFiltering = false;
                }, 200);
            },

            init() {
                ['selectedSubject', 'selectedLevels', 'selectedCity', 'selectedCommune', 'selectedGender', 'maxPrice', 'selectedExperience', 'selectedRating', 'availabilities', 'sortBy'].forEach(prop => {
                    this.$watch(prop, () => this.triggerFilterFeedback());
                });
            },

            resetFilters() {
                this.selectedSubject    = '';
                this.selectedLevels     = [];
                this.selectedCity       = '';
                this.selectedCommune    = '';
                this.selectedGender     = 'all';
                this.maxPrice           = 100000;
                this.selectedExperience = 'all';
                this.selectedRating     = 'all';
                this.availabilities     = [];
                this.sortBy             = 'recommended';
                this.triggerFilterFeedback();
            }
        }"
        class="min-h-screen bg-background text-on-background overflow-x-hidden"
    >
        {{-- ============================================================ --}}
        {{-- EN-TÊTE DE LA PAGE DE RECHERCHE                              --}}
        {{-- ============================================================ --}}
        <header class="border-b border-outline-variant/60 bg-surface-container-lowest py-md lg:py-lg"
                x-data="{ shown: false }"
                x-intersect="shown = true"
                x-intersect:leave="shown = false">
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                 class="transform transition-all duration-1000 ease-in-out max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-sm">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/10 px-sm py-xs text-primary font-label-sm text-label-sm mb-2">
                            <x-icon name="search" class="w-4 h-4" aria-hidden="true" />
                            <span>Annuaire des répétiteurs qualifiés</span>
                        </div>
                        <h1 class="font-headline-lg-mobile lg:font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface">
                            Trouvez votre tuteur idéal en Côte d'Ivoire
                        </h1>
                        <p class="mt-1 font-body-md text-body-md text-on-surface-variant max-w-2xl">
                            Parcourez des profils vérifiés et réservez des cours particuliers adaptés aux besoins de votre enfant.
                        </p>
                    </div>

                    {{-- ============================================================ --}}
                    {{-- BOUTON MOBILE "Filtrer" — visible uniquement sur < lg       --}}
                    {{-- ============================================================ --}}
                    <div class="flex items-center gap-sm lg:hidden pt-2">
                        <button
                            type="button"
                            id="mobile-filter-trigger"
                            @click="openFilters = true"
                            class="relative inline-flex items-center justify-center gap-2 w-full sm:w-auto px-md py-sm rounded-xl bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary shadow-subtle hover:shadow-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 transition-all duration-default"
                            :aria-expanded="openFilters.toString()"
                            aria-controls="mobile-filter-drawer"
                        >
                            <x-icon name="tune" class="w-5 h-5" aria-hidden="true" />
                            <span>Filtrer les résultats</span>
                            {{-- Badge compteur de filtres actifs --}}
                            <span
                                x-show="activeCount > 0"
                                x-text="activeCount"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-50"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-50"
                                class="absolute -top-2 -right-2 inline-flex items-center justify-center min-w-5 h-5 px-1 text-xs font-bold bg-secondary text-on-primary rounded-full shadow-default"
                                x-cloak
                                aria-live="polite"
                                :aria-label="activeCount + ' filtre(s) actif(s)'"
                            ></span>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        {{-- ============================================================ --}}
        {{-- CONTENU PRINCIPAL                                            --}}
        {{-- ============================================================ --}}
        <main class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop py-md lg:py-lg">
            @if(empty($tutors))
                {{-- ---- État Vide (Empty State) ---- --}}
                <section class="max-w-3xl mx-auto my-lg" aria-labelledby="empty-state-title"
                         x-data="{ shown: false }"
                         x-intersect="shown = true"
                         x-intersect:leave="shown = false">
                    <x-card variant="lowest" shadow="subtle"
                            :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                            class="transform transition-all duration-1000 ease-in-out p-lg lg:p-xl text-center border border-outline-variant">
                        <div class="flex flex-col items-center justify-center">
                            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-primary/10 text-primary border border-primary/20 mb-md">
                                <x-icon name="search_off" class="w-10 h-10" aria-hidden="true" />
                            </div>

                            <h2 id="empty-state-title" class="font-headline-md text-headline-md text-on-surface mb-2">
                                Aucun tuteur publié pour le moment
                            </h2>

                            <p class="font-body-md text-body-md text-on-surface-variant max-w-lg mb-lg">
                                La base actuelle ne contient pas encore de profils validés correspondant à vos critères de recherche. Vous pouvez modifier vos filtres ou rejoindre la plateforme en tant que tuteur.
                            </p>

                            <div class="flex flex-col sm:flex-row items-center gap-sm">
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary-container px-md py-sm font-label-md text-label-md text-on-primary shadow-subtle hover:bg-primary hover:-translate-y-0.5 hover:shadow-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 transition-all duration-default w-full sm:w-auto"
                                >
                                    <x-icon name="school" class="w-5 h-5" aria-hidden="true" />
                                    <span>Devenir tuteur</span>
                                </a>

                                <button
                                    type="button"
                                    @click="resetFilters()"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-outline-variant bg-surface-container-low px-md py-sm font-label-md text-label-md text-on-surface hover:bg-surface-container hover:border-outline hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 transition-transform duration-200 hover:-translate-x-1 w-full sm:w-auto"
                                >
                                    <x-icon name="restart_alt" class="w-5 h-5" aria-hidden="true" />
                                    <span>Réinitialiser les filtres</span>
                                </button>
                            </div>
                        </div>
                    </x-card>
                </section>
            @else
                {{-- ============================================================ --}}
                {{-- GRILLE PRINCIPALE : 1/4 Sidebar gauche + 3/4 Résultats       --}}
                {{-- Breakpoint lg: (1024px) — Mobile-First                       --}}
                {{-- ============================================================ --}}
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-gutter items-start">

                    {{-- ======================================================== --}}
                    {{-- COLONNE GAUCHE (lg:col-span-1) : Sidebar des Filtres     --}}
                    {{-- Fade-in Left : -translate-x-12 -> translate-x-0          --}}
                    {{-- ======================================================== --}}
                    <aside
                        class="opacity-0 animate-fade-in-right hidden lg:block lg:col-span-1 sticky top-24"
                        aria-label="Filtres de recherche pour répétiteurs"
                    >
                        <div class="bg-surface-container-lowest rounded-2xl shadow-subtle border border-outline-variant overflow-hidden">
                                {{-- En-tête Sidebar --}}
                            <div class="flex items-center justify-between px-md pt-md pb-sm border-b border-outline-variant/60 bg-surface-container-low/50">
                                <div class="flex items-center gap-2">
                                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10">
                                        <x-icon name="filter_list" class="w-4.5 h-4.5 text-primary" aria-hidden="true" />
                                    </div>
                                    <h2 class="font-headline-sm text-headline-sm text-on-surface">Filtres</h2>
                                </div>
                                <div class="flex items-center gap-2">
                                    {{-- Badge nombre de filtres actifs --}}
                                    <span
                                        x-show="activeCount > 0"
                                        x-text="activeCount + ' actif' + (activeCount > 1 ? 's' : '')"
                                        x-transition:enter="transition ease-out duration-200"
                                        x-transition:enter-start="opacity-0 scale-75"
                                        x-transition:enter-end="opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-150"
                                        x-transition:leave-start="opacity-100 scale-100"
                                        x-transition:leave-end="opacity-0 scale-75"
                                        class="inline-flex items-center px-2 py-0.5 rounded-full bg-primary/10 text-primary font-label-sm text-label-sm"
                                        x-cloak
                                        aria-live="polite"
                                    ></span>
                                    <button
                                        type="button"
                                        @click="resetFilters()"
                                        class="font-label-sm text-label-sm text-primary hover:text-blue-700 hover:underline focus:outline-none focus:ring-2 focus:ring-primary/30 rounded px-1 transition-transform duration-200 hover:-translate-x-1 inline-block"
                                    >
                                        Réinitialiser
                                    </button>
                                </div>
                            </div>

                            {{-- Corps du Formulaire avec sections délimitées --}}
                            <form @submit.prevent class="divide-y divide-outline-variant/40">

                                {{-- ---- Section 1 : Matière ---- --}}
                                <div class="px-md py-sm space-y-2">
                                    <label for="desktop_subject" class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                        <x-icon name="menu_book" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                        Matière
                                    </label>
                                    <div class="relative">
                                        <select
                                            id="desktop_subject"
                                            name="subject"
                                            x-model="selectedSubject"
                                            class="w-full appearance-none rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 transition-all duration-default pr-8"
                                        >
                                            @foreach($subjectsList as $sub)
                                                <option value="{{ $sub === 'Toutes les matières' ? '' : $sub }}">{{ $sub }}</option>
                                            @endforeach
                                        </select>
                                        <x-icon name="expand_more" class="w-4 h-4 pointer-events-none absolute inset-y-0 right-2 flex items-center text-on-surface-variant" aria-hidden="true" />
                                    </div>
                                </div>

                                {{-- ---- Section 2 : Niveau Scolaire (Pill-buttons) ---- --}}
                                <div class="px-md py-sm space-y-2">
                                    <p class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                        <x-icon name="school" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                        Niveau scolaire
                                    </p>
                                    <div class="flex flex-wrap gap-2" role="group" aria-label="Sélection du niveau scolaire">
                                        @foreach(['Primaire' => 'child_care', 'Collège' => 'import_contacts', 'Lycée' => 'local_library', 'Supérieur' => 'account_balance'] as $level => $icon)
                                            <label
                                                class="inline-flex items-center gap-1.5 cursor-pointer select-none rounded-lg border px-sm py-1 text-sm font-medium transition-all duration-200 active:scale-95"
                                                :class="selectedLevels.includes('{{ $level }}')
                                                    ? 'border-primary bg-primary/10 text-primary shadow-subtle'
                                                    : 'border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:bg-surface-container-low hover:text-on-surface'"
                                            >
                                                <input
                                                    type="checkbox"
                                                    value="{{ $level }}"
                                                    x-model="selectedLevels"
                                                    class="sr-only"
                                                    aria-label="{{ $level }}"
                                                >
                                                <x-icon :name="$icon" class="w-3.5 h-3.5" aria-hidden="true" />
                                                <span>{{ $level }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- ---- Section 3 : Localisation ---- --}}
                                <div class="px-md py-sm space-y-2">
                                    <p class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                        <x-icon name="location_on" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                        Localisation
                                    </p>
                                    <div class="space-y-2">
                                        <div class="relative">
                                            <label for="desktop_city" class="sr-only">Ville</label>
                                            <select
                                                id="desktop_city"
                                                name="city"
                                                x-model="selectedCity"
                                                class="w-full appearance-none rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 transition-all duration-default pr-8"
                                            >
                                                @foreach($citiesList as $city)
                                                    <option value="{{ $city === 'Toutes les villes' ? '' : $city }}">{{ $city }}</option>
                                                @endforeach
                                            </select>
                                            <x-icon name="expand_more" class="w-4 h-4 pointer-events-none absolute inset-y-0 right-2 flex items-center text-on-surface-variant" aria-hidden="true" />
                                        </div>
                                        <div class="relative">
                                            <label for="desktop_commune" class="sr-only">Commune / Quartier</label>
                                            <select
                                                id="desktop_commune"
                                                name="commune"
                                                x-model="selectedCommune"
                                                class="w-full appearance-none rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 transition-all duration-default pr-8"
                                            >
                                                @foreach($communesList as $commune)
                                                    <option value="{{ $commune === 'Toutes les communes' ? '' : $commune }}">{{ $commune }}</option>
                                                @endforeach
                                            </select>
                                            <x-icon name="expand_more" class="w-4 h-4 pointer-events-none absolute inset-y-0 right-2 flex items-center text-on-surface-variant" aria-hidden="true" />
                                        </div>
                                    </div>
                                </div>

                                {{-- ---- Section 4 : Sexe (Pill-radios stylisés) ---- --}}
                                <div class="px-md py-sm space-y-2">
                                    <p class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                        <x-icon name="person" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                        Sexe du tuteur
                                    </p>
                                    <div class="grid grid-cols-3 gap-2" role="radiogroup" aria-label="Sexe du tuteur">
                                        @foreach(['all' => 'Tous', 'Homme' => 'Homme', 'Femme' => 'Femme'] as $val => $label)
                                            <label
                                                class="flex items-center justify-center cursor-pointer rounded-xl border py-2 text-sm font-medium transition-all duration-200 active:scale-95"
                                                :class="selectedGender === '{{ $val }}'
                                                    ? 'border-primary bg-primary/10 text-primary shadow-subtle'
                                                    : 'border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:bg-surface-container-low hover:text-on-surface'"
                                            >
                                                <input
                                                    type="radio"
                                                    name="desktop_gender"
                                                    value="{{ $val }}"
                                                    x-model="selectedGender"
                                                    class="sr-only"
                                                    aria-label="{{ $label }}"
                                                >
                                                <span>{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- ---- Section 5 : Disponibilité (Pill-checkboxes) ---- --}}
                                <div class="px-md py-sm space-y-2">
                                    <p class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                        <x-icon name="calendar_today" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                        Disponibilité
                                    </p>
                                    <div class="flex flex-wrap gap-2" role="group" aria-label="Disponibilité du tuteur">
                                        @foreach(['Semaine' => 'work', 'Week-end' => 'weekend', 'Soirée' => 'nights_stay'] as $slot => $icon)
                                            <label
                                                class="inline-flex items-center gap-1.5 cursor-pointer select-none rounded-lg border px-sm py-1 text-sm font-medium transition-all duration-200 active:scale-95"
                                                :class="availabilities.includes('{{ $slot }}')
                                                    ? 'border-tertiary bg-tertiary/10 text-tertiary-700 shadow-subtle'
                                                    : 'border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:border-tertiary hover:bg-surface-container-low hover:text-on-surface'"
                                            >
                                                <input
                                                    type="checkbox"
                                                    value="{{ $slot }}"
                                                    x-model="availabilities"
                                                    class="sr-only"
                                                    aria-label="{{ $slot }}"
                                                >
                                                <x-icon :name="$icon" class="w-3.5 h-3.5" aria-hidden="true" />
                                                <span>{{ $slot }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- ---- Section 6 : Tarif Mensuel Maximum (Range Slider) ---- --}}
                                <div class="px-md py-sm space-y-3">
                                    <div class="flex items-center justify-between">
                                        <p class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                            <x-icon name="payments" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                            Tarif mensuel max
                                        </p>
                                        <span
                                            class="inline-flex items-center px-2 py-0.5 rounded-lg bg-primary/10 font-label-sm text-label-sm font-semibold text-primary"
                                            x-text="Number(maxPrice).toLocaleString('fr-FR') + ' F/mois'"
                                        >
                                            100 000 F/mois
                                        </span>
                                    </div>
                                    <input
                                        id="desktop_price_range"
                                        type="range"
                                        min="25000"
                                        max="150000"
                                        step="5000"
                                        x-model="maxPrice"
                                        class="w-full h-2 rounded-full cursor-pointer accent-primary bg-surface-container"
                                        aria-label="Tarif mensuel maximum en FCFA"
                                        aria-valuemin="25000"
                                        aria-valuemax="150000"
                                        :aria-valuenow="maxPrice"
                                        :aria-valuetext="Number(maxPrice).toLocaleString('fr-FR') + ' FCFA/mois'"
                                    >
                                    <div class="flex justify-between text-[11px] text-on-surface-variant">
                                        <span>25 000 F</span>
                                        <span>75 000 F</span>
                                        <span>150 000 F</span>
                                    </div>
                                </div>

                                {{-- ---- Section 7 : Expérience ---- --}}
                                <div class="px-md py-sm space-y-2">
                                    <label for="desktop_experience" class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                        <x-icon name="work_history" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                        Expérience minimale
                                    </label>
                                    <div class="relative">
                                        <select
                                            id="desktop_experience"
                                            name="experience"
                                            x-model="selectedExperience"
                                            class="w-full appearance-none rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 transition-all duration-default pr-8"
                                        >
                                            <option value="all">Toutes les expériences</option>
                                            <option value="1">1 an et plus</option>
                                            <option value="3">3 ans et plus</option>
                                            <option value="5">5 ans et plus</option>
                                        </select>
                                        <x-icon name="expand_more" class="w-4 h-4 pointer-events-none absolute inset-y-0 right-2 flex items-center text-on-surface-variant" aria-hidden="true" />
                                    </div>
                                </div>

                                {{-- ---- Section 8 : Note Minimale ---- --}}
                                <div class="px-md py-sm space-y-2">
                                    <label for="desktop_rating" class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                        <x-icon name="star" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                        Note minimale
                                    </label>
                                    <div class="relative">
                                        <select
                                            id="desktop_rating"
                                            name="rating"
                                            x-model="selectedRating"
                                            class="w-full appearance-none rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 transition-all duration-default pr-8"
                                        >
                                            <option value="all">Toutes les notes</option>
                                            <option value="4.5">★ 4.5 et plus</option>
                                            <option value="4.8">★ 4.8 et plus</option>
                                            <option value="5.0">★ 5.0 (Excellence)</option>
                                        </select>
                                        <x-icon name="expand_more" class="w-4 h-4 pointer-events-none absolute inset-y-0 right-2 flex items-center text-on-surface-variant" aria-hidden="true" />
                                    </div>
                                </div>

                                {{-- ---- Boutons d'action Sidebar ---- --}}
                                <div class="px-md py-sm space-y-2 bg-surface-container-low/40">
                                    <button
                                        type="button"
                                        class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-primary-container px-md py-sm font-label-md text-label-md text-on-primary shadow-subtle hover:bg-primary hover:-translate-y-0.5 hover:shadow-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 transition-all duration-default"
                                    >
                                        <x-icon name="check_circle" class="w-4.5 h-4.5" aria-hidden="true" />
                                        <span>Appliquer les filtres</span>
                                        <span
                                            x-show="activeCount > 0"
                                            x-text="'(' + activeCount + ')'"
                                            class="font-label-sm text-[11px] opacity-80"
                                            x-cloak
                                        ></span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="resetFilters()"
                                        class="w-full inline-flex items-center justify-center gap-1.5 text-center font-label-sm text-label-sm text-on-surface-variant hover:text-blue-700 hover:underline transition-transform duration-200 hover:-translate-x-1 py-1.5 focus:outline-none focus:ring-2 focus:ring-primary/30 rounded"
                                    >
                                        <x-icon name="restart_alt" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <span>Réinitialiser tous les critères</span>
                                    </button>
                                </div>

                            </form>
                        </div>
                    </aside>

                    {{-- ======================================================== --}}
                    {{-- COLONNE DROITE (lg:col-span-3) : Grille de Résultats     --}}
                    {{-- Affichage instantané sans scroll-delay                   --}}
                    {{-- ======================================================== --}}
                    <section
                        class="lg:col-span-3 space-y-md"
                        aria-labelledby="tutors-results-title"
                    >
                        {{-- Barre d'outils : Compteur & Tri --}}
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-sm bg-surface-container-lowest border border-outline-variant rounded-2xl px-md py-sm shadow-subtle">
                            <div class="flex items-center gap-2">
                                <h2 id="tutors-results-title" class="font-headline-sm text-headline-sm text-on-surface">
                                    {{ count($tutors) }} répétiteur(s) disponible(s)
                                </h2>
                                <x-badge variant="primary" size="sm">Vérifiés</x-badge>
                            </div>

                            <div class="flex items-center gap-2" x-data="{ sortDropdownOpen: false }" @click.outside="sortDropdownOpen = false">
                                <span class="font-label-sm text-label-sm text-on-surface-variant whitespace-nowrap">
                                    Trier par :
                                </span>
                                <div class="relative">
                                    <button
                                        type="button"
                                        @click="sortDropdownOpen = !sortDropdownOpen"
                                        class="inline-flex items-center justify-between gap-2 rounded-xl border border-outline-variant bg-surface-container-low pl-3 pr-2.5 py-1.5 text-xs font-medium text-on-surface hover:bg-surface-container hover:border-primary/40 focus:border-primary focus:ring-2 focus:ring-primary/30 transition-all duration-200"
                                        aria-haspopup="listbox"
                                        :aria-expanded="sortDropdownOpen.toString()"
                                    >
                                        <span x-text="{
                                            'recommended': 'Recommandés',
                                            'rating_desc': 'Meilleures notes',
                                            'price_asc': 'Tarif : croissant',
                                            'price_desc': 'Tarif : décroissant',
                                            'experience_desc': 'Expérience'
                                        }[sortBy] || 'Recommandés'"></span>
                                        <x-icon name="expand_more" class="w-4 h-4 text-on-surface-variant transition-transform duration-200" x-bind:class="{ 'rotate-180': sortDropdownOpen }" aria-hidden="true" />
                                    </button>

                                    <div
                                        x-show="sortDropdownOpen"
                                        x-cloak
                                        x-transition:enter="transition ease-out duration-100"
                                        x-transition:enter-start="transform opacity-0 scale-95"
                                        x-transition:enter-end="transform opacity-100 scale-100"
                                        x-transition:leave="transition ease-in duration-75"
                                        x-transition:leave-start="transform opacity-100 scale-100"
                                        x-transition:leave-end="transform opacity-0 scale-95"
                                        class="absolute right-0 z-30 mt-1 w-44 rounded-xl border border-outline-variant bg-surface-container-lowest p-1 shadow-elevated focus:outline-none"
                                        role="listbox"
                                    >
                                        @foreach([
                                            'recommended' => 'Recommandés',
                                            'rating_desc' => 'Meilleures notes',
                                            'price_asc' => 'Tarif : croissant',
                                            'price_desc' => 'Tarif : décroissant',
                                            'experience_desc' => 'Expérience'
                                        ] as $val => $label)
                                            <button
                                                type="button"
                                                @click="sortBy = '{{ $val }}'; sortDropdownOpen = false"
                                                class="w-full text-left px-3 py-2 rounded-lg text-xs font-medium transition-colors duration-150 flex items-center justify-between"
                                                :class="sortBy === '{{ $val }}' ? 'bg-primary/10 text-primary font-semibold' : 'text-on-surface hover:bg-surface-container-low'"
                                                role="option"
                                                :aria-selected="(sortBy === '{{ $val }}').toString()"
                                            >
                                                <span>{{ $label }}</span>
                                                <x-icon name="check" class="w-3.5 h-3.5 text-primary" x-show="sortBy === '{{ $val }}'" aria-hidden="true" />
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- ---- Grille des Cartes Tuteurs (Composant Unifié AGED) ---- --}}
                        <div
                            class="grid grid-cols-1 sm:grid-cols-2 gap-6 transition-opacity duration-200"
                            :class="isFiltering ? 'opacity-40 pointer-events-none' : 'opacity-100'"
                        >
                            @forelse($tutors as $tutor)
                                <x-tutor-card
                                    class="opacity-0 animate-fade-in-up"
                                    style="animation-delay: {{ $loop->index * 100 }}ms;"
                                    :id="$tutor['id']"
                                    :name="$tutor['name']"
                                    :imageUrl="$tutor['avatar']"
                                    :subjects="$tutor['subjects']"
                                    :level="implode(', ', $tutor['levels'])"
                                    :commune="$tutor['commune']"
                                    :location="$tutor['city'] . ', ' . $tutor['commune']"
                                    :rate="number_format($tutor['monthly_rate'] ?? $tutor['hourly_rate'] ?? 50000, 0, ',', ' ') . ' FCFA/mois'"
                                    :rating="$tutor['rating']"
                                    :reviewsCount="$tutor['reviews_count']"
                                />
                            @empty
                                <div class="col-span-full">
                                    <x-empty-state
                                        icon="person_search"
                                        title="Aucun répétiteur trouvé"
                                        description="Aucun enseignant ne correspond actuellement à l'ensemble de vos critères. Essayez d'élargir votre recherche."
                                        actionUrl="{{ route('tutors.index') }}"
                                        actionLabel="Réinitialiser les filtres"
                                        actionIcon="restart_alt"
                                    />
                                </div>
                            @endforelse
                        </div>
                    </section>
                </div>
            @endif
        </main>

        {{-- ============================================================ --}}
        {{-- TIROIR LATÉRAL MOBILE (DRAWER) — visible uniquement < lg    --}}
        {{-- Transition slide-in depuis la droite avec backdrop flou      --}}
        {{-- ============================================================ --}}
        <div
            id="mobile-filter-drawer"
            x-show="openFilters"
            x-cloak
            class="relative z-50 lg:hidden"
            aria-labelledby="mobile-filters-drawer-title"
            role="dialog"
            aria-modal="true"
            @keydown.escape.window="openFilters = false"
        >
            {{-- Backdrop sombre avec flou --}}
            <div
                x-show="openFilters"
                x-cloak
                x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-on-surface/40 backdrop-blur-sm"
                @click="openFilters = false"
                aria-hidden="true"
            ></div>

            {{-- Panneau Glissant depuis la droite --}}
            <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
                <div
                    x-show="openFilters"
                    x-cloak
                    x-transition:enter="transform transition ease-in-out duration-300"
                    x-transition:enter-start="translate-x-full"
                    x-transition:enter-end="translate-x-0"
                    x-transition:leave="transform transition ease-in-out duration-300"
                    x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="translate-x-full"
                    class="w-screen max-w-sm bg-surface-container-lowest flex flex-col shadow-floating"
                >
                    {{-- Header du Tiroir --}}
                    <div class="px-md py-sm border-b border-outline-variant flex items-center justify-between bg-surface-container-low/70">
                        <div class="flex items-center gap-2">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary/10">
                                <x-icon name="tune" class="w-4.5 h-4.5 text-primary" aria-hidden="true" />
                            </div>
                            <div>
                                <h2 id="mobile-filters-drawer-title" class="font-headline-sm text-headline-sm text-on-surface leading-tight">
                                    Filtres
                                </h2>
                                <p
                                    x-show="activeCount > 0"
                                    x-text="activeCount + ' filtre' + (activeCount > 1 ? 's' : '') + ' actif' + (activeCount > 1 ? 's' : '')"
                                    class="font-label-sm text-label-sm text-primary"
                                    x-cloak
                                    aria-live="polite"
                                ></p>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="openFilters = false"
                            class="p-2 rounded-xl text-on-surface-variant hover:text-on-surface hover:bg-surface-container focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all duration-default"
                            aria-label="Fermer les filtres"
                        >
                            <x-icon name="close" class="w-6 h-6" aria-hidden="true" />
                        </button>
                    </div>

                    {{-- Formulaire défilant du Tiroir Mobile --}}
                    <div class="flex-1 overflow-y-auto divide-y divide-outline-variant/40">

                        {{-- 1. Matière --}}
                        <div class="px-md py-sm space-y-2">
                            <label for="mobile_subject" class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                <x-icon name="menu_book" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                Matière
                            </label>
                            <div class="relative">
                                <select
                                    id="mobile_subject"
                                    name="subject"
                                    x-model="selectedSubject"
                                    class="w-full appearance-none rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 transition-all duration-default pr-8"
                                >
                                    @foreach($subjectsList as $sub)
                                        <option value="{{ $sub === 'Toutes les matières' ? '' : $sub }}">{{ $sub }}</option>
                                    @endforeach
                                </select>
                                <x-icon name="expand_more" class="w-4 h-4 pointer-events-none absolute inset-y-0 right-2 flex items-center text-on-surface-variant" aria-hidden="true" />
                            </div>
                        </div>

                        {{-- 2. Niveau Scolaire (Pill-buttons) --}}
                        <div class="px-md py-sm space-y-2">
                            <p class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                <x-icon name="school" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                Niveau scolaire
                            </p>
                            <div class="flex flex-wrap gap-2" role="group" aria-label="Sélection du niveau scolaire">
                                @foreach(['Primaire' => 'child_care', 'Collège' => 'import_contacts', 'Lycée' => 'local_library', 'Supérieur' => 'account_balance'] as $level => $icon)
                                    <label
                                        class="inline-flex items-center gap-1.5 cursor-pointer select-none rounded-lg border px-sm py-1 text-sm font-medium transition-all duration-200 active:scale-95"
                                        :class="selectedLevels.includes('{{ $level }}')
                                            ? 'border-primary bg-primary/10 text-primary shadow-subtle'
                                            : 'border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:bg-surface-container-low hover:text-on-surface'"
                                    >
                                        <input
                                            type="checkbox"
                                            value="{{ $level }}"
                                            x-model="selectedLevels"
                                            class="sr-only"
                                            aria-label="{{ $level }}"
                                        >
                                        <x-icon :name="$icon" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <span>{{ $level }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- 3. Localisation --}}
                        <div class="px-md py-sm space-y-2">
                            <p class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                <x-icon name="location_on" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                Localisation
                            </p>
                            <div class="space-y-2">
                                <div class="relative">
                                    <label for="mobile_city" class="sr-only">Ville</label>
                                    <select
                                        id="mobile_city"
                                        name="city"
                                        x-model="selectedCity"
                                        class="w-full appearance-none rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 transition-all duration-default pr-8"
                                    >
                                        @foreach($citiesList as $city)
                                            <option value="{{ $city === 'Toutes les villes' ? '' : $city }}">{{ $city }}</option>
                                        @endforeach
                                    </select>
                                    <x-icon name="expand_more" class="w-4 h-4 pointer-events-none absolute inset-y-0 right-2 flex items-center text-on-surface-variant" aria-hidden="true" />
                                </div>
                                <div class="relative">
                                    <label for="mobile_commune" class="sr-only">Commune / Quartier</label>
                                    <select
                                        id="mobile_commune"
                                        name="commune"
                                        x-model="selectedCommune"
                                        class="w-full appearance-none rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 transition-all duration-default pr-8"
                                    >
                                        @foreach($communesList as $commune)
                                            <option value="{{ $commune === 'Toutes les communes' ? '' : $commune }}">{{ $commune }}</option>
                                        @endforeach
                                    </select>
                                    <x-icon name="expand_more" class="w-4 h-4 pointer-events-none absolute inset-y-0 right-2 flex items-center text-on-surface-variant" aria-hidden="true" />
                                </div>
                            </div>
                        </div>

                        {{-- 4. Sexe (Pill-radios) --}}
                        <div class="px-md py-sm space-y-2">
                            <p class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                <x-icon name="person" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                Sexe du tuteur
                            </p>
                            <div class="grid grid-cols-3 gap-2" role="radiogroup" aria-label="Sexe du tuteur">
                                @foreach(['all' => 'Tous', 'Homme' => 'Homme', 'Femme' => 'Femme'] as $val => $label)
                                    <label
                                        class="flex items-center justify-center cursor-pointer rounded-xl border py-2 text-sm font-medium transition-all duration-200 active:scale-95"
                                        :class="selectedGender === '{{ $val }}'
                                            ? 'border-primary bg-primary/10 text-primary shadow-subtle'
                                            : 'border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:border-primary hover:bg-surface-container-low hover:text-on-surface'"
                                    >
                                        <input
                                            type="radio"
                                            name="mobile_gender"
                                            value="{{ $val }}"
                                            x-model="selectedGender"
                                            class="sr-only"
                                            aria-label="{{ $label }}"
                                        >
                                        <span>{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- 5. Disponibilité (Pill-checkboxes) --}}
                        <div class="px-md py-sm space-y-2">
                            <p class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                <x-icon name="calendar_today" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                Disponibilité
                            </p>
                            <div class="flex flex-wrap gap-2" role="group" aria-label="Disponibilité du tuteur">
                                @foreach(['Semaine' => 'work', 'Week-end' => 'weekend', 'Soirée' => 'nights_stay'] as $slot => $icon)
                                    <label
                                        class="inline-flex items-center gap-1.5 cursor-pointer select-none rounded-lg border px-sm py-1 text-sm font-medium transition-all duration-200 active:scale-95"
                                        :class="availabilities.includes('{{ $slot }}')
                                            ? 'border-tertiary bg-tertiary/10 text-tertiary-700 shadow-subtle'
                                            : 'border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:border-tertiary hover:bg-surface-container-low hover:text-on-surface'"
                                    >
                                        <input
                                            type="checkbox"
                                            value="{{ $slot }}"
                                            x-model="availabilities"
                                            class="sr-only"
                                            aria-label="{{ $slot }}"
                                        >
                                        <x-icon :name="$icon" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <span>{{ $slot }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- 6. Tarif Mensuel (Range Slider) --}}
                        <div class="px-md py-sm space-y-3">
                            <div class="flex items-center justify-between">
                                <p class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                    <x-icon name="payments" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                    Tarif mensuel max
                                </p>
                                <span
                                    class="inline-flex items-center px-2 py-0.5 rounded-lg bg-primary/10 font-label-sm text-label-sm font-semibold text-primary"
                                    x-text="Number(maxPrice).toLocaleString('fr-FR') + ' F/mois'"
                                >
                                    100 000 F/mois
                                </span>
                            </div>
                            <input
                                id="mobile_price_range"
                                type="range"
                                min="25000"
                                max="150000"
                                step="5000"
                                x-model="maxPrice"
                                class="w-full h-2 rounded-full cursor-pointer accent-primary bg-surface-container"
                                aria-label="Tarif mensuel maximum en FCFA"
                                aria-valuemin="25000"
                                aria-valuemax="150000"
                                :aria-valuenow="maxPrice"
                                :aria-valuetext="Number(maxPrice).toLocaleString('fr-FR') + ' FCFA/mois'"
                            >
                            <div class="flex justify-between text-[11px] text-on-surface-variant">
                                <span>25 000 F</span>
                                <span>75 000 F</span>
                                <span>150 000 F</span>
                            </div>
                        </div>

                        {{-- 7. Expérience --}}
                        <div class="px-md py-sm space-y-2">
                            <label for="mobile_experience" class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                <x-icon name="work_history" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                Expérience minimale
                            </label>
                            <div class="relative">
                                <select
                                    id="mobile_experience"
                                    name="experience"
                                    x-model="selectedExperience"
                                    class="w-full appearance-none rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 transition-all duration-default pr-8"
                                >
                                    <option value="all">Toutes les expériences</option>
                                    <option value="1">1 an et plus</option>
                                    <option value="3">3 ans et plus</option>
                                    <option value="5">5 ans et plus</option>
                                </select>
                                <x-icon name="expand_more" class="w-4 h-4 pointer-events-none absolute inset-y-0 right-2 flex items-center text-on-surface-variant" aria-hidden="true" />
                            </div>
                        </div>

                        {{-- 8. Note Minimale --}}
                        <div class="px-md py-sm space-y-2">
                            <label for="mobile_rating" class="flex items-center gap-1.5 font-label-md text-label-md text-on-surface font-semibold">
                                <x-icon name="star" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                Note minimale
                            </label>
                            <div class="relative">
                                <select
                                    id="mobile_rating"
                                    name="rating"
                                    x-model="selectedRating"
                                    class="w-full appearance-none rounded-xl border border-outline-variant bg-surface-container-lowest px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30 transition-all duration-default pr-8"
                                >
                                    <option value="all">Toutes les notes</option>
                                    <option value="4.5">★ 4.5 et plus</option>
                                    <option value="4.8">★ 4.8 et plus</option>
                                    <option value="5.0">★ 5.0 (Excellence)</option>
                                </select>
                                <x-icon name="expand_more" class="w-4 h-4 pointer-events-none absolute inset-y-0 right-2 flex items-center text-on-surface-variant" aria-hidden="true" />
                            </div>
                        </div>

                    </div>

                    {{-- Footer du Tiroir Mobile avec Boutons d'Action --}}
                    <div class="p-md border-t border-outline-variant bg-surface-container-low/70 flex items-center gap-sm">
                        <button
                            type="button"
                            @click="resetFilters()"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-xl border border-outline-variant bg-surface-container-lowest px-md py-sm font-label-md text-label-md text-on-surface hover:bg-surface-container hover:border-outline hover:text-blue-700 focus:outline-none focus:ring-2 focus:ring-primary/50 transition-transform duration-200 hover:-translate-x-1"
                        >
                            <x-icon name="restart_alt" class="w-4 h-4" aria-hidden="true" />
                            <span>Réinitialiser</span>
                        </button>
                        <button
                            type="button"
                            @click="openFilters = false"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-xl bg-primary-container px-md py-sm font-label-md text-label-md text-on-primary hover:bg-primary shadow-subtle hover:shadow-default focus:outline-none focus:ring-2 focus:ring-primary/50 transition-all duration-default"
                        >
                            <x-icon name="check_circle" class="w-4 h-4" aria-hidden="true" />
                            <span>Appliquer</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>
</x-app-layout>
