<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 * Development Router Script for PHP Built-in Web Server
 */

$publicPath = __DIR__.'/public';

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

// Interdiction formelle de servir les dotfiles (.htaccess, .env, .git) en tant que fichiers statiques
$path = ltrim($uri, '/');
$isDotfile = str_starts_with($path, '.') || str_contains($path, '/.');

// Si le fichier existe et n'est PAS un fichier caché, laisser le serveur PHP le servir
if ($uri !== '/' && ! $isDotfile && file_exists($publicPath.$uri)) {
    return false;
}

require_once $publicPath.'/index.php';
