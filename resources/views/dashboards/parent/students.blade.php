<x-parent-layout>
    <div class="space-y-6 w-full">

        {{-- ========================================================================= --}}
        {{-- MESSAGE FLASH DE SUCCÈS (SUCCESS STATE)                                   --}}
        {{-- ========================================================================= --}}
        @if(session('success'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/30 text-tertiary shadow-subtle"
                 role="alert"
                 x-data="{ show: true }" x-show="show" x-cloak x-init="setTimeout(() => show = false, 6000)"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2">
                <x-icon name="check_circle" class="w-5 h-5 flex-shrink-0" aria-hidden="true" />
                <p class="font-body-sm text-sm font-medium flex-1">{{ session('success') }}</p>
                <button type="button" @click="show = false"
                        class="p-1 rounded-lg hover:bg-tertiary/10 transition-colors focus:outline-none focus:ring-2 focus:ring-tertiary/50"
                        aria-label="Fermer la notification">
                    <x-icon name="close" class="w-4 h-4" aria-hidden="true" />
                </button>
            </div>
        @endif

        <!-- ========================================================================= -->
        <!-- EN-TÊTE DE PAGE : MES ENFANTS                                             -->
        <!-- ========================================================================= -->
        <div class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="font-headline-lg text-headline-lg text-on-surface">Mes Enfants</h1>
                    <span class="inline-flex items-center gap-1 rounded-full bg-primary/10 border border-primary/20 px-2.5 py-0.5 text-xs font-semibold text-primary">
                        {{ $students->count() }} élève{{ $students->count() > 1 ? 's' : '' }}
                    </span>
                </div>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Gérez les profils de vos enfants pour personnaliser vos demandes de cours et assigner les meilleurs répétiteurs.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-medium text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-lg border border-outline-variant/60 self-start sm:self-auto flex-shrink-0">
                <x-icon name="school" class="w-4 h-4 text-primary" aria-hidden="true" />
                <span>Suivi Pédagogique AGED</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- GRILLE PRINCIPALE (2 COLONNES DESKTOP : FORMULAIRE & LISTE)               -->
        <!-- ========================================================================= -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- ===================================================================== -->
            <!-- COLONNE GAUCHE (5/12) : FORMULAIRE D'AJOUT D'ENFANT                   -->
            <!-- ===================================================================== -->
            <div class="lg:col-span-5 bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden static lg:sticky lg:top-24">
                
                <div class="p-5 md:p-6 border-b border-outline-variant/80 bg-surface-container-low/30 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                        <x-icon name="person_add" class="w-5 h-5" aria-hidden="true" />
                    </div>
                    <div>
                        <h2 class="font-headline-md text-base font-bold text-on-surface">Ajouter un enfant</h2>
                        <p class="text-xs text-on-surface-variant">Renseignez son niveau et ses besoins scolaires</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('parent.students.store') }}" class="p-5 md:p-6 space-y-4" x-data="{ isSubmitting: false }" @submit="isSubmitting = true">
                    @csrf

                    <!-- Prénom -->
                    <div>
                        <label for="first_name" class="block text-xs font-semibold text-on-surface mb-1.5">
                            Prénom de l'enfant <span class="text-error" aria-hidden="true">*</span>
                        </label>
                        <input type="text"
                               id="first_name"
                               name="first_name"
                               value="{{ old('first_name') }}"
                               placeholder="Ex: Jean-Luc, Amina..."
                               required
                               class="w-full h-11 px-3.5 text-xs rounded-lg border @error('first_name') border-error bg-error-container/10 @else border-outline-variant bg-surface-container-lowest @enderror text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors" />
                        <x-input-error class="mt-1" :messages="$errors->get('first_name')" />
                    </div>

                    <!-- Nom de famille -->
                    <div>
                        <label for="last_name" class="block text-xs font-semibold text-on-surface mb-1.5">
                            Nom de famille <span class="text-error" aria-hidden="true">*</span>
                        </label>
                        <input type="text"
                               id="last_name"
                               name="last_name"
                               value="{{ old('last_name') }}"
                               placeholder="Ex: Koffi, Traoré..."
                               required
                               class="w-full h-11 px-3.5 text-xs rounded-lg border @error('last_name') border-error bg-error-container/10 @else border-outline-variant bg-surface-container-lowest @enderror text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors" />
                        <x-input-error class="mt-1" :messages="$errors->get('last_name')" />
                    </div>

                    <!-- Niveau / Classe -->
                    <div>
                        <label for="grade_level" class="block text-xs font-semibold text-on-surface mb-1.5">
                            Classe / Niveau scolaire <span class="text-error" aria-hidden="true">*</span>
                        </label>
                        <select id="grade_level"
                                name="grade_level"
                                required
                                class="w-full h-11 px-3 text-xs rounded-lg border @error('grade_level') border-error bg-error-container/10 @else border-outline-variant bg-surface-container-lowest @enderror text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors">
                            <option value="" disabled {{ old('grade_level') ? '' : 'selected' }}>Sélectionnez une classe...</option>
                            
                            <optgroup label="🎒 Primaire">
                                <option value="CP1" {{ old('grade_level') === 'CP1' ? 'selected' : '' }}>CP1</option>
                                <option value="CP2" {{ old('grade_level') === 'CP2' ? 'selected' : '' }}>CP2</option>
                                <option value="CE1" {{ old('grade_level') === 'CE1' ? 'selected' : '' }}>CE1</option>
                                <option value="CE2" {{ old('grade_level') === 'CE2' ? 'selected' : '' }}>CE2</option>
                                <option value="CM1" {{ old('grade_level') === 'CM1' ? 'selected' : '' }}>CM1</option>
                                <option value="CM2" {{ old('grade_level') === 'CM2' ? 'selected' : '' }}>CM2</option>
                            </optgroup>

                            <optgroup label="📚 Collège">
                                <option value="6ème" {{ old('grade_level') === '6ème' ? 'selected' : '' }}>6ème</option>
                                <option value="5ème" {{ old('grade_level') === '5ème' ? 'selected' : '' }}>5ème</option>
                                <option value="4ème" {{ old('grade_level') === '4ème' ? 'selected' : '' }}>4ème</option>
                                <option value="3ème" {{ old('grade_level') === '3ème' ? 'selected' : '' }}>3ème (Brevet / BEPC)</option>
                            </optgroup>

                            <optgroup label="🎓 Lycée">
                                <option value="Seconde A" {{ old('grade_level') === 'Seconde A' ? 'selected' : '' }}>Seconde A</option>
                                <option value="Seconde C" {{ old('grade_level') === 'Seconde C' ? 'selected' : '' }}>Seconde C</option>
                                <option value="Première A" {{ old('grade_level') === 'Première A' ? 'selected' : '' }}>Première A</option>
                                <option value="Première C" {{ old('grade_level') === 'Première C' ? 'selected' : '' }}>Première C</option>
                                <option value="Première D" {{ old('grade_level') === 'Première D' ? 'selected' : '' }}>Première D</option>
                                <option value="Terminale A" {{ old('grade_level') === 'Terminale A' ? 'selected' : '' }}>Terminale A (BAC)</option>
                                <option value="Terminale C" {{ old('grade_level') === 'Terminale C' ? 'selected' : '' }}>Terminale C (BAC)</option>
                                <option value="Terminale D" {{ old('grade_level') === 'Terminale D' ? 'selected' : '' }}>Terminale D (BAC)</option>
                            </optgroup>

                            <optgroup label="🏛️ Supérieur &amp; Autres">
                                <option value="Université / Prépa" {{ old('grade_level') === 'Université / Prépa' ? 'selected' : '' }}>Université / Prépa</option>
                                <option value="Autre niveau" {{ old('grade_level') === 'Autre niveau' ? 'selected' : '' }}>Autre niveau</option>
                            </optgroup>
                        </select>
                        <x-input-error class="mt-1" :messages="$errors->get('grade_level')" />
                    </div>

                    <!-- Difficultés & Besoins scolaires -->
                    <div>
                        <label for="academic_difficulties" class="block text-xs font-semibold text-on-surface mb-1.5">
                            Besoins pédagogiques &amp; Difficultés constatées <span class="text-on-surface-variant font-normal">(Optionnel)</span>
                        </label>
                        <textarea id="academic_difficulties"
                                  name="academic_difficulties"
                                  rows="3"
                                  placeholder="Ex: Lacunes en géométrie, préparation au BEPC, manque de méthode de travail..."
                                  class="w-full p-3 text-xs rounded-lg border @error('academic_difficulties') border-error bg-error-container/10 @else border-outline-variant bg-surface-container-lowest @enderror text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors leading-relaxed">{{ old('academic_difficulties') }}</textarea>
                        <x-input-error class="mt-1" :messages="$errors->get('academic_difficulties')" />
                        <p class="text-[11px] text-on-surface-variant mt-1">Ces précisions aideront le tuteur à adapter son programme de cours.</p>
                    </div>

                    <!-- Bouton de soumission avec indicateur de chargement -->
                    <div class="pt-2">
                        <button type="submit"
                                :disabled="isSubmitting"
                                class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 text-xs font-semibold text-on-primary bg-primary hover:bg-primary-700 active:bg-primary-700 rounded-xl shadow-subtle hover:shadow-elevated transition-all duration-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 disabled:opacity-75 disabled:cursor-wait">
                            <template x-if="isSubmitting">
                                <svg class="animate-spin h-4 w-4 text-on-primary" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                            </template>
                            <x-icon name="add_circle" class="w-4.5 h-4.5" aria-hidden="true" x-show="!isSubmitting" />
                            <span x-text="isSubmitting ? 'Enregistrement en cours...' : 'Ajouter cet élève'">Ajouter cet élève</span>
                        </button>
                    </div>

                </form>

            </div>

            <!-- ===================================================================== -->
            <!-- COLONNE DROITE (7/12) : LISTE DES ENFANTS ENREGISTRÉS                 -->
            <!-- ===================================================================== -->
            <div class="lg:col-span-7 space-y-4">
                
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-subtle overflow-hidden">
                    
                    <div class="p-5 md:p-6 border-b border-outline-variant/80 bg-surface-container-low/30 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0">
                                <x-icon name="family_restroom" class="w-5 h-5" aria-hidden="true" />
                            </div>
                            <div>
                                <h2 class="font-headline-md text-base font-bold text-on-surface">Enfants enregistrés</h2>
                                <p class="text-xs text-on-surface-variant">Profils actifs associés à votre compte</p>
                            </div>
                        </div>
                        <span class="text-xs font-semibold text-on-surface-variant">
                            Total : <span class="text-primary font-bold">{{ $students->count() }}</span>
                        </span>
                    </div>

                    @if($students->isEmpty())
                        <!-- ============================================================= -->
                        <!-- EMPTY STATE QUAND 0 ENFANT ENREGISTRÉ                         -->
                        <!-- ============================================================= -->
                        <div class="p-8 md:p-12 text-center">
                            <div class="max-w-sm mx-auto flex flex-col items-center justify-center space-y-3">
                                <div class="w-16 h-16 rounded-2xl bg-surface-container-low border border-outline-variant flex items-center justify-center text-outline shadow-subtle">
                                    <x-icon name="child_care" class="w-8 h-8" aria-hidden="true" />
                                </div>
                                <div class="space-y-1">
                                    <h3 class="font-headline-sm text-base font-bold text-on-surface">
                                        Vous n'avez pas encore enregistré d'enfant
                                    </h3>
                                    <p class="font-body-sm text-xs text-on-surface-variant leading-relaxed">
                                        Utilisez le formulaire ci-contre pour ajouter votre premier enfant. Vous pourrez ensuite lui réserver un tuteur qualifié en 1 clic.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- ============================================================= -->
                        <!-- LISTE DES CARTES ÉLÈVES                                       -->
                        <!-- ============================================================= -->
                        <div class="p-5 md:p-6 space-y-4">
                            @foreach($students as $student)
                                <div class="bg-surface-container-lowest border border-outline-variant/80 hover:border-primary/40 rounded-xl p-4 md:p-5 shadow-subtle hover:shadow transition-all duration-default">
                                    
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                        
                                        <!-- Identité & Niveau -->
                                        <div class="flex items-start gap-3.5">
                                            <div class="w-11 h-11 rounded-xl bg-tertiary-50 dark:bg-tertiary/10 border border-tertiary/20 flex items-center justify-center text-tertiary flex-shrink-0 font-bold text-base">
                                                {{ strtoupper(substr($student->first_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <h3 class="font-semibold text-sm text-on-surface">
                                                        {{ $student->full_name }}
                                                    </h3>
                                                    <x-badge variant="primary" size="sm" icon="school">
                                                        {{ $student->grade_level }}
                                                    </x-badge>
                                                </div>
                                                <p class="text-[11px] text-on-surface-variant mt-0.5">
                                                    Inscrit(e) le {{ $student->created_at->translatedFormat('d F Y') }}
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex items-center gap-2 self-end sm:self-start flex-shrink-0">
                                            <!-- CTA Trouver un tuteur pour cet enfant -->
                                            <a href="{{ route('tutors.index') }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-primary bg-primary/5 hover:bg-primary/10 active:bg-primary/20 border border-primary/30 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50"
                                               title="Trouver un répétiteur pour {{ $student->first_name }}">
                                                <x-icon name="search" class="w-4 h-4" aria-hidden="true" />
                                                <span>Réserver un cours</span>
                                            </a>

                                            <!-- Suppression -->
                                            <form method="POST" action="{{ route('parent.students.destroy', $student->id) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer le profil de {{ $student->first_name }} ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="p-1.5 rounded-lg text-outline hover:text-error hover:bg-error-container/20 transition-colors focus:outline-none focus:ring-2 focus:ring-error/50"
                                                        aria-label="Supprimer l'élève {{ $student->full_name }}"
                                                        title="Supprimer">
                                                    <x-icon name="delete" class="w-4.5 h-4.5" aria-hidden="true" />
                                                </button>
                                            </form>
                                        </div>

                                    </div>

                                    <!-- Difficultés & Besoins -->
                                    @if($student->academic_difficulties)
                                        <div class="mt-3.5 pt-3 border-t border-outline-variant/60 bg-surface-container-low/40 rounded-lg p-3">
                                            <div class="flex items-center gap-1.5 text-[11px] font-semibold text-on-surface mb-1">
                                                <x-icon name="psychology" class="w-4 h-4 text-secondary" aria-hidden="true" />
                                                <span>Besoins pédagogiques :</span>
                                            </div>
                                            <p class="text-xs text-on-surface-variant leading-relaxed">
                                                {{ $student->academic_difficulties }}
                                            </p>
                                        </div>
                                    @endif

                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Pied de section -->
                    <div class="p-4 border-t border-outline-variant/60 bg-surface-container-low/20 flex items-center justify-between text-xs text-on-surface-variant">
                        <span>Chaque enfant dispose d'un suivi individualisé</span>
                        <a href="{{ route('tutors.index') }}" class="text-primary font-semibold hover:underline flex items-center gap-1">
                            <span>Voir les répétiteurs certifiés</span>
                            <x-icon name="arrow_forward" class="w-3.5 h-3.5" />
                        </a>
                    </div>

                </div>

            </div>

        </div>

    </div>
</x-parent-layout>
