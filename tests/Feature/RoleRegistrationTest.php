<?php

namespace Tests\Feature;

use App\Models\ParentProfile;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleRegistrationTest extends TestCase
{
    use RefreshDatabase;

    // =========================================================================
    // TESTS INSCRIPTION
    // =========================================================================

    /**
     * TEST 1 : Inscription d'un Parent.
     * → User créé avec role='parent'
     * → ParentProfile créé
     * → Redirection vers /parent/dashboard
     */
    public function test_parent_registration_creates_user_and_parent_profile_and_redirects_correctly(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Jean Parent',
            'email'                 => 'parent@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role'                  => 'parent',
        ]);

        $response->assertRedirect(route('parent.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'parent@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('parent', $user->role);
        $this->assertDatabaseHas('parents', ['user_id' => $user->id]);
        $this->assertNotNull($user->parentProfile);
    }

    /**
     * TEST 2 : Inscription d'un Répétiteur.
     * → User créé avec role='repetiteur'
     * → TeacherProfile créé
     * → Redirection vers /repetiteur/dashboard
     */
    public function test_repetiteur_registration_creates_user_and_teacher_profile_and_redirects_correctly(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Paul Enseignant',
            'email'                 => 'repetiteur@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role'                  => 'repetiteur',
        ]);

        $response->assertRedirect(route('tutor.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'repetiteur@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('repetiteur', $user->role);
        $this->assertDatabaseHas('teacher_profiles', ['user_id' => $user->id]);
        $this->assertNotNull($user->teacherProfile);
    }

    /**
     * TEST 2bis : Inscription d'un Tuteur (role=tutor).
     * → User créé avec role='tutor'
     * → TeacherProfile créé
     * → Redirection vers /tutor/dashboard
     */
    public function test_tutor_registration_creates_user_and_teacher_profile_and_redirects_correctly(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Marc Tuteur',
            'email'                 => 'tutor@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role'                  => 'tutor',
        ]);

        $response->assertRedirect(route('tutor.dashboard'));
        $this->assertAuthenticated();

        $user = User::where('email', 'tutor@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals('tutor', $user->role);
        $this->assertDatabaseHas('teacher_profiles', ['user_id' => $user->id]);
        $this->assertNotNull($user->teacherProfile);
    }

    /**
     * TEST 3 : Envoi de role=admin lors de l'inscription.
     * → Refusé par la whitelist backend.
     */
    public function test_admin_role_submission_is_rejected_by_whitelist_validation(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Hacker Admin',
            'email'                 => 'hacker@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role'                  => 'admin',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'hacker@example.com']);
    }

    /**
     * TEST 4 : Email déjà utilisé.
     * → Erreur de validation.
     */
    public function test_registration_fails_if_email_is_already_taken(): void
    {
        User::factory()->create(['email' => 'exist@example.com']);

        $response = $this->post('/register', [
            'name'                  => 'Deuxième Utilisateur',
            'email'                 => 'exist@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role'                  => 'parent',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * TEST 5 : Rôle absent dans la requête.
     * → Erreur de validation.
     */
    public function test_registration_fails_if_role_is_missing(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Sans Role',
            'email'                 => 'norole@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'norole@example.com']);
    }

    /**
     * TEST 6 : Rollback de transaction en cas d'erreur sur la création du profil.
     * → Aucun utilisateur orphelin créé.
     */
    public function test_transaction_rolls_back_if_profile_creation_fails(): void
    {
        ParentProfile::creating(function () {
            throw new \Exception('Erreur simulée lors de la création du profil');
        });

        try {
            $this->post('/register', [
                'name'                  => 'Test Rollback',
                'email'                 => 'rollback@example.com',
                'password'              => 'password123',
                'password_confirmation' => 'password123',
                'role'                  => 'parent',
            ]);
        } catch (\Exception $e) {
            // Exception capturée — le rollback doit avoir eu lieu
        }

        $this->assertDatabaseMissing('users', ['email' => 'rollback@example.com']);
    }

    // =========================================================================
    // TESTS ACCÈS AUX ESPACES PAR RÔLE (9 scénarios requis)
    // =========================================================================

    /**
     * TEST 7 : Un Parent peut accéder à /parent/dashboard.
     */
    public function test_parent_can_access_parent_dashboard(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $this->actingAs($parent)
            ->get('/parent/dashboard')
            ->assertStatus(200);
    }

    /**
     * TEST 8 : Un Parent ne peut PAS accéder à /repetiteur/dashboard.
     */
    public function test_parent_cannot_access_repetiteur_dashboard(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $this->actingAs($parent)
            ->get('/repetiteur/dashboard')
            ->assertStatus(403);
    }

    /**
     * TEST 9 : Un Parent ne peut PAS accéder à /admin/dashboard.
     */
    public function test_parent_cannot_access_admin_dashboard(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $this->actingAs($parent)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    /**
     * TEST 10 : Un Répétiteur peut accéder à /repetiteur/dashboard.
     */
    public function test_repetiteur_can_access_repetiteur_dashboard(): void
    {
        $repetiteur = User::factory()->create(['role' => 'repetiteur']);

        $this->actingAs($repetiteur)
            ->get('/repetiteur/dashboard')
            ->assertStatus(200);
    }

    /**
     * TEST 11 : Un Répétiteur ne peut PAS accéder à /parent/dashboard.
     */
    public function test_repetiteur_cannot_access_parent_dashboard(): void
    {
        $repetiteur = User::factory()->create(['role' => 'repetiteur']);

        $this->actingAs($repetiteur)
            ->get('/parent/dashboard')
            ->assertStatus(403);
    }

    /**
     * TEST 12 : Un Répétiteur ne peut PAS accéder à /admin/dashboard.
     */
    public function test_repetiteur_cannot_access_admin_dashboard(): void
    {
        $repetiteur = User::factory()->create(['role' => 'repetiteur']);

        $this->actingAs($repetiteur)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    /**
     * TEST 13 : Un Admin peut accéder à /admin/dashboard.
     */
    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertStatus(200);
    }

    /**
     * TEST 14 : Un Admin ne peut PAS accéder à /parent/dashboard.
     */
    public function test_admin_cannot_access_parent_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/parent/dashboard')
            ->assertStatus(403);
    }

    /**
     * TEST 15 : Un Admin ne peut PAS accéder à /repetiteur/dashboard.
     */
    public function test_admin_cannot_access_repetiteur_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get('/repetiteur/dashboard')
            ->assertStatus(403);
    }

    /**
     * TEST 16 : Un utilisateur non connecté est redirigé vers /login.
     */
    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $this->get('/parent/dashboard')->assertRedirect('/login');
        $this->get('/repetiteur/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/tutors')->assertRedirect('/login');
        $this->get('/admin/families')->assertRedirect('/login');
        $this->get('/admin/payroll')->assertRedirect('/login');
        $this->get('/admin/settings')->assertRedirect('/login');
    }

    /**
     * TEST 17 : Un Admin peut accéder à toutes les pages de gestion d'administration.
     */
    public function test_admin_can_access_all_admin_management_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/admin/tutors')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/families')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/payroll')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/settings')->assertStatus(200);
    }
}
