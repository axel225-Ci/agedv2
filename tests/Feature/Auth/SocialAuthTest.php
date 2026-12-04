<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class SocialAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_contains_remember_checkbox_and_google_oauth_link(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('id="remember"', false);
        $response->assertSee('name="remember"', false);
        $response->assertSee(route('auth.google.redirect'), false);
    }

    public function test_google_redirect_route_redirects(): void
    {
        $response = $this->get(route('auth.google.redirect'));

        $response->assertStatus(302);
    }

    public function test_google_callback_creates_and_authenticates_new_user(): void
    {
        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google_123456');
        $socialiteUser->shouldReceive('getName')->andReturn('Parent Google');
        $socialiteUser->shouldReceive('getNickname')->andReturn('parentgoogle');
        $socialiteUser->shouldReceive('getEmail')->andReturn('parent.google@example.com');

        $provider = Mockery::mock('Laravel\Socialite\Two\GoogleProvider');
        $provider->shouldReceive('user')->andReturn($socialiteUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'parent.google@example.com',
            'google_id' => 'google_123456',
            'role' => 'parent',
        ]);

        $user = User::where('email', 'parent.google@example.com')->first();
        $this->assertNotNull($user->parentProfile);
        $response->assertRedirect(route('parent.dashboard'));
    }

    public function test_google_callback_authenticates_existing_user_and_links_google_id(): void
    {
        $user = User::factory()->create([
            'email' => 'existing@example.com',
            'google_id' => null,
            'role' => 'parent',
        ]);

        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google_789101');
        $socialiteUser->shouldReceive('getName')->andReturn($user->name);
        $socialiteUser->shouldReceive('getNickname')->andReturn(null);
        $socialiteUser->shouldReceive('getEmail')->andReturn('existing@example.com');

        $provider = Mockery::mock('Laravel\Socialite\Two\GoogleProvider');
        $provider->shouldReceive('user')->andReturn($socialiteUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'google_id' => 'google_789101',
        ]);
        $response->assertRedirect(route('parent.dashboard'));
    }

    public function test_google_redirect_stores_intended_role_in_session(): void
    {
        $response = $this->get(route('auth.google.redirect', ['role' => 'tuteur']));

        $response->assertStatus(302);
        $this->assertEquals('tuteur', session('oauth_intended_role'));
    }

    public function test_google_callback_creates_tutor_user_and_teacher_profile_when_role_is_tuteur(): void
    {
        session(['oauth_intended_role' => 'tuteur']);

        $socialiteUser = Mockery::mock(SocialiteUser::class);
        $socialiteUser->shouldReceive('getId')->andReturn('google_999888');
        $socialiteUser->shouldReceive('getName')->andReturn('Tuteur Google');
        $socialiteUser->shouldReceive('getNickname')->andReturn('tuteurg');
        $socialiteUser->shouldReceive('getEmail')->andReturn('tuteur.google@example.com');

        $provider = Mockery::mock('Laravel\Socialite\Two\GoogleProvider');
        $provider->shouldReceive('user')->andReturn($socialiteUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $response = $this->get(route('auth.google.callback'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'tuteur.google@example.com',
            'google_id' => 'google_999888',
            'role' => 'tutor',
        ]);

        $user = User::where('email', 'tuteur.google@example.com')->first();
        $this->assertNotNull($user->teacherProfile);
        $this->assertDatabaseHas('teacher_profiles', [
            'user_id' => $user->id,
        ]);
        $this->assertNull(session('oauth_intended_role'));
        $response->assertRedirect(route('tutor.dashboard'));
    }

    public function test_register_screen_contains_google_oauth_links_with_roles(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
        $response->assertSee(route('auth.google.redirect', ['role' => 'parent']), false);
        $response->assertSee(route('auth.google.redirect', ['role' => 'tuteur']), false);
    }
}
