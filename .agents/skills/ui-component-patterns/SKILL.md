---
name: ui-component-patterns
description: "Bibliothèque de patterns et spécifications des composants UI réutilisables (Blade + Tailwind CSS + Alpine.js) pour AGED : Navbar, Modales, Tiroirs, Accordéons, Badges, Filtres et Cartes."
---

# Skill : Patterns de Composants UI Réutilisables (AGED)

Ce skill recense l'architecture et les spécifications d'implémentation de tous les composants d'interface standards du projet AGED.

---

## 1. Barre de Navigation Principale (`<x-navbar>`)

### Spécifications :
- **Hauteur fixe** : `h-16` (64px) sticky avec `z-40` et fond blanc ou verre léger (`bg-surface-container-lowest/95 backdrop-blur-md border-b border-outline-variant`).
- **Logo officiel** : `<img src="{{ asset('img/AGED.svg') }}" alt="AGED" class="h-8 w-auto">`.
- **Menu Desktop** : Liens espacés avec état actif matérialisé par `text-primary font-semibold` et barre sous-jacente ou fond léger `bg-primary-50`.
- **Menu Mobile (Drawer)** : Bouton burger avec `aria-label="Menu principal"`, tiroir coulissant fluide avec Alpine.js, fermeture au clic extérieur et touche `Escape`.

---

## 2. Cartes de Répétiteurs (`<x-tutor-card>`)

### Spécifications :
- **Conteneur** : `bg-surface-container-lowest rounded-xl border border-outline-variant shadow-subtle hover:shadow-elevated transition-all duration-200 p-md flex flex-col justify-between`.
- **En-tête de carte** : Avatar circulaire (`<x-avatar>`), Nom complet (`font-headline-sm text-base font-semibold text-on-surface`), Badge de vérification (`<x-badge variant="tertiary" icon="verified">Vérifié</x-badge>`).
- **Corps de carte** : Matières principales enseignées (`<x-badge variant="primary">`), Niveaux scolaires couverts, Localisation/commune avec icône `location_on`.
- **Pied de carte** : Étoiles d'évaluation (`<x-rating>`), Tarif horaire en FCFA (`font-bold text-on-surface tabular-nums`), Bouton CTA secondaire "Voir le profil".

---

## 3. Modales & Boîtes de Dialogue

### Structure type :
```html
<div x-data="{ open: false }" @keydown.escape.window="open = false">
    <!-- Trigger -->
    <button @click="open = true" class="btn-primary">Ouvrir</button>

    <!-- Overlay & Dialogue -->
    <template x-teleport="body">
        <div x-show="open" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-margin-mobile" role="dialog" aria-modal="true">
            <div x-show="open" @click="open = false" class="fixed inset-0 bg-on-surface/40 backdrop-blur-xs"></div>
            
            <div x-show="open" class="relative bg-surface-container-lowest rounded-xl shadow-floating max-w-lg w-full p-md z-10 space-y-md border border-outline-variant">
                <div class="flex items-center justify-between">
                    <h3 class="font-headline-sm text-on-surface">Titre de la fenêtre</h3>
                    <button @click="open = false" aria-label="Fermer" class="text-on-surface-variant hover:text-on-surface p-1 rounded-lg">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
                <div>
                    <!-- Contenu modale -->
                </div>
            </div>
        </div>
    </template>
</div>
```

---

## 4. Accordéons & Listes Déroulantes (FAQ / Filtres)

### Pattern Accordéon (Alpine.js) :
```html
<div x-data="{ active: null }" class="divide-y divide-outline-variant border border-outline-variant rounded-xl bg-surface-container-lowest">
    <div class="p-md">
        <button @click="active = (active === 1 ? null : 1)" class="w-full flex items-center justify-between text-left font-semibold text-on-surface">
            <span>Comment fonctionne la première séance ?</span>
            <span class="material-symbols-outlined transition-transform duration-200" :class="{ 'rotate-180': active === 1 }">expand_more</span>
        </button>
        <div x-show="active === 1" x-collapse class="mt-sm text-body-sm text-on-surface-variant">
            La première séance permet d'évaluer le niveau de votre enfant et d'établir un plan de travail personnalisé.
        </div>
    </div>
</div>
```

---

## 5. Bannières & Notifications Toast

- **Toast de succès** : `bg-surface-container-lowest border-l-4 border-tertiary text-on-surface shadow-elevated rounded-r-lg p-4 flex items-center gap-3`.
- **Toast d'alerte** : `bg-surface-container-lowest border-l-4 border-error text-on-surface shadow-elevated rounded-r-lg p-4 flex items-center gap-3`.
- **Auto-dismiss** après 4000ms avec possibilité de fermeture manuelle.
