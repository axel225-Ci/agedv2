@if(Auth::user()->role === 'admin')
    <x-admin-layout>
        <x-slot name="title">
            Mon Profil &amp; Paramètres
        </x-slot>

        @include('profile.partials.profile-forms')
    </x-admin-layout>
@elseif(Auth::user()->role === 'parent')
    <x-parent-layout>
        <x-slot name="header">
            <h1 class="font-headline-lg text-headline-lg text-on-surface">
                Mon Profil &amp; Paramètres
            </h1>
        </x-slot>

        @include('profile.partials.profile-forms')
    </x-parent-layout>
@elseif(Auth::user()->role === 'tutor' || Auth::user()->role === 'repetiteur')
    <x-tutor-layout>
        <x-slot name="header">
            <h1 class="font-headline-lg text-headline-lg text-on-surface">
                Mon Profil &amp; Paramètres
            </h1>
        </x-slot>

        @include('profile.partials.profile-forms')
    </x-tutor-layout>
@else
    <x-app-layout>
        <x-slot name="header">
            <h1 class="font-headline-lg text-headline-lg text-on-surface">
                Mon Profil &amp; Paramètres
            </h1>
        </x-slot>

        @include('profile.partials.profile-forms')
    </x-app-layout>
@endif
