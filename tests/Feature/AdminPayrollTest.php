<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ParentProfile;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPayrollTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_payroll_routes(): void
    {
        $this->get('/admin/payroll')->assertRedirect('/login');
    }

    public function test_parent_and_tutor_cannot_access_admin_payroll_routes(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $tutor = User::factory()->create(['role' => 'tutor']);

        $this->actingAs($parent)->get('/admin/payroll')->assertStatus(403);
        $this->actingAs($tutor)->get('/admin/payroll')->assertStatus(403);
    }

    public function test_admin_can_view_payroll_dashboard_with_accurate_metrics(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $tutorUser = User::factory()->create(['role' => 'tutor', 'name' => 'Professeur Élite']);
        $teacherProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);

        $parentUser = User::factory()->create(['role' => 'parent', 'name' => 'Famille Bamba']);
        $student = Student::create([
            'user_id' => $parentUser->id,
            'first_name' => 'Salif',
            'last_name' => 'Bamba',
            'grade_level' => '1ère D',
        ]);

        // Booking 1: paid (sous séquestre) = 100 000 FCFA
        $paidBooking = Booking::create([
            'parent_id' => $parentUser->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => 100000,
            'status' => 'paid',
        ]);

        // Booking 2: completed (déjà libéré) = 50 000 FCFA
        $completedBooking = Booking::create([
            'parent_id' => $parentUser->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Physique',
            'monthly_rate' => 50000,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get('/admin/payroll');

        $response->assertStatus(200);
        $response->assertSee('Comptabilité &amp; Paie Mensuelle', false);
        // KPIs
        $response->assertSee('100 000'); // Fonds sous séquestre
        $response->assertSee('85 000');  // Part tuteur à reverser
        $response->assertSee('15 000');  // Marge AGED attendue
        $response->assertSee('42 500');  // Déjà reversé (85% de 50 000)
        // Lignes du tableau
        $response->assertSee('Professeur Élite');
        $response->assertSee('Salif Bamba');
        $response->assertSee('Libérer les fonds');
    }

    public function test_admin_can_release_funds_for_paid_booking(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $tutorUser = User::factory()->create(['role' => 'tutor', 'name' => 'M. Kouamé']);
        $teacherProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);

        $parentUser = User::factory()->create(['role' => 'parent']);
        $student = Student::create([
            'user_id' => $parentUser->id,
            'first_name' => 'Jean',
            'last_name' => 'Kouamé',
            'grade_level' => 'CM2',
        ]);

        $booking = Booking::create([
            'parent_id' => $parentUser->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Français',
            'monthly_rate' => 60000,
            'status' => 'paid',
        ]);

        $response = $this->actingAs($admin)->post("/admin/payroll/{$booking->id}/release");

        $response->assertRedirect(route('admin.payroll.index'));
        $response->assertSessionHas('success');

        $this->assertEquals('completed', $booking->fresh()->status);
    }

    public function test_admin_cannot_release_funds_for_non_paid_booking(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $teacherProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);

        $parentUser = User::factory()->create(['role' => 'parent']);
        $student = Student::create([
            'user_id' => $parentUser->id,
            'first_name' => 'Jean',
            'last_name' => 'Kouamé',
            'grade_level' => 'CM2',
        ]);

        $pendingBooking = Booking::create([
            'parent_id' => $parentUser->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Français',
            'monthly_rate' => 60000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)->post("/admin/payroll/{$pendingBooking->id}/release");

        $response->assertRedirect(route('admin.payroll.index'));
        $response->assertSessionHas('error');

        $this->assertEquals('pending', $pendingBooking->fresh()->status);
    }

    public function test_completed_booking_appears_in_tutor_payroll_history(): void
    {
        $tutorUser = User::factory()->create(['role' => 'tutor', 'name' => 'M. Ouattara']);
        $teacherProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);

        $parentUser = User::factory()->create(['role' => 'parent', 'name' => 'Mme Touré']);
        $student = Student::create([
            'user_id' => $parentUser->id,
            'first_name' => 'Fatou',
            'last_name' => 'Touré',
            'grade_level' => 'Terminale C',
        ]);

        $booking = Booking::create([
            'parent_id' => $parentUser->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Physique-Chimie',
            'monthly_rate' => 80000,
            'status' => 'completed',
        ]);

        $response = $this->actingAs($tutorUser)->get('/tutor/payroll');

        $response->assertStatus(200);
        $response->assertSee('Historique des paiements reçus');
        $response->assertSee('Fatou Touré');
        $response->assertSee('68 000'); // 85% de 80 000
        $response->assertSee('Payé (Fonds transférés)');
    }
}
