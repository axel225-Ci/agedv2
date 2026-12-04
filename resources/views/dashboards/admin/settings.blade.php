<x-admin-layout>
    <x-slot name="title">
        Paramètres du système
    </x-slot>

    <div class="space-y-6 max-w-4xl mx-auto w-full">

        <!-- ========================================================================= -->
        <!-- MESSAGE FLASH DE SUCCÈS                                                    -->
        <!-- ========================================================================= -->
        @if (session('success'))
            <div class="flex items-center gap-3 p-4 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700/40 text-on-surface"
                 role="status" aria-live="polite"
                 x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                <div class="w-9 h-9 rounded-lg bg-green-100 dark:bg-green-800/30 flex items-center justify-center text-green-600 flex-shrink-0">
                    <x-icon name="check_circle" class="w-5 h-5" aria-hidden="true" />
                </div>
                <p class="font-body-sm text-xs md:text-sm text-green-800 dark:text-green-200 leading-relaxed">
                    {{ session('success') }}
                </p>
            </div>
        @endif

        <!-- ========================================================================= -->
        <!-- ERREURS DE VALIDATION                                                      -->
        <!-- ========================================================================= -->
        @if ($errors->any())
            <div class="flex items-start gap-3 p-4 rounded-xl bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700/40 text-on-surface"
                 role="alert">
                <div class="w-9 h-9 rounded-lg bg-red-100 dark:bg-red-800/30 flex items-center justify-center text-red-600 flex-shrink-0 mt-0.5">
                    <x-icon name="error" class="w-5 h-5" aria-hidden="true" />
                </div>
                <div>
                    <p class="font-medium text-xs md:text-sm text-red-800 dark:text-red-200 mb-1">Des erreurs empêchent la sauvegarde :</p>
                    <ul class="list-disc list-inside text-xs text-red-700 dark:text-red-300 space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- ========================================================================= -->
        <!-- EN-TÊTE                                                                   -->
        <!-- ========================================================================= -->
        <div class="w-full bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-on-surface">Paramètres du système</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Configurez les règles métier, les commissions, les coordonnées d'assistance et les options globales.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-medium text-on-surface-variant bg-surface-container-low px-3 py-2 rounded-lg border border-outline-variant/60 self-start sm:self-auto flex-shrink-0">
                <x-icon name="tune" class="w-4 h-4 text-primary" aria-hidden="true" />
                <span>Config v1.0.0</span>
            </div>
        </div>

        <!-- ========================================================================= -->
        <!-- FORMULAIRE DE PARAMÈTRES (DYNAMIQUE)                                       -->
        <!-- ========================================================================= -->
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Section 1 : Tarification & Commission -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-outline-variant/60">
                    <x-icon name="percent" class="w-5.5 h-5.5 text-primary" aria-hidden="true" />
                    <h2 class="font-semibold text-base text-on-surface">Modèle Économique &amp; Commissions</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label for="commission_rate" class="block font-label-sm text-label-sm text-on-surface mb-1">Taux de Commission Plateforme (%)</label>
                        <input type="number"
                               id="commission_rate"
                               name="commission_rate"
                               value="{{ old('commission_rate', $settings->commission_rate) }}"
                               min="0"
                               max="100"
                               class="w-full h-10 px-3 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface text-sm focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 focus:border-primary transition-colors" />
                        <p class="text-[11px] text-on-surface-variant mt-1">Prélevé automatiquement sur chaque forfait mensuel payé.</p>
                        @error('commission_rate')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="currency" class="block font-label-sm text-label-sm text-on-surface mb-1">Devise Principale</label>
                        <input type="text"
                               id="currency"
                               name="currency"
                               value="{{ old('currency', $settings->currency) }}"
                               maxlength="10"
                               class="w-full h-10 px-3 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface text-sm focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 focus:border-primary transition-colors" />
                        @error('currency')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="base_price" class="block font-label-sm text-label-sm text-on-surface mb-1">Tarif Mensuel de base (FCFA)</label>
                        <input type="number"
                               id="base_price"
                               name="base_price"
                               value="{{ old('base_price', $settings->base_price) }}"
                               min="0"
                               class="w-full h-10 px-3 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface text-sm focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 focus:border-primary transition-colors" />
                        @error('base_price')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="min_price" class="block font-label-sm text-label-sm text-on-surface mb-1">Tarif Mensuel Minimum Garanti (FCFA)</label>
                        <input type="number"
                               id="min_price"
                               name="min_price"
                               value="{{ old('min_price', $settings->min_price) }}"
                               min="0"
                               class="w-full h-10 px-3 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface text-sm focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 focus:border-primary transition-colors" />
                        @error('min_price')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2 : Assistance & Contacts Officiels -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-outline-variant/60">
                    <x-icon name="support_agent" class="w-5.5 h-5.5 text-primary" aria-hidden="true" />
                    <h2 class="font-semibold text-base text-on-surface">Contacts Support &amp; Assistance</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div>
                        <label for="support_email" class="block font-label-sm text-label-sm text-on-surface mb-1">Email Support Officiel</label>
                        <input type="email"
                               id="support_email"
                               name="support_email"
                               value="{{ old('support_email', $settings->support_email) }}"
                               class="w-full h-10 px-3 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface text-sm focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 focus:border-primary transition-colors" />
                        @error('support_email')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="support_phone" class="block font-label-sm text-label-sm text-on-surface mb-1">Ligne Téléphonique Directe</label>
                        <input type="text"
                               id="support_phone"
                               name="support_phone"
                               value="{{ old('support_phone', $settings->support_phone) }}"
                               class="w-full h-10 px-3 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface text-sm focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 focus:border-primary transition-colors" />
                        @error('support_phone')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="whatsapp_number" class="block font-label-sm text-label-sm text-on-surface mb-1">Numéro WhatsApp Support Client</label>
                        <input type="text"
                               id="whatsapp_number"
                               name="whatsapp_number"
                               value="{{ old('whatsapp_number', $settings->whatsapp_number) }}"
                               class="w-full h-10 px-3 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface text-sm focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 focus:border-primary transition-colors" />
                        <p class="text-[11px] text-on-surface-variant mt-1">Utilisé pour les boutons de contact rapide sur la plateforme.</p>
                        @error('whatsapp_number')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 3 : Notifications & Automatisation -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 md:p-6 shadow-subtle space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-outline-variant/60">
                    <x-icon name="notifications_active" class="w-5.5 h-5.5 text-primary" aria-hidden="true" />
                    <h2 class="font-semibold text-base text-on-surface">Notifications &amp; Automatisation</h2>
                </div>

                <div class="space-y-3 pt-2">
                    <label for="notify_tutors_on_booking" class="flex items-center gap-3 p-3 rounded-lg bg-surface-container-low/40 border border-outline-variant/50 cursor-pointer hover:bg-surface-container-low/70 transition-colors">
                        <input type="checkbox"
                               id="notify_tutors_on_booking"
                               name="notify_tutors_on_booking"
                               value="1"
                               {{ old('notify_tutors_on_booking', $settings->notify_tutors_on_booking) ? 'checked' : '' }}
                               class="rounded border-outline-variant text-primary focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 h-4 w-4 cursor-pointer" />
                        <div>
                            <div class="font-medium text-xs text-on-surface">Notifications Email aux tuteurs lors d'une nouvelle demande</div>
                            <div class="text-[11px] text-on-surface-variant">Alerte instantanée dès qu'un parent réserve un cours.</div>
                        </div>
                    </label>

                    <label for="notify_parents_on_payment" class="flex items-center gap-3 p-3 rounded-lg bg-surface-container-low/40 border border-outline-variant/50 cursor-pointer hover:bg-surface-container-low/70 transition-colors">
                        <input type="checkbox"
                               id="notify_parents_on_payment"
                               name="notify_parents_on_payment"
                               value="1"
                               {{ old('notify_parents_on_payment', $settings->notify_parents_on_payment) ? 'checked' : '' }}
                               class="rounded border-outline-variant text-primary focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 h-4 w-4 cursor-pointer" />
                        <div>
                            <div class="font-medium text-xs text-on-surface">Notifications Email aux parents pour confirmation de paiement</div>
                            <div class="text-[11px] text-on-surface-variant">Envoi immédiat du reçu et des coordonnées de l'intervenant.</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Bouton d'enregistrement fonctionnel -->
            <div class="flex items-center justify-end gap-3 pt-2">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg text-sm font-semibold text-on-primary bg-primary shadow-subtle hover:bg-primary/90 focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 transition-colors"
                        aria-label="Enregistrer les modifications des paramètres">
                    <x-icon name="save" class="w-4.5 h-4.5" aria-hidden="true" />
                    <span>Enregistrer les modifications</span>
                </button>
            </div>
        </form>

    </div>
</x-admin-layout>
