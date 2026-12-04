---
name: ui-state-patterns
description: "Directives et composants pour la gestion des 4 états d'interface : Chargement (Skeletons/Spinners), États Vides (Empty States avec CTA), Erreurs (avec résolution) et Succès (avec étapes suivantes)."
---

# Skill : Patterns d'États UI (AGED)

Une interface professionnelle ne se résume pas à son état idéal ("Happy Path"). Ce skill formalise les standards de conception pour les états transitoires, vides et dégradés.

---

## 1. États de Chargement (Loading States)

### Règles :
- **Skeleton Screen obligatoire** pour les listes de contenu (ex: cartes de répétiteurs, tableaux de réservations) afin de limiter le "Layout Shift" (CLS).
- **Spinner discret** réservé aux boutons d'action lors de la soumission de formulaires.
- **Animation douce** : Utiliser `animate-pulse` avec `bg-surface-container-high` sur fond `bg-surface-container-lowest`.

### Exemple Blade Skeleton (Carte Tuteur) :
```html
<div class="bg-surface-container-lowest rounded-xl p-md border border-outline-variant animate-pulse flex flex-col gap-sm">
    <div class="flex items-center gap-sm">
        <div class="w-16 h-16 rounded-full bg-surface-container-high"></div>
        <div class="flex-1 space-y-2">
            <div class="h-4 bg-surface-container-high rounded w-3/4"></div>
            <div class="h-3 bg-surface-container-high rounded w-1/2"></div>
        </div>
    </div>
    <div class="h-10 bg-surface-container-high rounded-lg mt-2"></div>
</div>
```

---

## 2. États Vides (Empty States)

Un état vide ne doit jamais être un cul-de-sac. Il doit toujours expliquer **pourquoi** c'est vide et offrir une **action claire**.

### Structure Obligatoire d'un Empty State :
1. **Illustration / Icône évocatrice** : Icône Material Symbol douce (`text-outline`, taille 48px/64px).
2. **Titre clair** : `font-headline-sm text-on-surface`.
3. **Texte explicatif** : `text-body-sm text-on-surface-variant` indiquant l'origine ou la signification.
4. **Bouton d'action (CTA)** : Permet de débloquer la situation (ex: "Réinitialiser les filtres", "Faire une première réservation", "Compléter mon profil").

### Exemple (Aucun résultat de recherche) :
```html
<div class="text-center py-xl px-margin-mobile max-w-md mx-auto">
    <div class="w-16 h-16 rounded-full bg-primary-50 text-primary flex items-center justify-center mx-auto mb-md">
        <span class="material-symbols-outlined text-3xl" aria-hidden="true">person_search</span>
    </div>
    <h3 class="font-headline-sm text-on-surface mb-2">Aucun répétiteur trouvé</h3>
    <p class="text-body-sm text-on-surface-variant mb-lg">
        Essayez d'élargir votre recherche en sélectionnant d'autres communes ou en modifiant les matières choisies.
    </p>
    <a href="{{ route('tutors.index') }}" class="inline-flex items-center justify-center px-6 py-3 bg-primary text-on-primary font-label-md rounded-lg shadow-default hover:bg-primary-600 transition-all">
        Réinitialiser les filtres
    </a>
</div>
```

---

## 3. États d'Erreur (Error States & Recovery)

### Principes :
- **Ne jamais culpabiliser l'utilisateur** : Formulations constructives ("Une interruption est survenue" plutôt que "Vous avez fait une erreur").
- **Proposer un chemin de récupération immédiat** : Bouton "Réessayer", lien vers le support ou retour à la page précédente.
- **Erreurs de validation de champs** : Accompagnées d'un message textuel précis sous le champ en rouge (`text-error text-label-sm`).

---

## 4. États de Succès & Confirmation (Success States)

### Principes :
- **Clarté du résultat** : Confirmer explicitement l'action réalisée (ex: "Votre demande de cours a bien été envoyée").
- **Prochaines étapes claires** : Décrire ce qui va se passer ensuite (ex: "Le tuteur vous contactera sous 2 heures pour convenir du premier créneau").
- **Actions secondaires utiles** : "Voir ma réservation dans mon espace" ou "Retourner à l'accueil".
