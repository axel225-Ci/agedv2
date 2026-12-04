<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\TeacherProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutorProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_tutors_index_page_is_accessible(): void
    {
        $response = $this->get('/tutors');

        $response->assertStatus(200);
        $response->assertSee('Trouvez votre tuteur idéal');
    }

    public function test_tutor_profile_show_page_is_accessible_with_sample_id(): void
    {
        $response = $this->get('/tutors/1');

        $response->assertStatus(200);
        $response->assertSee('Kouassi Jean');
        $response->assertSee('Expert Mathématiques');
    }

    public function test_tutor_profile_show_page_is_accessible_with_database_record(): void
    {
        $user = User::factory()->create([
            'name' => 'Aka Michel',
            'role' => 'repetiteur',
        ]);

        $profile = TeacherProfile::create([
            'user_id' => $user->id,
            'bio' => 'Professeur certifié de SVT à Abidjan',
            'tarif' => 60000,
            'note' => 4.8,
            'validation' => true,
            'commune' => 'Cocody',
            'experience' => 5,
        ]);

        $response = $this->get("/tutors/{$profile->id}");

        $response->assertStatus(200);
        $response->assertSee('Aka Michel');
        $response->assertSee('60 000 FCFA/mois');
    }

    public function test_tutor_profile_returns_404_for_non_existent_id(): void
    {
        $response = $this->get('/tutors/99999');

        $response->assertStatus(404);
    }

    public function test_tutor_dashboard_renders_monthly_package_fields(): void
    {
        $user = User::factory()->create(['role' => 'tutor']);

        $response = $this->actingAs($user)->get('/tutor/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Tarif Mensuel de base (FCFA / mois)');
        $response->assertSee('FCFA / mois');
        $response->assertSee('Recommandé : entre 25 000 et 100 000 FCFA/mois');
        $response->assertDontSee('FCFA / h');
        $response->assertDontSee('Tarif Horaire');
    }

    public function test_tutor_profile_update_requires_minimum_monthly_tarif(): void
    {
        $user = User::factory()->create(['role' => 'tutor']);

        $response = $this->actingAs($user)->post('/tutor/profile', [
            'subjects' => [1],
            'niveaux' => ['Collège'],
            'commune' => 'Cocody',
            'tarif' => 5000, // Below min:10000
        ]);

        $response->assertSessionHasErrors('tarif');
    }
}
