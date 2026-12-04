# AGED — Directives et Règles Globales du Projet

## 1. Scope & Identité du Projet
AGED est une plateforme EdTech en Côte d'Ivoire développée sous **Laravel 13 + Blade + Tailwind CSS 3.1 + Alpine.js + Vite 8**.
Le site cible un public francophone (parents, élèves, tuteurs). Le design doit rester **professionnel, éducatif, fiable, moderne, élégant, sobre et responsive**.

---

## 2. Règles Fondamentales pour les Agents

1. **Respect absolu du Design System AGED**
   - Ne jamais modifier les tokens dans `tailwind.config.js` sans justification explicite.
   - Toujours utiliser les tokens sémantiques existants (`primary`, `secondary`, `surface-container-low`, `font-headline-sm`, `shadow-elevated`, etc.).

2. **Réutilisation stricte des composants Blade existants**
   - Avant de créer un morceau de HTML, vérifier si un composant Blade existe déjà (`<x-avatar>`, `<x-badge>`, `<x-rating>`, `<x-tutor-card>`, `<x-stat-card>`, `<x-navbar>`, `<x-footer>`).
   - Ne pas dupliquer le markup d'un composant existant.

3. **Approche Mobile-First obligatoire**
   - Rédiger les styles Tailwind avec la logique Mobile-First (style de base pour mobile 390px, puis surcharges `sm:`, `md:`, `lg:`).

4. **Accessibilité WCAG 2.1 Niveau AA**
   - Contraste minimal respecté sur tous les textes.
   - Focus visible (`focus:ring-2 focus:ring-primary/50 focus:ring-offset-2`) sur tous les éléments interactifs.
   - Attributs `aria-label` sur les éléments sans texte explicite et `aria-hidden="true"` sur les icônes décoratives.

5. **Prise en charge de `prefers-reduced-motion`**
   - Toutes les animations et transitions CSS/Tailwind doivent être neutralisées sous `@media (prefers-reduced-motion: reduce)`.

6. **Zéro dépendance frontend superflue**
   - Ne pas installer de bibliothèques JS/React/Vue. Privilégier Alpine.js déjà présent, Tailwind et CSS natif.

7. **Séparation Stricte UI / Backend**
   - Ne jamais modifier les routes (`routes/web.php`), les contrôleurs (`TutorController.php`), les modèles, les migrations ou les middlewares pour de simples ajustements visuels UI.

8. **Interdiction des valeurs arbitraires Tailwind (`[...]`)**
   - Ne jamais utiliser `w-[342px]`, `bg-[#0052cc]`, `mt-[17px]` lorsqu'un token de spacing, couleur ou typographie existe dans `tailwind.config.js`.

9. **Vérification préalable des tokens**
   - Consulter `tailwind.config.js` avant de proposer ou d'utiliser une classe Tailwind non courante.

10. **Validation Multi-Viewports**
    - Toute modification UI significative doit être validée visuellement sur Mobile (390px), Tablette (768px) et Desktop (1440px).

11. **Préservation des tests et du build**
    - `php artisan test` doit TOUJOURS rester vert (45/45).
    - `npm run build` doit TOUJOURS réussir sans erreur.

12. **Préservation du contenu métier**
    - Ne pas altérer les textes, labels, prix ou données statiques métier sauf demande explicite de l'utilisateur.

13. **Systématique : Plan d'Implémentation, Tâches & Walkthrough obligatoires**
    - Toujours créer systématiquement un `implementation_plan.md` avant d'agir.
    - Suivre rigoureusement les tâches étape par étape.
    - Toujours produire et mettre à jour le `walkthrough.md` à l'issue de chaque intervention, quelle que soit la discussion ou l'ampleur de la tâche.

