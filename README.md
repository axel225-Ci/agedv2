# AGED v2 — Excellence Académique à Domicile

Plateforme web de mise en relation entre **parents, élèves et répétiteurs en Côte d'Ivoire**, modernisée avec une architecture **API REST Laravel (Sanctum) + Frontend React & TypeScript + Package partagé Web/Mobile**.

---

## Architecture du projet

- **Backend API (`/`, Laravel 13 + Sanctum)** :
  - API REST v1 sous `/api/v1/*` (`routes/api.php`, `app/Http/Controllers/Api/V1/`)
  - Authentification par jetons Bearer (`laravel/sanctum`) compatible Web SPA et future application mobile
  - Base de données SQLite par défaut en local (`database/database.sqlite`), prête pour PostgreSQL en production
- **Frontend Web (`/frontend`, React 19 + TypeScript + Tailwind CSS + Vite)** :
  - Pages : Accueil, Annuaire des répétiteurs avec filtres & géolocalisation, Connexion, Inscription, Tableau de bord par rôle
  - Proxy Vite `/api` -> `http://127.0.0.1:8000`
- **Code partagé (`/packages/shared`, `@aged/shared`)** :
  - Types TypeScript (`User`, `TeacherProfile`, `Booking`, `Student`, `Subject`), constantes (communes d'Abidjan, niveaux, palette officielle) et client API `AgedApiClient` agnostique de la plateforme — prêt à être réutilisé directement dans une future app **React Native / Expo**.

---

## Démarrage rapide en local

### 1. Lancer l'API Laravel (terminal 1)

```bash
php artisan serve
```

### 2. Lancer l'application React + TypeScript (terminal 2)

```bash
cd frontend
npm run dev
```

L'interface web est accessible sur `http://localhost:5173` et communique avec l'API Laravel sur `http://127.0.0.1:8000`.

### Comptes de démonstration (seeders)

Mot de passe par défaut : `password`
- **Parent** : `parent@aged.ci`
- **Répétiteur** : `tutor@aged.ci`
- **Administrateur** : `admin@aged.ci`

---

## Vérification & Tests

```bash
# Tests API v1 (Laravel / PHPUnit)
php artisan test --filter=ApiV1Test

# Vérification TypeScript + Build production frontend
cd frontend && npm run build
```
