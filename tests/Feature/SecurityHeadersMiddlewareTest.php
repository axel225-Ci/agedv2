<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersMiddlewareTest extends TestCase
{
    use RefreshDatabase;
    /**
     * Test que la méthode HTTP TRACE est bloquée avec HTTP 405.
     */
    public function test_trace_method_is_blocked_with_405(): void
    {
        $response = $this->call('TRACE', '/');

        $response->assertStatus(405);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    /**
     * Test que la méthode HTTP TRACK est bloquée avec HTTP 405.
     */
    public function test_track_method_is_blocked_with_405(): void
    {
        $response = $this->call('TRACK', '/');

        $response->assertStatus(405);
    }

    /**
     * Test que l'accès aux dotfiles (.htaccess, .env, .git) est bloqué avec HTTP 404.
     */
    public function test_dotfiles_access_is_blocked_with_404(): void
    {
        $response = $this->get('/.htaccess');

        $response->assertStatus(404);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

        $responseEnv = $this->get('/subfolder/.env');
        $responseEnv->assertStatus(404);
    }

    /**
     * Test que les en-têtes de sécurité sont appliqués sur les réponses standards.
     */
    public function test_security_headers_are_present_on_standard_responses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }
}
