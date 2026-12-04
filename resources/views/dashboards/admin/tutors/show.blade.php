<x-admin-layout>
    <x-slot name="title">
        Examen du dossier
    </x-slot>

    <div class="space-y-6 w-full max-w-5xl">

        {{-- ================================================================= --}}
        {{-- MESSAGE FLASH DE SUCCÈS OU AVERTISSEMENT                           --}}
        {{-- ================================================================= --}}
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/30 text-tertiary"
                 role="alert">
                <x-icon name="check_circle" class="w-5 h-5 flex-shrink-0" aria-hidden="true" />
                <p class="font-body-sm text-sm font-medium">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('warning'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-secondary-50 dark:bg-secondary/10 border border-secondary/30 text-secondary"
                 role="alert">
                <x-icon name="warning" class="w-5 h-5 flex-shrink-0" aria-hidden="true" />
                <p class="font-body-sm text-sm font-medium">{{ session('warning') }}</p>
            </div>
        @endif

        {{-- ================================================================= --}}
        {{-- EN-TÊTE : NOM DU TUTEUR + BOUTON RETOUR                           --}}
        {{-- ================================================================= --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center justify-center w-10 h-10 rounded-lg bg-surface-container-low border border-outline-variant hover:bg-surface-container-low/80 text-on-surface-variant hover:text-on-surface transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                   aria-label="Retour au tableau de bord">
                    <x-icon name="arrow_back" class="w-5 h-5" aria-hidden="true" />
                </a>
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-on-surface">
                        Examen du dossier
                    </h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5">
                        {{ $profile->user->name ?? 'Tuteur AGED' }}
                        —
                        @if($profile->isValidated())
                            <span class="text-tertiary font-semibold">Profil approuvé</span>
                        @else
                            <span class="text-secondary font-semibold">En attente de validation</span>
                        @endif
                    </p>
                </div>
            </div>

            {{-- Statut Badge --}}
            <div>
                @if($profile->isValidated())
                    <x-badge variant="success" size="md" icon="verified">
                        Approuvé
                    </x-badge>
                @else
                    <x-badge variant="secondary" size="md" icon="pending">
                        En attente
                    </x-badge>
                @endif
            </div>
        </div>

        {{-- ================================================================= --}}
        {{-- GRILLE PRINCIPALE : 2 COLONNES DESKTOP                            --}}
        {{-- ================================================================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

            {{-- ============================================================= --}}
            {{-- COLONNE GAUCHE : INFORMATIONS DU PROFIL (3/5)                 --}}
            {{-- ============================================================= --}}
            <div class="lg:col-span-3 space-y-6">

                {{-- Carte : Identité --}}
                <section class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden" aria-labelledby="identity-heading">
                    <div class="p-5 md:p-6 border-b border-outline-variant/80 bg-surface-container-low/30">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                                <x-icon name="person" class="w-5 h-5" aria-hidden="true" />
                            </div>
                            <h2 id="identity-heading" class="font-headline-md text-headline-md text-on-surface">
                                Informations personnelles
                            </h2>
                        </div>
                    </div>
                    <div class="p-5 md:p-6 space-y-4">
                        <div class="flex items-center gap-4">
                            <x-avatar :name="$profile->user->name ?? 'Tuteur AGED'" size="lg" variant="primary" />
                            <div>
                                <div class="font-semibold text-lg text-on-surface">
                                    {{ $profile->user->name ?? 'Tuteur AGED' }}
                                </div>
                                <div class="text-sm text-on-surface-variant">
                                    {{ $profile->user->email ?? '—' }}
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-outline-variant/60">
                            {{-- Commune --}}
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-1">Commune</dt>
                                <dd class="text-sm text-on-surface flex items-center gap-1.5">
                                    <x-icon name="location_on" class="w-4 h-4 text-outline" aria-hidden="true" />
                                    {{ $profile->commune ?? 'Non renseignée' }}
                                </dd>
                            </div>
                            {{-- Tarif --}}
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-1">Tarif mensuel</dt>
                                <dd class="text-sm text-on-surface font-semibold">
                                    {{ $profile->tarif ? number_format($profile->tarif, 0, ',', ' ') . ' FCFA/mois' : 'Non renseigné' }}
                                </dd>
                            </div>
                            {{-- Expérience --}}
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-1">Expérience</dt>
                                <dd class="text-sm text-on-surface">
                                    {{ $profile->experience ? $profile->experience . ' an' . ($profile->experience > 1 ? 's' : '') : 'Non renseignée' }}
                                </dd>
                            </div>
                            {{-- Date de soumission --}}
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-1">Soumis le</dt>
                                <dd class="text-sm text-on-surface">
                                    {{ $profile->submitted_at ? $profile->submitted_at->translatedFormat('d F Y à H:i') : 'Non soumis' }}
                                </dd>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Carte : Matières & Niveaux --}}
                <section class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden" aria-labelledby="subjects-heading">
                    <div class="p-5 md:p-6 border-b border-outline-variant/80 bg-surface-container-low/30">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0">
                                <x-icon name="menu_book" class="w-5 h-5" aria-hidden="true" />
                            </div>
                            <h2 id="subjects-heading" class="font-headline-md text-headline-md text-on-surface">
                                Matières & Niveaux
                            </h2>
                        </div>
                    </div>
                    <div class="p-5 md:p-6 space-y-4">
                        {{-- Matières --}}
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-2">Matières enseignées</dt>
                            <dd class="flex flex-wrap gap-2">
                                @forelse($profile->subjects as $subject)
                                    <x-badge variant="primary" size="sm" icon="school">
                                        {{ $subject->nom }}
                                    </x-badge>
                                @empty
                                    <span class="text-sm text-on-surface-variant italic">Aucune matière renseignée</span>
                                @endforelse
                            </dd>
                        </div>
                        {{-- Niveaux --}}
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-on-surface-variant mb-2">Niveaux ciblés</dt>
                            <dd class="flex flex-wrap gap-2">
                                @if(!empty($profile->niveaux) && is_array($profile->niveaux))
                                    @foreach($profile->niveaux as $niveau)
                                        <x-badge variant="tertiary" size="sm">
                                            {{ $niveau }}
                                        </x-badge>
                                    @endforeach
                                @else
                                    <span class="text-sm text-on-surface-variant italic">Aucun niveau renseigné</span>
                                @endif
                            </dd>
                        </div>
                    </div>
                </section>

                {{-- Carte : Biographie --}}
                <section class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden" aria-labelledby="bio-heading">
                    <div class="p-5 md:p-6 border-b border-outline-variant/80 bg-surface-container-low/30">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                                <x-icon name="description" class="w-5 h-5" aria-hidden="true" />
                            </div>
                            <h2 id="bio-heading" class="font-headline-md text-headline-md text-on-surface">
                                Biographie
                            </h2>
                        </div>
                    </div>
                    <div class="p-5 md:p-6">
                        @if($profile->bio)
                            <p class="text-sm text-on-surface leading-relaxed whitespace-pre-line">{{ $profile->bio }}</p>
                        @else
                            <div class="flex flex-col items-center justify-center py-6 text-center">
                                <x-icon name="edit_note" class="w-7 h-7 text-outline-variant mb-2" aria-hidden="true" />
                                <p class="text-sm text-on-surface-variant">Aucune biographie fournie par le tuteur.</p>
                            </div>
                        @endif
                    </div>
                </section>

            </div>

            {{-- ============================================================= --}}
            {{-- COLONNE DROITE : PIÈCES JUSTIFICATIVES (2/5)                  --}}
            {{-- ============================================================= --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Carte : Pièces justificatives --}}
                <section class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden" aria-labelledby="documents-heading">
                    <div class="p-5 md:p-6 border-b border-outline-variant/80 bg-surface-container-low/30">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-secondary/10 border border-secondary/20 flex items-center justify-center text-secondary flex-shrink-0">
                                <x-icon name="folder_open" class="w-5 h-5" aria-hidden="true" />
                            </div>
                            <h2 id="documents-heading" class="font-headline-md text-headline-md text-on-surface">
                                Pièces justificatives
                            </h2>
                        </div>
                    </div>
                    <div class="p-5 md:p-6 space-y-4">

                        {{-- CNI (Carte Nationale d'Identité) --}}
                        @php $docItems = [
                            ['label' => "Carte Nationale d'Identité (CNI)", 'type' => 'id_card', 'path' => $profile->id_card_path, 'icon' => 'badge', 'required' => true],
                            ['label' => 'Diplôme', 'type' => 'diploma', 'path' => $profile->diploma_path, 'icon' => 'workspace_premium', 'required' => true],
                            ['label' => 'Curriculum Vitae (CV)', 'type' => 'cv', 'path' => $profile->cv_path, 'icon' => 'article', 'required' => false],
                        ]; @endphp

                        @foreach($docItems as $doc)
                            <div class="border border-outline-variant/80 rounded-lg p-4 {{ $doc['path'] ? 'bg-surface-container-lowest' : 'bg-surface-container-low/30' }}">
                                <div class="flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-lg {{ $doc['path'] ? 'bg-tertiary/10 border-tertiary/20 text-tertiary' : 'bg-surface-container-low border-outline-variant text-outline' }} border flex items-center justify-center flex-shrink-0">
                                        <x-icon :name="$doc['icon']" class="w-4.5 h-4.5" aria-hidden="true" style="font-variation-settings: 'FILL' {{ $doc['path'] ? 1 : 0 }};" />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-semibold text-on-surface">{{ $doc['label'] }}</span>
                                            @if($doc['required'])
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-error">Requis</span>
                                            @else
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Optionnel</span>
                                            @endif
                                        </div>

                                        @if($doc['path'])
                                            <a href="{{ route('admin.tutors.document', ['id' => $profile->id, 'type' => $doc['type']]) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="inline-flex items-center gap-1.5 mt-2 px-3 py-1.5 text-xs font-semibold text-primary bg-primary/5 hover:bg-primary/10 border border-primary/30 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2">
                                                <x-icon name="open_in_new" class="w-3.5 h-3.5" aria-hidden="true" />
                                                Ouvrir le document
                                            </a>
                                        @else
                                            <div class="mt-2 flex items-center gap-1.5 text-xs text-on-surface-variant">
                                                <x-icon name="do_not_disturb_on" class="w-3.5 h-3.5 text-outline-variant" aria-hidden="true" />
                                                Non fourni
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </section>

                {{-- ========================================================= --}}
                {{-- BARRE D'ACTIONS : APPROUVER / REJETER                     --}}
                {{-- ========================================================= --}}
                @unless($profile->isValidated())
                    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden" aria-labelledby="actions-heading">
                        <div class="p-5 md:p-6 border-b border-outline-variant/80 bg-surface-container-low/30">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                                    <x-icon name="gavel" class="w-5 h-5" aria-hidden="true" />
                                </div>
                                <h2 id="actions-heading" class="font-headline-md text-headline-md text-on-surface">
                                    Décision
                                </h2>
                            </div>
                        </div>
                        <div class="p-5 md:p-6 space-y-3">
                            <p class="text-sm text-on-surface-variant mb-4">
                                Vérifiez les pièces justificatives avant de prendre votre décision. L'approbation rendra le profil visible publiquement.
                            </p>

                            {{-- Bouton Approuver --}}
                            <form method="POST" action="{{ route('admin.tutors.approve', $profile->id) }}">
                                @csrf
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 text-sm font-semibold text-on-primary bg-primary hover:bg-primary-700 active:bg-primary-700 rounded-xl shadow-subtle hover:shadow-elevated transition-all duration-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                                        onclick="return confirm('Êtes-vous sûr de vouloir approuver ce profil ? Il sera visible publiquement.')">
                                    <x-icon name="verified" class="w-4.5 h-4.5" aria-hidden="true" />
                                    Approuver ce profil
                                </button>
                            </form>

                            {{-- Bouton Rejeter (renvoie en brouillon) --}}
                            <form method="POST" action="{{ route('admin.tutors.reject', $profile->id) }}">
                                @csrf
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 text-sm font-semibold text-error bg-error/5 hover:bg-error/10 active:bg-error/20 border border-error/30 rounded-xl transition-colors focus:outline-none focus:ring-2 focus:ring-error/50 focus:ring-offset-2"
                                        onclick="return confirm('Êtes-vous sûr de vouloir rejeter ce dossier ? Le tuteur sera invité à corriger ses pièces justificatives.')">
                                    <x-icon name="block" class="w-4.5 h-4.5" aria-hidden="true" />
                                    Rejeter le dossier
                                </button>
                            </form>
                        </div>
                    </section>
                @else
                    {{-- Profil déjà approuvé --}}
                    <section class="bg-surface-container-lowest border border-tertiary/30 rounded-xl shadow-subtle overflow-hidden">
                        <div class="p-5 md:p-6 text-center space-y-3">
                            <div class="w-12 h-12 mx-auto rounded-full bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary">
                                <x-icon name="verified" class="w-7 h-7" aria-hidden="true" />
                            </div>
                            <div>
                                <p class="font-semibold text-on-surface">Profil déjà approuvé</p>
                                <p class="text-xs text-on-surface-variant mt-1">Ce tuteur est visible publiquement sur la plateforme.</p>
                            </div>
                            <a href="{{ route('admin.dashboard') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-primary bg-primary/5 hover:bg-primary/10 border border-primary/30 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2">
                                <x-icon name="arrow_back" class="w-3.5 h-3.5" aria-hidden="true" />
                                Retour au tableau de bord
                            </a>
                        </div>
                    </section>
                @endunless

            </div>

        </div>

    </div>
</x-admin-layout>
