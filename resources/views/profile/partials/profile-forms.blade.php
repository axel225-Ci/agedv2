<div class="py-4 md:py-6 max-w-5xl mx-auto space-y-6">
    <!-- 1. Photo de profil (Avatar) -->
    <x-card variant="lowest" rounded="true" shadow="subtle">
        <div class="p-5 md:p-6">
            @include('profile.partials.update-avatar-form')
        </div>
    </x-card>

    <!-- 2. Informations du profil (Nom & Email) -->
    <x-card variant="lowest" rounded="true" shadow="subtle">
        <div class="p-5 md:p-6">
            @include('profile.partials.update-profile-information-form')
        </div>
    </x-card>

    <!-- 3. Modifier le mot de passe -->
    <x-card variant="lowest" rounded="true" shadow="subtle">
        <div class="p-5 md:p-6">
            @include('profile.partials.update-password-form')
        </div>
    </x-card>

    <!-- 4. Supprimer le compte -->
    <x-card variant="lowest" rounded="true" shadow="subtle">
        <div class="p-5 md:p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </x-card>
</div>
