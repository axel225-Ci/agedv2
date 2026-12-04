<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use App\Services\PaymentGatewayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class PaymentWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Mocks globaux pour les endpoints de l'API Genius Pay
        Http::fake([
            '*/payments' => Http::response([
                'id' => 'gp_txn_mock_123',
                'payment_url' => 'https://pay.genius.ci/checkout/gp_txn_mock_123',
                'status' => 'pending',
                'amount' => 50000,
                'currency' => 'XOF',
            ], 200),
            '*/payments/*' => function ($request) {
                if (str_contains($request->url(), 'TXN-INEXISTANT')) {
                    return Http::response(['message' => 'Not found'], 404);
                }
                if (str_contains($request->url(), 'TXN-FAIL')) {
                    return Http::response(['status' => 'failed'], 200);
                }
                return Http::response([
                    'status' => 'completed',
                    'amount' => 50000,
                ], 200);
            },
        ]);
    }

    /**
     * Helper : crée un jeu de test complet (tuteur, parent, élève, réservation acceptée).
     */
    private function createSetup(): array
    {
        $tutorUser = User::factory()->create(['role' => 'tutor', 'name' => 'Professeur Touré']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
            'tarif' => 50000,
            'commune' => 'Yopougon',
        ]);

        $parent = User::factory()->create(['role' => 'parent', 'name' => 'M. Bakayoko']);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Seydou',
            'last_name' => 'Bakayoko',
            'grade_level' => '1ère D',
        ]);

        $booking = Booking::create([
            'user_id' => $parent->id,
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'SVT',
            'monthly_rate' => 50000,
            'status' => 'accepted',
            'schedule_preferences' => 'Samedi 14h-16h',
        ]);

        return [$tutorUser, $tutorProfile, $parent, $student, $booking];
    }

    public function test_payment_gateway_service_initializes_pending_payment(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $service = app(PaymentGatewayService::class);
        $result = $service->initializePayment($booking, 50000);

        $this->assertTrue($result['success']);
        $this->assertNotEmpty($result['transaction_id']);
        $this->assertNotEmpty($result['payment_url']);
        $this->assertEquals('https://pay.genius.ci/checkout/gp_txn_mock_123', $result['payment_url']);

        // Vérification de la création en base avec statut pending
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'amount' => 50000,
            'status' => 'pending',
            'transaction_id' => $result['transaction_id'],
        ]);
    }

    public function test_parent_process_route_redirects_to_payment_gateway_url(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $response = $this->actingAs($parent)->post("/parent/payments/{$booking->id}/process");

        $response->assertRedirect('https://pay.genius.ci/checkout/gp_txn_mock_123');

        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'amount' => 50000,
            'status' => 'pending',
        ]);
    }

    public function test_webhook_can_be_called_without_csrf_and_updates_booking_to_paid(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $service = app(PaymentGatewayService::class);
        $init = $service->initializePayment($booking, 50000);

        $this->assertEquals('accepted', $booking->fresh()->status);
        $this->assertEquals('pending', Payment::where('transaction_id', $init['transaction_id'])->first()->status);

        // Appel du webhook sans jeton CSRF (validé par l'exclusion de bootstrap/app.php)
        $response = $this->postJson('/api/webhooks/genius-pay', [
            'transaction_id' => $init['transaction_id'],
            'amount' => 50000,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'booking_id' => $booking->id,
            'booking_status' => 'paid',
        ]);

        // Vérification de la mise à jour en BDD
        $this->assertDatabaseHas('payments', [
            'transaction_id' => $init['transaction_id'],
            'status' => 'completed',
        ]);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'paid',
        ]);
    }

    public function test_webhook_accepts_reference_field_from_genius_pay(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $service = app(PaymentGatewayService::class);
        $init = $service->initializePayment($booking, 50000);

        $response = $this->postJson('/api/webhooks/genius-pay', [
            'reference' => $init['transaction_id'],
            'status' => 'completed',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'booking_id' => $booking->id,
            'booking_status' => 'paid',
        ]);
    }

    public function test_webhook_handles_failed_payment_event(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $failedTxnId = 'TXN-FAIL-' . strtoupper(Str::random(8));
        Payment::create([
            'booking_id' => $booking->id,
            'amount' => 50000,
            'status' => 'pending',
            'payment_method' => 'gateway',
            'transaction_id' => $failedTxnId,
            'date' => now(),
        ]);

        $response = $this->postJson('/api/webhooks/genius-pay', [
            'transaction_id' => $failedTxnId,
            'status' => 'failed',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('payments', [
            'transaction_id' => $failedTxnId,
            'status' => 'failed',
        ]);

        // La réservation ne doit pas passer à paid
        $this->assertEquals('accepted', $booking->fresh()->status);
    }

    public function test_webhook_returns_404_for_unknown_transaction(): void
    {
        $response = $this->postJson('/api/webhooks/genius-pay', [
            'transaction_id' => 'TXN-INEXISTANT-99999',
            'status' => 'completed',
        ]);

        $response->assertStatus(404);
        $response->assertJson([
            'status' => 'error',
        ]);
    }

    public function test_webhook_returns_400_for_missing_transaction_id(): void
    {
        $response = $this->postJson('/api/webhooks/genius-pay', []);

        $response->assertStatus(400);
        $response->assertJson([
            'status' => 'error',
        ]);
    }

    public function test_webhook_is_idempotent_when_called_multiple_times(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $service = app(PaymentGatewayService::class);
        $init = $service->initializePayment($booking, 50000);

        // Premier appel du webhook
        $response1 = $this->postJson('/api/webhooks/genius-pay', [
            'transaction_id' => $init['transaction_id'],
            'amount' => 50000,
        ]);
        $response1->assertStatus(200);

        // Second appel identique (simulation rejeu ou retry webhook)
        $response2 = $this->postJson('/api/webhooks/genius-pay', [
            'transaction_id' => $init['transaction_id'],
            'amount' => 50000,
        ]);
        $response2->assertStatus(200);
        $response2->assertJson([
            'status' => 'success',
            'booking_id' => $booking->id,
            'booking_status' => 'paid',
        ]);

        // Un seul enregistrement de paiement doit exister
        $this->assertEquals(1, Payment::where('booking_id', $booking->id)->count());
    }

    public function test_parent_sandbox_payment_is_idempotent_and_prevents_duplicate_payments(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        // Premier clic
        $response1 = $this->actingAs($parent)->post("/parent/payments/{$booking->id}/process-sandbox");
        $response1->assertRedirect(route('parent.dashboard'));
        $this->assertEquals('paid', $booking->fresh()->status);
        $this->assertEquals(1, Payment::where('booking_id', $booking->id)->count());

        // Deuxième clic immédiat (simulation double-clic client)
        $response2 = $this->actingAs($parent)->post("/parent/payments/{$booking->id}/process-sandbox");
        $response2->assertRedirect(route('parent.dashboard'));

        // Toujours un seul enregistrement de paiement, aucun doublon
        $this->assertEquals(1, Payment::where('booking_id', $booking->id)->count());
    }
}
