---
name: dashboard-ux-design
description: "Règles UX/UI pour la conception des tableaux de bord (Parent, Répétiteur, Admin) sur AGED : KPIs, cartes de statistiques, tableaux de données responsives, badges de statut et barres d'outils."
---

# Skill : Design & Ergonomie des Tableaux de Bord (AGED)

Ce skill formalise les règles de conception pour les espaces d'administration, tuteurs et parents, conciliant lisibilité des données et simplicité d'action.

---

## 1. Cartes de Statistiques & Indicateurs Clés (KPI Cards)

- **Structure d'un KPI** :
  1. Icône sémantique dans un conteneur circulaire doux (`bg-primary-50 text-primary`, `bg-tertiary-50 text-tertiary`, `bg-secondary-50 text-secondary`).
  2. Titre de métrique sobre (`text-body-sm font-medium text-on-surface-variant`).
  3. Valeur chiffrée percutante (`font-headline-md font-bold text-on-surface tabular-nums`).
  4. Tendance ou sous-texte informatif (`text-label-sm text-tertiary` pour un gain positif).

```html
<div class="bg-surface-container-lowest p-md rounded-xl border border-outline-variant shadow-subtle flex items-start justify-between">
    <div class="space-y-1">
        <p class="text-body-sm font-medium text-on-surface-variant">Heures dispensées</p>
        <p class="font-headline-md font-bold text-on-surface tabular-nums">48 h</p>
        <p class="text-label-sm text-tertiary font-medium flex items-center gap-1">
            <span class="material-symbols-outlined text-xs">trending_up</span> +12 h ce mois
        </p>
    </div>
    <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary flex items-center justify-center">
        <span class="material-symbols-outlined text-2xl">schedule</span>
    </div>
</div>
```

---

## 2. Tableaux de Données & Adaptation Mobile

### Règle Responsive pour Tableaux :
- **Desktop (≥ 1024px)** : Tableau HTML classique propre (`<table>` avec `border-b border-outline-variant`, `hover:bg-surface-container-low/50`).
- **Mobile (< 768px)** : Ne jamais forcer un tableau large illisible. Transformer les lignes en **cartes individuelles empilées** :

```html
<!-- Vue Mobile : Cartes -->
<div class="block md:hidden space-y-sm">
    @foreach($bookings as $booking)
        <div class="bg-surface-container-lowest p-md rounded-xl border border-outline-variant space-y-2">
            <div class="flex items-center justify-between">
                <span class="font-headline-sm text-sm font-semibold">{{ $booking->tutor_name }}</span>
                <x-badge :variant="$booking->status_variant">{{ $booking->status_label }}</x-badge>
            </div>
            <p class="text-body-sm text-on-surface-variant">{{ $booking->subject }} • {{ $booking->date }}</p>
            <div class="pt-2 border-t border-outline-variant flex justify-between items-center">
                <span class="font-semibold text-on-surface">{{ number_format($booking->amount, 0, ' ', ' ') }} FCFA</span>
                <a href="#" class="text-primary font-label-md text-sm font-medium">Détails →</a>
            </div>
        </div>
    @endforeach
</div>
```

---

## 3. Badges de Statut Sémantiques

Toujours respecter les correspondances couleurs/statuts officielles :

| Statut Métier | Badge Variant | Couleurs Tailwind |
|---|---|---|
| En attente / Nouveau | `secondary` | `bg-secondary-50 text-secondary-700 border-secondary-100` |
| Validé / Confirmé / Payé | `tertiary` | `bg-tertiary-50 text-tertiary-700 border-tertiary-100` |
| En cours / Actif | `primary` | `bg-primary-50 text-primary-700 border-primary-100` |
| Annulé / Rejeté / Expiré | `error` | `bg-error-container/20 text-error border-error/30` |

---

## 4. Barres d'Outils, Filtres & Pagination

- **Recherche & Filtres rapides** : Toujours situés au-dessus de la liste de données avec un input de recherche en direct et des filtres déroulants simples.
- **Pagination claire** : Afficher explicitement le volume affiché (ex: "Affichage de 1 à 10 sur 45 résultats").
