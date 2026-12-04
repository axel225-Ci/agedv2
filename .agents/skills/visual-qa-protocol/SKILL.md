---
name: visual-qa-protocol
description: "Protocole d'audit visuel (Visual QA) pour AGED. À utiliser via le sous-agent navigateur à la fin d'une phase UI majeure ou après des modifications visuelles importantes."
---

# Skill : Protocole de Visual QA (AGED)

Ce skill définit la grille d'inspection visuelle à appliquer pour valider une interface sur AGED.

---

## ⚠️ Fréquence d'Utilisation

- **NON obligatoire** après une correction de bug simple ou une modification purement backend.
- **OBLIGATOIRE** à la fin d'une phase UI majeure (Phase 2.2, Phase 2.3, etc.) ou après un refactoring visuel significatif.

---

## 🔍 Grille de Contrôle en 12 Points

Lors d'un audit visuel via le navigateur sous-agent sur `http://127.0.0.1:8000` (ou serveur de dev actif) aux 4 dimensions (Mobile 390px, Tablette 768px, Desktop 1440px, Large Desktop 1920px) :

### 1. Overflow Horizontal
- [ ] Aucun défilement horizontal indésirable sur la page (largeur exactement égale au viewport).

### 2. Éléments Tronqués ou Coupés
- [ ] Aucun texte, badge, bouton ou carte tronqué anormalement sur mobile ou tablette.

### 3. Retours à la Ligne & Formats Nombres
- [ ] Les statistiques restent sur une seule ligne (ex: `1 000+`, `5 000+`, `98 %`).
- [ ] Les prix sont formatés avec le séparateur espace francophone (ex: `6 000 FCFA/h`).

### 4. Alignement & Grilles
- [ ] Les cartes d'une même rangée ont une hauteur uniforme ou s'alignent proprement (`flex flex-col justify-between`).
- [ ] Les boutons d'action secondaires ("Voir le profil") sont alignés horizontalement sur desktop.

### 5. Espacements & Padding
- [ ] Paddings de conteneur respectés (`px-margin-mobile` sur mobile, `md:px-margin-desktop` sur desktop).
- [ ] Pas de chevauchement entre sections (`py-xl` ou `py-lg` appliqués).

### 6. Navbar Mobile
- [ ] Le drawer mobile est compact et n'occupe pas inutilement tout l'écran.
- [ ] Pas de conflit de classes CSS de padding sur les liens du drawer (`py-2 py-1`).

### 7. Cartes UI
- [ ] Ombres conformes au Design System (`shadow-subtle` au repos, `hover:shadow-elevated`).
- [ ] Bordure subtile `border border-outline-variant`.

### 8. Boutons & Micro-interactions
- [ ] États au survol fluides (`transition-colors duration-default` ou `hover:-translate-y-1`).
- [ ] État actif tactile présent (`active:scale-[0.98]`).
- [ ] Focus visible (`focus:ring-2 focus:ring-primary/50`).

### 9. Rendu des Images
- [ ] `hero-tutoring.png` non déformée, correctement cadrée.
- [ ] Halo bleu et badges flottants positionnés correctement en mode desktop.

### 10. Typographies & Hiérarchie Visuelle
- [ ] Titre H1 bien lisible et percutant.
- [ ] Textes de corps de page (`text-on-surface-variant`) suffisamment contrastés.

### 11. Accessibilité WCAG AA
- [ ] Lisibilité texte/fond impeccable.
- [ ] Tout élément interactif possède un indicateur de focus.

### 12. Cohérence des Tokens
- [ ] Aucune couleur étrangère à la palette AGED (Primary `#0052CC`, Secondary `#FF9800`, Tertiary `#4CAF50`).

---

## 📊 Échelle d'Évaluation & Traitement des Problèmes

Après inspection, attribuer une note sur 10 pour (UI, UX, Responsive, Cohérence, Impression Premium) et classer les anomalies :

- **P0 (Bloquant)** : Défaut graphique majeur ou cassure responsive qui empêche l'utilisation (doit être corrigé immédiatement).
- **P1 (Important)** : Incohérence visuelle ou texte mal formaté à corriger avant livraison.
- **P2 (Optionnel)** : Ajustement de polish mineur.
- **P3 (Inutile)** : Remarque esthétique sans impact.
