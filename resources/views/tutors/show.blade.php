<x-app-layout>
    <div class="flex-grow w-full max-w-7xl mx-auto px-margin-mobile md:px-margin-desktop py-lg"
          x-data="{
              bookingModalOpen: false,
              submitted: false,
              subject: '{{ $tutor['subjects'][0] ?? 'Mathématiques' }}',
              level: 'Collège',
              commune: '{{ $tutor['commune'] ?? 'Cocody' }}',
              address: '',
              hoursPerWeek: 4,
              frequency: '2 séances de 2h / semaine',
              timeslot: 'Mercredi & Samedi',
              phone: '',
              get estimatedTotal() {
                  return (this.hoursPerWeek * 12500).toLocaleString('fr-FR') + ' FCFA/mois';
              },
              submitBooking() {
                  this.submitted = true;
              }
          }">
        <!-- Breadcrumb / Back Link -->
        <div class="mb-md">
            <a href="{{ route('tutors.index') }}" class="inline-flex items-center gap-1 font-label-md text-body-sm text-on-surface-variant hover:text-primary transition-colors focus:outline-none focus:ring-2 focus:ring-primary/50 rounded">
                <x-icon name="arrow_back" class="w-4.5 h-4.5" aria-hidden="true" />
                <span>Retour à la liste des répétiteurs</span>
            </a>
        </div>

        <!-- Main Layout: Content Left (2/3), Sidebar Right (1/3) -->
        <div class="flex flex-col lg:flex-row gap-lg">

            <!-- Left Column: Profile Info & Sections -->
            <div class="w-full lg:w-2/3 flex flex-col gap-lg">

                <!-- Hero Profile Header -->
                <section class="flex flex-col md:flex-row gap-gutter items-start bg-surface-container-lowest p-lg rounded-xl border border-outline-variant shadow-subtle hover:shadow-elevated transition-all duration-300">
                    <div class="flex flex-col md:flex-row gap-gutter items-start w-full">
                        <x-avatar :name="$tutor['name']" size="2xl" variant="primary" />
                        <div class="flex flex-col gap-xs flex-grow min-w-0">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <h1 class="font-headline-lg text-headline-lg text-on-surface font-semibold">{{ $tutor['name'] }}</h1>
                                <x-badge variant="tertiary" icon="verified" size="sm">Profil Vérifié AGED</x-badge>
                            </div>
                            <p class="font-headline-sm text-base text-on-surface-variant">{{ $tutor['title'] }}</p>

                            <div class="flex items-center gap-xs mt-xs flex-wrap">
                                <x-rating :value="$tutor['rating']" :showCount="true" :count="$tutor['reviews_count']" size="md" />
                                <span class="mx-xs text-outline-variant">•</span>
                                <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                                    <x-icon name="location_on" class="w-4 h-4 text-primary" aria-hidden="true" />
                                    {{ $tutor['location'] }}
                                </span>
                            </div>

                            <!-- Badges -->
                            <div class="flex flex-wrap gap-2 mt-sm">
                                <x-badge variant="neutral" icon="work_history">{{ $tutor['experience'] }} ans d'expérience</x-badge>
                                <x-badge variant="neutral" icon="school">Diplômes vérifiés</x-badge>
                                <x-badge variant="neutral" icon="home">Cours à domicile</x-badge>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Presentation / Bio -->
                <section class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant space-y-md shadow-subtle hover:shadow-elevated transition-all duration-300">
                    <h2 class="font-headline-md text-headline-md text-on-surface flex items-center gap-xs font-semibold">
                        <x-icon name="person" class="w-5 h-5 text-primary" aria-hidden="true" /> Présentation & Démarche
                    </h2>
                    <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed">
                        {{ $tutor['bio'] }}
                    </p>
                </section>

                <!-- Matières enseignées -->
                <section class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant space-y-md shadow-subtle">
                    <h2 class="font-headline-md text-headline-md text-on-surface flex items-center gap-xs font-semibold">
                        <x-icon name="menu_book" class="w-5 h-5 text-primary" aria-hidden="true" /> Matières &amp; Spécialités
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                        @foreach($tutor['subjects'] as $subjectItem)
                            <div class="bg-surface-container-low p-md rounded-xl border border-outline-variant flex items-center gap-sm hover:shadow-subtle transition-all">
                                <div class="w-10 h-10 rounded-lg bg-primary-50 text-primary flex items-center justify-center shrink-0 border border-primary/20">
                                    <x-icon name="auto_stories" class="w-5 h-5" aria-hidden="true" />
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-label-md text-label-md font-bold text-on-surface truncate">{{ $subjectItem }}</h3>
                                    <p class="font-body-sm text-xs text-on-surface-variant">Primaire, Collège &amp; Lycée</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Diplômes & Qualifications -->
                <section class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant space-y-md shadow-subtle">
                    <h2 class="font-headline-md text-headline-md text-on-surface flex items-center gap-xs font-semibold">
                        <x-icon name="workspace_premium" class="w-5 h-5 text-primary" aria-hidden="true" /> Diplômes &amp; Habilitations
                    </h2>
                    <div class="space-y-sm">
                        @foreach($tutor['degrees'] as $degree)
                            <div class="flex items-start gap-sm p-sm bg-surface-container-low rounded-xl border border-outline-variant">
                                <x-icon name="verified_user" class="w-5 h-5 text-primary mt-0.5" aria-hidden="true" />
                                <div>
                                    <p class="font-label-md text-label-md text-on-surface font-semibold">{{ $degree }}</p>
                                    <p class="font-body-sm text-xs text-on-surface-variant">Pièce authentifiée par le comité pédagogique AGED</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- Avis & Évaluations -->
                <section class="bg-surface-container-lowest p-lg rounded-xl border border-outline-variant space-y-md shadow-subtle">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <h2 class="font-headline-md text-headline-md text-on-surface flex items-center gap-xs font-semibold">
                            <x-icon name="star" class="w-5 h-5 text-secondary" aria-hidden="true" />
                            Avis certifiés des parents ({{ $tutor['reviews_count'] }})
                        </h2>
                        <x-rating :value="$tutor['rating']" size="md" />
                    </div>

                    <div class="space-y-md">
                        <div class="p-md bg-surface-container-low rounded-xl border border-outline-variant space-y-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-label-md text-label-md font-semibold text-on-surface">Kouamé A. (Parent d'élève — Cocody)</span>
                                <x-rating :value="5" size="sm" />
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                "Très satisfait des progrès de mon fils en Mathématiques. Le répétiteur est ponctuel, pédagogue et très respectueux du cadre familial."
                            </p>
                        </div>

                        <div class="p-md bg-surface-container-low rounded-xl border border-outline-variant space-y-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-label-md text-label-md font-semibold text-on-surface">Bamba F. (Parent d'élève — Marcory)</span>
                                <x-rating :value="5" size="sm" />
                            </div>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                "Excellente méthode de travail. Ma fille a repris confiance pour son épreuve de BAC et ses notes sont en nette progression."
                            </p>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Right Column: Sticky Booking / Contact Card -->
            <div class="w-full lg:w-1/3">
                <div class="sticky top-24 bg-surface-container-lowest p-lg rounded-xl border border-outline-variant space-y-md shadow-elevated">
                    <div class="border-b border-outline-variant pb-md">
                        <span class="font-body-sm text-xs font-semibold text-on-surface-variant uppercase tracking-wider block">Tarif indicatif</span>
                        <div class="flex items-baseline gap-1 mt-xs">
                            <span class="font-headline-lg text-headline-lg text-primary font-bold tabular-nums">{{ $tutor['rate'] }}</span>
                        </div>
                    </div>

                    <div class="space-y-sm">
                        <div class="flex items-center justify-between text-body-sm">
                            <span class="text-on-surface-variant flex items-center gap-1.5">
                                <x-icon name="location_on" class="w-4.5 h-4.5 text-primary" aria-hidden="true" />
                                <span>Zone couverte</span>
                            </span>
                            <span class="font-semibold text-on-surface">{{ $tutor['commune'] }}</span>
                        </div>
                        <div class="flex items-center justify-between text-body-sm">
                            <span class="text-on-surface-variant flex items-center gap-1.5">
                                <x-icon name="home" class="w-4.5 h-4.5 text-primary" aria-hidden="true" />
                                <span>Format des cours</span>
                            </span>
                            <span class="font-semibold text-on-surface">Strictement à domicile</span>
                        </div>
                        <div class="flex items-center justify-between text-body-sm">
                            <span class="text-on-surface-variant flex items-center gap-1.5">
                                <x-icon name="bolt" class="w-4.5 h-4.5 text-tertiary" aria-hidden="true" />
                                <span>Délai de réponse</span>
                            </span>
                            <span class="font-semibold text-on-surface">Moins de 2h</span>
                        </div>
                    </div>

                    <div class="pt-sm space-y-xs">
                        @auth
                            <button
                                type="button"
                                @click="bookingModalOpen = true; submitted = false"
                                class="w-full bg-primary text-on-primary font-label-md text-label-md h-12 rounded-lg hover:bg-primary-600 active:scale-[0.98] transition-all duration-default flex items-center justify-center gap-2 shadow-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                            >
                                <x-icon name="calendar_month" class="w-5 h-5" aria-hidden="true" />
                                <span>Demander un cours</span>
                            </button>
                        @else
                            <a
                                href="{{ route('register') }}"
                                class="w-full bg-primary text-on-primary font-label-md text-label-md h-12 rounded-lg hover:bg-primary-600 active:scale-[0.98] transition-all duration-default flex items-center justify-center gap-2 shadow-default focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2"
                            >
                                <x-icon name="person_add" class="w-5 h-5" aria-hidden="true" />
                                <span>S'inscrire pour réserver</span>
                            </a>
                        @endauth
                        <p class="font-body-sm text-xs text-center text-on-surface-variant pt-xs">
                            Mise en relation directe &amp; paiement sécurisé en FCFA.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- MODALE DE DEMANDE DE COURS / RÉSERVATION (ALPINES.JS)                      -->
        <!-- ========================================================================= -->
        <template x-teleport="body">
            <div
                x-show="bookingModalOpen"
                x-cloak
                class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-margin-mobile"
                role="dialog"
                aria-modal="true"
                aria-labelledby="booking-modal-title"
                @keydown.escape.window="bookingModalOpen = false"
            >
                <!-- Backdrop -->
                <div
                    x-show="bookingModalOpen"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-on-surface/50 backdrop-blur-xs"
                    @click="bookingModalOpen = false"
                    aria-hidden="true"
                ></div>

                <!-- Modal Content Container -->
                <div
                    x-show="bookingModalOpen"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative bg-surface-container-lowest rounded-2xl shadow-floating max-w-lg w-full p-6 z-10 border border-outline-variant space-y-4 max-h-[90vh] overflow-y-auto"
                >
                    <!-- Header -->
                    <div class="flex items-center justify-between border-b border-outline-variant pb-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-primary-50 text-primary flex items-center justify-center">
                                <x-icon name="school" class="w-5 h-5" aria-hidden="true" />
                            </div>
                            <div>
                                <h3 id="booking-modal-title" class="font-headline-sm text-base font-semibold text-on-surface">
                                    Demande de cours avec {{ $tutor['name'] }}
                                </h3>
                                <p class="text-xs text-on-surface-variant">Accompagnement scolaire à domicile</p>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="bookingModalOpen = false"
                            class="p-1 rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low focus:outline-none focus:ring-2 focus:ring-primary/50"
                            aria-label="Fermer la fenêtre de réservation"
                        >
                            <x-icon name="close" class="w-5 h-5" aria-hidden="true" />
                        </button>
                    </div>

                    <!-- SUCCESS STATE VIEW -->
                    <template x-if="submitted">
                        <div class="py-6 text-center space-y-4">
                            <div class="w-16 h-16 rounded-full bg-tertiary-50 text-tertiary flex items-center justify-center mx-auto border border-tertiary/30">
                                <x-icon name="check_circle" class="w-10 h-10" aria-hidden="true" />
                            </div>
                            <h4 class="font-headline-sm text-lg text-on-surface font-bold">Demande envoyée avec succès !</h4>
                            <p class="text-sm text-on-surface-variant max-w-sm mx-auto leading-relaxed">
                                Votre demande pour <span class="font-semibold text-on-surface" x-text="subject"></span> (<span x-text="level"></span>) a bien été transmise à {{ $tutor['name'] }}. Vous recevrez une confirmation par SMS et dans votre espace famille.
                            </p>
                            <div class="pt-2">
                                <button
                                    type="button"
                                    @click="bookingModalOpen = false"
                                    class="w-full bg-primary text-on-primary font-label-md py-3 rounded-lg hover:bg-primary-600 transition-colors shadow-subtle"
                                >
                                    Fermer
                                </button>
                            </div>
                        </div>
                    </template>

                    <!-- FORM VIEW -->
                    <template x-if="!submitted">
                        <form @submit.prevent="submitBooking()" class="space-y-4 text-left">
                            <div>
                                <label class="block text-xs font-semibold text-on-surface mb-1">Matière recherchée</label>
                                <select x-model="subject" class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-2 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30">
                                    @foreach($tutor['subjects'] as $sub)
                                        <option value="{{ $sub }}">{{ $sub }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-on-surface mb-1">Niveau scolaire</label>
                                    <select x-model="level" class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-2 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30">
                                        <option value="Primaire">Primaire (CP - CM2)</option>
                                        <option value="Collège">Collège (6ème - 3ème)</option>
                                        <option value="Lycée">Lycée (2nde - Tle)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-on-surface mb-1">Commune</label>
                                    <input type="text" x-model="commune" class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-2 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30" />
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-on-surface mb-1">Adresse ou quartier de résidence (à domicile)</label>
                                <input type="text" x-model="address" required placeholder="ex: Angré 8ème Tranche, près de la pharmacie" class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-2 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30" />
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-on-surface mb-1">Créneaux / Jours préférés</label>
                                <input type="text" x-model="timeslot" placeholder="ex: Mercredi après-midi et Samedi matin" class="w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-2 text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/30" />
                            </div>

                            <!-- Récapitulatif et Réassurance -->
                            <div class="bg-surface-container-low p-3.5 rounded-xl border border-outline-variant/60 space-y-1">
                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-on-surface-variant">Format :</span>
                                    <span class="font-semibold text-on-surface">Cours en présentiel à domicile</span>
                                </div>
                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-on-surface-variant">Tarif convenu :</span>
                                    <span class="font-bold text-primary tabular-nums">{{ $tutor['rate'] }}</span>
                                </div>
                            </div>

                            <button
                                type="submit"
                                class="w-full bg-primary text-on-primary font-label-md py-3 rounded-lg hover:bg-primary-600 active:scale-[0.98] transition-all shadow-default flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-primary/50"
                            >
                                <x-icon name="send" class="w-4.5 h-4.5" aria-hidden="true" />
                                <span>Confirmer ma demande de cours</span>
                            </button>
                        </form>
                    </template>
                </div>
            </div>
        </template>

    </div>
</x-app-layout>
