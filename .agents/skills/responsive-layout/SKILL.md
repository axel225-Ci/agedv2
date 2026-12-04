---
name: responsive-layout
description: "Stratégie Mobile-First et gestion des breakpoints pour AGED. Directives d'adaptation pour mobile (390px, 480px), tablette (768px) et desktop (1024px, 1440px)."
---

# Skill : Layout & Responsive Mobile-First (AGED)

Ce skill documente la stratégie d'adaptation responsive multi-écrans du projet AGED.

---

## 1. Principe Mobile-First

Les classes Tailwind doivent être écrites de manière progressive :
1. **Style de base (sans préfixe)** : cible les smartphones (mobile narrow ~390px).
2. **`sm:` (≥ 640px)** : cible les grands smartphones & phablettes.
3. **`md:` (≥ 768px)** : cible les tablettes en mode portrait / laptops compacts.
4. **`lg:` (≥ 1024px)** : cible les desktops & tablettes en mode paysage.
5. **`xl:` (≥ 1280px)** : cible les grands écrans.

---

## 2. Breakpoints Officiels de Test AGED

Chaque vue doit être vérifiée aux 5 paliers suivants :

| Breakpoint | Largeur | Comportement attendu |
|---|---|---|
| **Mobile Étroit** | **390px** | 1 colonne, boutons full-width empilés, image hero masquée (`hidden md:block`), `whitespace-nowrap` sur chiffres stats, zéro scroll horizontal. |
| **Mobile Large** | **480px** | 1 colonne aérée, CTAs s'élargissent sans chevauchement. |
| **Tablette** | **768px** (`md`) | Transition 2 colonnes (`sm:grid-cols-2` ou `md:grid-cols-2`), apparition des séparateurs verticaux stats + icônes, boutons horizontaux dans le hero. |
| **Desktop Standard** | **1024px** (`lg`) | Layout 2 colonnes hero (texte gauche, image droite avec halo), grilles à 3 colonnes (`lg:grid-cols-3` pour value props et tuteurs). |
| **Large Desktop** | **1440px** (`xl`) | Conteneur max `max-w-7xl mx-auto px-margin-desktop` centré avec marges latérales confortables. |

---

## 3. Grilles & Paliers de Fluidité

### Value Props & Featured Tutors
```html
<!-- Pattern recommandé pour les grilles à 3 éléments -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-lg">
```
- **Mobile (390px)** : 1 colonne pleine largeur.
- **Tablette (768px)** : 2 colonnes (évite que le texte ne soit trop compressé dans 3 colonnes).
- **Desktop (1024px+)** : 3 colonnes symétriques.

---

## 4. Prévention de l'Overflow Horizontal

Pour garantir un scroll strictement vertical sur mobile :
- Utiliser `max-w-full` sur tous les conteneurs d'images et tableaux.
- Sur les bandes de filtres horizontales (ex: `tutors/index`), autoriser le scroll horizontal interne propre :
  ```html
  <div class="flex items-center gap-xs overflow-x-auto pb-2 scrollbar-hide">
  ```
- Les grands nombres ou prix doivent utiliser `tabular-nums` et `whitespace-nowrap` sur leur conteneur flex parent.
