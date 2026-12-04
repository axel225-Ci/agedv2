<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <x-_theme-head />

        <title>{{ config('app.name', 'AGED') }} — Espace Famille</title>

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
        <!-- EN-TÊTE PRINCIPAL ESPACE PARENT                                           -->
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
                                aria-controls="mobile-parent-drawer"
                                x-bind:aria-expanded="mobileMenuOpen.toString()">
                            <x-icon name="menu" class="w-6 h-6" />
                        </button>

                        <a href="{{ route('home') }}" class="flex items-center rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2" aria-label="AGED — Accueil">
                            <img src="{{ asset('img/aged-logo.svg') }}" alt="AGED" class="h-10 sm:h-11 w-auto object-contain dark:brightness-125 transition-opacity hover:opacity-90" />
                        </a>
                    </div>

                    <!-- Actions & Profil à Droite -->
                    <div class="flex items-center gap-2.5">
                        <!-- CTA Trouver un répétiteur -->
                        <a href="{{ route('parent.directory') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-semibold text-on-primary bg-primary hover:bg-primary-700 active:bg-primary-700 rounded-xl shadow-subtle hover:shadow transition-all duration-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2">
                            <x-icon name="search" class="w-4 h-4" />
                            <span>Trouver un répétiteur</span>
                        </a>

                        <!-- Bascule Dark Mode unifiée avec le store Alpine AGED -->
                        <button type="button"
                                x-data
                                @click="$store.agedTheme.toggle()"
                                class="flex h-10 w-10 items-center justify-center rounded-xl text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low dark:hover:bg-surface-container focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 transition-all active:scale-95"
                                :aria-label="$store.agedTheme.mode === 'dark' ? 'Passer en mode clair' : 'Passer en mode sombre'">
                            <x-icon name="dark_mode" class="w-5 h-5 dark:hidden" aria-hidden="true" />
                            <x-icon name="light_mode" class="w-5 h-5 hidden dark:inline text-secondary" aria-hidden="true" />
                        </button>

                        <!-- ========================================================= -->
                        <!-- CLOCHE DE NOTIFICATIONS AVEC BADGE ROUGE & DROPDOWN      -->
                        <!-- ========================================================= -->
                        @php
                            $unreadNotifications = Auth::user()->unreadNotifications;
                            $unreadCount = $unreadNotifications->count();
                            $allNotifications = Auth::user()->notifications()->take(8)->get();
                        @endphp
                        <div class="relative" x-data="{ notifOpen: false }" @click.outside="notifOpen = false">
                            <button @click="notifOpen = !notifOpen"
                                    type="button"
                                    class="relative p-2 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary/50 transition-colors"
                                    aria-label="Voir les notifications"
                                    :aria-expanded="notifOpen.toString()">
                                <x-icon name="bell" class="w-5 h-5 block" />
                                @if($unreadCount > 0)
                                    <span class="absolute top-1 right-1 flex h-4 min-w-4 px-1 items-center justify-center rounded-full bg-error text-[10px] font-bold text-white shadow-xs animate-pulse">
                                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                    </span>
                                @endif
                            </button>

                            <!-- Panneau Déroulant des Notifications -->
                            <div x-show="notifOpen"
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-80 sm:w-96 bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-elevated overflow-hidden z-50">
                                
                                <!-- En-tête Dropdown -->
                                <div class="p-3.5 border-b border-outline-variant/60 bg-surface-container-low/40 flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-xs text-on-surface">Notifications</span>
                                        @if($unreadCount > 0)
                                            <span class="bg-primary/10 text-primary border border-primary/20 text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                                {{ $unreadCount }} nouvelle{{ $unreadCount > 1 ? 's' : '' }}
                                            </span>
                                        @endif
                                    </div>

                                    @if($unreadCount > 0)
                                        <form method="POST" action="{{ route('notifications.markAllAsRead') }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="text-[11px] font-medium text-primary hover:underline focus:outline-none">
                                                Tout marquer comme lu
                                            </button>
                                        </form>
                                    @endif
                                </div>

                                <!-- Liste des Notifications -->
                                <div class="max-h-80 overflow-y-auto divide-y divide-outline-variant/40" aria-label="Liste des notifications">
                                    @forelse($allNotifications as $notification)
                                        <div class="p-3.5 hover:bg-surface-container-low/60 transition-colors flex items-start gap-3 {{ $notification->unread() ? 'bg-primary-50/40 dark:bg-primary/5' : '' }}">
                                            <div class="w-8 h-8 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-300/40 flex items-center justify-center text-emerald-600 shrink-0 mt-0.5">
                                                <x-icon :name="$notification->data['icon'] ?? 'bell'" class="w-4 h-4" />
                                            </div>

                                            <div class="flex-1 min-w-0 space-y-1">
                                                <div class="flex items-center justify-between gap-1">
                                                    <p class="text-xs font-bold text-on-surface truncate">
                                                        {{ $notification->data['title'] ?? 'Notification AGED' }}
                                                    </p>
                                                    <span class="text-[10px] text-on-surface-variant shrink-0">
                                                        {{ $notification->created_at->diffForHumans() }}
                                                    </span>
                                                </div>

                                                <p class="text-xs text-on-surface-variant line-clamp-2 leading-relaxed">
                                                    {{ $notification->data['message'] ?? '' }}
                                                </p>

                                                <div class="flex items-center gap-2 pt-1 flex-wrap">
                                                    @if(!empty($notification->data['action_url']))
                                                        <a href="{{ $notification->data['action_url'] }}"
                                                           class="inline-flex items-center gap-1 text-[11px] font-semibold text-primary hover:underline">
                                                            <span>Payer sous séquestre</span>
                                                            <x-icon name="arrow-right" class="w-3.5 h-3.5" />
                                                        </a>
                                                    @endif

                                                    @if($notification->unread())
                                                        <form method="POST" action="{{ route('notifications.markAsRead', $notification->id) }}" class="inline ml-auto">
                                                            @csrf
                                                            <button type="submit"
                                                                    class="text-[10px] text-on-surface-variant hover:text-on-surface underline">
                                                                Marquer comme lu
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="p-6 text-center text-on-surface-variant space-y-1">
                                            <x-icon name="bell-off" class="w-7 h-7 text-outline block mx-auto" />
                                            <p class="text-xs font-medium">Aucune notification pour le moment</p>
                                        </div>
                                    @endforelse
                                </div>

                            </div>
                        </div>

                        <!-- Menu déroulant Profil Parent -->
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
                                    <span>Mon Compte</span>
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
                <!-- BARRE D'ONGLETS / NAVIGATION INTERNE DU PARENT                        -->
                <!-- ===================================================================== -->
                <nav class="hidden md:flex items-center gap-1 border-t border-outline-variant/60 -mb-px overflow-x-auto"
                     aria-label="Navigation de l'espace famille">
                    
                    <!-- 🏠 1. Tableau de bord -->
                    <a href="{{ route('parent.dashboard') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs font-semibold border-b-2 transition-all duration-default {{ request()->routeIs('parent.dashboard') ? 'border-primary text-primary bg-primary/5' : 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant' }}"
                       {{ request()->routeIs('parent.dashboard') ? 'aria-current="page"' : '' }}>
                        <x-icon name="layout-dashboard" class="w-4 h-4" />
                        <span>Tableau de bord</span>
                    </a>

                    <!-- 👦 2. Mes Enfants -->
                    <a href="{{ route('parent.students.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs font-semibold border-b-2 transition-all duration-default {{ request()->routeIs('parent.students.*') ? 'border-primary text-primary bg-primary/5' : 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant' }}"
                       {{ request()->routeIs('parent.students.*') ? 'aria-current="page"' : '' }}>
                        <x-icon name="users" class="w-4 h-4" />
                        <span>Mes Enfants</span>
                    </a>

                    <!-- 🔍 3. Catalogue Tuteurs -->
                    <a href="{{ route('parent.directory') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs font-semibold border-b-2 transition-all duration-default {{ request()->routeIs('parent.directory') || request()->routeIs('parent.bookings.create') ? 'border-primary text-primary bg-primary/5' : 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant' }}"
                       {{ request()->routeIs('parent.directory') || request()->routeIs('parent.bookings.create') ? 'aria-current="page"' : '' }}>
                        <x-icon name="graduation-cap" class="w-4 h-4" />
                        <span>Trouver un tuteur</span>
                    </a>

                    <!-- 💳 4. Paiements & Reçus -->
                    <a href="{{ route('parent.payments.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs font-semibold border-b-2 transition-all duration-default {{ request()->routeIs('parent.payments.*') ? 'border-primary text-primary bg-primary/5' : 'border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant' }}"
                       {{ request()->routeIs('parent.payments.*') ? 'aria-current="page"' : '' }}>
                        <x-icon name="credit-card" class="w-4 h-4" />
                        <span>Paiements &amp; Reçus</span>
                    </a>

                    <!-- ⚙️ 5. Mon Compte -->
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs font-semibold border-b-2 border-transparent text-on-surface-variant hover:text-on-surface hover:border-outline-variant transition-all duration-default {{ request()->routeIs('profile.edit') ? 'border-primary text-primary bg-primary/5' : '' }}">
                        <x-icon name="settings" class="w-4 h-4" />
                        <span>Mon Compte</span>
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
        <!-- TIROIR LATÉRAL GAUCHE (DRAWER MOBILE)                                     -->
        <!-- ========================================================================= -->
        <aside id="mobile-parent-drawer"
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
               aria-label="Menu de navigation parent"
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
            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto" aria-label="Menu mobile parent">
                <a href="{{ route('parent.dashboard') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('parent.dashboard') ? 'bg-primary/10 text-primary border-l-4 border-primary pl-2' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                   {{ request()->routeIs('parent.dashboard') ? 'aria-current="page"' : '' }}>
                    <x-icon name="layout-dashboard" class="w-5 h-5 {{ request()->routeIs('parent.dashboard') ? 'text-primary' : 'text-outline' }}" />
                    <span>Tableau de bord</span>
                </a>

                <a href="{{ route('parent.students.index') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('parent.students.*') ? 'bg-primary/10 text-primary border-l-4 border-primary pl-2' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                   {{ request()->routeIs('parent.students.*') ? 'aria-current="page"' : '' }}>
                    <x-icon name="users" class="w-5 h-5 {{ request()->routeIs('parent.students.*') ? 'text-primary' : 'text-outline' }}" />
                    <span>Mes Enfants</span>
                </a>

                <a href="{{ route('parent.directory') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('parent.directory') || request()->routeIs('parent.bookings.create') ? 'bg-primary/10 text-primary border-l-4 border-primary pl-2' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                   {{ request()->routeIs('parent.directory') || request()->routeIs('parent.bookings.create') ? 'aria-current="page"' : '' }}>
                    <x-icon name="graduation-cap" class="w-5 h-5 {{ request()->routeIs('parent.directory') ? 'text-primary' : 'text-outline' }}" />
                    <span>Trouver un tuteur</span>
                </a>

                <a href="{{ route('parent.payments.index') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('parent.payments.*') ? 'bg-primary/10 text-primary border-l-4 border-primary pl-2' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                   {{ request()->routeIs('parent.payments.*') ? 'aria-current="page"' : '' }}>
                    <x-icon name="credit-card" class="w-5 h-5 {{ request()->routeIs('parent.payments.*') ? 'text-primary' : 'text-outline' }}" />
                    <span>Paiements &amp; Reçus</span>
                </a>

                <a href="{{ route('profile.edit') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('profile.edit') ? 'bg-primary/10 text-primary border-l-4 border-primary pl-2' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}"
                   {{ request()->routeIs('profile.edit') ? 'aria-current="page"' : '' }}>
                    <x-icon name="settings" class="w-5 h-5 {{ request()->routeIs('profile.edit') ? 'text-primary' : 'text-outline' }}" />
                    <span>Mon Compte</span>
                </a>
            </nav>

            <!-- Pied de tiroir -->
            <div class="p-4 border-t border-outline-variant/60 bg-surface-container-low/20 space-y-2 shrink-0">
                <a href="{{ route('parent.directory') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center justify-center gap-2 w-full py-2.5 px-4 text-xs font-semibold text-on-primary bg-primary hover:bg-primary-700 active:bg-primary-700 rounded-xl shadow-subtle transition-colors">
                    <x-icon name="search" class="w-4 h-4" />
                    <span>Trouver un répétiteur</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-2 px-4 text-xs font-semibold text-error hover:bg-error/10 rounded-xl transition-colors">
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
