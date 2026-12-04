---
name: aged-user-flows
description: "Cartographie complète des parcours utilisateurs (Parent, Répétiteur, Administrateur), analyse des frictions et règles UX pour AGED."
---

# Skill : Parcours Utilisateurs & Architecture de l'Information (AGED)

Ce skill détaille les flux utilisateurs clés sur AGED, identifie les points de friction à éliminer et impose une expérience fluide adaptée au public ivoirien.

---

## 1. Parcours Parent (Recherche & Réservation de Répétiteur)

```
[ Accueil / Landing ]
       ↓ (Recherche par Matière, Classe, Commune d'Abidjan)
[ Liste des Répétiteurs ]
       ↓ (Filtres : Tarif, Expérience, Évaluations, Disponibilités)
[ Fiche Profil Détaillée ]
       ↓ (Consultation bio, diplômes vérifiés, avis certifiés, tarifs)
[ Formulaire de Demande / Réservation ]
       ↓ (Sélection fréquence, jours/heures, adresse à domicile, coordonnées)
[ Récapitulatif & Paiement / Réservation ]
       ↓ (Option Mobile Money : Wave, Orange Money, MTN MoMo)
[ Confirmation Immédiate ]
       ↓ (SMS / Email de confirmation + message clair sur les prochaines étapes)
[ Suivi dans l'Espace Parent ]
```

### Directives UX Clés (Parent) :
1. **Zéro barrière d'entrée** : Possibilité d'explorer et filtrer les tuteurs sans obligation immédiate de créer un compte.
2. **Confiance & Réassurance** : Badges "Diplômes vérifiés", "Identité contrôlée", avis authentiques visibles sur chaque étape.
3. **Localisation précise** : Communes et quartiers d'Abidjan (Cocody, Yopougon, Marcory, Plateau, Riviera, etc.) faciles à sélectionner.
4. **Tarification transparente** : Afficher clairement les tarifs horaires ou mensuels en FCFA sans frais cachés.

---

## 2. Parcours Répétiteur (Candidature, Onboarding & Gestion)

```
[ Page Devenir Répétiteur ]
       ↓ (Proposition de valeur, simulation de revenus, avantages)
[ Inscription / Création de Compte ]
       ↓ (Nom, Téléphone CI +225, Email, Mot de passe)
[ Formulaire de Profil Pédagogique (Étape par étape) ]
       ↓ (Matières enseignées, Niveaux scolaires, Expérience, Biographie)
[ Téléversement des Pièces Justificatives (KYC) ]
       ↓ (CNI / Passeport, Diplômes / Attestations, CV)
[ Définition des Disponibilités & Zones d'Intervention ]
       ↓ (Jours de la semaine, créneaux horaires, communes couvertes)
[ État : En attente de validation administrative ]
       ↓ (Message rassurant avec délai estimé 24h-48h)
[ Profil Validé → Dashboard Répétiteur Actif ]
```

### Directives UX Clés (Répétiteur) :
1. **Formulaire par étapes (Wizard)** : Découpage pour éviter la surcharge cognitive.
2. **Feedback immédiat sur les uploads** : Aperçu visuel des fichiers déposés (PDF, JPG, PNG).
3. **Gestion d'agenda simplifiée** : Grille claire pour activer/désactiver des créneaux en un clic.

---

## 3. Parcours Administrateur (Modération & Suivi Opérationnel)

```
[ Connexion Sécurisée ]
       ↓
[ Dashboard Admin Général ] (KPIs : Tuteurs actifs, demandes en cours, CA, taux de satisfaction)
       ↓
[ Module de Vérification KYC (Tuteurs) ]
       ↓ (Consultation des pièces, vérification des diplômes, approbation/rejet avec motif)
[ Module de Gestion des Réservations ]
       ↓ (Suivi des mises en relation, interventions en cas de litige)
[ Module Utilisateurs & Signalements ]
```

---

## 4. Analyse et Élimination des Frictions UX

Avant toute modification de vue :
- **Vérifier l'effort utilisateur (Cognitive Load)** : Y a-t-il trop d'informations superflues sur le premier écran ?
- **Raccourcir le chemin vers l'action principale** : Le CTA primaire doit être immédiatement identifiable (contraste élevé, positionnement stratégique).
- **Protéger les données saisies** : En cas d'erreur de formulaire, conserver l'ensemble des champs valides (`old()`).
- **Confirmation visuelle des actions destructrices** : Modale d'avertissement avec action d'annulation explicite pour toute suppression.
