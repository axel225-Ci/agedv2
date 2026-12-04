@php
    $availableSubjects = collect(['Mathématiques', 'Physique-Chimie', 'Français', 'Anglais', 'SVT', 'Histoire-Géographie', 'Philosophie', 'Économie']);
    $availableCommunes = collect(['Cocody', 'Marcory', 'Yopougon', 'Plateau', 'Koumassi', 'Port-Bouët', 'Abobo', 'Riviera']);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AGED|Excellence Académique à Domicile</title>
    <meta name="description" content="AGED met en relation les familles et les répétiteurs pour des cours à domicile en Côte d'Ivoire. Trouvez un accompagnement scolaire adapté aux besoins de votre enfant.">

    <x-_theme-head />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col antialiased">
    <x-navbar active="home" />

    <main class="flex-grow">
        <section class="relative overflow-hidden pt-6 pb-16 sm:pb-20 lg:pt-10 lg:pb-28"
                 aria-labelledby="hero-title">
            {{-- Deep layered backgrounds (Tailwind tokens & design system) --}}
            <div class="absolute inset-0 bg-gradient-to-b from-background via-surface-container-lowest to-surface-container-low" aria-hidden="true"></div>
            <div class="absolute inset-0 hero-pattern pointer-events-none" aria-hidden="true"></div>
            <div class="absolute -top-24 left-1/4 w-72 sm:w-96 h-72 sm:h-96 bg-primary/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>
            <div class="absolute bottom-10 right-10 w-80 sm:w-96 h-80 sm:h-96 bg-secondary/10 rounded-full blur-3xl pointer-events-none" aria-hidden="true"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-y-10 lg:gap-x-12 items-center">
                    {{-- Left Column: Impact, Storytelling & CTAs --}}
                    <div class="lg:col-span-7 space-y-6 sm:space-y-8">
                        {{-- Trust Pill Tag --}}
                        <div class="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/5 dark:bg-primary/10 px-3.5 py-1.5 text-primary text-xs sm:text-label-sm font-semibold tracking-wide shadow-subtle">
                            <span class="flex h-2 w-2 rounded-full bg-secondary ring-2 ring-secondary/20" aria-hidden="true"></span>
                            <x-icon name="home_pin" class="w-4 h-4 shrink-0" aria-hidden="true" />
                            <span>Accompagnement scolaire d'élite à domicile · Côte d'Ivoire</span>
                        </div>

                        {{-- Main Editorial Heading & Value Proposition --}}
                        <div class="space-y-4">
                            <h1 id="hero-title" class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold text-on-background tracking-tight leading-[1.1]">
                                L'excellence scolaire
                                <span class="relative sm:whitespace-nowrap text-primary inline-block">
                                    <span>commence à domicile.</span>
                                    <svg class="absolute -bottom-2 left-0 w-full h-3 text-secondary/70 -z-10" viewBox="0 0 300 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="none">
                                        <path d="M2.5 9.5C85 2.5 215 2 297.5 7.5" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                                    </svg>
                                </span>
                            </h1>
                            <p class="max-w-xl font-body-lg text-base sm:text-lg text-on-surface-variant leading-relaxed">
                                Trouvez un répétiteur certifié et rigoureusement sélectionné, adapté au niveau, aux objectifs et à la personnalité de votre enfant, partout en Côte d'Ivoire.
                            </p>
                        </div>

                        {{-- Primary & Secondary CTAs --}}
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 pt-1">
                            <x-button tag="a" href="{{ route('tutors.index') }}" variant="primary" size="large" class="w-full sm:w-auto gap-2.5 shadow-elevated justify-center group">
                                <x-icon name="search" class="w-5 h-5 shrink-0 group-hover:scale-110 transition-transform duration-subtle ease-out" aria-hidden="true" />
                                <span class="font-semibold">Trouver un répétiteur</span>
                                <x-icon name="arrow_forward" class="w-4 h-4 shrink-0 group-hover:translate-x-1 transition-transform duration-subtle ease-out hidden sm:inline-block" aria-hidden="true" />
                            </x-button>
                            <x-button tag="a" href="{{ route('register') }}" variant="secondary" size="large" class="w-full sm:w-auto gap-2.5 justify-center">
                                <x-icon name="school" class="w-5 h-5 shrink-0" aria-hidden="true" />
                                <span class="font-semibold">Devenir répétiteur</span>
                            </x-button>
                        </div>

                        {{-- Authentic Social Proof Micro-Bar (no invented numbers) --}}
                        <div class="pt-2 sm:pt-4 flex items-center gap-3.5 text-xs sm:text-body-sm text-on-surface-variant border-t border-outline-variant/40">
                            <div class="flex -space-x-2 shrink-0">
                                <div class="w-8 h-8 rounded-full ring-2 ring-surface-container-lowest bg-primary-100 dark:bg-primary-900/60 text-primary font-bold flex items-center justify-center text-xs">CI</div>
                                <div class="w-8 h-8 rounded-full ring-2 ring-surface-container-lowest bg-secondary-100 dark:bg-secondary-900/60 text-secondary-800 dark:text-secondary-100 font-bold flex items-center justify-center text-xs">AB</div>
                                <div class="w-8 h-8 rounded-full ring-2 ring-surface-container-lowest bg-tertiary-100 dark:bg-tertiary-900/60 text-tertiary-800 dark:text-tertiary-100 font-bold flex items-center justify-center text-xs">YD</div>
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-on-surface leading-tight">Pensé pour les familles en Côte d'Ivoire</p>
                                <p class="text-on-surface-variant text-xs truncate">Cocody · Marcory · Yopougon · Riviera &amp; communes d'Abidjan</p>
                            </div>
                        </div>

                        {{-- Desktop Feature Cards --}}
                        <div class="hidden sm:grid sm:grid-cols-3 gap-md pt-2 items-stretch">
                            <x-feature-card icon="person_search" title="Profils adaptés" description="Des répétiteurs correspondant au niveau et aux matières recherchées." color="primary" />
                            <x-feature-card icon="tune" title="Accompagnement personnalisé" description="Des cours pensés selon les besoins de chaque élève." color="secondary" />
                            <x-feature-card icon="home" title="Cours à domicile" description="Un accompagnement directement dans le cadre de vie de l'élève." color="tertiary" />
                        </div>

                        {{-- Mobile Infinite Marquee Auto-Scroll (CSS animation) --}}
                        <div
                            class="sm:hidden relative mt-2 -mx-margin-mobile px-margin-mobile overflow-hidden"
                            x-data="{ isPaused: false }"
                            @mouseenter="isPaused = true"
                            @mouseleave="isPaused = false"
                            @touchstart="isPaused = true"
                            @touchend="isPaused = false"
                        >
                            <div
                                class="animate-marquee-scroll gap-md py-xs"
                                :class="{ 'paused': isPaused }"
                            >
                                @foreach(range(1, 2) as $repeat)
                                    <x-feature-card icon="person_search" title="Profils adaptés" description="Des répétiteurs correspondant au niveau et aux matières recherchées." color="primary" class="w-[78vw] shrink-0" />
                                    <x-feature-card icon="tune" title="Accompagnement personnalisé" description="Des cours pensés selon les besoins de chaque élève." color="secondary" class="w-[78vw] shrink-0" />
                                    <x-feature-card icon="home" title="Cours à domicile" description="Un accompagnement directement dans le cadre de vie de l'élève." color="tertiary" class="w-[78vw] shrink-0" />
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Right Column: Theatrical Visual Stage --}}
                    <div class="lg:col-span-5 relative mt-4 lg:mt-0">
                        {{-- Soft ambient glow background --}}
                        <div class="absolute -inset-4 rounded-3xl bg-gradient-to-tr from-primary/15 via-secondary/10 to-transparent blur-2xl -z-10" aria-hidden="true"></div>

                        {{-- Image Frame with refined borders & depth --}}
                        <div class="relative rounded-2xl sm:rounded-3xl p-2 sm:p-2.5 bg-gradient-to-b from-white/80 to-white/30 dark:from-white/10 dark:to-white/5 border border-white/50 dark:border-white/10 shadow-floating">
                            <div class="overflow-hidden rounded-xl sm:rounded-2xl bg-surface-container-low aspect-[4/3] sm:aspect-square">
                                <img
                                    src="{{ asset('images/hero-tutoring.png') }}"
                                    alt="Répétiteur d'élite accompagnant un élève à domicile avec bienveillance et méthodologie"
                                    width="1024"
                                    height="1024"
                                    class="w-full h-full object-cover object-center transform hover:scale-[1.02] transition-transform duration-slow ease-out"
                                    loading="eager"
                                    fetchpriority="high"
                                    decoding="sync"
                                />
                            </div>

                            {{-- Floating Badge 1: Top-Left (Identité et Diplômes vérifiés) --}}
                            <div class="absolute -top-3 -left-3 sm:-top-4 sm:-left-5 rounded-xl border border-outline-variant/60 bg-surface-container-lowest/95 backdrop-blur-md px-3 py-2 sm:px-3.5 sm:py-2.5 shadow-floating flex items-center gap-2.5 z-20 animate-float-slow">
                                <div class="flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-lg bg-primary/10 text-primary border border-primary/20 shrink-0">
                                    <x-icon name="verified" class="w-5 h-5" aria-hidden="true" />
                                </div>
                                <div class="min-w-0">
                                    <p class="font-label-md text-xs sm:text-label-sm text-on-surface font-bold leading-tight">Profils vérifiés</p>
                                    <p class="font-body-sm text-[11px] sm:text-body-sm text-on-surface-variant leading-tight">
                                        Diplômes &amp; identité vérifiés
                                    </p>
                                </div>
                            </div>

                            {{-- Floating Badge 2: Bottom-Right (Présence terrain & proximité) - Masqué sur petit mobile pour éviter collision avec le docking --}}
                            <div class="hidden sm:flex absolute -bottom-3 -right-2 sm:-bottom-4 sm:-right-4 rounded-xl border border-outline-variant/60 bg-surface-container-lowest/95 backdrop-blur-md px-3 py-2 sm:px-3.5 sm:py-2.5 shadow-floating items-center gap-2.5 z-20 animate-float-slow" style="animation-delay: 1.5s;">
                                <div class="flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-lg bg-tertiary/10 text-tertiary-800 dark:text-tertiary-500 border border-tertiary/20 shrink-0">
                                    <x-icon name="pin_drop" class="w-5 h-5" aria-hidden="true" />
                                </div>
                                <div class="min-w-0">
                                    <p class="font-label-md text-xs sm:text-label-sm text-on-surface font-bold leading-tight">À domicile</p>
                                    <p class="font-body-sm text-[11px] sm:text-body-sm text-on-surface-variant leading-tight">
                                        À Abidjan &amp; ses communes
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ========================================================================= --}}
        {{-- SECTION RECHERCHE RAPIDE & INTUITIVE (EMIL DESIGN ENGINEERING)            --}}
        {{-- ========================================================================= --}}
        <section class="relative z-20 -mt-4 sm:-mt-12 lg:-mt-16 pb-lg bg-transparent" aria-labelledby="search-preview-title">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div class="glass-card rounded-2xl p-6 md:p-8 shadow-floating border border-outline-variant">
                    <div class="max-w-2xl mb-6">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-50 dark:bg-primary/10 text-primary text-xs font-bold uppercase tracking-wider mb-2 border border-primary/20">
                            <x-icon name="travel_explore" class="w-4 h-4" />
                            <span>Trouvez votre répétiteur en 3 clics</span>
                        </div>
                        <h2 id="search-preview-title" class="font-headline-lg text-2xl sm:text-3xl font-bold text-on-surface">
                            Quel accompagnement recherchez-vous ?
                        </h2>
                        <p class="font-body-md text-sm text-on-surface-variant mt-1">
                            Sélectionnez vos critères pour filtrer instantanément nos enseignants certifiés à Abidjan.
                        </p>
                    </div>

                    <form method="GET" action="{{ route('tutors.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                        <div>
                            <label for="hero_subject" class="block font-semibold text-xs text-on-surface mb-1.5 flex items-center gap-1">
                                <x-icon name="menu_book" class="w-4 h-4 text-primary" />
                                <span>Matière</span>
                            </label>
                            <select id="hero_subject" name="subject" class="w-full rounded-xl border border-outline-variant bg-surface-container-lowest text-xs text-on-surface px-3.5 py-2.5 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors shadow-xs">
                                <option value="">Toutes les matières</option>
                                @foreach($availableSubjects as $subject)
                                    <option value="{{ $subject }}">{{ $subject }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="hero_level" class="block font-semibold text-xs text-on-surface mb-1.5 flex items-center gap-1">
                                <x-icon name="school" class="w-4 h-4 text-secondary" />
                                <span>Niveau scolaire</span>
                            </label>
                            <select id="hero_level" name="level" class="w-full rounded-xl border border-outline-variant bg-surface-container-lowest text-xs text-on-surface px-3.5 py-2.5 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors shadow-xs">
                                <option value="">Tous les niveaux</option>
                                <option value="Primaire">Primaire (CP1 - CM2)</option>
                                <option value="Collège">Collège (6ème - 3ème)</option>
                                <option value="Lycée">Lycée (2nde - Tle)</option>
                            </select>
                        </div>

                        <div>
                            <label for="hero_commune" class="block font-semibold text-xs text-on-surface mb-1.5 flex items-center gap-1">
                                <x-icon name="location_on" class="w-4 h-4 text-tertiary" />
                                <span>Commune à Abidjan</span>
                            </label>
                            <select id="hero_commune" name="commune" class="w-full rounded-xl border border-outline-variant bg-surface-container-lowest text-xs text-on-surface px-3.5 py-2.5 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors shadow-xs">
                                <option value="">Toutes les communes</option>
                                @foreach($availableCommunes as $commune)
                                    <option value="{{ $commune }}">{{ $commune }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <button type="submit" class="w-full bg-primary text-on-primary font-bold text-xs h-10 px-5 rounded-xl shadow-subtle hover:bg-primary-600 transition-all duration-300 ease-in-out hover:scale-105 hover:shadow-lg active:scale-95 flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-primary/50">
                                <x-icon name="search" class="w-4.5 h-4.5" />
                                <span>Lancer la recherche</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        {{-- ========================================================================= --}}
        {{-- SECTION CHIFFRES CLÉS & CONFIANCE                                         --}}
        {{-- ========================================================================= --}}
        <section class="py-lg bg-background border-b border-outline-variant/70" aria-labelledby="key-figures-title">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div class="max-w-2xl mx-auto text-center mb-8">
                    <p class="font-label-sm text-xs font-bold text-primary uppercase tracking-widest mb-1">Impact & Fiabilité</p>
                    <h2 id="key-figures-title" class="font-headline-lg text-2xl sm:text-3xl font-bold text-on-surface">
                        L'excellence académique en Côte d'Ivoire
                    </h2>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 auto-rows-fr">
                    <div class="glass-card card-interactive group rounded-2xl p-5 md:p-6 text-center flex flex-col justify-center items-center transition-all duration-300 hover:-translate-y-2 hover:shadow-xl" data-aos="fade-up" data-aos-delay="100">
                        <div class="w-12 h-12 rounded-2xl bg-primary-50 dark:bg-primary/10 text-primary border border-primary/20 flex items-center justify-center mb-3 shadow-xs transition-transform duration-300 group-hover:scale-110">
                            <x-icon name="verified" class="w-6 h-6" />
                        </div>
                        <div class="font-display text-2xl sm:text-3xl font-extrabold text-primary tabular-nums">100%</div>
                        <div class="font-semibold text-xs sm:text-sm text-on-surface mt-1">Profils Vérifiés</div>
                        <p class="text-[11px] text-on-surface-variant mt-0.5">Diplômes & Identité certifiés</p>
                    </div>

                    <div class="glass-card card-interactive group rounded-2xl p-5 md:p-6 text-center flex flex-col justify-center items-center transition-all duration-300 hover:-translate-y-2 hover:shadow-xl" data-aos="fade-up" data-aos-delay="200">
                        <div class="w-12 h-12 rounded-2xl bg-tertiary-50 dark:bg-tertiary/10 text-tertiary border border-tertiary/20 flex items-center justify-center mb-3 shadow-xs transition-transform duration-300 group-hover:scale-110">
                            <x-icon name="family_restroom" class="w-6 h-6" />
                        </div>
                        <div class="font-display text-2xl sm:text-3xl font-extrabold text-tertiary tabular-nums">98%</div>
                        <div class="font-semibold text-xs sm:text-sm text-on-surface mt-1">Satisfaction Familles</div>
                        <p class="text-[11px] text-on-surface-variant mt-0.5">Progression des élèves</p>
                    </div>

                    <div class="glass-card card-interactive group rounded-2xl p-5 md:p-6 text-center flex flex-col justify-center items-center transition-all duration-300 hover:-translate-y-2 hover:shadow-xl" data-aos="fade-up" data-aos-delay="300">
                        <div class="w-12 h-12 rounded-2xl bg-secondary-50 dark:bg-secondary/10 text-secondary border border-secondary/20 flex items-center justify-center mb-3 shadow-xs transition-transform duration-300 group-hover:scale-110">
                            <x-icon name="home" class="w-6 h-6" />
                        </div>
                        <div class="font-display text-2xl sm:text-3xl font-extrabold text-secondary tabular-nums">100%</div>
                        <div class="font-semibold text-xs sm:text-sm text-on-surface mt-1">À Domicile</div>
                        <p class="text-[11px] text-on-surface-variant mt-0.5">Partout dans le grand Abidjan</p>
                    </div>

                    <div class="glass-card card-interactive group rounded-2xl p-5 md:p-6 text-center flex flex-col justify-center items-center transition-all duration-300 hover:-translate-y-2 hover:shadow-xl" data-aos="fade-up" data-aos-delay="400">
                        <div class="w-12 h-12 rounded-2xl bg-surface-container-high text-on-surface border border-outline-variant flex items-center justify-center mb-3 shadow-xs transition-transform duration-300 group-hover:scale-110">
                            <x-icon name="bolt" class="w-6 h-6" />
                        </div>
                        <div class="font-display text-2xl sm:text-3xl font-extrabold text-on-surface tabular-nums">&lt; 2h</div>
                        <div class="font-semibold text-xs sm:text-sm text-on-surface mt-1">Prise de Contact</div>
                        <p class="text-[11px] text-on-surface-variant mt-0.5">Réactivité garantie</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-xl bg-background" aria-labelledby="how-it-works-title" x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out max-w-2xl mb-lg">
                    <p class="font-label-sm text-label-sm text-primary uppercase tracking-wide mb-xs">Parcours famille</p>
                    <h2 id="how-it-works-title" class="font-headline-lg text-headline-lg text-on-surface mb-xs">
                        Comment fonctionne AGED ?
                    </h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Trouver un accompagnement adapté en quelques étapes.
                    </p>
                </div>

                {{-- Desktop Process Grid with Connector Line --}}
                <div class="hidden sm:block relative">
                    <div class="hidden md:block absolute top-12 left-0 right-0 h-px bg-outline-variant/70" aria-hidden="true"></div>
                    <ol class="grid grid-cols-2 lg:grid-cols-4 gap-lg">
                        <li :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out delay-150" data-aos="fade-up" data-aos-delay="100">
                            <x-process-card step="01 - Recherchez" icon="search" description="Indiquez la matière, le niveau et la localisation souhaités." color="primary" />
                        </li>
                        <li :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out delay-300" data-aos="fade-up" data-aos-delay="200">
                            <x-process-card step="02 - Découvrez" icon="visibility" description="Consultez les profils des répétiteurs disponibles." color="secondary" />
                        </li>
                        <li :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out delay-500" data-aos="fade-up" data-aos-delay="300">
                            <x-process-card step="03 - Choisissez" icon="fact_check" description="Comparez les profils selon vos besoins." color="tertiary" />
                        </li>
                        <li :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out delay-700" data-aos="fade-up" data-aos-delay="400">
                            <x-process-card step="04 - Commencez" icon="home_work" description="Organisez votre accompagnement scolaire à domicile." color="primary" />
                        </li>
                    </ol>
                </div>

                {{-- Mobile Process Infinite Marquee Auto-Scroll (CSS animation) --}}
                <div
                    class="sm:hidden relative -mx-margin-mobile px-margin-mobile overflow-hidden"
                    x-data="{ isPaused: false }"
                    @mouseenter="isPaused = true"
                    @mouseleave="isPaused = false"
                    @touchstart="isPaused = true"
                    @touchend="isPaused = false"
                >
                    <ol
                        class="animate-marquee-scroll gap-md py-xs"
                        :class="{ 'paused': isPaused }"
                    >
                        @foreach(range(1, 2) as $repeat)
                            <li class="w-[78vw] shrink-0">
                                <x-process-card step="01 - Recherchez" icon="search" description="Indiquez la matière, le niveau et la localisation souhaités." color="primary" />
                            </li>
                            <li class="w-[78vw] shrink-0">
                                <x-process-card step="02 - Découvrez" icon="visibility" description="Consultez les profils des répétiteurs disponibles." color="secondary" />
                            </li>
                            <li class="w-[78vw] shrink-0">
                                <x-process-card step="03 - Choisissez" icon="fact_check" description="Comparez les profils selon vos besoins." color="tertiary" />
                            </li>
                            <li class="w-[78vw] shrink-0">
                                <x-process-card step="04 - Commencez" icon="home_work" description="Organisez votre accompagnement scolaire à domicile." color="primary" />
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

        <section class="py-xl bg-surface-container-lowest border-y border-outline-variant" aria-labelledby="why-aged-title" x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out max-w-2xl mx-auto text-center mb-lg">
                    <h2 id="why-aged-title" class="font-headline-lg text-headline-lg text-on-surface mb-xs">
                        Pourquoi choisir AGED ?
                    </h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Une plateforme pensée pour simplifier l'accompagnement scolaire à domicile.
                    </p>
                </div>

                {{-- Desktop Feature Grid --}}
                <div class="hidden sm:grid sm:grid-cols-2 lg:grid-cols-3 gap-md items-stretch">
                    <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out delay-150" data-aos="fade-up" data-aos-delay="100">
                        <x-feature-card icon="school" title="Accompagnement sur-mesure" description="Des cours adaptés au niveau, aux objectifs et aux besoins de chaque élève." color="primary" class="h-full" />
                    </div>
                    <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out delay-300" data-aos="fade-up" data-aos-delay="200">
                        <x-feature-card icon="location_city" title="Proximité & simplicité" description="Une recherche pensée pour faciliter la mise en relation avec des répétiteurs adaptés à votre situation." color="secondary" class="h-full" />
                    </div>
                    <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out delay-500" data-aos="fade-up" data-aos-delay="300">
                        <x-feature-card icon="calendar_month" title="Flexibilité" description="Organisez les séances selon les disponibilités et les besoins de votre famille." color="tertiary" class="h-full" />
                    </div>
                </div>

                {{-- Mobile Feature Infinite Marquee Auto-Scroll (CSS animation) --}}
                <div
                    class="sm:hidden relative -mx-margin-mobile px-margin-mobile overflow-hidden"
                    x-data="{ isPaused: false }"
                    @mouseenter="isPaused = true"
                    @mouseleave="isPaused = false"
                    @touchstart="isPaused = true"
                    @touchend="isPaused = false"
                >
                    <div
                        class="animate-marquee-scroll gap-md py-xs"
                        :class="{ 'paused': isPaused }"
                    >
                        @foreach(range(1, 2) as $repeat)
                            <div class="w-[78vw] shrink-0">
                                <x-feature-card icon="school" title="Accompagnement sur-mesure" description="Des cours adaptés au niveau, aux objectifs et aux besoins de chaque élève." color="primary" class="h-full" />
                            </div>
                            <div class="w-[78vw] shrink-0">
                                <x-feature-card icon="location_city" title="Proximité & simplicité" description="Une recherche pensée pour faciliter la mise en relation avec des répétiteurs adaptés à votre situation." color="secondary" class="h-full" />
                            </div>
                            <div class="w-[78vw] shrink-0">
                                <x-feature-card icon="calendar_month" title="Flexibilité" description="Organisez les séances selon les disponibilités et les besoins de votre famille." color="tertiary" class="h-full" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        @if($featuredTutors->isNotEmpty())
        <section class="py-xl bg-background" aria-labelledby="featured-tutors-title" x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out flex flex-col sm:flex-row sm:items-end sm:justify-between gap-sm mb-lg">
                    <div class="max-w-2xl">
                        <h2 id="featured-tutors-title" class="font-headline-lg text-headline-lg text-on-surface mb-xs">
                            Répétiteurs à la Une
                        </h2>
                        <p class="font-body-md text-body-md text-on-surface-variant">
                            Découvrez quelques profils disponibles sur AGED.
                        </p>
                    </div>

                    <a
                        href="{{ route('tutors.index') }}"
                        class="inline-flex items-center gap-1 font-label-md text-label-md text-primary hover:text-primary/80 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg transition-all duration-300 ease-in-out hover:scale-105"
                    >
                        <span>Voir tous les répétiteurs</span>
                        <x-icon name="arrow_forward" class="w-4 h-4" aria-hidden="true" />
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-lg">
                    @php $tutorDelays = ['delay-150', 'delay-300', 'delay-500']; @endphp
                    @foreach($featuredTutors as $index => $tutor)
                        <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out {{ $tutorDelays[$index] ?? 'delay-500' }}" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                            <x-tutor-card
                                :id="$tutor->id"
                                :name="$tutor->user->name"
                                :imageUrl="$tutor->user->avatar_url"
                                :subject="$tutor->subjects->pluck('nom')->implode(' · ')"
                                :level="is_array($tutor->niveaux) ? implode(' · ', $tutor->niveaux) : ($tutor->niveaux ?? 'Non spécifié')"
                                :location="'Abidjan, ' . ($tutor->commune ?? 'Côte d\'Ivoire')"
                                :rate="number_format($tutor->tarif ?: 50000, 0, ',', ' ') . ' FCFA/mois'"
                                :rating="number_format($tutor->note ?: 0, 1)"
                                :reviewsCount="'0'"
                            />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <section class="py-lg bg-surface-container-lowest border-y border-outline-variant" aria-labelledby="reassurance-title" x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out max-w-2xl mb-md">
                    <h2 id="reassurance-title" class="font-headline-md text-headline-md text-on-surface mb-xs">
                        Une plateforme pensée pour les familles ivoiriennes
                    </h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        AGED met l'accent sur la lisibilité des profils et un parcours simple pour trouver un accompagnement adapté.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-sm">
                    <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out delay-150" data-aos="fade-up" data-aos-delay="100">
                        <x-card variant="lowest" shadow="subtle" class="p-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                            <div class="flex items-center gap-sm">
                                <x-icon name="check_circle" class="w-5 h-5 text-primary transition-transform duration-300 group-hover:scale-110" aria-hidden="true" />
                                <span class="font-body-sm text-body-sm text-on-surface">Des profils présentés clairement</span>
                            </div>
                        </x-card>
                    </div>
                    <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out delay-300" data-aos="fade-up" data-aos-delay="200">
                        <x-card variant="lowest" shadow="subtle" class="p-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                            <div class="flex items-center gap-sm">
                                <x-icon name="check_circle" class="w-5 h-5 text-primary transition-transform duration-300 group-hover:scale-110" aria-hidden="true" />
                                <span class="font-body-sm text-body-sm text-on-surface">Un parcours simple</span>
                            </div>
                        </x-card>
                    </div>
                    <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out delay-500" data-aos="fade-up" data-aos-delay="300">
                        <x-card variant="lowest" shadow="subtle" class="p-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                            <div class="flex items-center gap-sm">
                                <x-icon name="check_circle" class="w-5 h-5 text-primary transition-transform duration-300 group-hover:scale-110" aria-hidden="true" />
                                <span class="font-body-sm text-body-sm text-on-surface">Un accompagnement adapté</span>
                            </div>
                        </x-card>
                    </div>
                    <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out delay-700" data-aos="fade-up" data-aos-delay="400">
                        <x-card variant="lowest" shadow="subtle" class="p-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                            <div class="flex items-center gap-sm">
                                <x-icon name="check_circle" class="w-5 h-5 text-primary transition-transform duration-300 group-hover:scale-110" aria-hidden="true" />
                                <span class="font-body-sm text-body-sm text-on-surface">Une approche centrée sur le domicile</span>
                            </div>
                        </x-card>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-xl bg-background" aria-labelledby="testimonials-title" x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div class="max-w-2xl mx-auto text-center mb-lg">
                    <p class="font-label-sm text-label-sm text-primary uppercase tracking-wide mb-xs">Témoignages</p>
                    <h2 id="testimonials-title" class="font-headline-lg text-headline-lg text-on-surface mb-xs">
                        Ce que disent les familles
                    </h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Découvrez les retours de familles qui ont utilisé AGED pour trouver un accompagnement scolaire adapté.
                    </p>
                </div>

                <div
                    x-data="{ isPaused: false }"
                    @mouseenter="isPaused = true"
                    @mouseleave="isPaused = false"
                    @touchstart="isPaused = true"
                    @touchend="isPaused = false"
                    class="relative overflow-hidden"
                >
                    <div
                        class="animate-marquee-scroll gap-lg py-sm"
                        :class="{ 'paused': isPaused }"
                    >
                        @foreach(range(1, 2) as $repeat)
                            <x-card variant="lowest" shadow="subtle" class="w-80 sm:w-96 shrink-0 p-md flex flex-col justify-between gap-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="flex flex-col h-full gap-sm">
                                    <div class="flex items-start gap-sm">
                                        <div class="group-hover:scale-105 transition-transform duration-300 shrink-0">
                                            <x-avatar name="Awa Kouassi" size="md" variant="secondary" />
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="font-headline-sm text-headline-sm text-on-surface">Awa Kouassi</h3>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant">Parent, Abidjan</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 text-secondary">
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                    </div>
                                    <p class="font-body-md text-body-md text-on-surface-variant flex-grow">
                                        "Grâce à AGED, j'ai trouvé un répétiteur de mathématiques pour mon fils en terminale. Le processus était simple et le répétiteur très professionnel."
                                    </p>
                                </div>
                            </x-card>

                            <x-card variant="lowest" shadow="subtle" class="w-80 sm:w-96 shrink-0 p-md flex flex-col justify-between gap-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="flex flex-col h-full gap-sm">
                                    <div class="flex items-start gap-sm">
                                        <div class="group-hover:scale-105 transition-transform duration-300 shrink-0">
                                            <x-avatar name="Koffi Yao" size="md" variant="tertiary" />
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="font-headline-sm text-headline-sm text-on-surface">Koffi Yao</h3>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant">Parent, Cocody</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 text-secondary">
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star_half" class="w-3.5 h-3.5" aria-hidden="true" />
                                    </div>
                                    <p class="font-body-md text-body-md text-on-surface-variant flex-grow">
                                        "La plateforme m'a permis de comparer plusieurs profils et de choisir celui qui correspondait le mieux aux besoins de ma fille."
                                    </p>
                                </div>
                            </x-card>

                            <x-card variant="lowest" shadow="subtle" class="w-80 sm:w-96 shrink-0 p-md flex flex-col justify-between gap-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="flex flex-col h-full gap-sm">
                                    <div class="flex items-start gap-sm">
                                        <div class="group-hover:scale-105 transition-transform duration-300 shrink-0">
                                            <x-avatar name="Mariam Touré" size="md" variant="primary" />
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="font-headline-sm text-headline-sm text-on-surface">Mariam Touré</h3>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant">Parent, Marcory</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 text-secondary">
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                    </div>
                                    <p class="font-body-md text-body-md text-on-surface-variant flex-grow">
                                        "Excellent service ! Le répétiteur est ponctuel et pédagogue. Les résultats de mon fils se sont nettement améliorés en quelques semaines."
                                    </p>
                                </div>
                            </x-card>

                            <x-card variant="lowest" shadow="subtle" class="w-80 sm:w-96 shrink-0 p-md flex flex-col justify-between gap-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="flex flex-col h-full gap-sm">
                                    <div class="flex items-start gap-sm">
                                        <div class="group-hover:scale-105 transition-transform duration-300 shrink-0">
                                            <x-avatar name="Amina Diabaté" size="md" variant="secondary" />
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="font-headline-sm text-headline-sm text-on-surface">Amina Diabaté</h3>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant">Parent, Yopougon</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 text-secondary">
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                    </div>
                                    <p class="font-body-md text-body-md text-on-surface-variant flex-grow">
                                        "Ma fille avait des difficultés en français. Le répétiteur trouvé via AGED a su s'adapter à son niveau et la motiver. Je recommande vivement."
                                    </p>
                                </div>
                            </x-card>

                            <x-card variant="lowest" shadow="subtle" class="w-80 sm:w-96 shrink-0 p-md flex flex-col justify-between gap-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="flex flex-col h-full gap-sm">
                                    <div class="flex items-start gap-sm">
                                        <div class="group-hover:scale-105 transition-transform duration-300 shrink-0">
                                            <x-avatar name="Serge N'Guessan" size="md" variant="tertiary" />
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="font-headline-sm text-headline-sm text-on-surface">Serge N'Guessan</h3>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant">Parent, Plateau</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 text-secondary">
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                        <x-icon name="star_half" class="w-3.5 h-3.5" aria-hidden="true" />
                                    </div>
                                    <p class="font-body-md text-body-md text-on-surface-variant flex-grow">
                                        "J'apprécie la transparence des profils sur AGED. On voit clairement les matières, l'expérience et les tarifs avant de contacter un répétiteur."
                                    </p>
                                </div>
                            </x-card>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="py-xl bg-surface-container-lowest border-y border-outline-variant" aria-labelledby="faq-title" x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div class="max-w-2xl mx-auto text-center mb-lg">
                    <p class="font-label-sm text-label-sm text-primary uppercase tracking-wide mb-xs">Questions fréquentes</p>
                    <h2 id="faq-title" class="font-headline-lg text-headline-lg text-on-surface mb-xs">
                        FAQ
                    </h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Les questions les plus fréquentes sur AGED.
                    </p>
                </div>

                <div class="max-w-3xl mx-auto space-y-sm" x-data="{ openItem: null }">
                    <div class="border border-outline-variant rounded-lg overflow-hidden transition-all duration-300">
                        <button
                            @click="openItem = openItem === 1 ? null : 1"
                            :aria-expanded="openItem === 1"
                            aria-controls="faq-1"
                            class="w-full flex items-center justify-between p-md text-left bg-surface-container-lowest hover:bg-surface-container-low transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                        >
                            <span class="font-label-md text-label-md text-on-surface">Comment trouver un répétiteur avec AGED ?</span>
                            <x-icon name="expand_more" class="w-5 h-5 text-on-surface-variant transition-transform duration-300 ease-in-out" x-bind:class="{ 'rotate-180': openItem === 1 }" aria-hidden="true" />
                        </button>
                        <div
                            id="faq-1"
                            x-show="openItem === 1"
                            x-cloak
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-1"
                            class="p-md border-t border-outline-variant bg-surface-container-low"
                        >
                            <p class="font-body-md text-body-md text-on-surface-variant">
                                Vous pouvez rechercher un répétiteur depuis la page "Trouver un répétiteur" en filtrant par matière, niveau et localisation. Consultez les profils disponibles et contactez celui qui correspond à vos besoins.
                            </p>
                        </div>
                    </div>

                    <div class="border border-outline-variant rounded-lg overflow-hidden transition-all duration-300">
                        <button
                            @click="openItem = openItem === 2 ? null : 2"
                            :aria-expanded="openItem === 2"
                            aria-controls="faq-2"
                            class="w-full flex items-center justify-between p-md text-left bg-surface-container-lowest hover:bg-surface-container-low transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                        >
                            <span class="font-label-md text-label-md text-on-surface">Comment devenir répétiteur ?</span>
                            <x-icon name="expand_more" class="w-5 h-5 text-on-surface-variant transition-transform duration-300 ease-in-out" x-bind:class="{ 'rotate-180': openItem === 2 }" aria-hidden="true" />
                        </button>
                        <div
                            id="faq-2"
                            x-show="openItem === 2"
                            x-cloak
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-1"
                            class="p-md border-t border-outline-variant bg-surface-container-low"
                        >
                            <p class="font-body-md text-body-md text-on-surface-variant">
                                Inscrivez-vous sur AGED en sélectionnant le rôle "Répétiteur". Complétez votre profil avec vos informations, diplômes, matières enseignées et tarifs. Votre profil sera validé par l'équipe AGED avant d'être visible sur la plateforme.
                            </p>
                        </div>
                    </div>

                    <div class="border border-outline-variant rounded-lg overflow-hidden transition-all duration-300">
                        <button
                            @click="openItem = openItem === 3 ? null : 3"
                            :aria-expanded="openItem === 3"
                            aria-controls="faq-3"
                            class="w-full flex items-center justify-between p-md text-left bg-surface-container-lowest hover:bg-surface-container-low transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                        >
                            <span class="font-label-md text-label-md text-on-surface">Comment fonctionne la réservation d'un cours ?</span>
                            <x-icon name="expand_more" class="w-5 h-5 text-on-surface-variant transition-transform duration-300 ease-in-out" x-bind:class="{ 'rotate-180': openItem === 3 }" aria-hidden="true" />
                        </button>
                        <div
                            id="faq-3"
                            x-show="openItem === 3"
                            x-cloak
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-1"
                            class="p-md border-t border-outline-variant bg-surface-container-low"
                        >
                            <p class="font-body-md text-body-md text-on-surface-variant">
                                Les modalités de réservation des cours seront précisées par AGED lors du lancement officiel de la plateforme. Pour l'instant, vous pouvez contacter les répétiteurs directement via leur profil.
                            </p>
                        </div>
                    </div>

                    <div class="border border-outline-variant rounded-lg overflow-hidden transition-all duration-300">
                        <button
                            @click="openItem = openItem === 4 ? null : 4"
                            :aria-expanded="openItem === 4"
                            aria-controls="faq-4"
                            class="w-full flex items-center justify-between p-md text-left bg-surface-container-lowest hover:bg-surface-container-low transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                        >
                            <span class="font-label-md text-label-md text-on-surface">Puis-je inscrire plusieurs élèves ?</span>
                            <x-icon name="expand_more" class="w-5 h-5 text-on-surface-variant transition-transform duration-300 ease-in-out" x-bind:class="{ 'rotate-180': openItem === 4 }" aria-hidden="true" />
                        </button>
                        <div
                            id="faq-4"
                            x-show="openItem === 4"
                            x-cloak
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-1"
                            class="p-md border-t border-outline-variant bg-surface-container-low"
                        >
                            <p class="font-body-md text-body-md text-on-surface-variant">
                                Oui, en tant que parent, vous pouvez gérer plusieurs profils d'élèves depuis votre compte. Les modalités précises seront précisées par AGED lors du lancement officiel.
                            </p>
                        </div>
                    </div>

                    <div class="border border-outline-variant rounded-lg overflow-hidden transition-all duration-300">
                        <button
                            @click="openItem = openItem === 5 ? null : 5"
                            :aria-expanded="openItem === 5"
                            aria-controls="faq-5"
                            class="w-full flex items-center justify-between p-md text-left bg-surface-container-lowest hover:bg-surface-container-low transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                        >
                            <span class="font-label-md text-label-md text-on-surface">Comment contacter AGED ?</span>
                            <x-icon name="expand_more" class="w-5 h-5 text-on-surface-variant transition-transform duration-300 ease-in-out" x-bind:class="{ 'rotate-180': openItem === 5 }" aria-hidden="true" />
                        </button>
                        <div
                            id="faq-5"
                            x-show="openItem === 5"
                            x-cloak
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 -translate-y-1"
                            class="p-md border-t border-outline-variant bg-surface-container-low"
                        >
                            <p class="font-body-md text-body-md text-on-surface-variant">
                                Vous pouvez contacter l'équipe AGED via le formulaire de contact disponible sur la plateforme ou par email. Les coordonnées précises seront communiquées lors du lancement officiel.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-lg bg-surface-container-low" aria-labelledby="contact-rapide-title" x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out max-w-3xl mx-auto px-margin-mobile md:px-margin-desktop text-center">
                <div class="mb-md">
                    <h2 id="contact-rapide-title" class="font-headline-md text-headline-md text-on-surface mb-xs">
                        Une question sur AGED ?
                    </h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Notre équipe est disponible pour vous accompagner dans votre recherche.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row justify-center gap-sm">
                    <a
                        href="https://wa.me/2250586768432"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest px-md min-h-12 font-label-md text-label-md text-on-surface transition-all duration-300 hover:bg-surface-container-low hover:text-primary hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                        aria-label="Contacter AGED via WhatsApp au +225 05 86 76 84 32"
                    >
                        {{-- WhatsApp brand SVG icon --}}
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        <span>WhatsApp</span>
                    </a>
                    <a
                        href="tel:+2250586768432"
                        class="inline-flex items-center justify-center gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest px-md min-h-12 font-label-md text-label-md text-on-surface transition-all duration-300 hover:bg-surface-container-low hover:text-primary hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                        aria-label="Appeler AGED au +225 05 86 76 84 32"
                    >
                        <x-icon name="call" class="w-5 h-5" aria-hidden="true" />
                        <span>Appeler</span>
                    </a>
                    <div x-data="{ copied: false }">
                        <a
                            href="mailto:agedivoire@gmail.com"
                            @click="
                                if (navigator.clipboard) {
                                    navigator.clipboard.writeText('agedivoire@gmail.com');
                                    copied = true;
                                    setTimeout(() => copied = false, 3000);
                                }
                                window.open('https://mail.google.com/mail/?view=cm&fs=1&to=agedivoire@gmail.com', '_blank');
                            "
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center gap-3 rounded-lg border border-outline-variant bg-surface-container-lowest px-md min-h-12 w-full sm:w-auto font-label-md text-label-md text-on-surface transition-all duration-300 hover:bg-surface-container-low hover:text-primary hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                            aria-label="Envoyer un email à AGED à agedivoire@gmail.com"
                        >
                            <span x-show="!copied" class="flex items-center justify-center"><x-icon name="mail" class="w-5 h-5" aria-hidden="true" /></span><span x-show="copied" x-cloak class="flex items-center justify-center text-emerald-600"><x-icon name="check" class="w-5 h-5" aria-hidden="true" /></span>
                            <span x-text="copied ? 'Email copié !' : 'Nous contacter'">Nous contacter</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative overflow-hidden bg-primary" aria-labelledby="final-cta-title" x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary-600 to-primary-700" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-primary-700/50 to-transparent" aria-hidden="true"></div>
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-2xl h-32 bg-primary-500/30 blur-3xl opacity-50 pointer-events-none" aria-hidden="true"></div>
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'" class="transform transition-all duration-700 ease-out relative z-10 max-w-4xl mx-auto px-margin-mobile md:px-margin-desktop py-xl text-center">
                <p class="font-label-sm text-label-sm text-on-primary-container uppercase tracking-wide mb-sm">
                    Commencer avec AGED
                </p>
                <h2 id="final-cta-title" class="font-display text-h1 md:text-display text-white mb-sm">
                    Prêt à commencer ?
                </h2>
                <p class="max-w-2xl mx-auto font-body-lg text-body-lg text-white/85 mb-lg">
                    Commencez dès maintenant à trouver un accompagnement adapté aux besoins de votre enfant.
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-sm">
                    <x-button tag="a" href="{{ route('tutors.index') }}" variant="secondary" size="large" class="w-full sm:w-auto gap-2 border-white bg-white text-primary hover:bg-surface-container-low transition-all duration-300 ease-in-out hover:scale-105 hover:shadow-lg active:scale-95">
                        <x-icon name="search" class="w-4 h-4" aria-hidden="true" />
                        <span>Trouver un répétiteur</span>
                    </x-button>
                    <x-button tag="a" href="{{ route('register') }}" variant="ghost" size="large" class="w-full sm:w-auto gap-2 border-white/40 text-white hover:bg-white/10 focus:ring-white/50 focus:ring-offset-primary transition-all duration-300 ease-in-out hover:scale-105 hover:shadow-lg active:scale-95">
                        <x-icon name="school" class="w-4 h-4" aria-hidden="true" />
                        <span>Devenir répétiteur</span>
                    </x-button>
                </div>
            </div>
        </section>
    </main>

    <x-footer />
    @env('local')
        <div id="agentation-root"></div>
        @vite('resources/js/agentation.jsx')
    @endenv
</body>
</html>
