<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentCheckoutTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper : crée un jeu de test complet (tuteur, parent, élève, réservation acceptée).
     */
    private function createSetup(string $status = 'accepted'): array
    {
        $tutorUser = User::factory()->create(['role' => 'tutor', 'name' => 'Professeur N’Dri']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
            'tarif' => 60000,
            'commune' => 'Marcory',
        ]);

        $parent = User::factory()->create(['role' => 'parent', 'name' => 'M. Konan']);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Ange',
            'last_name' => 'Konan',
            'grade_level' => 'Terminale D',
        ]);

        $booking = Booking::create([
            'user_id' => $parent->id,
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Physique-Chimie',
            'monthly_rate' => 60000,
            'status' => $status,
            'schedule_preferences' => 'Samedi 09h-11h',
        ]);

        return [$tutorUser, $tutorProfile, $parent, $student, $booking];
    }

    public function test_guest_cannot_access_checkout_or_process_sandbox(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $this->get("/parent/payments/{$booking->id}/checkout")->assertRedirect('/login');
        $this->post("/parent/payments/{$booking->id}/process-sandbox")->assertRedirect('/login');
    }

    public function test_tutor_cannot_access_checkout_or_process_sandbox(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $this->actingAs($tutorUser)->get("/parent/payments/{$booking->id}/checkout")->assertStatus(403);
        $this->actingAs($tutorUser)->post("/parent/payments/{$booking->id}/process-sandbox")->assertStatus(403);
    }

    public function test_parent_cannot_access_another_parents_checkout(): void
    {
        [$tutorUser, $tutorProfile, $parent1, $student, $booking] = $this->createSetup();
        $parent2 = User::factory()->create(['role' => 'parent']);

        $this->actingAs($parent2)->get("/parent/payments/{$booking->id}/checkout")->assertStatus(403);
        $this->actingAs($parent2)->post("/parent/payments/{$booking->id}/process-sandbox")->assertStatus(403);
    }

    public function test_parent_can_view_checkout_page(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $response = $this->actingAs($parent)->get("/parent/payments/{$booking->id}/checkout");

        $response->assertStatus(200);
        $response->assertSee('Récapitulatif de Réservation');
        $response->assertSee('Professeur N’Dri');
        $response->assertSee('Physique-Chimie');
        $response->assertSee('Ange');
        $response->assertSee('60 000');
        $response->assertSee('Procéder au paiement sécurisé');
    }

    public function test_parent_cannot_checkout_if_booking_is_not_accepted(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup('pending');

        $response = $this->actingAs($parent)->get("/parent/payments/{$booking->id}/checkout");

        $response->assertRedirect(route('parent.payments.index'));
        $response->assertSessionHas('error');
    }

    public function test_parent_can_process_sandbox_payment_successfully(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $this->assertEquals('accepted', $booking->status);
        $this->assertEquals(0, Payment::where('booking_id', $booking->id)->count());

        $response = $this->actingAs($parent)->post("/parent/payments/{$booking->id}/process-sandbox");

        $response->assertRedirect(route('parent.dashboard'));
        $response->assertSessionHas('success');

        // Vérification du statut de la réservation mis à jour
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'paid',
        ]);

        // Vérification de la création de l'enregistrement de paiement
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'amount' => 60000,
            'status' => 'completed',
            'payment_method' => 'sandbox',
        ]);

        $payment = Payment::where('booking_id', $booking->id)->first();
        $this->assertNotNull($payment);
        $this->assertStringStartsWith('TXN-SANDBOX-', $payment->transaction_id);
    }

    public function test_parent_sees_flash_error_message_on_checkout_page(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        session()->flash('error', 'Votre adresse IP publique n\'est pas autorisée dans la liste blanche CinetPay.');

        $response = $this->actingAs($parent)
            ->get("/parent/payments/{$booking->id}/checkout");

        $response->assertStatus(200);
        $response->assertSee('Échec de l\'initialisation du paiement', false);
    }
}
