<section x-data="{ avatarPreview: null }">
    <header>
        <h2 class="text-headline-md font-headline-md text-on-surface">
            Photo de profil
        </h2>

        <p class="mt-xs text-body-sm text-on-surface-variant">
            Ajoutez ou modifiez votre photo de profil (JPEG, PNG ou GIF — max 2 Mo).
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-md space-y-gutter">
        @csrf
        @method('patch')

        <div class="flex flex-col sm:flex-row sm:items-center gap-6">
            <!-- Aperçu de la photo -->
            <div class="relative flex-shrink-0">
                <!-- Aperçu dynamique en cas de sélection de fichier -->
                <template x-if="avatarPreview">
                    <img :src="avatarPreview" alt="Aperçu avatar" class="w-20 h-20 rounded-full object-cover border-2 border-primary shadow-subtle" />
                </template>

                <!-- Avatar actuel ou fallback initiale -->
                <template x-if="!avatarPreview">
                    <div>
                        @if($user->avatar_path)
                            <img src="{{ Storage::url($user->avatar_path) }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover border-2 border-outline-variant shadow-subtle" />
                        @else
                            <x-avatar :name="$user->name" size="2xl" variant="primary" class="w-20 h-20 text-2xl border-2 border-outline-variant" />
                        @endif
                    </div>
                </template>
            </div>

            <!-- Champ de téléversement -->
            <div class="flex-1 space-y-2">
                <label for="avatar" class="block font-label-sm text-label-sm text-on-surface">
                    Choisir une nouvelle image
                </label>
                <input id="avatar"
                       name="avatar"
                       type="file"
                       accept="image/jpeg,image/png,image/jpg,image/gif"
                       @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { avatarPreview = e.target.result; }; reader.readAsDataURL(file); }"
                       class="block w-full text-xs text-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 file:cursor-pointer cursor-pointer border border-outline-variant rounded-lg bg-surface-container-low" />
                <x-input-error class="mt-xs" :messages="$errors->get('avatar')" />
                <p class="text-[11px] text-on-surface-variant">Formats acceptés : JPG, PNG, GIF (max 2 Mo).</p>
            </div>
        </div>

        <div class="flex items-center gap-sm">
            <x-primary-button>Mettre à jour la photo</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-body-sm text-tertiary font-medium flex items-center gap-1"
                >
                    <x-icon name="check_circle" class="w-4 h-4" />
                    <span>Modifications enregistrées.</span>
                </p>
            @endif
        </div>
    </form>
</section>
