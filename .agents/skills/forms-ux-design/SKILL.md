---
name: forms-ux-design
description: "Règles de design UX/UI pour tous les formulaires AGED : formats de saisie (téléphone ivoirien +225), téléversement KYC, validation en direct, feedback d'erreurs et états de soumission."
---

# Skill : Design & UX des Formulaires (AGED)

Ce skill définit les standards ergonomiques pour la conception, la validation et les feedbacks de formulaires sur AGED.

---

## 1. Structure Visuelle & Disposition des Champs

- **Disposition en colonne unique** : Privilégier une disposition verticale sur mobile et desktop pour un parcours visuel naturel de haut en bas.
- **Labels visibles et permanents** : Toujours utiliser des `<label>` explicites au-dessus du champ (ne jamais se reposer uniquement sur le `placeholder`).
  ```html
  <label for="phone" class="block text-label-md font-medium text-on-surface mb-1">
      Numéro de téléphone <span class="text-error" aria-hidden="true">*</span>
  </label>
  ```
- **Hauteur des champs tactile** : `h-12` (48px) avec padding horizontal `px-4` pour garantir un confort optimal sur mobile.
- **Rayon de courbure** : `rounded-lg` (8px) ou `rounded-md` conforme au Design System.

---

## 2. Formatage Spécifique au Marché Ivoirien

### Numéro de Téléphone (Côte d'Ivoire)
- Préfixe indicatif fixe : `+225`
- Format des 10 chiffres avec espacement par paires pour une lisibilité maximale : `07 00 00 00 00` / `05 00 00 00 00` / `01 00 00 00 00`
- Détection des opérateurs (Orange, MTN, MoMo, Wave) lorsque pertinent.

### Montants en FCFA
- Format avec espace de séparation des milliers : `5 000 FCFA`, `15 000 FCFA`.
- Ne pas utiliser de virgules décimales pour les montants en FCFA (monnaie sans centimes d'usage).

---

## 3. États des Champs de Saisie

| État | Style Tailwind | Comportement UX |
|---|---|---|
| **Défaut** | `border-outline-variant bg-surface-container-lowest text-on-surface` | Champ propre, prêt pour la saisie |
| **Focus** | `border-primary ring-2 ring-primary/20 outline-none` | Champ actif, curseur clignotant |
| **Erreur** | `border-error ring-2 ring-error/20 bg-error-container/10 text-on-surface` | Message d'erreur visible immédiatement en dessous |
| **Succès / Valide** | `border-tertiary ring-1 ring-tertiary/30` | Icône check verte discrète |
| **Désactivé** | `bg-surface-container-low text-outline cursor-not-allowed opacity-60` | Indique l'impossibilité temporaire de modifier |

---

## 4. Téléversement de Fichiers (KYC / Diplômes / CNI)

Pour les pièces justificatives des tuteurs :
- **Zone de glisser-déposer (Dropzone)** claire avec bordure en pointillés `border-2 border-dashed border-outline-variant hover:border-primary`.
- **Formats et limites de taille affichés** : `Formats acceptés : PDF, JPG, PNG (Max 5 Mo)`.
- **Feedback instantané après sélection** : Nom du fichier, taille, icône de type, et bouton de suppression (`<button type="button" aria-label="Supprimer le fichier">`).

---

## 5. Bouton de Soumission & États de Chargement (Alpine.js)

- Le bouton de soumission doit désactiver les clics multiples et afficher un spinner de chargement :
```html
<button 
    type="submit" 
    class="w-full sm:w-auto px-6 py-3 bg-primary text-on-primary font-label-md rounded-lg shadow-default hover:bg-primary-600 focus:ring-2 focus:ring-primary/50 focus:outline-none transition-all flex items-center justify-center gap-2"
    x-data="{ loading: false }"
    @submit.window="loading = true"
    :disabled="loading"
    :class="{ 'opacity-75 cursor-wait': loading }">
    <svg x-show="loading" class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
    </svg>
    <span x-text="loading ? 'Envoi en cours...' : 'Valider ma demande'">Valider ma demande</span>
</button>
```
