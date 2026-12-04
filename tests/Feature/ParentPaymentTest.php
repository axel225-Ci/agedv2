<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_payment_routes(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Koffi',
            'last_name' => 'Junior',
            'grade_level' => '6ème',
        ]);
        $booking = Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => 50000,
            'status' => 'accepted',
        ]);

        $this->get('/parent/payments')->assertRedirect('/login');
        $this->get("/parent/payments/{$booking->id}/checkout")->assertRedirect('/login');
        $this->post("/parent/payments/{$booking->id}/process", ['phone_number' => '0701020304'])->assertRedirect('/login');
    }

    public function test_tutor_cannot_access_parent_payment_routes(): void
    {
        $tutor = User::factory()->create(['role' => 'tutor']);
        $parent = User::factory()->create(['role' => 'parent']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutor->id,
            'validation' => true,
        ]);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Koffi',
            'last_name' => 'Junior',
            'grade_level' => '6ème',
        ]);
        $booking = Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => 50000,
            'status' => 'accepted',
        ]);

        $this->actingAs($tutor)->get('/parent/payments')->assertStatus(403);
        $this->actingAs($tutor)->get("/parent/payments/{$booking->id}/checkout")->assertStatus(403);
        $this->actingAs($tutor)->post("/parent/payments/{$booking->id}/process", ['phone_number' => '0701020304'])->assertStatus(403);
    }

    public function test_parent_can_view_payments_index(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Koffi',
            'last_name' => 'Junior',
            'grade_level' => '6ème',
        ]);
        $booking = Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => 50000,
            'status' => 'accepted',
        ]);

        $response = $this->actingAs($parent)->get('/parent/payments');

        $response->assertStatus(200);
        $response->assertSee('Paiements &amp; Reçus', false);
        $response->assertSee('Koffi Junior');
        $response->assertSee('Mathématiques');
        $response->assertSee('50 000 FCFA');
    }

    public function test_parent_can_access_checkout_for_accepted_booking(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $tutorUser = User::factory()->create(['role' => 'tutor', 'name' => 'M. Kouassi']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Aya',
            'last_name' => 'Kouamé',
            'grade_level' => '3ème',
        ]);
        $booking = Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Physique-Chimie',
            'monthly_rate' => 60000,
            'status' => 'accepted',
        ]);

        $response = $this->actingAs($parent)->get("/parent/payments/{$booking->id}/checkout");

        $response->assertStatus(200);
        $response->assertSee('Forfait Mensuel de Cours');
        $response->assertSee('M. Kouassi');
        $response->assertSee('Aya Kouamé');
        $response->assertSee('Physique-Chimie');
        $response->assertSee('60 000');
        $response->assertSee('Paiement sécurisé sous séquestre');
    }

    public function test_parent_cannot_checkout_another_parents_booking(): void
    {
        $parent1 = User::factory()->create(['role' => 'parent']);
        $parent2 = User::factory()->create(['role' => 'parent']);

        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);
        $student = Student::create([
            'user_id' => $parent1->id,
            'first_name' => 'Enfant',
            'last_name' => 'Parent1',
            'grade_level' => 'Terminale',
        ]);
        $booking = Booking::create([
            'parent_id' => $parent1->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Philosophie',
            'monthly_rate' => 45000,
            'status' => 'accepted',
        ]);

        $this->actingAs($parent2)->get("/parent/payments/{$booking->id}/checkout")->assertStatus(403);
        $this->actingAs($parent2)->post("/parent/payments/{$booking->id}/process", ['phone_number' => '0701020304'])->assertStatus(403);
    }

    public function test_parent_cannot_checkout_non_accepted_booking(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Jean',
            'last_name' => 'Marc',
            'grade_level' => 'CM2',
        ]);
        $pendingBooking = Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Français',
            'monthly_rate' => 40000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($parent)->get("/parent/payments/{$pendingBooking->id}/checkout");
        $response->assertRedirect(route('parent.payments.index'));
        $response->assertSessionHas('error');
    }

    public function test_parent_can_process_payment_via_gateway_redirect(): void
    {
        \Illuminate\Support\Facades\Http::fake([
            '*/payments' => \Illuminate\Support\Facades\Http::response([
                'id' => 'gp_txn_mock_123',
                'payment_url' => 'https://pay.genius.ci/checkout/gp_txn_mock_123',
                'status' => 'pending',
            ], 200),
        ]);

        $parent = User::factory()->create(['role' => 'parent']);
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Marc',
            'last_name' => 'Yao',
            'grade_level' => '4ème',
        ]);
        $booking = Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Anglais',
            'monthly_rate' => 55000,
            'status' => 'accepted',
        ]);

        $response = $this->actingAs($parent)->post("/parent/payments/{$booking->id}/process");

        $response->assertRedirect('https://pay.genius.ci/checkout/gp_txn_mock_123');

        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'amount' => 55000,
            'status' => 'pending',
        ]);
    }

    public function test_parent_is_redirected_to_checkout_with_error_if_genius_pay_fails(): void
    {
        \Illuminate\Support\Facades\Http::fake([
            '*/payments' => \Illuminate\Support\Facades\Http::response([
                'message' => 'Service Genius Pay indisponible',
            ], 500),
        ]);

        $parent = User::factory()->create(['role' => 'parent']);
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Marc',
            'last_name' => 'Yao',
            'grade_level' => '4ème',
        ]);
        $booking = Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Anglais',
            'monthly_rate' => 55000,
            'status' => 'accepted',
        ]);

        $response = $this->actingAs($parent)->post("/parent/payments/{$booking->id}/process");

        $response->assertRedirect(route('parent.payments.checkout', $booking->id));
        $response->assertSessionHas('error');
    }

    public function test_parent_can_process_sandbox_payment(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Marc',
            'last_name' => 'Yao',
            'grade_level' => '4ème',
        ]);
        $booking = Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Anglais',
            'monthly_rate' => 55000,
            'status' => 'accepted',
        ]);

        $response = $this->actingAs($parent)->post("/parent/payments/{$booking->id}/process-sandbox");

        $response->assertRedirect(route('parent.dashboard'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'paid',
        ]);
    }
}
