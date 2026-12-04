@props([
    'id' => 1,
    'name' => 'Tuteur Certifié',
    'subject' => 'Mathématiques & Physique',
    'subjects' => [],
    'level' => 'Collège & Lycée',
    'location' => 'Abidjan, Cocody',
    'commune' => 'Cocody',
    'rate' => '50 000 FCFA/mois',
    'rating' => '4.9',
    'reviewsCount' => '24',
    'imageUrl' => null,
    'verified' => true,
])

@php
// Handle subjects list if passed as array
if (!empty($subjects) && is_array($subjects)) {
    $displaySubject = implode(' · ', array_slice($subjects, 0, 2));
} else {
    $displaySubject = $subject;
}

$displayLocation = str_contains($location, 'Abidjan') ? $location : 'Abidjan, ' . ($commune ?: 'Cocody');
@endphp

<div {{ $attributes->merge(['class' => 'glass-card card-interactive rounded-2xl p-5 flex flex-col justify-between group h-full relative overflow-hidden']) }}>
    {{-- Lueur subtile en coin --}}
    <div class="absolute top-0 right-0 w-24 h-24 bg-primary/5 rounded-bl-full pointer-events-none transition-opacity duration-300 group-hover:opacity-100 opacity-40"></div>

    <div>
        {{-- En-tête de carte : Avatar + Statut + Nom + Localisation + Rating --}}
        <div class="flex items-start justify-between gap-3 mb-4">
            <div class="flex items-center gap-3.5 min-w-0">
                <div class="relative flex-shrink-0">
                    <x-avatar :src="$imageUrl" :name="$name" size="lg" variant="primary" class="ring-2 ring-primary/20 ring-offset-2 dark:ring-offset-surface-container-lowest" />
                    @if($verified)
                        <span class="absolute -bottom-1 -right-1 w-4 h-4 bg-tertiary text-white rounded-full flex items-center justify-center text-caption shadow-xs" title="Profil certifié AGED">
                            <x-icon name="check" class="w-3.5 h-3.5" aria-hidden="true" />
                        </span>
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-1.5 flex-wrap">
                        <h3 class="font-headline-sm text-base font-bold text-on-surface truncate group-hover:text-primary transition-colors">
                            {{ $name }}
                        </h3>
                    </div>
                    <p class="font-body-sm text-xs text-on-surface-variant flex items-center gap-1 mt-0.5 truncate">
                        <x-icon name="location_on" class="w-4 h-4 text-primary flex-shrink-0" aria-hidden="true" />
                        <span class="font-medium">{{ $displayLocation }}</span>
                    </p>
                </div>
            </div>

            <div class="flex-shrink-0">
                <div class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-secondary-50 dark:bg-secondary/15 border border-secondary/20">
                    <x-icon name="star" class="w-3.5 h-3.5 text-secondary" aria-hidden="true" />
                    <span class="text-xs font-bold text-on-surface tabular-nums">{{ $rating }}</span>
                    <span class="text-caption text-on-surface-variant">({{ $reviewsCount }})</span>
                </div>
            </div>
        </div>

        {{-- Détails pédagogiques : Matières & Niveaux --}}
        <div class="space-y-2 mb-4 bg-surface-container-low/50 dark:bg-surface-container/40 p-3 rounded-xl border border-outline-variant/50">
            <div class="flex items-center gap-2 text-xs text-on-surface">
                <div class="w-6 h-6 rounded-md bg-secondary/10 text-secondary flex items-center justify-center flex-shrink-0">
                    <x-icon name="menu_book" class="w-4 h-4" aria-hidden="true" />
                </div>
                <span class="font-semibold truncate">{{ $displaySubject }}</span>
            </div>
            <div class="flex items-center gap-2 text-xs text-on-surface-variant">
                <div class="w-6 h-6 rounded-md bg-surface-container-high text-on-surface-variant flex items-center justify-center flex-shrink-0">
                    <x-icon name="school" class="w-4 h-4" aria-hidden="true" />
                </div>
                <span class="truncate font-medium">{{ $level }}</span>
            </div>
        </div>
    </div>

    {{-- Pied de carte : Tarif FCFA + Bouton CTA tactile --}}
    <div class="pt-3.5 border-t border-outline-variant/60 flex items-center justify-between mt-auto gap-2">
        <div>
            <span class="text-caption uppercase font-bold text-on-surface-variant tracking-wider block">Tarif estimé</span>
            <span class="font-headline-sm text-base font-extrabold text-primary tabular-nums tracking-tight whitespace-nowrap">{{ $rate }}</span>
        </div>
        <a href="{{ route('tutors.show', $id) }}" class="inline-flex items-center justify-center gap-1.5 bg-primary text-on-primary font-label-md text-xs font-semibold px-4 py-2.5 rounded-xl shadow-subtle transition-all duration-subtle ease-out hover:-translate-y-0.5 hover:shadow-default active:translate-y-0 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 flex-shrink-0">
            <span>Consulter</span>
            <x-icon name="arrow_forward" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true" />
        </a>
    </div>
</div>
