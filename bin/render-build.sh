#!/usr/bin/env bash
# exit on error
set -o errexit

echo "Installation des dépendances PHP..."
composer install --no-dev --prefer-dist --optimize-autoloader

echo "Installation des dépendances Node.js..."
npm ci

echo "Compilation des assets Vite..."
npm run build

echo "Nettoyage du cache Laravel..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo "Migration de la base de données (forcer)..."
php artisan migrate --force



echo "Build Render terminé avec succès."
