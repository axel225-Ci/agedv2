<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentStudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_parent_students_page(): void
    {
        $response = $this->get('/parent/students');
        $response->assertRedirect('/login');
    }

    public function test_tutor_cannot_access_parent_students_page(): void
    {
        $tutor = User::factory()->create(['role' => 'tutor']);

        $response = $this->actingAs($tutor)->get('/parent/students');
        $response->assertStatus(403);
    }

    public function test_parent_can_view_students_page_with_empty_state_when_no_children(): void
    {
        $parent = User::factory()->create([
            'role' => 'parent',
            'name' => 'M. Kouadio',
        ]);

        $response = $this->actingAs($parent)->get('/parent/students');

        $response->assertStatus(200);
        $response->assertSee('Mes Enfants');
        $response->assertSee('Ajouter un enfant');
        $response->assertSeeText('Vous n\'avez pas encore enregistré d\'enfant');
        $response->assertSee('0 élève');
    }

    public function test_parent_can_create_student_successfully(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $response = $this->actingAs($parent)->post('/parent/students', [
            'first_name' => 'Jean-Eudes',
            'last_name' => 'Kouadio',
            'grade_level' => 'Terminale C',
            'academic_difficulties' => 'Besoin de renforcement en Mathématiques et Physique.',
        ]);

        $response->assertRedirect(route('parent.students.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('students', [
            'user_id' => $parent->id,
            'first_name' => 'Jean-Eudes',
            'last_name' => 'Kouadio',
            'grade_level' => 'Terminale C',
            'academic_difficulties' => 'Besoin de renforcement en Mathématiques et Physique.',
        ]);

        // Vérification de l'affichage sur la page
        $responseIndex = $this->actingAs($parent)->get('/parent/students');
        $responseIndex->assertStatus(200);
        $responseIndex->assertSee('Jean-Eudes Kouadio');
        $responseIndex->assertSee('Terminale C');
        $responseIndex->assertSee('Besoin de renforcement en Mathématiques et Physique.');
        $responseIndex->assertDontSeeText('Vous n\'avez pas encore enregistré d\'enfant');
    }

    public function test_parent_cannot_create_student_with_missing_required_fields(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $response = $this->actingAs($parent)->post('/parent/students', [
            'first_name' => '',
            'last_name' => '',
            'grade_level' => '',
        ]);

        $response->assertSessionHasErrors(['first_name', 'last_name', 'grade_level']);
        $this->assertDatabaseCount('students', 0);
    }

    public function test_parent_can_delete_their_own_student(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Aya',
            'last_name' => 'Kouadio',
            'grade_level' => '3ème',
        ]);

        $this->assertDatabaseHas('students', ['id' => $student->id]);

        $response = $this->actingAs($parent)->delete("/parent/students/{$student->id}");
        $response->assertRedirect(route('parent.students.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_parent_cannot_delete_another_parent_student(): void
    {
        $parent1 = User::factory()->create(['role' => 'parent']);
        $parent2 = User::factory()->create(['role' => 'parent']);

        $studentOfParent2 = Student::create([
            'user_id' => $parent2->id,
            'first_name' => 'Moussa',
            'last_name' => 'Fofana',
            'grade_level' => '6ème',
        ]);

        $response = $this->actingAs($parent1)->delete("/parent/students/{$studentOfParent2->id}");
        $response->assertStatus(404);

        $this->assertDatabaseHas('students', ['id' => $studentOfParent2->id]);
    }
}
