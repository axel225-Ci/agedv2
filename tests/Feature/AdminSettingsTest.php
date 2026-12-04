<?php

namespace Tests\Feature;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_settings(): void
    {
        $response = $this->get('/admin/settings');

        $response->assertRedirect('/login');
    }

    public function test_non_admin_cannot_access_settings(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $response = $this->actingAs($parent)->get('/admin/settings');

        $response->assertStatus(403);
    }

    public function test_admin_can_view_settings_with_database_values(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        SystemSetting::create([
            'commission_rate' => 20,
            'currency' => 'FCFA',
            'base_price' => 30000,
            'min_price' => 18000,
            'support_email' => 'support@aged.ci',
            'support_phone' => '+225 01 02 03 04 05',
            'whatsapp_number' => '+225 05 06 07 08 09',
            'notify_tutors_on_booking' => true,
            'notify_parents_on_payment' => false,
        ]);

        $response = $this->actingAs($admin)->get('/admin/settings');

        $response->assertStatus(200);
        $response->assertSee('Paramètres du système');
        $response->assertSee('value="20"', false);
        $response->assertSee('value="FCFA"', false);
        $response->assertSee('value="30000"', false);
        $response->assertSee('value="18000"', false);
        $response->assertSee('value="support@aged.ci"', false);
        $response->assertSee('value="+225 01 02 03 04 05"', false);
        $response->assertSee('value="+225 05 06 07 08 09"', false);
        // Ensure read-only banner and lock icons are gone
        $response->assertDontSee('lecture seule');
    }

    public function test_admin_can_update_settings(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        SystemSetting::create([
            'commission_rate' => 15,
            'currency' => 'FCFA',
            'base_price' => 25000,
            'min_price' => 15000,
            'support_email' => 'contact@aged.ci',
            'support_phone' => '+225 07 00 00 00 00',
            'whatsapp_number' => '+225 05 00 00 00 00',
            'notify_tutors_on_booking' => true,
            'notify_parents_on_payment' => true,
        ]);

        $response = $this->actingAs($admin)->put('/admin/settings', [
            'commission_rate' => 18,
            'currency' => 'XOF',
            'base_price' => 28000,
            'min_price' => 16000,
            'support_email' => 'nouveau-support@aged.ci',
            'support_phone' => '+225 07 11 22 33 44',
            'whatsapp_number' => '+225 05 55 66 77 88',
            'notify_tutors_on_booking' => '1',
            // notify_parents_on_payment omitted -> should be false
        ]);

        $response->assertRedirect('/admin/settings');
        $response->assertSessionHas('success', 'Les paramètres du système ont été mis à jour avec succès.');

        $setting = SystemSetting::instance();
        $this->assertEquals(18, $setting->commission_rate);
        $this->assertEquals('XOF', $setting->currency);
        $this->assertEquals(28000, $setting->base_price);
        $this->assertEquals(16000, $setting->min_price);
        $this->assertEquals('nouveau-support@aged.ci', $setting->support_email);
        $this->assertEquals('+225 07 11 22 33 44', $setting->support_phone);
        $this->assertEquals('+225 05 55 66 77 88', $setting->whatsapp_number);
        $this->assertTrue($setting->notify_tutors_on_booking);
        $this->assertFalse($setting->notify_parents_on_payment);
    }

    public function test_settings_validation_rejects_invalid_data(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->put('/admin/settings', [
            'commission_rate' => 150, // invalid: max 100
            'currency' => '', // invalid: required
            'base_price' => -10, // invalid: min 0
            'min_price' => 'not-a-number', // invalid: integer
            'support_email' => 'invalid-email', // invalid: email
            'support_phone' => '', // invalid: required
            'whatsapp_number' => '', // invalid: required
        ]);

        $response->assertSessionHasErrors([
            'commission_rate',
            'currency',
            'base_price',
            'min_price',
            'support_email',
            'support_phone',
            'whatsapp_number',
        ]);
    }
}
