---
name: emil-design-eng
description: Principes de Design Engineering d'Emil Kowalski pour AGED (micro-détails, hiérarchie visuelle, rythme spatial, profondeur, bordures précises, états tactiles, typographie et polish de haut niveau).
---

# Emil Design Engineering — Guide d'Excellence Visuelle pour AGED

Ce skill définit les principes de **Design Engineering** (inspirés d'Emil Kowalski, Linear, Stripe et Vercel) appliqués au projet **AGED**. Il sert de référence pour transformer une interface fonctionnelle en un produit web d'une qualité visuelle et tactile d'exception.

---

## 1. Les 7 Piliers du Design Engineering

### 1. Profondeur et Superposition des Surfaces (Layering & Depth)
- **Le problème** : Des cartes blanches plates posées sur un fond blanc avec une bordure grise générique (`border-gray-200`) créent une sensation de template bon marché.
- **La règle Emil** :
  - Utiliser des niveaux de surface contrastés : fond `bg-background` (#F9F9FF / #0F172A en dark), cartes `bg-surface-container-lowest` (blanc pur / #1E293B en dark).
  - Associer une bordure ultra-fine et nette (`border border-outline-variant/60`) à une ombre diffuse et douce (`shadow-subtle` : `0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05)`).
  - En hover : rehausser l'ombre (`hover:shadow-elevated`) et ajouter une micro-translation (`hover:-translate-y-0.5`).

### 2. Typographie & Rythme Visuel
- **Le problème** : Des textes uniformes sans contraste d'échelle ou de graisse rendent la lecture laborieuse.
- **La règle Emil** :
  - **Titres principaux** : `font-bold tracking-tight text-on-surface` (ex: `text-2xl sm:text-3xl font-bold tracking-tight`).
  - **Sur-titres / Catégories** : `text-[11px] font-bold uppercase tracking-wider text-primary` ou `text-on-surface-variant`.
  - **Corps de texte** : `text-sm text-on-surface-variant leading-relaxed`.
  - **Métadonnées & Chiffres** : Utiliser `tabular-nums` pour tous les prix, dates et statistiques afin d'éviter tout décalage visuel.

### 3. Boutons & États Tactiles (Micro-Interactions)
- **Bouton Primaire** :
  - `bg-primary text-on-primary font-semibold rounded-xl px-4 py-2.5 shadow-subtle hover:bg-primary-600 active:scale-[0.98] transition-all duration-150 ease-out focus:ring-2 focus:ring-primary/50 focus:ring-offset-2`.
  - Ajout d'une lueur subtile ou bordure intérieure pour la sensation de relief.
- **Bouton Secondaire / Outline** :
  - `bg-surface-container-lowest border border-outline-variant text-on-surface font-semibold hover:bg-surface-container-low hover:border-outline active:scale-[0.98] transition-all duration-150`.

### 4. Cartes Riches et Différenciées (Card Anatomy)
Chaque carte (tuteur, statistique, service, témoignage) doit comporter 4 zones distinctes :
1. **Header visuel** : Avatar cerclé d'un anneau de statut + Titre semibold + Badge pill.
2. **Zone de métadonnées** : Puces d'informations avec icônes colorées à fond doux (`w-8 h-8 rounded-lg bg-primary-50 text-primary`).
3. **Corps / Contenu** : Bio ou description avec `line-clamp` propre et interlignage aéré.
4. **Footer d'action** : Séparé par une ligne fine (`border-t border-outline-variant/60`), mettant en valeur le prix en grand à gauche et le CTA à droite.

### 5. Badges & Indicateurs de Statut
- Ne jamais afficher un simple mot coloré. Utiliser un conteneur pill avec :
  - Point d'état animé ou icône (ex: `w-1.5 h-1.5 rounded-full bg-primary animate-pulse`).
  - Fond teinté à 10% d'opacité et bordure à 20% (`bg-primary/10 text-primary border border-primary/20`).

### 6. Cohérence des Rayons de Courbure (Border Radius Scale)
- **Rayon extérieur (Carte)** : `rounded-2xl` (16px) ou `rounded-xl` (12px).
- **Rayon intérieur (Composant enfant, image, sous-bloc)** : `rounded-lg` (8px) ou `rounded-md` (6px).
- *Règle mathématique* : $R_{\text{intérieur}} = R_{\text{extérieur}} - \text{Padding}$.

### 7. Formulaires & Champs de Saisie
- Champs avec fond propre, bordure douce, texte lisible et état focus net :
  - `bg-surface-container-lowest border border-outline-variant rounded-xl px-3.5 py-2.5 text-sm text-on-surface transition-all duration-150 focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none`.
  - Placeholder doux `placeholder:text-on-surface-variant/50`.

---

## 2. Checklist d'Audit Design Engineering

Avant de valider une interface :
- [ ] Y a-t-il une hiérarchie claire au premier coup d'œil (titre fort, sous-titre doux, action évidente) ?
- [ ] Les cartes ont-elles du relief et une structure aérée (padding 20-24px, coins 16px, séparateurs fins) ?
- [ ] Les boutons réagissent-ils avec un léger scale tactile (`active:scale-[0.98]`) ?
- [ ] Les tarifs FCFA sont-ils mis en valeur avec `tabular-nums` et une taille prééminente ?
- [ ] Le dark mode et le light mode conservent-ils la même lisibilité et le même contraste ?
