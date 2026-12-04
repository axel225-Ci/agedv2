---
name: ux-writing-microcopy
description: "Directives de rédaction UX (UX Writing), microcopie et tonalité pour AGED : vocabulaire clair, bienveillant, orienté action et adapté au contexte éducatif et familial en Côte d'Ivoire."
---

# Skill : UX Writing & Microcopie (AGED)

Le choix des mots (microcopie) a un impact direct sur la compréhension, la confiance et le passage à l'action. Ce skill définit la tonalité et les règles rédactionnelles d'AGED.

---

## 1. Tonalité & Voix de Marque

| Attribut | Ce que nous sommes | Ce que nous évitons |
|---|---|---|
| **Bienveillant & Pédagogique** | Encourageant, clair, accessible à tous les parents | Condescendant, froid, théorique |
| **Professionnel & Rigoureux** | Vocabulaire précis du système éducatif (Collège, Lycée, BAC, BEPC, etc.) | Trop familier ou jargon administratif lourd |
| **Local & Authentique** | Noms de communes réels (Cocody, Yopougon, Abobo, Treichville), monnaie FCFA | Références occidentales déconnectées |
| **Orienté Solution** | Messages d'erreur qui expliquent comment résoudre | Messages d'erreur vagues ("Erreur 500", "Action impossible") |

---

## 2. Règles de Rédaction des Boutons d'Action (CTAs)

- **Commencer par un verbe d'action clair à l'infinitif** :
  - ✅ *"Trouver un répétiteur"* (plutôt que *"Recherche"*)
  - ✅ *"Réserver ce cours"* (plutôt que *"Continuer"*)
  - ✅ *"Confirmer mon numéro"* (plutôt que *"OK"*)
  - ✅ *"Ajouter un diplôme"* (plutôt que *"Télécharger"*)
- **Préciser la portée** : Éviter les libellés monosyllabiques comme *"Suivant"*, préférer *"Étape suivante : Vos disponibilités"*.

---

## 3. Messages d'Erreur Constructifs (Anti-Friction)

Toujours respecter la structure en 3 temps :
1. **Que s'est-il passé ?** (simple et factuel)
2. **Pourquoi ?** (si pertinent)
3. **Que faire maintenant ?** (chemin de résolution)

### Exemples Comparatifs :
- ❌ *"Numéro de téléphone invalide"*
- ✅ *"Veuillez saisir un numéro ivoirien valide à 10 chiffres (ex: 07 12 34 56 78)."*
<br>
- ❌ *"Fichier refusé"*
- ✅ *"Le fichier dépasse la taille maximale autorisée (5 Mo). Veuillez compresser votre document ou choisir un autre format (PDF, JPG, PNG)."*
<br>
- ❌ *"Créneau indisponible"*
- ✅ *"Ce créneau vient d'être réservé par un autre parent. Veuillez choisir une autre tranche horaire parmi les disponibilités du tuteur."*

---

## 4. Textes d'Aide & Placeholders (Helper Copy)

- **Placeholders** : Ne doivent donner qu'un exemple représentatif, jamais l'instruction complète (qui appartient au `<label>` ou à la description).
  - Exemple pour matière : `ex: Mathématiques Terminale C, Anglais 3ème`
  - Exemple pour quartier : `ex: Angré 8ème Tranche, Cocody`
- **Descriptions sous les labels** :
  - `text-body-sm text-on-surface-variant`
  - Exemple : *"Votre adresse exacte ne sera communiquée au tuteur qu'une fois votre réservation validée."*
