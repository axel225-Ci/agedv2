<?php

namespace Tests\Feature;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class AdminActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_logs(): void
    {
        $response = $this->get('/admin/logs');

        $response->assertRedirect('/login');
    }

    public function test_non_admin_cannot_access_logs(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $response = $this->actingAs($parent)->get('/admin/logs');

        $response->assertStatus(403);
    }

    public function test_admin_can_view_logs_page_with_empty_state(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        Activity::truncate();

        $response = $this->actingAs($admin)->get('/admin/logs');

        $response->assertStatus(200);
        $response->assertSee("Journal d'Audit &amp; Activités", false);
        $response->assertSee('Aucune activité enregistrée');
    }

    public function test_system_settings_changes_are_automatically_logged(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $setting = SystemSetting::instance();

        // Update settings acting as admin
        $this->actingAs($admin)->put('/admin/settings', [
            'commission_rate' => 22,
            'currency' => 'FCFA',
            'base_price' => 28000,
            'min_price' => 17000,
            'support_email' => 'audit-test@aged.ci',
            'support_phone' => '+225 07 99 88 77 66',
            'whatsapp_number' => '+225 05 99 88 77 66',
            'notify_tutors_on_booking' => '1',
            'notify_parents_on_payment' => '1',
        ]);

        // Verify activity log was recorded
        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'settings',
            'event' => 'updated',
        ]);

        // Verify the log is displayed on the admin logs page
        $response = $this->actingAs($admin)->get('/admin/logs');
        $response->assertStatus(200);
        $response->assertSee('SystemSetting');
        $response->assertSee('Modification');
        $response->assertSee('audit-test@aged.ci');
    }

    public function test_admin_can_filter_logs_by_log_name(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        activity('settings')
            ->performedOn(SystemSetting::instance())
            ->causedBy($admin)
            ->event('updated')
            ->withProperties(['attributes' => ['commission_rate' => 25]])
            ->log('Mise à jour des paramètres');

        activity('tutor')
            ->causedBy($admin)
            ->event('created')
            ->log('Nouveau tuteur validé');

        // Filter by settings
        $response = $this->actingAs($admin)->get('/admin/logs?log_name=settings');
        $response->assertStatus(200);
        $response->assertSee('settings');

        // Filter by tutor
        $response = $this->actingAs($admin)->get('/admin/logs?log_name=tutor');
        $response->assertStatus(200);
        $response->assertSee('tutor');
    }
}
