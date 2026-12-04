---
name: wcag-accessibility
description: "Directives d'accessibilité WCAG 2.1 AA pour le projet AGED : contrastes, focus visible, navigation clavier, attributs ARIA, tailles tactiles et prefers-reduced-motion."
---

# Skill : Accessibilité WCAG 2.1 AA (AGED)

Ce skill définit les règles d'accessibilité obligatoire sur l'ensemble du projet AGED.

---

## 1. Contrastes de Couleurs (WCAG AA)

- **Texte normal (< 18pt ou < 14pt gras)** : Ratio de contraste minimal de **4.5:1** par rapport au fond.
- **Grand texte (≥ 18pt ou ≥ 14pt gras)** : Ratio de contraste minimal de **3:1**.
- **Couleurs de texte autorisées sur `surface-container-lowest` (fond blanc `#ffffff`)** :
  - Primary text: `text-on-background` (`#111c2d`) — Ratio 16:1 ✅
  - Secondary text: `text-on-surface-variant` (`#434655`) — Ratio 8.5:1 ✅
  - Link / Accent text: `text-primary` (`#0052CC`) — Ratio 7.2:1 ✅
  - Error text: `text-error` (`#DC2626`) — Ratio 4.8:1 ✅

---

## 2. Navigation Clavier & Focus Visible

Chaque élément interactif (`<a>`, `<button>`, `<input>`, `<select>`, `<textarea>`) doit posséder :
- Un état de focus visible explicite et non ambigu :
  ```html
  focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2
  ```
- Un ordre de tabulation naturel (pas de `tabindex` positif).
- Les boutons d'action ou fermetures de modales doivent répondre aux touches `Échap` et `Entrée`/`Espace`.

---

## 3. Attributs ARIA & Icônes

- **Icônes décoratives (Material Symbols)** :
  - Toujours ajouter `aria-hidden="true"` sur le span de l'icône.
  ```html
  <span class="material-symbols-outlined" aria-hidden="true">school</span>
  ```
- **Boutons Icon-Only (sans texte visible)** :
  - Attribut `aria-label` **obligatoire** décrivant l'action en français.
  ```html
  <button aria-label="Fermer le menu mobile">
      <span class="material-symbols-outlined" aria-hidden="true">close</span>
  </button>
  ```
- **Formulaires & Chantiers de saisie** :
  - Chaque `<input>` doit avoir un `<label>` associé via `for="..."` ou un `aria-label`.
  - Les messages d'erreur sous les inputs doivent porter `role="alert"` ou être liés par `aria-describedby`.

---

## 4. Surfaces Tactiles Minimales (Mobile)

Sur smartphone, toute zone cliquable ou tapable doit mesurer au minimum **44×44 pixels** :
- Hauteur de bouton recommandée : `h-12` (48px) ou `h-10` (40px avec `py-2` pour zone tapable de 44px).
- Séparation minimale entre deux liens tactiles : `gap-sm` (12px) ou `space-y-sm`.

---

## 5. Prise en Charge de `prefers-reduced-motion`

Toutes les animations CSS/Tailwind du projet doivent s'adapter aux préférences de l'utilisateur.

Dans `resources/css/app.css` :
```css
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        scroll-behavior: auto !important;
    }
}
```

Règles :
- Ne jamais ajouter d'animation JS/CSS permanente rapide sans alternative neutre.
- Désactiver les effets de survol avec `transform` (`hover:-translate-y-1`) en mode réduit.
