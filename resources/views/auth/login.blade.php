<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Connexion — AGED</title>

    <x-_theme-head />

    <!-- Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body-md min-h-screen antialiased">

    <div class="flex min-h-screen">

        {{-- ── Panneau Gauche (Branding & Image) ── --}}
        <div class="hidden lg:flex lg:w-1/2 relative flex-col justify-between p-12 bg-cover bg-center bg-no-repeat overflow-hidden"
             style="background-image: url('{{ asset('img/IMG du slide.jpg') }}');">

            {{-- En haut : Logo AGED blanc avec ombre portée --}}
            <div>
                <a href="{{ route('home') }}" class="inline-block group drop-shadow-lg" aria-label="AGED — Accueil">
                    <img src="{{ asset('img/aged-logo-white.svg') }}" alt="AGED" class="h-16 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                </a>
            </div>

            {{-- En bas : Copyright avec ombre portée --}}
            <div>
                <p class="text-xs text-white/90 drop-shadow-md font-medium">© 2026 AGED. Tous droits réservés.</p>
            </div>
        </div>

        {{-- ── Panneau Droit (Formulaire de Connexion) ── --}}
        <div class="w-full lg:w-1/2 flex items-center justify-center bg-white dark:bg-surface-container-lowest px-6 sm:px-12 lg:px-16 py-12">
            <div class="w-full max-w-md animate-fade-in-up space-y-8">

                {{-- Logo mobile (visible uniquement quand le panneau gauche est caché) --}}
                <div class="lg:hidden text-center mb-6">
                    <a href="{{ route('home') }}" class="inline-block" aria-label="AGED — Accueil">
                        <img src="{{ asset('img/aged-logo.svg') }}" alt="AGED" class="h-14 w-auto mx-auto object-contain dark:brightness-125">
                    </a>
                </div>

                {{-- Titre & lien d'inscription --}}
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white tracking-tight">
                        Bon retour !
                    </h2>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        Pas encore de compte ?
                        <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-700 dark:text-primary hover:underline transition-colors">
                            Créer un compte
                        </a>
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Address (Material Design border-b-2) -->
                    <div>
                        <label for="email" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Adresse Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nom@exemple.com"
                            class="w-full border-0 border-b-2 border-gray-300 dark:border-outline-variant focus:border-blue-600 focus:ring-0 bg-transparent px-0 py-3 text-gray-900 dark:text-white placeholder-gray-400 transition-colors text-base"
                        >
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <!-- Password (Material Design border-b-2 + Show/Hide) -->
                    <div x-data="{ show: false }">
                        <label for="password" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Mot de passe
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                :type="show ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full border-0 border-b-2 border-gray-300 dark:border-outline-variant focus:border-blue-600 focus:ring-0 bg-transparent px-0 py-3 pr-10 text-gray-900 dark:text-white placeholder-gray-400 transition-colors text-base"
                            >
                            <button
                                type="button"
                                @click="show = !show"
                                class="absolute right-0 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 focus:outline-none p-1 transition-colors"
                                :aria-label="show ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                            >
                                <!-- Eye open -->
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <!-- Eye slash -->
                                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label for="remember" class="inline-flex items-center cursor-pointer">
                            <input id="remember" type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:border-outline-variant dark:bg-surface-container-low">
                            <span class="ms-2 text-sm text-gray-600 dark:text-gray-300">Se souvenir de moi</span>
                        </label>
                    </div>

                    <!-- Bouton principal Se connecter -->
                    <button
                        type="submit"
                        class="w-full h-12 bg-blue-600 hover:bg-blue-700 active:scale-[0.99] text-white font-semibold rounded-lg shadow-sm transition-all duration-200 flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-blue-600/50 focus:ring-offset-2"
                    >
                        <span>Se connecter</span>
                    </button>

                    <!-- Séparateur Continuer avec Google -->
                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200 dark:border-outline-variant"></div>
                        </div>
                        <div class="relative flex justify-center text-xs uppercase">
                            <span class="bg-white dark:bg-surface-container-lowest px-4 text-gray-500 dark:text-gray-400">
                                Ou continuer avec
                            </span>
                        </div>
                    </div>

                    <!-- Bouton Google -->
                    <a
                        href="{{ route('auth.google.redirect') }}"
                        class="w-full h-12 bg-white dark:bg-surface-container-low border border-gray-300 dark:border-outline-variant hover:bg-gray-50 dark:hover:bg-surface-container active:scale-[0.99] text-gray-700 dark:text-on-surface font-medium rounded-lg shadow-sm transition-all duration-200 flex items-center justify-center gap-3 focus:outline-none focus:ring-2 focus:ring-gray-300 dark:focus:ring-outline-variant"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.5 1 3.7 3.6 1.9 7.3l3.7 2.9C6.5 7.3 9 5 12 5z"/>
                            <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.7-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/>
                            <path fill="#FBBC05" d="M5.6 14.8c-.2-.7-.4-1.5-.4-2.3s.2-1.6.4-2.3L1.9 7.3C.7 9.7 0 12.3 0 15.2c0 2.8.7 5.5 1.9 7.8l3.7-2.9z"/>
                            <path fill="#34A853" d="M12 23.5c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3 0-5.5-2.3-6.4-5.2L1.9 16.5C3.7 20.2 7.5 23.5 12 23.5z"/>
                        </svg>
                        <span>Continuer avec Google</span>
                    </a>

                    <!-- Footer Form : Mot de passe oublié ? -->
                    @if (Route::has('password.request'))
                        <div class="text-center pt-2">
                            <a class="text-sm font-medium text-blue-600 hover:text-blue-700 dark:text-primary hover:underline transition-colors" href="{{ route('password.request') }}">
                                Mot de passe oublié ?
                            </a>
                        </div>
                    @endif
                </form>

                {{-- Retour Accueil --}}
                <div class="text-center pt-4 border-t border-gray-100 dark:border-outline-variant/60">
                    <a href="{{ route('home') }}" class="text-xs text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 inline-flex items-center gap-1 transition-colors">
                        <x-icon name="arrow_back" class="w-3.5 h-3.5" />
                        <span>Retour au site principal</span>
                    </a>
                </div>

            </div>
        </div>

    </div>

    @env('local')
        <div id="agentation-root"></div>
        @vite('resources/js/agentation.jsx')
    @endenv
</body>
</html>
