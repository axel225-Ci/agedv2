<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Inscription — AGED</title>

    <x-_theme-head />

    <!-- Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-background font-body-md min-h-screen antialiased">

    <div class="relative w-full h-screen overflow-hidden bg-white dark:bg-surface-container-lowest flex"
         x-data="{ role: '{{ old('role', 'parent') }}' }">

        {{-- ── Sélecteur de Rôle Fixe en Haut (Toggle) ── --}}
        <div class="absolute top-5 left-1/2 -translate-x-1/2 z-50">
            <div class="inline-flex p-1 bg-gray-100/90 dark:bg-surface-container-low/90 backdrop-blur-md rounded-full shadow-md border border-gray-200/80 dark:border-outline-variant">
                <button
                    type="button"
                    @click="role = 'parent'"
                    :class="role === 'parent' ? 'bg-blue-600 text-white shadow-sm font-semibold' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white font-medium'"
                    class="px-5 py-2 rounded-full text-xs sm:text-sm transition-all duration-300 flex items-center gap-1.5 focus:outline-none focus:ring-2 focus:ring-blue-600/50"
                >
                    <x-icon name="family_restroom" class="w-4.5 h-4.5" />
                    <span>Je suis Parent</span>
                </button>
                <button
                    type="button"
                    @click="role = 'tutor'"
                    :class="role === 'tutor' ? 'bg-blue-600 text-white shadow-sm font-semibold' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white font-medium'"
                    class="px-5 py-2 rounded-full text-xs sm:text-sm transition-all duration-300 flex items-center gap-1.5 focus:outline-none focus:ring-2 focus:ring-blue-600/50"
                >
                    <x-icon name="school" class="w-4.5 h-4.5" />
                    <span>Je suis Tuteur</span>
                </button>
            </div>
        </div>

        {{-- ── Panneau Image Coulissant (Sliding Door) — Desktop ── --}}
        <div class="hidden lg:flex absolute top-0 left-0 w-1/2 h-full z-40 transition-transform duration-700 ease-in-out bg-cover bg-center bg-no-repeat overflow-hidden flex-col justify-between p-12 shadow-2xl"
             :class="role === 'tutor' ? 'translate-x-full' : 'translate-x-0'"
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

        {{-- ── Formulaire Parent (Positionné à Droite sur Desktop) ── --}}
        <div
            x-show="role === 'parent'"
            x-transition:enter="transition ease-out duration-500 delay-200"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="w-full lg:w-1/2 h-full lg:absolute lg:top-0 lg:right-0 flex items-center justify-center p-6 sm:p-10 lg:p-12 z-30 overflow-y-auto"
        >
            <div class="w-full max-w-md space-y-5 pt-16 lg:pt-8 my-auto">

                {{-- Logo mobile --}}
                <div class="lg:hidden text-center mb-2">
                    <a href="{{ route('home') }}" class="inline-block" aria-label="AGED — Accueil">
                        <img src="{{ asset('img/aged-logo.svg') }}" alt="AGED" class="h-12 w-auto mx-auto object-contain dark:brightness-125">
                    </a>
                </div>

                {{-- En-tête --}}
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white tracking-tight">
                        Inscription Parent
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Trouvez les meilleurs répétiteurs pour accompagner vos enfants.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="role" value="parent">

                    <!-- Nom complet -->
                    <div>
                        <label for="parent_name" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Nom complet
                        </label>
                        <input
                            id="parent_name"
                            type="text"
                            name="name"
                            value="{{ old('role') === 'parent' ? old('name') : '' }}"
                            required
                            autocomplete="name"
                            placeholder="Kouassi Jean"
                            class="w-full border-0 border-b-2 border-gray-300 dark:border-outline-variant focus:border-blue-600 focus:ring-0 bg-transparent px-0 py-2 text-gray-900 dark:text-white placeholder-gray-400 transition-colors text-base"
                        >
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="parent_email" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Adresse Email
                        </label>
                        <input
                            id="parent_email"
                            type="email"
                            name="email"
                            value="{{ old('role') === 'parent' ? old('email') : '' }}"
                            required
                            autocomplete="username"
                            placeholder="parent@exemple.com"
                            class="w-full border-0 border-b-2 border-gray-300 dark:border-outline-variant focus:border-blue-600 focus:ring-0 bg-transparent px-0 py-2 text-gray-900 dark:text-white placeholder-gray-400 transition-colors text-base"
                        >
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <!-- Password -->
                    <div x-data="{ show: false }">
                        <label for="parent_password" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Mot de passe
                        </label>
                        <div class="relative">
                            <input
                                id="parent_password"
                                :type="show ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                                class="w-full border-0 border-b-2 border-gray-300 dark:border-outline-variant focus:border-blue-600 focus:ring-0 bg-transparent px-0 py-2 pr-10 text-gray-900 dark:text-white placeholder-gray-400 transition-colors text-base"
                            >
                            <button
                                type="button"
                                @click="show = !show"
                                class="absolute right-0 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 focus:outline-none p-1 transition-colors"
                                :aria-label="show ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                            >
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <!-- Confirm Password -->
                    <div x-data="{ show: false }">
                        <label for="parent_password_confirmation" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Confirmer le mot de passe
                        </label>
                        <div class="relative">
                            <input
                                id="parent_password_confirmation"
                                :type="show ? 'text' : 'password'"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                                class="w-full border-0 border-b-2 border-gray-300 dark:border-outline-variant focus:border-blue-600 focus:ring-0 bg-transparent px-0 py-2 pr-10 text-gray-900 dark:text-white placeholder-gray-400 transition-colors text-base"
                            >
                            <button
                                type="button"
                                @click="show = !show"
                                class="absolute right-0 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 focus:outline-none p-1 transition-colors"
                                :aria-label="show ? 'Masquer' : 'Afficher'"
                            >
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="w-full h-11 bg-blue-600 hover:bg-blue-700 active:scale-[0.99] text-white font-semibold rounded-lg shadow-sm transition-all duration-200 flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-blue-600/50"
                    >
                        <span>Créer mon compte Parent</span>
                    </button>

                    <!-- Google OAuth -->
                    <a
                        href="{{ route('auth.google.redirect', ['role' => 'parent']) }}"
                        class="w-full h-11 bg-white dark:bg-surface-container-low border border-gray-300 dark:border-outline-variant hover:bg-gray-50 dark:hover:bg-surface-container active:scale-[0.99] text-gray-700 dark:text-on-surface font-medium rounded-lg shadow-sm transition-all duration-200 flex items-center justify-center gap-3 focus:outline-none focus:ring-2 focus:ring-gray-300"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true"><path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.5 1 3.7 3.6 1.9 7.3l3.7 2.9C6.5 7.3 9 5 12 5z"/><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.7-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/><path fill="#FBBC05" d="M5.6 14.8c-.2-.7-.4-1.5-.4-2.3s.2-1.6.4-2.3L1.9 7.3C.7 9.7 0 12.3 0 15.2c0 2.8.7 5.5 1.9 7.8l3.7-2.9z"/><path fill="#34A853" d="M12 23.5c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3 0-5.5-2.3-6.4-5.2L1.9 16.5C3.7 20.2 7.5 23.5 12 23.5z"/></svg>
                        <span class="text-sm">S'inscrire avec Google</span>
                    </a>
                </form>

                <p class="text-xs text-center text-gray-600 dark:text-gray-400 pt-2 border-t border-gray-100 dark:border-outline-variant/60">
                    Déjà un compte ? 
                    <a href="{{ route('login') }}" class="text-blue-600 dark:text-primary hover:underline font-semibold transition-colors">Se connecter</a>
                </p>
            </div>
        </div>

        {{-- ── Formulaire Tuteur (Positionné à Gauche sur Desktop) ── --}}
        <div
            x-show="role === 'tutor'"
            x-transition:enter="transition ease-out duration-500 delay-200"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="w-full lg:w-1/2 h-full lg:absolute lg:top-0 lg:left-0 flex items-center justify-center p-6 sm:p-10 lg:p-12 z-30 overflow-y-auto"
        >
            <div class="w-full max-w-md space-y-4 pt-16 lg:pt-8 my-auto">

                {{-- Logo mobile --}}
                <div class="lg:hidden text-center mb-2">
                    <a href="{{ route('home') }}" class="inline-block" aria-label="AGED — Accueil">
                        <img src="{{ asset('img/aged-logo.svg') }}" alt="AGED" class="h-12 w-auto mx-auto object-contain dark:brightness-125">
                    </a>
                </div>

                {{-- En-tête --}}
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white tracking-tight">
                        Inscription Répétiteur
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Rejoignez le réseau d'excellence pédagogique AGED en Côte d'Ivoire.
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
                    @csrf
                    <input type="hidden" name="role" value="tutor">

                    <!-- Nom complet -->
                    <div>
                        <label for="tutor_name" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Nom complet
                        </label>
                        <input
                            id="tutor_name"
                            type="text"
                            name="name"
                            value="{{ old('role') === 'tutor' ? old('name') : '' }}"
                            required
                            autocomplete="name"
                            placeholder="Konan Paul"
                            class="w-full border-0 border-b-2 border-gray-300 dark:border-outline-variant focus:border-blue-600 focus:ring-0 bg-transparent px-0 py-2 text-gray-900 dark:text-white placeholder-gray-400 transition-colors text-base"
                        >
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label for="tutor_email" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Adresse Email
                        </label>
                        <input
                            id="tutor_email"
                            type="email"
                            name="email"
                            value="{{ old('role') === 'tutor' ? old('email') : '' }}"
                            required
                            autocomplete="username"
                            placeholder="tuteur@exemple.com"
                            class="w-full border-0 border-b-2 border-gray-300 dark:border-outline-variant focus:border-blue-600 focus:ring-0 bg-transparent px-0 py-2 text-gray-900 dark:text-white placeholder-gray-400 transition-colors text-base"
                        >
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <!-- Téléphone (spécifique tuteur) -->
                    <div>
                        <label for="tutor_phone" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Téléphone (WhatsApp)
                        </label>
                        <input
                            id="tutor_phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="+225 07 00 00 00 00"
                            class="w-full border-0 border-b-2 border-gray-300 dark:border-outline-variant focus:border-blue-600 focus:ring-0 bg-transparent px-0 py-2 text-gray-900 dark:text-white placeholder-gray-400 transition-colors text-base"
                        >
                        <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                    </div>

                    <!-- Password -->
                    <div x-data="{ show: false }">
                        <label for="tutor_password" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Mot de passe
                        </label>
                        <div class="relative">
                            <input
                                id="tutor_password"
                                :type="show ? 'text' : 'password'"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                                class="w-full border-0 border-b-2 border-gray-300 dark:border-outline-variant focus:border-blue-600 focus:ring-0 bg-transparent px-0 py-2 pr-10 text-gray-900 dark:text-white placeholder-gray-400 transition-colors text-base"
                            >
                            <button
                                type="button"
                                @click="show = !show"
                                class="absolute right-0 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 focus:outline-none p-1 transition-colors"
                                :aria-label="show ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                            >
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <!-- Confirm Password -->
                    <div x-data="{ show: false }">
                        <label for="tutor_password_confirmation" class="block text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            Confirmer le mot de passe
                        </label>
                        <div class="relative">
                            <input
                                id="tutor_password_confirmation"
                                :type="show ? 'text' : 'password'"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="••••••••"
                                class="w-full border-0 border-b-2 border-gray-300 dark:border-outline-variant focus:border-blue-600 focus:ring-0 bg-transparent px-0 py-2 pr-10 text-gray-900 dark:text-white placeholder-gray-400 transition-colors text-base"
                            >
                            <button
                                type="button"
                                @click="show = !show"
                                class="absolute right-0 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 focus:outline-none p-1 transition-colors"
                                :aria-label="show ? 'Masquer' : 'Afficher'"
                            >
                                <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="w-full h-11 bg-blue-600 hover:bg-blue-700 active:scale-[0.99] text-white font-semibold rounded-lg shadow-sm transition-all duration-200 flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-blue-600/50"
                    >
                        <span>Créer mon compte Tuteur</span>
                    </button>

                    <!-- Google OAuth -->
                    <a
                        href="{{ route('auth.google.redirect', ['role' => 'tuteur']) }}"
                        class="w-full h-11 bg-white dark:bg-surface-container-low border border-gray-300 dark:border-outline-variant hover:bg-gray-50 dark:hover:bg-surface-container active:scale-[0.99] text-gray-700 dark:text-on-surface font-medium rounded-lg shadow-sm transition-all duration-200 flex items-center justify-center gap-3 focus:outline-none focus:ring-2 focus:ring-gray-300"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true"><path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.5 1 3.7 3.6 1.9 7.3l3.7 2.9C6.5 7.3 9 5 12 5z"/><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.7-.2-2.3H12v4.6h6.5c-.3 1.5-1.1 2.8-2.4 3.7l3.7 2.9c2.2-2 3.7-5 3.7-8.9z"/><path fill="#FBBC05" d="M5.6 14.8c-.2-.7-.4-1.5-.4-2.3s.2-1.6.4-2.3L1.9 7.3C.7 9.7 0 12.3 0 15.2c0 2.8.7 5.5 1.9 7.8l3.7-2.9z"/><path fill="#34A853" d="M12 23.5c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3 0-5.5-2.3-6.4-5.2L1.9 16.5C3.7 20.2 7.5 23.5 12 23.5z"/></svg>
                        <span class="text-sm">S'inscrire avec Google</span>
                    </a>
                </form>

                <p class="text-xs text-center text-gray-600 dark:text-gray-400 pt-2 border-t border-gray-100 dark:border-outline-variant/60">
                    Déjà un compte ? 
                    <a href="{{ route('login') }}" class="text-blue-600 dark:text-primary hover:underline font-semibold transition-colors">Se connecter</a>
                </p>
            </div>
        </div>

    </div>

    @env('local')
        <div id="agentation-root"></div>
        @vite('resources/js/agentation.jsx')
    @endenv
</body>
</html>
