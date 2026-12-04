---
name: micro-interactions-motion
description: "Règles d'animation sobre, transitions fluides et micro-interactions (Alpine.js / Tailwind CSS) pour AGED, avec respect strict de prefers-reduced-motion."
---

# Skill : Micro-interactions & Motion Design Sobre (AGED)

Les micro-interactions sur AGED doivent apporter de la réactivité et du feedback immédiat, sans jamais surcharger visuellement ni ralentir la navigation.

---

## 1. Principes Directeurs

1. **La fonction avant l'esthétique** : Chaque animation doit confirmer une action utilisateur (clic, survol, soumission, ouverture).
2. **Durées ultra-rapides & fluides** : Durée comprise entre **150ms et 250ms** (`duration-150`, `duration-200`, `duration-300`).
3. **Zéro animation gratuite** : Pas d'éléments qui flottent ou clignotent en permanence sans action utilisateur.

---

## 2. Micro-interactions sur Composants Communs

### A. Boutons & Liens Interactifs
```html
<button class="transition-all duration-200 ease-out hover:bg-primary-600 hover:shadow-elevated active:scale-[0.98] focus:ring-2 focus:ring-primary/50 focus:outline-none">
    Réserver
</button>
```
- **Hover** : Légère accentuation de la couleur de fond et élévation de l'ombre.
- **Active / Tap** : Micro-compression `scale-[0.98]` pour un retour haptique visuel.
- **Focus** : Anneau net `focus:ring-2`.

### B. Cartes Tuteur & Éléments de Grille
```html
<div class="transition-all duration-200 ease-out hover:-translate-y-1 hover:shadow-elevated border border-outline-variant rounded-xl bg-surface-container-lowest">
    ...
</div>
```
- Translation verticale subtile vers le haut (`-translate-y-1` soit 4px) combinée avec `shadow-elevated`.

### C. Modales & Overlays (Alpine.js)
```html
<!-- Fond sombre -->
<div 
    x-show="open" 
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 bg-on-surface/40 backdrop-blur-sm z-50">
</div>

<!-- Contenu Modale -->
<div 
    x-show="open" 
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 scale-95"
    x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-95"
    class="relative bg-surface-container-lowest rounded-xl shadow-floating p-lg max-w-lg mx-auto z-50">
</div>
```

### D. Tiroirs de Navigation Mobile (Drawers)
```html
<div 
    x-show="mobileMenuOpen" 
    x-transition:enter="transition ease-out duration-250"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    class="fixed inset-y-0 left-0 w-4/5 max-w-xs bg-surface-container-lowest shadow-floating z-50 p-md">
</div>
```

---

## 3. Prise en Compte Obligatoire de `prefers-reduced-motion`

Toutes les transitions avec translation ou mise à l'échelle doivent se neutraliser proprement pour les utilisateurs sensibles :
- En CSS global (`app.css`), la règle universelle est appliquée.
- Ne jamais coder d'animations personnalisées via JS direct sans vérifier `window.matchMedia('(prefers-reduced-motion: reduce)')`.
