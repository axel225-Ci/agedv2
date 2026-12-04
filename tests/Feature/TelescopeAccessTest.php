<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class TelescopeAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_telescope_dashboard_is_accessible_in_local_environment(): void
    {
        Config::set('telescope.enabled', true);

        // Force local environment for this test
        $this->app['env'] = 'local';

        $response = $this->get('/telescope');

        $response->assertStatus(200);
    }

    public function test_telescope_dashboard_is_forbidden_for_unauthorized_users_in_production(): void
    {
        Config::set('telescope.enabled', true);

        $this->app['env'] = 'production';

        $user = User::factory()->create([
            'email' => 'random-user@aged.ci',
            'role' => 'parent',
        ]);

        $response = $this->actingAs($user)->get('/telescope');

        $response->assertStatus(403);
    }

    public function test_telescope_dashboard_is_accessible_for_authorized_admin_email_in_production(): void
    {
        Config::set('telescope.enabled', true);

        $this->app['env'] = 'production';

        $admin = User::factory()->create([
            'email' => 'admin@aged.ci',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/telescope');

        $response->assertStatus(200);
    }

    public function test_telescope_sidebar_link_is_visible_in_local_environment(): void
    {
        $this->app['env'] = 'local';

        $admin = User::factory()->create([
            'email' => 'admin@aged.ci',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Telescope (Dev)');
        $response->assertSee('Développeur');
    }

    public function test_telescope_sidebar_link_is_hidden_in_production_environment(): void
    {
        $this->app['env'] = 'production';

        $admin = User::factory()->create([
            'email' => 'admin@aged.ci',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertDontSee('Telescope (Dev)');
        $response->assertDontSee('href="' . url('/telescope') . '"', false);
    }
}
