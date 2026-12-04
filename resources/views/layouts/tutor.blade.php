<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <x-_theme-head />

        <title>{{ config('app.name', 'AGED') }} — Espace Répétiteur</title>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @env('local')
            @vite('resources/js/agentation.jsx')
        @endenv
    </head>
    <body class="bg-background text-on-background font-body-md min-h-screen flex flex-col antialiased"
          x-data="{ mobileMenuOpen: false }"
          x-init="$watch('mobileMenuOpen', val => document.body.classList.toggle('overflow-hidden', val))"
          @keydown.escape.window="mobileMenuOpen = false">

        {{-- Lien d'évitement accessible --}}
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2.5 focus:bg-primary focus:text-on-primary focus:font-label-md focus:text-xs focus:rounded-xl focus:shadow-elevated focus:outline-none focus:ring-2 focus:ring-primary/50">
            Aller au contenu principal
        </a>

        <!-- ========================================================================= -->
        <!-- EN-TÊTE PRINCIPAL ESPACE TUTEUR / RÉPÉTITEUR                              -->
        <!-- ========================================================================= -->
        <header class="sticky top-0 z-40 bg-surface-container-lowest/95 backdrop-blur border-b border-outline-variant">
            <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                <div class="h-16 flex items-center justify-between gap-4">
                    
                    <!-- Logo & Identité -->
                    <div class="flex items-center gap-3">
                        <!-- Hamburger Mobile -->
                        <button type="button"
                                @click="mobileMenuOpen = !mobileMenuOpen"
                                class="md:hidden p-2 -ml-2 rounded-xl text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary/50"
                                aria-label="Ouvrir le menu de navigation"
                                aria-controls="mobile-tutor-drawer"
                                x-bind:aria-expanded="mobileMenuOpen.toString()">
                            <x-icon name="menu" class="w-6 h-6" />
                        </button>

                        <a href="{{ route('home') }}" class="flex items-center rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2" aria-label="AGED — Accueil">
                            <img src="{{ asset('img/aged-logo.svg') }}" alt="AGED" class="h-10 sm:h-11 w-auto object-contain dark:brightness-125 transition-opacity hover:opacity-90" />
                        </a>
                    </div>

                    <!-- Actions & Profil à Droite -->
                    <div class="flex items-center gap-2.5">
                        <!-- Bascule Dark Mode unifiée avec le store Alpine AGED -->
                        <button type="button"
                                x-data
                                @click="$store.agedTheme.toggle()"
                                class="flex h-10 w-10 items-center justify-center rounded-xl text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low dark:hover:bg-surface-container focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 transition-all active:scale-95"
                                :aria-label="$store.agedTheme.mode === 'dark' ? 'Passer en mode clair' : 'Passer en mode sombre'">
                            <x-icon name="dark_mode" class="w-5 h-5 dark:hidden" aria-hidden="true" />
                            <x-icon name="light_mode" class="w-5 h-5 hidden dark:inline text-secondary" aria-hidden="true" />
                        </button>

                        <!-- Menu déroulant Profil Tuteur -->
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                            <button @click="open = !open"
                                    type="button"
                                    class="flex items-center gap-2 p-1 rounded-lg hover:bg-surface-container-low transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50"
                                    aria-expanded="false"
                                    :aria-expanded="open.toString()">
                                <x-avatar :src="Auth::user()->avatar_url" :name="Auth::user()->name" size="sm" variant="primary" />
                                <span class="hidden lg:block text-xs font-semibold text-on-surface max-w-[120px] truncate">
                                    {{ Auth::user()->name }}
                                </span>
                                <x-icon name="chevron-down" class="w-4 h-4 text-on-surface-variant" />
                            </button>

                            <!-- Dropdown -->
                            <div x-show="open"
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-48 bg-surface-container-lowest border border-outline-variant rounded-xl shadow-elevated py-1.5 z-50">
                                
                                <div class="px-3 py-2 border-b border-outline-variant/60">
                                    <p class="text-xs font-semibold text-on-surface truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] text-on-surface-variant truncate">{{ Auth::user()->email }}</p>
                                </div>

                                <a href="{{ route('profile.edit') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-on-surface hover:bg-surface-container-low transition-colors">
                                    <x-icon name="settings" class="w-4 h-4 text-outline" />
                                    <span>Mon Profil &amp; Paramètres</span>
                                </a>

                                <a href="{{ route('home') }}"
                                   class="flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-on-surface hover:bg-surface-container-low transition-colors">
                                    <x-icon name="globe" class="w-4 h-4 text-outline" />
                                    <span>Retour au site public</span>
                                </a>

                                <form method="POST" action="{{ route('logout') }}" class="border-t border-outline-variant/60 pt-1">
                                    @csrf
                                    <button type="submit"
                                            class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-medium text-error hover:bg-error/10 transition-colors text-left">
                                        <x-icon name="log-out" class="w-4 h-4" />
                                        <span>Déconnexion</span>
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>

                </div>

                <!-- ===================================================================== -->
                <!-- BARRE D'ONGLETS / NAVIGATION INTERNE DU TUTEUR                        -->
                <!-- ===================================================================== -->
                <nav class="hidden md:flex items-center gap-1 border-t border-outline-variant/60 -mb-px overflow-x-auto"
                     aria-label="Navigation de l'espace répétiteur">
                    
                    <!-- 🏠 1. Tableau de bord -->
                    <a href="{{ route('tutor.dashboard') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs font-semibold border-b-2 transition-all duration-default {{ request()->routeIs('tutor.dashboard') || request()->routeIs('repetiteur.dashboard') ? 'border-primary text-primary bg-primary/5' : 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant' }}"
                       {{ request()->routeIs('tutor.dashboard') || request()->routeIs('repetiteur.dashboard') ? 'aria-current="page"' : '' }}>
                        <x-icon name="layout-dashboard" class="w-4 h-4" />
                        <span>Tableau de bord</span>
                    </a>

                    <!-- 📥 2. Demandes de Cours -->
                    <a href="{{ route('tutor.bookings.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs font-semibold border-b-2 transition-all duration-default {{ request()->routeIs('tutor.bookings.*') ? 'border-primary text-primary bg-primary/5' : 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant' }}"
                       {{ request()->routeIs('tutor.bookings.*') ? 'aria-current="page"' : '' }}>
                        <x-icon name="inbox" class="w-4 h-4" />
                        <span>Demandes de Cours</span>
                    </a>

                    <!-- 👥 2. Mes Élèves (Déverrouillé) -->
                    <a href="{{ route('tutor.students.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs font-semibold border-b-2 transition-all duration-default {{ request()->routeIs('tutor.students.*') ? 'border-primary text-primary bg-primary/5' : 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant' }}"
                       {{ request()->routeIs('tutor.students.*') ? 'aria-current="page"' : '' }}>
                        <x-icon name="users" class="w-4 h-4" />
                        <span>Mes Élèves</span>
                    </a>

                    <!-- 💳 3. Rémunération & Paie (Déverrouillé) -->
                    <a href="{{ route('tutor.payroll.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs font-semibold border-b-2 transition-all duration-default {{ request()->routeIs('tutor.payroll.*') ? 'border-primary text-primary bg-primary/5' : 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant' }}"
                       {{ request()->routeIs('tutor.payroll.*') ? 'aria-current="page"' : '' }}>
                        <x-icon name="wallet" class="w-4 h-4" />
                        <span>Rémunération &amp; Paie</span>
                    </a>

                    <!-- ⚙️ 4. Mon Profil & Compte -->
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs font-semibold border-b-2 border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant transition-all duration-default {{ request()->routeIs('profile.edit') ? 'border-primary text-primary bg-primary/5' : '' }}">
                        <x-icon name="settings" class="w-4 h-4" />
                        <span>Mon Profil &amp; Paramètres</span>
                    </a>

                </nav>
            </div>
        </header>

        <!-- ========================================================================= -->
        <!-- BACKDROP OVERLAY MOBILE                                                   -->
        <!-- ========================================================================= -->
        <div x-show="mobileMenuOpen"
             x-cloak
             @click="mobileMenuOpen = false"
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-black/50 backdrop-blur-xs z-50 md:hidden"
             style="display: none;"
             aria-hidden="true">
        </div>

        <!-- ========================================================================= -->
        <!-- TIROIR LATÉRAL GAUCHE (DRAWER MOBILE TUTEUR)                              -->
        <!-- ========================================================================= -->
        <aside id="mobile-tutor-drawer"
               x-show="mobileMenuOpen"
               x-cloak
               @keydown.escape.window="mobileMenuOpen = false"
               x-transition:enter="transition ease-out duration-300"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition ease-in duration-200"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full"
               class="fixed inset-y-0 left-0 z-50 flex h-full w-[85%] max-w-[320px] flex-col bg-surface-container-lowest border-r border-outline-variant shadow-floating md:hidden"
               role="dialog"
               aria-modal="true"
               aria-label="Menu de navigation tuteur"
               style="display: none;">
            
            <!-- En-tête du Tiroir -->
            <div class="h-16 px-5 flex items-center justify-between border-b border-outline-variant shrink-0">
                <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="flex items-center rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2" aria-label="AGED — Accueil">
                    <img src="{{ asset('img/aged-logo.svg') }}" alt="AGED" class="h-10 sm:h-11 w-auto object-contain dark:brightness-125" />
                </a>
                <button type="button"
                        @click="mobileMenuOpen = false"
                        class="p-1.5 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary/50"
                        aria-label="Fermer le menu de navigation">
                    <x-icon name="x" class="w-5 h-5" />
                </button>
            </div>

            <!-- Mini Profil Utilisateur -->
            <div class="p-4 border-b border-outline-variant/60 bg-surface-container-low/40 shrink-0">
                <div class="flex items-center gap-3">
                    <x-avatar :src="Auth::user()->avatar_url" :name="Auth::user()->name" size="md" variant="primary" />
                    <div class="min-w-0 flex-1">
                        <div class="font-semibold text-xs text-on-surface truncate">{{ Auth::user()->name }}</div>
                        <div class="text-[11px] text-on-surface-variant truncate">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </div>

            <!-- Liens de Navigation -->
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto" aria-label="Menu mobile tuteur">
                <a href="{{ route('tutor.dashboard') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('tutor.dashboard') || request()->routeIs('repetiteur.dashboard') ? 'bg-primary/10 text-primary border-l-4 border-primary pl-2' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                   {{ request()->routeIs('tutor.dashboard') || request()->routeIs('repetiteur.dashboard') ? 'aria-current="page"' : '' }}>
                    <x-icon name="layout-dashboard" class="w-5 h-5 {{ request()->routeIs('tutor.dashboard') || request()->routeIs('repetiteur.dashboard') ? 'text-primary' : 'text-outline' }}" />
                    <span>Tableau de bord</span>
                </a>

                <a href="{{ route('tutor.bookings.index') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('tutor.bookings.*') ? 'bg-primary/10 text-primary border-l-4 border-primary pl-2' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                   {{ request()->routeIs('tutor.bookings.*') ? 'aria-current="page"' : '' }}>
                    <x-icon name="inbox" class="w-5 h-5 {{ request()->routeIs('tutor.bookings.*') ? 'text-primary' : 'text-outline' }}" />
                    <span>Demandes de Cours</span>
                </a>

                <a href="{{ route('tutor.students.index') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('tutor.students.*') ? 'bg-primary/10 text-primary border-l-4 border-primary pl-2' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                   {{ request()->routeIs('tutor.students.*') ? 'aria-current="page"' : '' }}>
                    <x-icon name="users" class="w-5 h-5 {{ request()->routeIs('tutor.students.*') ? 'text-primary' : 'text-outline' }}" />
                    <span>Mes Élèves</span>
                </a>

                <a href="{{ route('tutor.payroll.index') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('tutor.payroll.*') ? 'bg-primary/10 text-primary border-l-4 border-primary pl-2' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                   {{ request()->routeIs('tutor.payroll.*') ? 'aria-current="page"' : '' }}>
                    <x-icon name="wallet" class="w-5 h-5 {{ request()->routeIs('tutor.payroll.*') ? 'text-primary' : 'text-outline' }}" />
                    <span>Rémunération &amp; Paie</span>
                </a>

                <a href="{{ route('profile.edit') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('profile.edit') ? 'bg-primary/10 text-primary border-l-4 border-primary pl-2' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                   {{ request()->routeIs('profile.edit') ? 'aria-current="page"' : '' }}>
                    <x-icon name="settings" class="w-5 h-5 {{ request()->routeIs('profile.edit') ? 'text-primary' : 'text-outline' }}" />
                    <span>Mon Profil &amp; Paramètres</span>
                </a>
            </nav>

            <!-- Pied de tiroir -->
            <div class="p-4 border-t border-outline-variant/60 bg-surface-container-low/20 space-y-2 shrink-0">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-2.5 px-4 text-xs font-semibold text-error hover:bg-error/10 rounded-xl transition-colors">
                        <x-icon name="log-out" class="w-4 h-4" />
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ========================================================================= -->
        <!-- CONTENU DE LA PAGE                                                        -->
        <!-- ========================================================================= -->
        <main id="main-content" class="flex-1 w-full max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop py-6 md:py-8 focus:outline-none" tabindex="-1">
            {{ $slot }}
        </main>

        <!-- Pied de page officiel AGED -->
        <x-footer />

        @env('local')
            <div id="agentation-root"></div>
        @endenv
    </body>
</html>
