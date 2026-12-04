<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <x-_theme-head />

        <title>{{ config('app.name', 'AGED Tutoring Platform') }}</title>

        <!-- Fonts & Icons -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts & Styles -->
       @vite([
    'resources/css/app.css',
    'resources/js/app.js',
])
        @env('local')
            @vite('resources/js/agentation.jsx')
        @endenv
    </head>
    <body class="bg-background text-on-background font-body-md min-h-screen flex flex-col antialiased">
        {{-- Lien d'évitement accessible WCAG --}}
        <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[100] focus:px-4 focus:py-2.5 focus:bg-primary focus:text-on-primary focus:font-label-md focus:text-xs focus:rounded-xl focus:shadow-elevated focus:outline-none focus:ring-2 focus:ring-primary/50">
            Aller au contenu principal
        </a>

        <x-navbar />

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-surface-container-lowest dark:bg-surface-container-low border-b border-outline-variant/70 py-md shadow-xs">
                <div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <main id="main-content" class="flex-grow w-full focus:outline-none" tabindex="-1">
            {{ $slot }}
        </main>

        <x-footer />
        @env('local')
            <div id="agentation-root"></div>
        @endenv
    </body>
</html>

