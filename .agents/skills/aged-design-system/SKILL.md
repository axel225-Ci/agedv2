---
name: aged-design-system
description: "Règles et tokens officiels du Design System AGED (Laravel, Blade, Tailwind CSS). Utiliser ce skill lors de toute modification ou création d'interface UI sur le projet."
---

# Skill : AGED Design System

Ce skill documente la palette officielle des tokens, typographies, espacements, ombres et composants Blade du projet AGED.

---

## 1. Palette de Couleurs Officielle (`tailwind.config.js`)

### Primary (Bleu confiance & excellence)
- `primary`: `#0052CC` (DEFAULT)
- `primary-50`: `#E3F2FD`
- `primary-100`: `#BBDEFB`
- `primary-500`: `#0052CC`
- `primary-600`: `#0047B0`
- `primary-700`: `#003C94`
- `primary-container`: `#2563eb`
- `on-primary`: `#ffffff`
- `on-primary-container`: `#eeefff`

### Secondary (Orange chaleureux / identité ivoirienne)
- `secondary`: `#FF9800` (DEFAULT)
- `secondary-50`: `#FFF3E0`
- `secondary-100`: `#FFE0B2`
- `secondary-500`: `#FF9800`
- `secondary-600`: `#F57C00`
- `secondary-700`: `#EF6C00`
- `secondary-container`: `#FFE0B2`
- `on-secondary`: `#ffffff`
- `on-secondary-container`: `#E65100`

### Tertiary (Vert réussite & croissance)
- `tertiary`: `#4CAF50` (DEFAULT)
- `tertiary-50`: `#E8F5E9`
- `tertiary-100`: `#C8E6C9`
- `tertiary-500`: `#4CAF50`
- `tertiary-600`: `#43A047`
- `tertiary-700`: `#388E3C`
- `tertiary-container`: `#C8E6C9`
- `on-tertiary`: `#ffffff`
- `on-tertiary-container`: `#1B5E20`

### Error (Rouge alerte)
- `error`: `#DC2626`
- `error-container`: `#FFCDD2`
- `on-error`: `#ffffff`
- `on-error-container`: `#7F1D1D`

### Surfaces & Arrière-plans
- `background`: `#f9f9ff`
- `on-background`: `#111c2d`
- `surface`: `#f9f9ff`
- `on-surface`: `#111c2d`
- `on-surface-variant`: `#434655`
- `surface-variant`: `#d8e3fb`
- `surface-container-lowest`: `#ffffff` (Cartes principales, fond blanc pur)
- `surface-container-low`: `#f0f3ff`
- `surface-container`: `#e7eeff`
- `surface-container-high`: `#dee8ff`
- `surface-container-highest`: `#d8e3fb`
- `outline`: `#737686`
- `outline-variant`: `#c3c6d7` (Bordures des cartes et séparateurs)

---

## 2. Typographies & Échelle de Texte

| Token Class | Font Size | Line Height | Weight / Style | Usage |
|---|---|---|---|---|
| `font-display text-display` | 48px | 56px | 700 / -0.02em | Grand titre Hero |
| `font-h1 text-h1` | 36px | 44px | 600 / -0.01em | Titres principaux de page |
| `font-h2 text-h2` | 30px | 38px | 600 | Sous-titres de section |
| `font-h3 text-h3` | 24px | 32px | 600 | Titres de cartes majeures |
| `font-headline-lg` | 32px | 40px | 600 / -0.02em | Titres de section denses |
| `font-headline-md` | 24px | 32px | 600 / -0.01em | En-têtes de bloc |
| `font-headline-sm` | 20px | 28px | 600 | Titres de cartes tuteurs |
| `font-body-lg text-body-lg` | 18px | 28px | 400 | Chapeau / Paragraphe d'intro |
| `font-body-md text-body-md` | 16px | 24px | 400 | Texte courant par défaut |
| `font-body-sm text-body-sm` | 14px | 20px | 400 | Descriptions secondaires |
| `font-label-md text-label-md` | 14px | 20px | 500 | Boutons & Liens de nav |
| `font-label-sm text-label-sm` | 12px | 16px | 500 / 0.02em | Badges & Petites étiquettes |

---

## 3. Échelle d'Espacement (`spacing`)

- `xs`: 4px
- `base`: 8px
- `sm`: 12px
- `md`: 24px
- `lg`: 48px
- `xl`: 80px
- `gutter`: 24px (espacement de grille)
- `margin-mobile`: 16px (`px-margin-mobile`)
- `margin-desktop`: 32px (`md:px-margin-desktop`)

---

## 4. Bordures & Ombrages

### Border Radius
- `rounded-sm`: 4px
- `rounded-md`: 8px
- `rounded-lg`: 12px
- `rounded-xl`: 16px (Cartes & conteneurs principaux)
- `rounded-full`: 9999px (Pills, badges & avatars)

### Box Shadows
- `shadow-subtle`: `0 1px 2px rgba(0,0,0,0.05)` (Cartes au repos)
- `shadow-default`: `0 4px 6px rgba(0,0,0,0.07)` (Boutons au survol)
- `shadow-elevated`: `0 10px 15px rgba(0,0,0,0.10)` (Cartes au survol / Modales)
- `shadow-floating`: `0 20px 25px rgba(0,0,0,0.15)` (Overlays & Badges flottants)

---

## 5. Composants Blade Disponibles

| Composant | Syntaxe d'appel | Usage |
|---|---|---|
| Navbar | `<x-navbar active="home\|tutors\|services\|a-propos" />` | Navigation principale |
| Footer | `<x-footer />` | Pied de page |
| Avatar | `<x-avatar :src="$url" :name="$name" size="sm\|md\|lg\|xl\|2xl" variant="primary\|secondary" />` | Photo ou initiales |
| Badge | `<x-badge variant="neutral\|primary\|secondary\|tertiary" icon="..." size="sm\|md">Text</x-badge>` | Étiquette statut |
| Rating | `<x-rating :value="4.9" :showCount="true" :count="24" size="sm\|md" />` | Étoiles d'évaluation |
| Stat Card | `<x-stat-card value="1 000+" label="Tuteurs" icon="groups" />` | Statistique Hero |
| Tutor Card | `<x-tutor-card id="1" name="..." subject="..." level="..." location="..." rate="..." rating="..." reviewsCount="..." />` | Carte tuteur |

---

## 6. Règles d'Application

- Ne JAMAIS utiliser de valeurs arbitraires Tailwind (ex: `w-[350px]`, `bg-[#0052cc]`).
- Les extensions JIT d'opacité sur tokens existants sont autorisées (`bg-primary/10`, `border-outline-variant/80`).
- Conserver les classes d'état : `transition-all duration-default ease-out`.
