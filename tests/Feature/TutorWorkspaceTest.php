<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ParentProfile;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutorWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_tutor_workspace_routes(): void
    {
        $this->get('/tutor/students')->assertRedirect('/login');
        $this->get('/tutor/payroll')->assertRedirect('/login');
    }

    public function test_parent_cannot_access_tutor_workspace_routes(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $this->actingAs($parent)->get('/tutor/students')->assertStatus(403);
        $this->actingAs($parent)->get('/tutor/payroll')->assertStatus(403);
    }

    public function test_tutor_can_view_active_students_with_parent_coordinates(): void
    {
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $teacherProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);

        $parentUser = User::factory()->create([
            'role' => 'parent',
            'name' => 'M. Konan Parent',
            'email' => 'konan.parent@example.com',
        ]);
        $parentProfile = ParentProfile::create([
            'user_id' => $parentUser->id,
            'adresse' => 'Rue des Jardins, Villa 12',
            'commune' => 'Cocody',
            'quartier' => 'Deux Plateaux',
        ]);

        $student = Student::create([
            'user_id' => $parentUser->id,
            'first_name' => 'Aya',
            'last_name' => 'Konan',
            'grade_level' => 'Terminale D',
            'academic_difficulties' => 'Besoin de renforcement en intégrales et géométrie dans l\'espace.',
        ]);

        $booking = Booking::create([
            'parent_id' => $parentUser->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => 60000,
            'status' => 'paid',
            'schedule_details' => 'Samedi 09h-11h et Mercredi 15h-17h',
        ]);

        $response = $this->actingAs($tutorUser)->get('/tutor/students');

        $response->assertStatus(200);
        $response->assertSee('Mes Élèves Actifs');
        $response->assertSee('Aya Konan');
        $response->assertSee('Terminale D');
        $response->assertSee('Mathématiques');
        $response->assertSee('Besoin de renforcement en intégrales');
        // Coordonnées complètes du parent déverrouillées
        $response->assertSee('M. Konan Parent');
        $response->assertSee('konan.parent@example.com');
        $response->assertSee('Rue des Jardins, Villa 12');
        $response->assertSee('Cocody');
        $response->assertSee('Deux Plateaux');
    }

    public function test_tutor_can_view_financial_payroll_with_correct_commission_calculations(): void
    {
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $teacherProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);

        $parentUser = User::factory()->create(['role' => 'parent', 'name' => 'Parent Alpha']);
        $student = Student::create([
            'user_id' => $parentUser->id,
            'first_name' => 'Koffi',
            'last_name' => 'Junior',
            'grade_level' => '3ème',
        ]);

        // Forfait 1 : 60 000 FCFA
        Booking::create([
            'parent_id' => $parentUser->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Physique-Chimie',
            'monthly_rate' => 60000,
            'status' => 'paid',
        ]);

        // Forfait 2 : 40 000 FCFA
        Booking::create([
            'parent_id' => $parentUser->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => 40000,
            'status' => 'active',
        ]);

        // Total Brut = 100 000 FCFA
        // Commission AGED 15% = 15 000 FCFA
        // Net Tuteur 85% = 85 000 FCFA

        $response = $this->actingAs($tutorUser)->get('/tutor/payroll');

        $response->assertStatus(200);
        $response->assertSee('Rémunération &amp; Paie', false);
        $response->assertSee('85 000'); // Net tuteur
        $response->assertSee('15 000'); // Commission AGED
        $response->assertSee('100 000'); // Brut total
        $response->assertSee('Fonds sous séquestre');
    }

    public function test_tutor_without_bookings_sees_empty_state(): void
    {
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);

        $responseStudents = $this->actingAs($tutorUser)->get('/tutor/students');
        $responseStudents->assertStatus(200);
        $responseStudents->assertSee('Aucun élève actif pour le moment');

        $responsePayroll = $this->actingAs($tutorUser)->get('/tutor/payroll');
        $responsePayroll->assertStatus(200);
        $responsePayroll->assertSee('Aucun forfait actif pour ce mois');
    }
}
