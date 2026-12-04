<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>À Propos | AGED</title>
    <meta name="description" content="Découvrez l'histoire, la mission, la vision et les valeurs d'AGED — la plateforme de mise en relation entre parents et tuteurs qualifiés en Côte d'Ivoire.">

    <x-_theme-head />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body-md min-h-screen flex flex-col antialiased">

    <x-navbar active="a-propos" />

    <main class="flex-grow">

        {{-- ── En-tête de page ── --}}
        <section class="py-xl bg-surface-container-lowest border-b border-outline-variant">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop text-center">
                <div class="w-16 h-16 rounded-2xl bg-primary-container text-on-primary flex items-center justify-center mx-auto mb-md opacity-0 animate-fade-in-up" style="animation-delay: 0ms;">
                    <x-icon name="schedule" class="w-8 h-8" />
                </div>
                <h1 class="font-display text-display text-on-background mb-sm opacity-0 animate-fade-in-up" style="animation-delay: 100ms;">
                    À Propos d'AGED
                </h1>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto opacity-0 animate-fade-in-up" style="animation-delay: 200ms;">
                    Accompagnement, Guidance, Excellence, Développement — quatre mots qui résument notre engagement
                    envers chaque élève et chaque famille que nous accompagnons.
                </p>
            </div>
        </section>

        {{-- ── Notre Histoire ── --}}
        <section class="py-xl bg-background"
                 x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-xl items-center">
                    <div data-aos="fade-right"
                         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                         class="transform transition-all duration-700 ease-out space-y-gutter">
                        <div class="flex items-center gap-sm mb-md">
                            <div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
                                <x-icon name="history_edu" class="w-5.5 h-5.5" />
                            </div>
                            <h2 class="font-headline-lg text-headline-lg text-on-surface">Notre Histoire</h2>
                        </div>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            AGED est née d'un constat simple : en Côte d'Ivoire, des milliers d'élèves peinent à trouver
                            un accompagnement scolaire de qualité et de confiance, tandis que de nombreux enseignants
                            et jeunes diplômés cherchent à mettre leurs compétences au service des familles.
                        </p>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            Fondée à Abidjan, notre plateforme a été conçue pour combler ce fossé en offrant un espace
                            sécurisé, transparent et simple d'utilisation, où parents et tuteurs se trouvent, se choisissent
                            et collaborent pour la réussite de chaque enfant.
                        </p>
                    </div>
                    <div
                        data-aos="fade-left"
                        x-data="{
                            started: false,
                            count1: 0,
                            count2: 0,
                            count3: 0,
                            start() {
                                if (this.started) return;
                                this.started = true;
                                const duration = 1500;
                                const stepTime = 25;
                                const steps = duration / stepTime;
                                let currentStep = 0;
                                const timer = setInterval(() => {
                                    currentStep++;
                                    const progress = Math.min(1, currentStep / steps);
                                    this.count1 = Math.floor(progress * 1000);
                                    this.count2 = Math.floor(progress * 5000);
                                    this.count3 = Math.floor(progress * 98);
                                    if (currentStep >= steps) {
                                        clearInterval(timer);
                                        this.count1 = 1000;
                                        this.count2 = 5000;
                                        this.count3 = 98;
                                    }
                                }, stepTime);
                            }
                        }"
                        x-intersect.once="start()"
                        class="bg-surface-container-low rounded-xl border border-outline-variant p-xl flex flex-col gap-md hover:shadow-xl transition-shadow"
                    >
                        <div data-aos="fade-up" data-aos-delay="100" class="flex flex-col items-center md:items-start text-center md:text-left px-md">
                            <div class="font-display text-display text-primary font-bold leading-none tabular-nums" x-text="count1 > 0 ? count1.toLocaleString('fr-FR') + '+' : '1 000+'">1 000+</div>
                            <div class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mt-1">Tuteurs Qualifiés</div>
                        </div>
                        <div class="border-t border-outline-variant"></div>
                        <div data-aos="fade-up" data-aos-delay="200" class="flex flex-col items-center md:items-start text-center md:text-left px-md">
                            <div class="font-display text-display text-primary font-bold leading-none tabular-nums" x-text="count2 > 0 ? count2.toLocaleString('fr-FR') + '+' : '5 000+'">5 000+</div>
                            <div class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mt-1">Élèves Accompagnés</div>
                        </div>
                        <div class="border-t border-outline-variant"></div>
                        <div data-aos="fade-up" data-aos-delay="300" class="flex flex-col items-center md:items-start text-center md:text-left px-md">
                            <div class="font-display text-display text-primary font-bold leading-none tabular-nums" x-text="count3 > 0 ? count3 + ' %' : '98 %'">98 %</div>
                            <div class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mt-1">Taux de Satisfaction</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ── Mission & Vision ── --}}
        <section class="py-xl bg-surface-container-lowest border-y border-outline-variant"
                 x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-lg">

                    {{-- Mission --}}
                    <div data-aos="fade-up" data-aos-delay="100"
                         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                         class="transform transition-all duration-700 ease-out bg-surface-container-low p-lg rounded-xl border border-outline-variant space-y-sm group hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                        <div class="w-12 h-12 rounded-lg bg-primary-container text-on-primary flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                            <x-icon name="flag" class="w-6 h-6" />
                        </div>
                        <h2 class="font-headline-md text-headline-md text-on-surface">Notre Mission</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            Rendre l'éducation de qualité accessible à toutes les familles en Côte d'Ivoire, en mettant
                            en relation des élèves de tous niveaux avec des tuteurs compétents, vérifiés et passionnés
                            par la transmission du savoir.
                        </p>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            Nous nous engageons à simplifier le parcours de chaque parent : trouver le bon tuteur
                            ne doit pas être une source d'inquiétude, mais une étape naturelle vers la réussite de son enfant.
                        </p>
                    </div>

                    {{-- Vision --}}
                    <div data-aos="fade-up" data-aos-delay="200"
                         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                         class="transform transition-all duration-700 ease-out bg-surface-container-low p-lg rounded-xl border border-outline-variant space-y-sm group hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                        <div class="w-12 h-12 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                            <x-icon name="visibility" class="w-6 h-6" />
                        </div>
                        <h2 class="font-headline-md text-headline-md text-on-surface">Notre Vision</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            Devenir la plateforme de référence en Afrique de l'Ouest pour la mise en relation entre
                            familles et répétiteurs qualifiés, en construisant un écosystème éducatif fondé sur
                            la confiance, l'excellence et l'innovation pédagogique.
                        </p>
                        <p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
                            Nous croyons qu'un enfant bien accompagné aujourd'hui est un citoyen accompli demain.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        {{-- ── Nos Valeurs ── --}}
        <section class="py-xl bg-background"
                 x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">

                <div data-aos="fade-up"
                     :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                     class="transform transition-all duration-700 ease-out text-center max-w-xl mx-auto mb-lg">
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Nos Valeurs</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Six engagements qui guident chacune de nos décisions et chacune de nos interactions.
                    </p>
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
                            <div data-aos="fade-up" data-aos-delay="100" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-primary-container text-on-primary flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
                                    <x-icon name="verified" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Intégrité</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Transparence totale dans nos processus de sélection et nos relations avec les familles.
                                </p>
                            </div>

                            <div data-aos="fade-up" data-aos-delay="200" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-secondary/10 text-secondary border border-secondary/30 flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
                                    <x-icon name="favorite" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Bienveillance</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Approche pédagogique centrée sur l'élève, avec patience et encouragement.
                                </p>
                            </div>

                            <div data-aos="fade-up" data-aos-delay="300" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-tertiary/10 text-tertiary border border-tertiary/30 flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
                                    <x-icon name="trending_up" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Excellence</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Recherche constante de la qualité pédagogique et des résultats tangibles.
                                </p>
                            </div>

                            <div data-aos="fade-up" data-aos-delay="400" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-primary-container text-on-primary flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
                                    <x-icon name="groups" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Inclusion</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Accessibilité pour tous les élèves, quel que soit leur niveau ou leur parcours.
                                </p>
                            </div>

                            <div data-aos="fade-up" data-aos-delay="500" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-secondary/10 text-secondary border border-secondary/30 flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
                                    <x-icon name="psychology" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Innovation</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Utilisation des meilleures pratiques pédagogiques et outils numériques modernes.
                                </p>
                            </div>

                            <div data-aos="fade-up" data-aos-delay="600" class="w-72 sm:w-80 shrink-0 bg-surface-container-low p-lg rounded-xl border border-outline-variant flex flex-col gap-sm shadow-subtle hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                                <div class="w-12 h-12 rounded-lg bg-tertiary/10 text-tertiary border border-tertiary/30 flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
                                    <x-icon name="handshake" class="w-6 h-6" />
                                </div>
                                <h3 class="font-headline-sm text-headline-sm text-on-surface">Engagement</h3>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Suivi personnalisé et accompagnement continu tout au long de l'année scolaire.
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Excellence — valeur mise en avant --}}
                <div data-aos="fade-up" data-aos-delay="200"
                     :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                     class="transform transition-all duration-700 ease-out delay-300 mt-lg p-lg bg-primary-container/20 rounded-xl border border-primary/20 flex gap-md items-start hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-110">
                        <x-icon name="military_tech" class="w-7 h-7" />
                    </div>
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-on-surface mb-xs">Excellence</h3>
                        <p class="font-body-md text-body-md text-on-surface-variant">
                            L'excellence n'est pas un objectif ponctuel — c'est un standard quotidien. Chez AGED, nous visons
                            l'excellence à chaque cours, pour chaque élève, dans chaque interaction. C'est pourquoi nous
                            sélectionnons nos tuteurs avec rigueur et évaluons continuellement la qualité de leur enseignement.
                        </p>
                    </div>
                </div>

            </div>
        </section>

        {{-- ── Notre Équipe ── --}}
        <section class="py-xl bg-surface-container-lowest border-t border-outline-variant"
                 x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">

                {{-- En-tête de section --}}
                <div data-aos="fade-up"
                     :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                     class="transform transition-all duration-700 ease-out text-center max-w-xl mx-auto mb-lg">
                    <div class="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/10 px-sm py-xs text-primary font-label-sm text-label-sm mb-sm">
                        <x-icon name="groups" class="w-4 h-4" aria-hidden="true" />
                        <span>Les personnes derrière AGED</span>
                    </div>
                    <h2 class="font-headline-lg text-headline-lg text-on-surface mb-xs">Notre Équipe</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Une équipe passionnée, unie par la conviction que chaque enfant mérite
                        un accompagnement scolaire de qualité.
                    </p>
                </div>

                {{-- Grille des 3 membres --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-lg">

                    {{-- Carte 1 — Fondateur & CEO --}}
                    <div data-aos="fade-up" data-aos-delay="100"
                         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                         class="transform transition-all duration-700 ease-out delay-150
                                bg-surface-container-low rounded-xl border border-outline-variant
                                p-lg flex flex-col items-center text-center gap-sm
                                hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">

                        {{-- Avatar initiales --}}
                        <div class="w-20 h-20 rounded-2xl bg-primary-container text-on-primary
                                    flex items-center justify-center
                                    text-headline-md font-headline-md
                                    ring-4 ring-primary/10 group-hover:ring-primary/30
                                    transition-transform duration-300 group-hover:scale-110 shrink-0"
                             aria-hidden="true">
                            KA
                        </div>

                        {{-- Infos --}}
                        <div class="space-y-xs">
                            <h3 class="font-headline-sm text-headline-sm text-on-surface">Kouassi Amos</h3>
                            <span class="inline-flex items-center gap-1 rounded-full border border-primary/20 bg-primary/10
                                         px-sm py-xs font-label-sm text-label-sm text-primary">
                                <x-icon name="star" class="w-3.5 h-3.5" aria-hidden="true" />
                                Fondateur &amp; CEO
                            </span>
                        </div>

                    </div>

                    {{-- Carte 2 — Directrice Pédagogique --}}
                    <div data-aos="fade-up" data-aos-delay="200"
                         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                         class="transform transition-all duration-700 ease-out delay-300
                                bg-surface-container-low rounded-xl border border-outline-variant
                                p-lg flex flex-col items-center text-center gap-sm
                                hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">

                        <div class="w-20 h-20 rounded-2xl bg-secondary/10 text-secondary border border-secondary/30
                                    flex items-center justify-center
                                    text-headline-md font-headline-md
                                    ring-4 ring-secondary/10 group-hover:ring-secondary/30
                                    transition-transform duration-300 group-hover:scale-110 shrink-0"
                             aria-hidden="true">
                            NY
                        </div>

                        <div class="space-y-xs">
                            <h3 class="font-headline-sm text-headline-sm text-on-surface">N'Goran Yolande</h3>
                            <span class="inline-flex items-center gap-1 rounded-full border border-secondary/20 bg-secondary/10
                                         px-sm py-xs font-label-sm text-label-sm text-secondary">
                                <x-icon name="school" class="w-3.5 h-3.5" aria-hidden="true" />
                                Directrice Pédagogique
                            </span>
                        </div>

                    </div>

                    {{-- Carte 3 — Responsable Technique --}}
                    <div data-aos="fade-up" data-aos-delay="300"
                         :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                         class="transform transition-all duration-700 ease-out delay-500
                                bg-surface-container-low rounded-xl border border-outline-variant
                                p-lg flex flex-col items-center text-center gap-sm
                                hover:shadow-xl hover:-translate-y-2 transition-all duration-300 group">

                        <div class="w-20 h-20 rounded-2xl bg-tertiary/10 text-tertiary border border-tertiary/30
                                    flex items-center justify-center
                                    text-headline-md font-headline-md
                                    ring-4 ring-tertiary/10 group-hover:ring-tertiary/30
                                    transition-transform duration-300 group-hover:scale-110 shrink-0"
                             aria-hidden="true">
                            DM
                        </div>

                        <div class="space-y-xs">
                            <h3 class="font-headline-sm text-headline-sm text-on-surface">Diallo Mamadou</h3>
                            <span class="inline-flex items-center gap-1 rounded-full border border-tertiary/20 bg-tertiary/10
                                         px-sm py-xs font-label-sm text-label-sm text-tertiary">
                                <x-icon name="code" class="w-3.5 h-3.5" aria-hidden="true" />
                                Responsable Technique
                            </span>
                        </div>

                    </div>

                </div>

            </div>
        </section>

        {{-- ── CTA ── --}}
        <section class="py-xl bg-surface-container-lowest border-t border-outline-variant"
                 x-data="{ shown: false }" x-intersect:enter="shown = true" x-intersect:leave="shown = false">
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-12'"
                 class="transform transition-all duration-700 ease-out max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop text-center">
                <h2 class="font-headline-md text-headline-md text-on-surface mb-sm" data-aos="fade-zoom-in">Rejoignez la communauté AGED</h2>
                <p class="font-body-md text-body-md text-on-surface-variant mb-lg" data-aos="fade-zoom-in">
                    Parent à la recherche d'un tuteur, ou répétiteur souhaitant partager vos compétences — AGED est fait pour vous.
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
                        Rejoindre AGED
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
