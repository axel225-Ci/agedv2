<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <x-_theme-head />

        <title>{{ config('app.name', 'AGED Tutoring Platform') }}</title>

        <!-- Fonts & Material Symbols -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-background text-on-background font-body-md min-h-screen flex flex-col items-center justify-center p-margin-mobile md:p-margin-desktop antialiased relative">
        {{-- Lien d'évitement accessible --}}
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2.5 focus:bg-primary focus:text-on-primary focus:font-label-md focus:text-xs focus:rounded-xl focus:shadow-elevated focus:outline-none focus:ring-2 focus:ring-primary/50">
            Aller au formulaire
        </a>

        {{-- Bascule de thème discrète en haut à droite --}}
        <div class="fixed top-4 right-4 z-40">
            <button
                type="button"
                x-data
                @click="$store.agedTheme.toggle()"
                :aria-label="$store.agedTheme.mode === 'dark' ? 'Passer en mode clair' : 'Passer en mode sombre'"
                class="flex h-10 w-10 items-center justify-center rounded-xl text-on-surface-variant bg-surface-container-lowest/80 dark:bg-surface-container-low/80 backdrop-blur-sm border border-outline-variant/60 shadow-subtle hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 transition-all active:scale-95"
            >
                <x-icon name="dark_mode" class="w-5 h-5 dark:hidden" aria-hidden="true" />
                <x-icon name="light_mode" class="w-5 h-5 hidden dark:inline" aria-hidden="true" />
            </button>
        </div>

        <div class="w-full max-w-md" x-data="{ shown: false }" x-cloak x-init="$nextTick(() => shown = true)">
            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                 class="transform transition-all duration-500 ease-out text-center mb-md motion-reduce:transform-none motion-reduce:transition-none">
                <a href="{{ route('home') }}" class="inline-block rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 dark:focus:ring-offset-surface-container-lowest transition-transform active:scale-95" aria-label="AGED — Accueil">
                    <img src="{{ asset('img/aged-logo.svg') }}" alt="AGED" class="h-12 sm:h-14 w-auto object-contain mx-auto dark:brightness-125">
                </a>
            </div>

            <main id="main-content"
                  :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
                  class="transform transition-all duration-700 ease-out delay-100 w-full bg-surface-container-lowest dark:bg-surface-container-low border border-outline-variant/80 rounded-2xl p-6 sm:p-8 shadow-elevated focus:outline-none motion-reduce:transform-none motion-reduce:transition-none"
                  tabindex="-1">
                {{ $slot }}
            </main>

            <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-2'"
                 class="transform transition-all duration-500 ease-out delay-200 text-center mt-md motion-reduce:transform-none motion-reduce:transition-none">
                <a href="{{ route('home') }}" class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary transition-colors inline-flex items-center gap-1.5 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 rounded-lg px-2 py-1">
                    <x-icon name="arrow_back" class="w-4 h-4" />
                    <span>Retour à l'accueil</span>
                </a>
            </div>
        </div>
        @env('local')
            <div id="agentation-root"></div>
            @vite('resources/js/agentation.jsx')
        @endenv
    </body>
</html>
