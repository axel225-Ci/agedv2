---
name: stitch-design-sync
description: "Protocole de synchronisation entre les maquettes Stitch (MCP) et l'implémentation Laravel/Blade/Tailwind. À utiliser avant toute création ou modification d'interface UI sur AGED."
---

# Skill : Synchronisation Stitch MCP → Blade & Tailwind (AGED)

Ce skill formalise la méthodologie obligatoire pour inspecter, extraire et traduire fidèlement les maquettes Stitch en composants Blade et classes Tailwind pour AGED.

---

## 1. Principe Fondamental : Stitch = Source de Vérité Design

Toute décision d'interface (disposition, hiérarchie, espacements, palettes de couleurs, composants) doit être alignée avec les maquettes créées dans Stitch.

### Projets Stitch de référence :
- **Design System & Base UI** : `projects/12206490202636854240` ("AGED Design System")
- **Écrans & Parcours Produits** : `projects/251914290884216106` ("AGED Module 1")

---

## 2. Workflow Obligatoire en 5 Étapes

Avant de toucher au code Blade ou CSS :

```
1. RECHERCHE STITCH      → Identifier l'écran ou composant dans Stitch via MCP Stitch
2. INSPECTION DÉTAILLÉE   → Récupérer la structure, tokens, espacements et styles
3. MAPPING DESIGN SYSTEM  → Traduire les tokens Stitch vers les classes Tailwind AGED
4. COMPARAISON AVEC L'EXISTANT → Identifier les écarts sans casser l'existant
5. PROPOSITION & VALIDATION    → Présenter le plan avant modification
```

---

## 3. Outils Stitch MCP & Utilisation

Pour explorer et extraire les informations de design :

1. **Lister les écrans disponibles :**
   ```json
   { "ToolName": "list_screens", "Arguments": { "projectId": "projects/251914290884216106" } }
   ```
2. **Inspecter un écran précis (HTML/Design) :**
   ```json
   { "ToolName": "get_screen", "Arguments": { "name": "projects/251914290884216106/screens/<screenId>" } }
   ```
3. **Consulter le Design System Stitch :**
   ```json
   { "ToolName": "get_project", "Arguments": { "name": "projects/12206490202636854240" } }
   ```

---

## 4. Règles de Traduction Stitch → Tailwind / Blade

| Éléments Stitch | Traduction Tailwind AGED | Règle Blade |
|---|---|---|
| Fond de page `#f9f9ff` | `bg-background` ou `bg-surface` | Appliqué sur `layouts.app` |
| Fond de carte `#ffffff` | `bg-surface-container-lowest` | Sur conteneur de carte |
| Bordure `#c3c6d7` / `#e2e8f0` | `border border-outline-variant` | Bordure standard |
| Bouton primaire `#0052CC` / `#2563EB` | `bg-primary text-on-primary hover:bg-primary-600` | `<x-button variant="primary">` |
| Titre principal 36px/44px semibold | `font-h1 text-h1 text-on-surface` | `<h1>` sémantique |
| Titre carte 20px/28px semibold | `font-headline-sm text-on-surface` | `<h3>` ou `<h4 class="font-headline-sm">` |
| Texte descriptif 14px/20px regular | `font-body-sm text-on-surface-variant` | `<p class="text-body-sm">` |
| Badge statut | `bg-primary-50 text-primary border border-primary-100` | `<x-badge variant="primary">` |
| Avatar tuteur | `rounded-full object-cover border-2 border-surface` | `<x-avatar>` |

---

## 5. Prévention de la Dérive Visuelle (Visual Drift)

- **Zéro valeur arbitraire** : Si Stitch indique un espacement de 24px, utiliser `gap-md` ou `p-md`, JAMAIS `p-[24px]`.
- **Conservation du logo SVG officiel** : Ne jamais remplacer le logo Stitch par une police texte. Toujours utiliser `<img src="{{ asset('img/AGED.svg') }}" alt="AGED">`.
- **Adaptation Mobile / Responsive** : Si Stitch présente un écran desktop (1280px), décliner systématiquement la version Mobile (390px) et Tablette (768px) selon `responsive-layout`.
