<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nos Services | AGED</title>
    <meta name="description" content="Découvrez les services de cours particuliers AGED : primaire, collège, lycée, préparation aux examens et cours à domicile en Côte d'Ivoire.">

    <x-_theme-head />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col antialiased">

    <x-navbar active="services" />

    <main class="flex-grow">

        {{-- ── En-tête de page ── --}}
        <section class="py-xl bg-surface-container-lowest border-b border-outline-variant">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop text-center">
                <div class="w-16 h-16 rounded-2xl bg-primary-container text-on-primary flex items-center justify-center mx-auto mb-md opacity-0 animate-fade-in-up" style="animation-delay: 0ms;">
                    <x-icon name="school" class="w-8 h-8" />
                </div>
                <h1 class="font-display text-display text-on-background mb-sm opacity-0 animate-fade-in-up" style="animation-delay: 100ms;">
                    Nos Services
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto opacity-0 animate-fade-in-up" style="animation-delay: 200ms;">
                    AGED met en relation les familles avec des tuteurs qualifiés pour un accompagnement
                    personnalisé et à domicile, à tous les niveaux scolaires.
                </p>
            </div>
        </section>

        {{-- ── Niveaux scolaires ── --}}
        <section class="py-xl bg-background"
                 x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">

                <div data-aos="fade-up"
                     :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                     class="transform transition-all duration-700 ease-out text-center max-w-xl mx-auto mb-lg">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Par niveau scolaire</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Des tuteurs disponibles du primaire jusqu'aux classes préparatoires.</p>
                </div>

                <div
                    :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                    class="transform transition-all duration-700 ease-out delay-150 relative overflow-hidden"
                    x-data="{ isPaused: false }"
                    @mouseenter="isPaused = true"
                    @mouseleave="isPaused = false"
                    @touchstart="isPaused = true"
                    @touchend="isPaused = false"
                >
                    <div
                        class="animate-marquee-scroll gap-lg py-sm"
                        :class="{ 'paused': isPaused }"
                    >
                        @foreach(range(1, 2) as $repeat)
                            {{-- Primaire --}}
                            <div data-aos="fade-up" data-aos-delay="100" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-primary-container text-on-primary flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    <x-icon name="child_care" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">École Primaire</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant flex-grow">
                                    CP, CE1, CE2, CM1, CM2 — lecture, calcul, écriture et éveil. Un accompagnement bienveillant pour poser de solides bases dès le début.
                                </p>
                                <div class="flex flex-wrap gap-xs pt-sm">
                                    <x-badge variant="primary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Français</x-badge>
                                    <x-badge variant="primary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Mathématiques</x-badge>
                                    <x-badge variant="primary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Éveil</x-badge>
                                </div>
                            </div>

                            {{-- Collège --}}
                            <div data-aos="fade-up" data-aos-delay="200" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-secondary/10 text-secondary border border-secondary/30 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    <x-icon name="menu_book" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Collège</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant flex-grow">
                                    6e, 5e, 4e, 3e — soutien scolaire ciblé pour consolider les acquis et préparer le BEPC avec sérénité.
                                </p>
                                <div class="flex flex-wrap gap-xs pt-sm">
                                    <x-badge variant="secondary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Maths</x-badge>
                                    <x-badge variant="secondary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Français</x-badge>
                                    <x-badge variant="secondary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Anglais</x-badge>
                                    <x-badge variant="secondary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Sciences</x-badge>
                                </div>
                            </div>

                            {{-- Lycée --}}
                            <div data-aos="fade-up" data-aos-delay="300" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-tertiary/10 text-tertiary border border-tertiary/30 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    <x-icon name="science" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Lycée</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant flex-grow">
                                    Seconde, Première, Terminale — toutes les séries (A, B, C, D). Préparation au Baccalauréat avec des tuteurs spécialisés par matière.
                                </p>
                                <div class="flex flex-wrap gap-xs pt-sm">
                                    <x-badge variant="tertiary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Physique-Chimie</x-badge>
                                    <x-badge variant="tertiary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">SVT</x-badge>
                                    <x-badge variant="tertiary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Philosophie</x-badge>
                                </div>
                            </div>

                            {{-- Préparation examens --}}
                            <div data-aos="fade-up" data-aos-delay="400" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-error/10 text-error border border-error/30 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    <x-icon name="assignment" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Préparation aux Examens</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant flex-grow">
                                    BEPC, BAC, concours d'entrée aux grandes écoles — programmes de révision intensifs et méthodologie des épreuves.
                                </p>
                                <div class="flex flex-wrap gap-xs pt-sm">
                                    <x-badge variant="error" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">BEPC</x-badge>
                                    <x-badge variant="error" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">BAC</x-badge>
                                    <x-badge variant="error" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Concours</x-badge>
                                </div>
                            </div>

                            {{-- Cours particuliers --}}
                            <div data-aos="fade-up" data-aos-delay="500" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-primary-container text-on-primary flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    <x-icon name="person_book" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Cours Particuliers</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant flex-grow">
                                    Sessions individuelles 100 % personnalisées. Le tuteur s'adapte au rythme, au profil et aux lacunes spécifiques de votre enfant.
                                </p>
                                <div class="flex flex-wrap gap-xs pt-sm">
                                    <x-badge variant="primary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">1 élève / tuteur</x-badge>
                                    <x-badge variant="primary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Sur mesure</x-badge>
                                </div>
                            </div>

                            {{-- Cours à domicile --}}
                            <div data-aos="fade-up" data-aos-delay="600" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-tertiary/10 text-tertiary border border-tertiary/30 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                    <x-icon name="home" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Cours à Domicile</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant flex-grow">
                                    Le tuteur se déplace chez vous à Abidjan et dans les principales villes de Côte d'Ivoire.
                                </p>
                                <div class="flex flex-wrap gap-xs pt-sm">
                                    <x-badge variant="tertiary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Abidjan</x-badge>
                                    <x-badge variant="tertiary" size="sm" class="transition-colors duration-200 group-hover:bg-blue-50 group-hover:text-blue-700 dark:group-hover:bg-primary/20 dark:group-hover:text-primary-200">Déplacement tuteur</x-badge>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ── CTA ── --}}
        <section class="py-xl bg-surface-container-lowest border-t border-outline-variant"
                 x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                 class="transform transition-all duration-700 ease-out max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop text-center">
                <h2 class="font-headline-md text-headline-md text-on-surface mb-sm" data-aos="fade-up">Prêt à trouver le bon tuteur ?</h2>
                <p class="font-body-md text-body-md text-on-surface-variant mb-lg" data-aos="fade-up">
                    Parcourez notre sélection de tuteurs certifiés et trouvez celui qui correspond au profil de votre enfant.
                </p>
                <div class="flex flex-col sm:flex-row gap-sm justify-center">
                    <a href="{{ route('tutors.index') }}"
                       class="bg-primary-container text-on-primary font-label-md text-label-md h-12 px-lg rounded-lg shadow-subtle flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 transition-all duration-300 ease-in-out hover:scale-105 hover:shadow-lg active:scale-95">
                        <x-icon name="search" class="w-5 h-5" />
                        Trouver un tuteur
                    </a>
                    <a href="{{ route('register') }}"
                       class="bg-surface-container-lowest border border-outline-variant text-on-background font-label-md text-label-md h-12 px-lg rounded-lg shadow-subtle flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 transition-all duration-300 ease-in-out hover:scale-105 hover:shadow-lg active:scale-95">
                        <x-icon name="person_add" class="w-5 h-5" />
                        Devenir tuteur
                    </a>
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
