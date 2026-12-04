<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/parent/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_tutor_cannot_access_parent_dashboard(): void
    {
        $tutor = User::factory()->create(['role' => 'tutor']);

        $response = $this->actingAs($tutor)->get('/parent/dashboard');
        $response->assertStatus(403);
    }

    public function test_parent_can_view_dashboard_with_clean_empty_state_and_navigation(): void
    {
        $parent = User::factory()->create([
            'role' => 'parent',
            'name' => 'M. Konan Jean',
            'email' => 'konan@parent.ci',
        ]);

        $response = $this->actingAs($parent)->get('/parent/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Bonjour, M. Konan Jean');
        $response->assertSee('Espace Famille');

        // Navigation interne
        $response->assertSee('Tableau de bord');
        $response->assertSee('Mes Enfants');
        $response->assertSee('Trouver un tuteur');
        $response->assertSee('Paiements &amp; Reçus', false);
        $response->assertSee('Mon Compte');

        // KPIs réels
        $response->assertSee('Enfants Inscrits');
        $response->assertSee('Demandes en cours');
        $response->assertSee('Forfaits Actifs');
        $response->assertSee('Paiement Sécurisé');
        $response->assertSee('Option Séquestre');

        // Empty state
        $response->assertSeeText('Vous n\'avez pas encore de demande en cours');
        $response->assertSee('Trouver un répétiteur qualifié');

        // Zero hour mentions
        $response->assertDontSee('Heures dispensées');
        $response->assertDontSee('Heures de cours');
        $response->assertDontSee('heures de cours');

        // Zero fake data / star ratings
        $response->assertDontSee('Répétiteurs Recommandés');
        $response->assertDontSee('Kouassi Jean');
        $response->assertDontSee('Konan Marie');
        $response->assertDontSee('Yao Hermann');
    }

    public function test_parent_dashboard_displays_real_children_count_and_bookings(): void
    {
        $parent = User::factory()->create(['role' => 'parent', 'name' => 'Mme Traoré']);

        // Création de 2 élèves
        Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Fatou',
            'last_name' => 'Traoré',
            'grade_level' => '3ème',
        ]);
        $student2 = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Ibrahim',
            'last_name' => 'Traoré',
            'grade_level' => 'Terminale C',
        ]);

        $tutorUser = User::factory()->create(['role' => 'tutor', 'name' => 'Professeur Yao']);
        $teacherProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);

        Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student2->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => 60000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($parent)->get('/parent/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Ibrahim Traoré');
        $response->assertSee('Professeur Yao');
        $response->assertSee('Mathématiques');
        $response->assertSee('60 000 FCFA/mois');
        $response->assertSee('En attente tuteur');
        $response->assertDontSeeText('Vous n\'avez pas encore de demande en cours');
    }
}
