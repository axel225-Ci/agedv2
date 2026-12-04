@props(['active' => ''])

@php
$navLinks = [
    ['key' => 'home',      'label' => 'Accueil',             'route' => 'home'],
    ['key' => 'tutors',    'label' => 'Trouver un tuteur',   'route' => 'tutors.index'],
    ['key' => 'services',  'label' => 'Services',            'route' => 'services'],
    ['key' => 'a-propos',  'label' => 'À propos',            'route' => 'a-propos'],
];
@endphp

<nav
    x-data="{ open: false, scrolled: false }"
    @scroll.window.passive="scrolled = (window.pageYOffset > 20)"
    x-init="$watch('open', val => document.body.classList.toggle('overflow-hidden', val))"
    @keydown.escape.window="open = false"
    class="sticky top-0 z-50 w-full border-b transition-all duration-standard ease-out"
    :class="scrolled
        ? 'border-outline-variant bg-surface-container-lowest/95 dark:bg-surface-container-low/95 backdrop-blur-md shadow-subtle'
        : 'border-outline-variant/60 bg-surface/85 dark:bg-surface-container-lowest/85 backdrop-blur-md shadow-none'"
>
    <div
        class="mx-auto flex max-w-7xl items-center justify-between px-margin-mobile md:px-margin-desktop transition-all duration-standard ease-out"
        :class="scrolled ? 'h-16' : 'h-16 md:h-18'"
    >
        {{-- Logo — desktop + mobile --}}
        <div class="flex items-center gap-md">
            <a
                href="{{ route('home') }}"
                class="flex items-center rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 dark:focus:ring-offset-surface-container-lowest transition-transform active:scale-[0.98]"
                aria-label="AGED — Accueil"
            >
                <img src="{{ asset('img/aged-logo.svg') }}" alt="AGED" class="h-10 md:h-11 w-auto object-contain dark:brightness-125 transition-opacity hover:opacity-90">
            </a>

            {{-- Nav Desktop --}}
            <div class="ml-lg hidden items-center gap-1.5 md:flex">
                @foreach($navLinks as $link)
                    @php
                        $isActive = $active
                            ? ($active === $link['key'])
                            : (request()->routeIs($link['route']) || ($link['key'] === 'tutors' && request()->routeIs('tutors.*')));
                    @endphp
                    <a
                        href="{{ route($link['route']) }}"
                        class="rounded-xl px-3.5 py-1.5 font-label-md text-sm transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 dark:focus:ring-offset-surface-container-lowest
                            {{ $isActive
                                ? 'bg-primary-50 dark:bg-primary/10 text-primary font-semibold border border-primary/25 shadow-xs'
                                : 'text-on-surface-variant hover:bg-surface-container-low/70 dark:hover:bg-surface-container/60 hover:text-on-surface' }}"
                        @if($isActive) aria-current="page" @endif
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Right side Desktop --}}
        <div class="hidden items-center gap-2.5 md:flex">
            {{-- Theme toggle Desktop --}}
            <button
                type="button"
                x-data
                @click="$store.agedTheme.toggle()"
                :aria-label="$store.agedTheme.mode === 'dark' ? 'Passer en mode clair' : 'Passer en mode sombre'"
                class="flex h-10 w-10 items-center justify-center rounded-xl text-on-surface-variant transition-all duration-150 hover:bg-surface-container-high dark:hover:bg-surface-container hover:text-primary active:scale-95 border border-outline-variant/50 focus:outline-none focus:ring-2 focus:ring-primary/50 group"
            >
                <x-icon name="dark_mode" class="w-5 h-5 dark:hidden transition-transform duration-200 group-hover:rotate-12" aria-hidden="true" />
                <x-icon name="light_mode" class="w-5 h-5 hidden dark:inline transition-transform duration-200 group-hover:rotate-12" aria-hidden="true" />
            </button>

            @auth
                <div x-data="{ userMenuOpen: false }" class="relative">
                    <button
                        type="button"
                        @click="userMenuOpen = !userMenuOpen"
                        class="flex items-center gap-2.5 rounded-xl px-3 py-1.5 font-label-md text-on-surface border border-outline-variant/60 bg-surface-container-lowest dark:bg-surface-container-low transition-all duration-150 hover:border-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/50 shadow-xs"
                        x-bind:aria-expanded="userMenuOpen.toString()"
                        aria-haspopup="menu"
                    >
                        <x-avatar :src="Auth::user()->avatar_url" :name="Auth::user()->name" size="sm" variant="primary" />
                        <span class="font-semibold text-xs text-on-surface max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                        <x-icon name="expand_more" class="w-4 h-4 text-on-surface-variant" aria-hidden="true" />
                    </button>

                    <div
                        x-show="userMenuOpen"
                        x-cloak
                        @click.outside="userMenuOpen = false"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                        class="absolute right-0 z-50 mt-2 w-52 rounded-2xl border border-outline-variant bg-surface-container-lowest dark:bg-surface-container-low p-1.5 shadow-floating"
                        role="menu"
                        style="display: none;"
                    >
                        <div class="border-b border-outline-variant/60 px-3 py-2 text-xs text-on-surface-variant">
                            Connecté en tant que : <br><strong class="text-on-surface capitalize">{{ Auth::user()->role }}</strong>
                        </div>
                        <a href="{{ Auth::user()->dashboardRoute() }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium text-on-surface transition-colors hover:bg-primary-50 dark:hover:bg-primary/10 hover:text-primary focus:outline-none">
                            <x-icon name="dashboard" class="w-4 h-4" />
                            <span>Tableau de bord</span>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium text-on-surface transition-colors hover:bg-surface-container-high focus:outline-none">
                            <x-icon name="manage_accounts" class="w-4 h-4" />
                            <span>Mon compte</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium text-error transition-colors hover:bg-error-50 dark:hover:bg-error/10 focus:outline-none">
                                <x-icon name="logout" class="w-4 h-4" />
                                <span>Se déconnecter</span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a
                    href="{{ route('login') }}"
                    class="rounded-xl px-4 py-2 font-label-md text-xs font-semibold text-on-surface transition-all duration-150 hover:bg-surface-container-high dark:hover:bg-surface-container focus:outline-none focus:ring-2 focus:ring-primary/50"
                >
                    Se connecter
                </a>
                <a
                    href="{{ route('register') }}"
                    class="rounded-xl bg-primary text-on-primary px-4 py-2 font-label-md text-xs font-semibold shadow-subtle transition-all duration-150 hover:bg-primary-600 active:scale-[0.98] focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 flex items-center gap-1.5"
                >
                    <x-icon name="person_add" class="w-4 h-4" />
                    <span>S'inscrire</span>
                </a>
            @endauth
        </div>

        {{-- Hamburger Mobile --}}
        <div class="flex items-center gap-xs md:hidden">
            {{-- Theme toggle Mobile (avant hamburger) --}}
            <button
                type="button"
                x-data
                @click="$store.agedTheme.toggle()"
                :aria-label="$store.agedTheme.mode === 'dark' ? 'Passer en mode clair' : 'Passer en mode sombre'"
                class="flex h-11 w-11 items-center justify-center rounded-lg text-on-surface-variant transition-colors duration-default hover:bg-surface-container-low hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 group"
            >
                <x-icon name="dark_mode" class="w-4 h-4 dark:hidden transition-transform duration-200 group-hover:rotate-12" aria-hidden="true" />
                <x-icon name="light_mode" class="w-4 h-4 hidden dark:inline transition-transform duration-200 group-hover:rotate-12" aria-hidden="true" />
            </button>

            <button
                type="button"
                @click="open = !open"
                class="flex h-11 w-11 items-center justify-center rounded-lg text-on-surface-variant transition-colors duration-default hover:bg-surface-container-low hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                aria-label="Ouvrir le menu principal"
                aria-controls="mobile-drawer"
                x-bind:aria-expanded="open.toString()"
            >
                <span x-show="!open" class="flex items-center justify-center"><x-icon name="menu" class="w-5 h-5" aria-hidden="true" /></span><span x-show="open" x-cloak class="flex items-center justify-center"><x-icon name="close" class="w-5 h-5" aria-hidden="true" /></span>
            </button>
        </div>
    </div>

    {{-- Mobile: backdrop overlay --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-default"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-default"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[60] bg-on-background/40 backdrop-blur-xs md:hidden"
        @click="open = false"
        aria-hidden="true"
        style="display: none;"
    ></div>

    {{-- Mobile: drawer latéral DROITE --}}
    <aside
        id="mobile-drawer"
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-slow"
        x-transition:enter-start="translate-x-full opacity-0"
        x-transition:enter-end="translate-x-0 opacity-100"
        x-transition:leave="transition ease-in duration-default"
        x-transition:leave-start="translate-x-0 opacity-100"
        x-transition:leave-end="translate-x-full opacity-0"
        class="fixed inset-y-0 right-0 z-[70] flex h-[100dvh] w-[86%] max-w-[360px] flex-col border-l border-outline-variant bg-surface-container-lowest dark:bg-surface-container-low shadow-floating md:hidden"
        role="dialog"
        aria-modal="true"
        aria-label="Menu principal"
        x-bind:aria-hidden="(!open).toString()"
        style="display: none;"
    >
        {{-- Drawer header --}}
        <div class="flex h-16 shrink-0 items-center justify-between border-b border-outline-variant px-margin-mobile">
            <a
                href="{{ route('home') }}"
                @click="open = false"
                class="flex items-center rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                aria-label="Aller à l'accueil AGED"
            >
                <img src="{{ asset('img/aged-logo.svg') }}" alt="AGED" class="h-10 md:h-11 w-auto object-contain dark:brightness-125">
            </a>

            <button
                type="button"
                @click="open = false"
                class="flex h-11 w-11 items-center justify-center rounded-lg text-on-surface-variant transition-colors duration-default hover:bg-surface-container-low dark:hover:bg-surface-container hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                aria-label="Fermer le menu principal"
            >
                <x-icon name="close" class="w-5 h-5" aria-hidden="true" />
            </button>
        </div>

        {{-- Drawer scroll body --}}
        <div class="flex-1 flex flex-col justify-between overflow-y-auto overflow-x-hidden px-margin-mobile py-md">
            <nav aria-label="Navigation principale mobile" class="space-y-xs">
                @foreach($navLinks as $link)
                    @php
                        $isActive = $active
                            ? ($active === $link['key'])
                            : (request()->routeIs($link['route']) || ($link['key'] === 'tutors' && request()->routeIs('tutors.*')));
                    @endphp
                    <a
                        href="{{ route($link['route']) }}"
                        @click="open = false"
                        class="flex h-12 items-center gap-sm rounded-xl px-md font-label-md transition-colors duration-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2
                            {{ $isActive
                                ? 'bg-primary/10 text-primary font-semibold border border-primary/20'
                                : 'text-on-surface hover:bg-surface-container-low dark:hover:bg-surface-container' }}"
                        @if($isActive) aria-current="page" @endif
                    >
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto space-y-md pt-md">
                <div class="space-y-xs">
                    @auth
                        <a href="{{ Auth::user()->dashboardRoute() }}" @click="open = false" class="flex h-12 items-center justify-center rounded-xl bg-primary-container px-md font-label-md text-on-primary shadow-subtle focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2">
                            Tableau de bord
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex h-12 w-full items-center justify-center rounded-xl border border-outline-variant px-md font-label-md text-error transition-colors duration-default hover:bg-error-container/20 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2">
                                Se déconnecter
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" @click="open = false" class="flex h-12 items-center justify-center rounded-xl border border-outline-variant px-md font-label-md text-on-surface transition-colors duration-default hover:bg-surface-container-low dark:hover:bg-surface-container focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2">
                            Se connecter
                        </a>
                        <a href="{{ route('register') }}" @click="open = false" class="flex h-12 items-center justify-center rounded-xl bg-primary-container px-md font-label-md text-on-primary shadow-subtle focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2">
                            S'inscrire
                        </a>
                    @endauth
                </div>

                {{-- Theme switch drawer --}}
                <div
                    x-data="{ local: $store.agedTheme.mode }"
                    class="rounded-xl border border-outline-variant bg-surface-container-low dark:bg-surface-container p-sm"
                    role="group"
                    aria-label="Choix du thème"
                >
                    <div class="flex h-12 items-center rounded-lg bg-surface-container-lowest dark:bg-surface-container-lowest p-xs">
                        <button
                            type="button"
                            @click="$store.agedTheme.set('light'); local = 'light'"
                            :class="local === 'light'
                                ? 'bg-primary-container text-on-primary shadow-subtle'
                                : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low dark:hover:bg-surface-container'"
                            class="flex h-10 flex-1 items-center justify-center gap-1 rounded-md font-label-sm text-label-sm transition-colors duration-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                            :aria-pressed="(local === 'light').toString()"
                        >
                            <x-icon name="light_mode" class="w-4.5 h-4.5" aria-hidden="true" />
                            <span>Clair</span>
                        </button>
                        <button
                            type="button"
                            @click="$store.agedTheme.set('dark'); local = 'dark'"
                            :class="local === 'dark'
                                ? 'bg-primary-container text-on-primary shadow-subtle'
                                : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low dark:hover:bg-surface-container'"
                            class="flex h-10 flex-1 items-center justify-center gap-1 rounded-md font-label-sm text-label-sm transition-colors duration-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                            :aria-pressed="(local === 'dark').toString()"
                        >
                            <x-icon name="dark_mode" class="w-4.5 h-4.5" aria-hidden="true" />
                            <span>Sombre</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </aside>
</nav>
