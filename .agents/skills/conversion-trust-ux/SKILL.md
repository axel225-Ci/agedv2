---
name: conversion-trust-ux
description: "Optimisation du taux de conversion (CRO) et architecture de confiance pour AGED : signaux de réassurance, avis certifiés, profils vérifiés, clarté tarifaire FCFA et hiérarchie des CTAs."
---

# Skill : Conversion & Architecture de Confiance (AGED)

Dans un service de soutien scolaire à domicile en Côte d'Ivoire, **la confiance des parents est le facteur n°1 de conversion**. Ce skill régit les éléments de réassurance et l'efficacité des boutons d'action.

---

## 1. Piliers de Confiance pour les Parents Ivoiriens

Chaque page clé (Accueil, Liste des tuteurs, Fiche tuteur, Formulaire de réservation) doit incorporer ces signaux :

1. **Sécurité & Contrôle Rigoureux** :
   - Mise en avant du contrôle des antécédents, vérification systématique des diplômes et de la CNI.
   - Badge visible "Profil Vérifié par AGED" avec coche verte.
2. **Preuve Sociale Locale & Authentique** :
   - Avis d'autres parents avec prénom, commune (ex: *Marcory, Abidjan*) et matière enseignée.
   - Score moyen et nombre d'évaluations réelles visibles (`<x-rating>`).
3. **Zéro Surprise sur les Tarifs** :
   - Prix toutes taxes comprises affiché en FCFA par heure ou par mois.
   - Mention claire : "Paiement sécurisé après validation de la réservation".
4. **Authenticité Visuelle** :
   - Photos réelles et chaleureuses représentant des apprenants et tuteurs africains / ivoiriens.
   - Jamais de photos de banques d'images génériques occidentales non contextuelles.

---

## 2. Hiérarchie & Ergonomie des Boutons d'Action (CTAs)

### Règle d'or : Un CTA primaire unique par vue principale
- **CTA Primaire** : `bg-primary text-on-primary shadow-default hover:bg-primary-600 hover:shadow-elevated active:scale-[0.98]`.
  - Exemples de libellés efficaces : *"Trouver un répétiteur"*, *"Réserver ce tuteur"*, *"Valider ma demande"*.
- **CTA Secondaire** : `bg-surface-container-lowest text-on-surface border border-outline-variant hover:bg-surface-container-low`.
  - Exemples : *"Voir les avis"*, *"En savoir plus"*, *"Modifier ma sélection"*.
- **CTA Tertiaire / Lien texte** : `text-primary hover:text-primary-700 underline-offset-4 hover:underline`.

---

## 3. Section FAQ & Réassurance Pré-réservation

Sur la Landing Page et avant la confirmation de paiement :
- Accordéon FAQ interactif (Alpine.js) répondant aux questions majeures :
  - *Comment les tuteurs sont-ils sélectionnés ?*
  - *Que se passe-t-il si le premier cours ne convient pas ?*
  - *Quels sont les modes de paiement acceptés (Wave, Orange Money, MTN MoMo) ?*
  - *Où se déroulent les cours ? (Strictement à domicile à Abidjan et communes environnantes).*

---

## 4. Spécificité Produit AGED : Cours à Domicile Uniquement

> [!IMPORTANT]
> AGED propose exclusivement des cours de répétition en présentiel à domicile.
> Ne jamais inclure de mentions de cours en ligne, visioconférence, Zoom ou Google Meet sur les pages marketing ou de réservation.
