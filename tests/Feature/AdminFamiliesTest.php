<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ParentProfile;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFamiliesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_families(): void
    {
        $response = $this->get('/admin/families');

        $response->assertRedirect('/login');
    }

    public function test_non_admin_cannot_access_families(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $response = $this->actingAs($parent)->get('/admin/families');

        $response->assertStatus(403);
    }

    public function test_admin_dashboard_counts_only_parents_as_families(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@aged.ci',
            'role' => 'admin',
        ]);

        // Create 3 parents, 2 tutors, and 1 admin
        User::factory()->count(3)->create(['role' => 'parent']);
        User::factory()->count(2)->create(['role' => 'tutor']);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertViewHas('parentsCount', 3);
    }

    public function test_admin_can_view_families_table_with_dynamic_data_and_location_fallback(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@aged.ci',
            'role' => 'admin',
        ]);

        // Parent 1 with location
        $parent1 = User::factory()->create([
            'name' => 'Famille Kouassi',
            'email' => 'kouassi@example.com',
            'role' => 'parent',
        ]);
        ParentProfile::create([
            'user_id' => $parent1->id,
            'commune' => 'Cocody',
            'quartier' => 'Angré 8e Tranche',
        ]);
        Student::create([
            'user_id' => $parent1->id,
            'first_name' => 'Kouassi',
            'last_name' => 'David',
            'grade_level' => 'Terminale C',
        ]);

        // Parent 2 without location profile
        $parent2 = User::factory()->create([
            'name' => 'Famille Touré',
            'email' => 'toure@example.com',
            'role' => 'parent',
        ]);

        $response = $this->actingAs($admin)->get('/admin/families');

        $response->assertStatus(200);
        $response->assertSee('Famille Kouassi');
        $response->assertSee('kouassi@example.com');
        $response->assertSee('Cocody');
        $response->assertSee('Angré 8e Tranche');
        $response->assertSee('1 élève rattaché');

        $response->assertSee('Famille Touré');
        $response->assertSee('toure@example.com');
        $response->assertSee('Non renseigné');
        $response->assertSee('Actif');
        $response->assertDontSee('Module en attente');
    }

    public function test_admin_views_empty_state_when_no_families(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@aged.ci',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/families');

        $response->assertStatus(200);
        $response->assertSee('Aucune famille inscrite pour le moment.');
    }
}
