<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <x-_theme-head />

        <title>{{ config('app.name', 'AGED') }} — Administration</title>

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
    <body class="bg-background text-on-background font-body-md min-h-full antialiased"
          x-data="{ sidebarOpen: false }"
          x-init="$watch('sidebarOpen', val => document.body.classList.toggle('overflow-hidden', val))"
          @keydown.escape.window="sidebarOpen = false">

        {{-- Lien d'évitement accessible --}}
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2.5 focus:bg-primary focus:text-on-primary focus:font-label-md focus:text-xs focus:rounded-xl focus:shadow-elevated focus:outline-none focus:ring-2 focus:ring-primary/50">
            Aller au contenu principal
        </a>

        <div class="min-h-screen flex flex-col lg:flex-row">

            <!-- ========================================================================= -->
            <!-- BACKDROP MOBILE                                                           -->
            <!-- ========================================================================= -->
            <div x-show="sidebarOpen"
                 x-cloak
                 @click="sidebarOpen = false"
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-black/50 backdrop-blur-xs z-40 lg:hidden"
                 style="display: none;"
                 aria-hidden="true">
            </div>

            <!-- ========================================================================= -->
            <!-- BARRE LATÉRALE (SIDEBAR ADMIN)                                            -->
            <!-- ========================================================================= -->
            <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                   class="fixed lg:sticky top-0 inset-y-0 left-0 z-50 w-64 bg-surface-container-lowest border-r border-outline-variant/60 flex flex-col transition-transform duration-300 ease-in-out h-screen flex-shrink-0 shadow-subtle"
                   aria-label="Navigation latérale administration">

                <!-- Logo & Titre Admin -->
                <div class="h-16 px-5 flex items-center justify-between border-b border-outline-variant/60">
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2" aria-label="AGED — Administration">
                            <img src="{{ asset('img/aged-logo.svg') }}" alt="AGED" class="h-10 sm:h-11 w-auto object-contain dark:brightness-125 transition-opacity hover:opacity-90" />
                        </a>
                        <span class="text-[10px] font-semibold tracking-wider uppercase text-primary bg-primary/10 px-2 py-0.5 rounded-full">Admin Portal</span>
                    </div>
                    <!-- Bouton Fermer sur Mobile -->
                    <button type="button"
                            @click="sidebarOpen = false"
                            class="lg:hidden p-1.5 text-on-surface-variant hover:text-on-surface rounded-xl hover:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary/50"
                            aria-label="Fermer le menu latéral">
                        <x-icon name="x" class="w-5 h-5" />
                    </button>
                </div>

                <!-- Utilisateur Connecté (Mini profil) -->
                <div class="p-4 border-b border-outline-variant/60 bg-surface-container-low/40">
                    <div class="flex items-center gap-3">
                        <x-avatar :src="Auth::user()->avatar_url" :name="Auth::user()->name" size="md" variant="primary" />
                        <div class="min-w-0 flex-1">
                            <div class="font-semibold text-sm text-on-surface truncate">{{ Auth::user()->name }}</div>
                            <div class="text-xs text-on-surface-variant truncate">{{ Auth::user()->email }}</div>
                        </div>
                    </div>
                </div>

                <!-- Liens de Navigation -->
                <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto" aria-label="Menu principal administration">
                    
                    <!-- 📊 Vue d'ensemble -->
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-primary/10 text-primary shadow-xs font-bold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                       {{ request()->routeIs('admin.dashboard') ? 'aria-current="page"' : '' }}>
                        <x-icon name="layout-dashboard" class="w-5 h-5 {{ request()->routeIs('admin.dashboard') ? 'text-primary' : 'text-outline' }}" />
                        <span>Vue d'ensemble</span>
                    </a>

                    <!-- 👨🏫 Gestion des Tuteurs -->
                    <a href="{{ route('admin.tutors') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.tutors*') ? 'bg-primary/10 text-primary shadow-xs font-bold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                       {{ request()->routeIs('admin.tutors*') ? 'aria-current="page"' : '' }}>
                        <x-icon name="graduation-cap" class="w-5 h-5 {{ request()->routeIs('admin.tutors*') ? 'text-primary' : 'text-outline' }}" />
                        <span>Gestion des Tuteurs</span>
                    </a>

                    <!-- 👨👩👧👦 Familles & Élèves -->
                    <a href="{{ route('admin.families') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.families*') ? 'bg-primary/10 text-primary shadow-xs font-bold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                       {{ request()->routeIs('admin.families*') ? 'aria-current="page"' : '' }}>
                        <x-icon name="users" class="w-5 h-5 {{ request()->routeIs('admin.families*') ? 'text-primary' : 'text-outline' }}" />
                        <span>Familles & Élèves</span>
                    </a>

                    <!-- 💳 Comptabilité & Paie -->
                    <a href="{{ route('admin.payroll') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.payroll*') ? 'bg-primary/10 text-primary shadow-xs font-bold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                       {{ request()->routeIs('admin.payroll*') ? 'aria-current="page"' : '' }}>
                        <x-icon name="wallet" class="w-5 h-5 {{ request()->routeIs('admin.payroll*') ? 'text-primary' : 'text-outline' }}" />
                        <span>Comptabilité & Paie</span>
                    </a>

                    <!-- ⚙️ Paramètres -->
                    <a href="{{ route('admin.settings') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.settings*') ? 'bg-primary/10 text-primary shadow-xs font-bold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                       {{ request()->routeIs('admin.settings*') ? 'aria-current="page"' : '' }}>
                        <x-icon name="settings" class="w-5 h-5 {{ request()->routeIs('admin.settings*') ? 'text-primary' : 'text-outline' }}" />
                        <span>Paramètres</span>
                    </a>

                    <!-- 📋 Journal d'Audit -->
                    <a href="{{ route('admin.logs') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.logs*') ? 'bg-primary/10 text-primary shadow-xs font-bold' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                       {{ request()->routeIs('admin.logs*') ? 'aria-current="page"' : '' }}>
                        <x-icon name="receipt" class="w-5 h-5 {{ request()->routeIs('admin.logs*') ? 'text-primary' : 'text-outline' }}" />
                        <span>Journal d'Audit</span>
                    </a>

                    <!-- 🔬 Raccourci Développeur (Local Uniquement) -->
                    @if(app()->environment('local'))
                        <div class="pt-4 mt-2 border-t border-outline-variant/60">
                            <p class="px-3 pb-1.5 text-[10px] font-bold text-on-surface-variant/70 uppercase tracking-wider">
                                Développeur
                            </p>
                            <a href="{{ url('/telescope') }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-primary bg-primary/10 hover:bg-primary/20 rounded-lg border border-primary/20 transition-all duration-default group"
                               title="Ouvrir Laravel Telescope dans un nouvel onglet">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <x-icon name="terminal" class="w-4 h-4 text-primary group-hover:rotate-12 transition-transform" />
                                    <span class="truncate">Telescope (Dev)</span>
                                </div>
                                <x-icon name="external-link" class="w-3.5 h-3.5 text-primary/70" />
                            </a>
                        </div>
                    @endif

                </nav>

                <!-- Section Inférieure (Retour site & Déconnexion) -->
                <div class="p-3 border-t border-outline-variant space-y-1 bg-surface-container-lowest">
                    <!-- Retour au site public -->
                    <a href="{{ route('home') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-primary transition-colors">
                        <x-icon name="globe" class="w-4 h-4 text-on-surface-variant" />
                        <span>Retour au site public</span>
                    </a>

                    <!-- Profil -->
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-xs font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors">
                        <x-icon name="user" class="w-4 h-4 text-on-surface-variant" />
                        <span>Mon Profil</span>
                    </a>

                    <!-- Déconnexion -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="flex items-center gap-3 w-full px-3 py-2 rounded-lg text-xs font-medium text-error hover:bg-error-container/20 transition-colors text-left focus:outline-none focus:ring-2 focus:ring-error/50">
                            <x-icon name="log-out" class="w-4 h-4 text-error" />
                            <span>Déconnexion</span>
                        </button>
                    </form>
                </div>

            </aside>

            <!-- ========================================================================= -->
            <!-- CONTENU PRINCIPAL À DROITE                                                -->
            <!-- ========================================================================= -->
            <div class="flex-1 flex flex-col min-w-0">

                <!-- Top Navbar Admin (Header) -->
                <header class="h-16 sticky top-0 z-30 bg-surface-container-lowest/80 backdrop-blur-md border-b border-outline-variant/60 shadow-xs px-margin-mobile md:px-margin-desktop flex items-center justify-between">
                    
                    <div class="flex items-center gap-3">
                        <!-- Hamburger Mobile -->
                        <button type="button"
                                @click="sidebarOpen = true"
                                class="lg:hidden p-2 -ml-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary/50"
                                aria-label="Ouvrir le menu latéral">
                            <x-icon name="menu" class="w-6 h-6" />
                        </button>

                        <!-- Titre / Breadcrumbs -->
                        <div class="font-headline-sm text-headline-sm text-on-surface font-semibold">
                            @isset($title)
                                {{ $title }}
                            @else
                                Tableau de bord
                            @endisset
                        </div>
                    </div>

                    <!-- Outils & Actions Droite -->
                    <div class="flex items-center gap-3">
                        <!-- Statut Serveur / Direct -->
                        <div class="hidden sm:flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-tertiary-50 dark:bg-tertiary/10 text-tertiary text-xs font-semibold border border-tertiary/20">
                            <span class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></span>
                            <span>Système Opérationnel</span>
                        </div>

                        <!-- Bascule Dark Mode unifiée avec le store Alpine AGED -->
                        <button type="button"
                                x-data
                                @click="$store.agedTheme.toggle()"
                                class="flex h-10 w-10 items-center justify-center rounded-xl text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low dark:hover:bg-surface-container focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 transition-all active:scale-95"
                                :aria-label="$store.agedTheme.mode === 'dark' ? 'Passer en mode clair' : 'Passer en mode sombre'">
                            <x-icon name="dark_mode" class="w-5 h-5 dark:hidden" aria-hidden="true" />
                            <x-icon name="light_mode" class="w-5 h-5 hidden dark:inline text-secondary" aria-hidden="true" />
                        </button>

                        <!-- Lien rapide profil -->
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-surface-container-low text-on-surface-variant hover:text-on-surface transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50"
                           aria-label="Accéder à mon profil">
                            <x-avatar :src="Auth::user()->avatar_url" :name="Auth::user()->name" size="sm" variant="primary" />
                        </a>
                    </div>

                </header>

                <!-- Zone de Contenu Défilable -->
                <main id="main-content" class="flex-1 p-margin-mobile md:p-margin-desktop focus:outline-none" tabindex="-1">
                    {{ $slot }}
                </main>

            </div>

        </div>

        @env('local')
            <div id="agentation-root"></div>
        @endenv
    </body>
</html>
