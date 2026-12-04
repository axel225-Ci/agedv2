<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    /**
     * Traiter une requête entrante en appliquant le durcissement réseau DAST.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Blocage HIGH (Proxy Disclosure) : Rejet strict des méthodes TRACE et TRACK
        if ($request->isMethod('TRACE') || $request->isMethod('TRACK')) {
            $response = response('Method Not Allowed', 405);
            return $this->applySecurityHeaders($response);
        }

        // 2. Blocage MEDIUM (Information Leak) : Protection contre l'accès aux dotfiles (.htaccess, .env, .git)
        $uri = urldecode(parse_url($request->getRequestUri(), PHP_URL_PATH) ?? '');
        $path = '/' . ltrim($request->path(), '/');
        if (
            str_starts_with(ltrim($uri, '/'), '.') ||
            str_contains($uri, '/.') ||
            str_starts_with(ltrim($path, '/'), '.') ||
            str_contains($path, '/.')
        ) {
            $response = response('Not Found', 404);
            return $this->applySecurityHeaders($response);
        }

        $response = $next($request);

        // 3. Blocage LOW : Ajout systématique des en-têtes de sécurité OWASP
        return $this->applySecurityHeaders($response);
    }

    /**
     * Injecter les en-têtes de sécurité HTTP sur la réponse sortante.
     */
    protected function applySecurityHeaders(Response $response): Response
    {
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        return $response;
    }
}
