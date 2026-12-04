<x-parent-layout>
    <div class="max-w-3xl mx-auto space-y-6 w-full">

        <!-- ========================================================================= -->
        <!-- BOUTON RETOUR & TITRE                                                     -->
        <!-- ========================================================================= -->
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('parent.directory') }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-on-surface-variant hover:text-primary bg-surface-container-low hover:bg-surface-container rounded-lg border border-outline-variant transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50">
                <x-icon name="arrow_back" class="w-4 h-4" />
                <span>Retour au catalogue</span>
            </a>

            <div class="flex items-center gap-2 text-xs font-medium text-tertiary bg-tertiary-50 dark:bg-tertiary/10 px-3 py-1.5 rounded-lg border border-tertiary/20">
                <x-icon name="verified_user" class="w-4 h-4" />
                <span>Option Séquestre Sécurisée</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- CARTE RÉCAPITULATIVE DU TUTEUR CHOISI                                     -->
        <!-- ========================================================================= -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-5 md:p-6 shadow-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0">
                    <x-avatar :src="$tutor->user->avatar_url ?? null" :name="$tutor->user->name ?? 'Tuteur'" size="xl" variant="primary" class="w-14 h-14 rounded-xl font-bold text-lg" />
                </div>

                <div class="space-y-1">
                    <div class="flex items-center gap-1.5">
                        <h2 class="font-bold text-base text-on-surface">
                            Demande de cours avec {{ $tutor->user->name ?? 'ce tuteur' }}
                        </h2>
                        <x-icon name="verified" class="w-4.5 h-4.5 text-tertiary" title="Profil vérifié par AGED" aria-hidden="true" />
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">
                        @if($tutor->commune)
                            <span class="inline-flex items-center gap-1">
                                <x-icon name="location_on" class="w-3.5 h-3.5 text-outline" />
                                <span>{{ $tutor->commune }}</span>
                            </span>
                        @endif
                        @if($tutor->experience)
                            <span class="inline-flex items-center gap-1">
                                <x-icon name="work_history" class="w-3.5 h-3.5 text-outline" />
                                <span>{{ $tutor->experience }} an{{ $tutor->experience > 1 ? 's' : '' }} d'exp.</span>
                            </span>
                        @endif
                    </div>

                    @if($tutor->subjects && $tutor->subjects->isNotEmpty())
                        <div class="flex flex-wrap gap-1 pt-1">
                            @foreach($tutor->subjects as $subj)
                                <x-badge variant="primary" size="sm">{{ $subj->nom }}</x-badge>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tarif Mensuel Récapitulatif -->
            <div class="sm:text-right border-t sm:border-t-0 pt-3 sm:pt-0 border-outline-variant/60">
                <p class="text-[10px] uppercase font-semibold tracking-wider text-on-surface-variant">Forfait Mensuel</p>
                <p class="text-lg font-bold text-primary">
                    {{ number_format($tutor->tarif ?: 50000, 0, ',', ' ') }} FCFA<span class="text-xs font-normal text-on-surface-variant">/mois</span>
                </p>
                <p class="text-[11px] text-on-surface-variant mt-0.5">Paiement après acceptation</p>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- FORMULAIRE DE RÉSERVATION AVEC PROTECTION ANTI-DOUBLE SOUMISSION          -->
        <!-- ========================================================================= -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl shadow-subtle overflow-hidden">
            
            <div class="p-5 md:p-6 border-b border-outline-variant/80 bg-surface-container-low/30 flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                    <x-icon name="edit_calendar" class="w-5 h-5" aria-hidden="true" />
                </div>
                <div>
                    <h1 class="font-headline-md text-base font-bold text-on-surface">Formuler votre demande de cours</h1>
                    <p class="text-xs text-on-surface-variant">Renseignez la matière, vos disponibilités et votre message pour le professeur</p>
                </div>
            </div>

            <form method="POST"
                  action="{{ route('parent.bookings.store', $tutor->id) }}"
                  class="p-5 md:p-6 space-y-5"
                  x-data="{ isSubmitting: false }"
                  @submit="isSubmitting = true">
                @csrf

                <!-- 1. Choix de la matière souhaitée -->
                <div>
                    <label for="subject" class="block text-xs font-semibold text-on-surface mb-1.5">
                        Matière souhaitée <span class="text-error" aria-hidden="true">*</span>
                    </label>

                    @if($tutor->subjects && $tutor->subjects->isNotEmpty())
                        <select id="subject"
                                name="subject"
                                required
                                class="w-full h-11 px-3 text-xs rounded-lg border @error('subject') border-error bg-error-container/10 @else border-outline-variant bg-surface-container-lowest @enderror text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors">
                            <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Sélectionnez une matière enseignée par ce tuteur...</option>
                            @foreach($tutor->subjects as $subj)
                                <option value="{{ $subj->nom }}" {{ old('subject') === $subj->nom ? 'selected' : '' }}>
                                    {{ $subj->nom }}
                                </option>
                            @endforeach
                            <option value="Autre matière" {{ old('subject') === 'Autre matière' ? 'selected' : '' }}>Autre matière / Soutien général</option>
                        </select>
                    @else
                        <input type="text"
                                id="subject"
                                name="subject"
                                value="{{ old('subject') }}"
                                placeholder="Ex: Mathématiques, Physique-Chimie, Français..."
                                required
                                class="w-full h-11 px-3.5 text-xs rounded-lg border @error('subject') border-error bg-error-container/10 @else border-outline-variant bg-surface-container-lowest @enderror text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors" />
                    @endif
                    <x-input-error class="mt-1" :messages="$errors->get('subject')" />
                </div>

                <!-- 2. Choix de l'enfant -->
                <div>
                    <label for="student_id" class="block text-xs font-semibold text-on-surface mb-1.5">
                        Pour quel enfant réservez-vous ce cours ? <span class="text-error" aria-hidden="true">*</span>
                    </label>

                    @if(!isset($students) || $students->isEmpty())
                        <!-- Alerte : Aucun enfant enregistré -->
                        <div class="p-4 rounded-xl bg-error-container/15 border border-error/30 text-error flex items-start gap-3">
                            <x-icon name="warning" class="w-5.5 h-5.5 flex-shrink-0" aria-hidden="true" />
                            <div class="space-y-2">
                                <p class="text-xs font-bold">Vous n'avez pas encore enregistré d'enfant sur votre compte.</p>
                                <p class="text-xs text-on-surface-variant">Pour pouvoir faire une demande de cours, vous devez d'abord créer le profil de votre enfant.</p>
                                <a href="{{ route('parent.students.index') }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary text-on-primary rounded-lg text-xs font-semibold hover:bg-primary-700 transition-colors">
                                    <x-icon name="add_circle" class="w-4 h-4" />
                                    <span>Ajouter un enfant maintenant</span>
                                </a>
                            </div>
                        </div>
                    @else
                        <select id="student_id"
                                name="student_id"
                                required
                                class="w-full h-11 px-3 text-xs rounded-lg border @error('student_id') border-error bg-error-container/10 @else border-outline-variant bg-surface-container-lowest @enderror text-on-surface focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors">
                            <option value="" disabled {{ old('student_id') ? '' : 'selected' }}>Sélectionnez un enfant...</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->full_name }} — {{ $student->grade_level }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-1" :messages="$errors->get('student_id')" />
                    @endif
                </div>

                <!-- 3. Disponibilités et propositions d'horaires (schedule_preferences) -->
                <div>
                    <label for="schedule_preferences" class="block text-xs font-semibold text-on-surface mb-1.5">
                        Quelles sont vos disponibilités ? <span class="text-on-surface-variant font-normal">(Optionnel)</span>
                    </label>
                    <textarea id="schedule_preferences"
                              name="schedule_preferences"
                              rows="2"
                              placeholder="Ex: Les mercredis après-midi de 15h à 17h et les samedis matin de 10h à 12h."
                              class="w-full p-3 text-xs rounded-lg border @error('schedule_preferences') border-error bg-error-container/10 @else border-outline-variant bg-surface-container-lowest @enderror text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors leading-relaxed">{{ old('schedule_preferences', old('schedule_details')) }}</textarea>
                    <x-input-error class="mt-1" :messages="$errors->get('schedule_preferences')" />
                    <p class="text-[11px] text-on-surface-variant mt-1">Vous pourrez également ajuster le calendrier directement avec le tuteur après acceptation.</p>
                </div>

                <!-- 4. Message pour le répétiteur -->
                <div>
                    <label for="message" class="block text-xs font-semibold text-on-surface mb-1.5">
                        Message pour le répétiteur <span class="text-on-surface-variant font-normal">(Optionnel)</span>
                    </label>
                    <textarea id="message"
                              name="message"
                              rows="3"
                              placeholder="Décrivez les difficultés de votre enfant, ses objectifs ou toute précision utile..."
                              class="w-full p-3 text-xs rounded-lg border @error('message') border-error bg-error-container/10 @else border-outline-variant bg-surface-container-lowest @enderror text-on-surface placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition-colors leading-relaxed">{{ old('message') }}</textarea>
                    <x-input-error class="mt-1" :messages="$errors->get('message')" />
                </div>

                <!-- Encart de réassurance Séquestre -->
                <div class="p-4 rounded-xl bg-surface-container-low border border-outline-variant/80 flex items-start gap-3 text-xs text-on-surface-variant">
                    <x-icon name="shield_with_heart" class="w-5 h-5 text-tertiary flex-shrink-0" aria-hidden="true" />
                    <div class="space-y-0.5">
                        <p class="font-semibold text-on-surface">Paiement protégé par le compte séquestre AGED</p>
                        <p class="leading-relaxed">
                            Votre demande sera envoyée au répétiteur. Une fois acceptée, vous effectuerez le règlement mensuel sur le compte séquestre sécurisé. Les fonds ne sont libérés au tuteur qu'au terme du mois de cours.
                        </p>
                    </div>
                </div>

                <!-- Bouton de soumission avec protection anti-double soumission Alpine.js -->
                <div class="pt-2 flex flex-col sm:flex-row items-center justify-end gap-3">
                    <a href="{{ route('parent.directory') }}"
                       class="w-full sm:w-auto px-4 py-2.5 text-xs font-semibold text-on-surface-variant hover:text-on-surface transition-colors text-center">
                        Annuler
                    </a>

                    <button type="submit"
                            x-bind:disabled="isSubmitting"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 py-3 px-6 text-xs font-semibold text-on-primary bg-primary hover:bg-primary-700 active:bg-primary-700 rounded-xl shadow-subtle hover:shadow-elevated transition-all duration-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <template x-if="isSubmitting">
                            <svg class="animate-spin h-4 w-4 text-on-primary" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                        </template>
                        <x-icon name="send" class="w-4.5 h-4.5" aria-hidden="true" x-show="!isSubmitting" />
                        <span x-text="isSubmitting ? 'Envoi de la demande...' : 'Envoyer la demande'">Envoyer la demande</span>
                    </button>
                </div>

            </form>

        </div>

    </div>
</x-parent-layout>
