<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TutorBookingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper : crée un tuteur avec profil validé.
     */
    private function createValidatedTutor(): array
    {
        $user = User::factory()->create(['role' => 'tutor', 'name' => 'Prof Koné']);
        $profile = TeacherProfile::create([
            'user_id' => $user->id,
            'validation' => true,
            'tarif' => 50000,
            'commune' => 'Cocody',
        ]);

        return [$user, $profile];
    }

    /**
     * Helper : crée un parent avec un enfant et une réservation pending.
     */
    private function createPendingBooking(TeacherProfile $tutorProfile): Booking
    {
        $parent = User::factory()->create(['role' => 'parent', 'name' => 'Mme Traoré']);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Amina',
            'last_name' => 'Traoré',
            'grade_level' => 'Terminale D',
        ]);

        return Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => $tutorProfile->tarif,
            'status' => 'pending',
            'schedule_details' => 'Mercredi et Samedi de 14h à 16h',
        ]);
    }

    // =========================================================================
    // Dashboard : KPIs et affichage
    // =========================================================================

    public function test_validated_tutor_dashboard_shows_kpis(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();

        $this->createPendingBooking($profile);

        $response = $this->actingAs($tutor)->get('/tutor/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Demandes en attente');
        $response->assertSee('Élèves Actifs');
        $response->assertSee('Revenus Mensuels Estimés');
    }

    public function test_validated_tutor_dashboard_shows_pending_bookings(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();

        $booking = $this->createPendingBooking($profile);

        $response = $this->actingAs($tutor)->get('/tutor/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Nouvelles Demandes de Cours');
        $response->assertSee('Amina');
        $response->assertSee('Mathématiques');
        $response->assertSee('Terminale D');
        $response->assertSee('Accepter');
    }

    public function test_validated_tutor_dashboard_respects_confidentiality(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();

        $parent = User::factory()->create([
            'role' => 'parent',
            'name' => 'Mme Traoré',
            'email' => 'traore@famille.ci',
        ]);

        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Amina',
            'last_name' => 'Traoré',
            'grade_level' => '3ème',
        ]);

        Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $profile->id,
            'subject' => 'Français',
            'monthly_rate' => 50000,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($tutor)->get('/tutor/dashboard');

        $response->assertStatus(200);
        // Le prénom de l'enfant est affiché
        $response->assertSee('Amina');
        // Le nom de famille de l'enfant n'est PAS affiché
        $response->assertDontSee('Traoré');
        // L'email du parent n'est PAS affiché
        $response->assertDontSee('traore@famille.ci');
    }

    public function test_validated_tutor_dashboard_shows_empty_state_when_no_bookings(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();

        $response = $this->actingAs($tutor)->get('/tutor/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Aucune demande en attente');
    }

    // =========================================================================
    // Acceptation des demandes
    // =========================================================================

    public function test_tutor_can_accept_pending_booking(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();

        $booking = $this->createPendingBooking($profile);

        $response = $this->actingAs($tutor)->from(route('tutor.dashboard'))->post("/tutor/bookings/{$booking->id}/accept");

        $response->assertRedirect(route('tutor.dashboard'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'accepted',
        ]);
    }

    public function test_tutor_can_reject_pending_booking(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();

        $booking = $this->createPendingBooking($profile);

        $response = $this->actingAs($tutor)->from(route('tutor.dashboard'))->post("/tutor/bookings/{$booking->id}/reject");

        $response->assertRedirect(route('tutor.dashboard'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'rejected',
        ]);
    }

    // =========================================================================
    // Sécurité : vérification de propriété
    // =========================================================================

    public function test_tutor_cannot_accept_another_tutors_booking(): void
    {
        [$tutor1, $profile1] = $this->createValidatedTutor();
        [$tutor2, $profile2] = $this->createValidatedTutor();

        $booking = $this->createPendingBooking($profile2);

        $response = $this->actingAs($tutor1)->post("/tutor/bookings/{$booking->id}/accept");

        $response->assertStatus(403);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'pending',
        ]);
    }

    public function test_tutor_cannot_reject_another_tutors_booking(): void
    {
        [$tutor1, $profile1] = $this->createValidatedTutor();
        [$tutor2, $profile2] = $this->createValidatedTutor();

        $booking = $this->createPendingBooking($profile2);

        $response = $this->actingAs($tutor1)->post("/tutor/bookings/{$booking->id}/reject");

        $response->assertStatus(403);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'pending',
        ]);
    }

    public function test_tutor_cannot_accept_already_accepted_booking(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();

        $booking = $this->createPendingBooking($profile);
        $booking->update(['status' => 'accepted']);

        $response = $this->actingAs($tutor)->from(route('tutor.dashboard'))->post("/tutor/bookings/{$booking->id}/accept");

        $response->assertRedirect(route('tutor.dashboard'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'accepted',
        ]);
    }

    public function test_parent_cannot_access_tutor_booking_actions(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();
        $booking = $this->createPendingBooking($profile);

        $parent = User::factory()->create(['role' => 'parent']);

        $this->actingAs($parent)->post("/tutor/bookings/{$booking->id}/accept")->assertStatus(403);
        $this->actingAs($parent)->post("/tutor/bookings/{$booking->id}/reject")->assertStatus(403);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'pending',
        ]);
    }

    public function test_guest_cannot_access_tutor_booking_actions(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();
        $booking = $this->createPendingBooking($profile);

        $this->get('/tutor/bookings')->assertRedirect('/login');
        $this->post("/tutor/bookings/{$booking->id}/accept")->assertRedirect('/login');
        $this->put("/tutor/bookings/{$booking->id}/accept")->assertRedirect('/login');
        $this->post("/tutor/bookings/{$booking->id}/reject")->assertRedirect('/login');
        $this->put("/tutor/bookings/{$booking->id}/reject")->assertRedirect('/login');
    }

    public function test_tutor_can_view_bookings_index_page(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();
        $booking = $this->createPendingBooking($profile);
        $booking->update([
            'message' => 'Besoin urgent de cours pour préparer les examens.',
            'schedule_preferences' => 'Mercredi 14h-16h et Samedi 10h-12h',
        ]);

        $response = $this->actingAs($tutor)->get('/tutor/bookings');

        $response->assertStatus(200);
        $response->assertSee('Demandes de Cours');
        $response->assertSee('Mathématiques');
        $response->assertSee('Amina');
        $response->assertSee('Besoin urgent de cours pour préparer les examens.');
        $response->assertSee('Mercredi 14h-16h et Samedi 10h-12h');
        $response->assertSee('Accepter');
        $response->assertSee('Refuser');
    }

    public function test_tutor_can_accept_pending_booking_via_put_request(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();
        $booking = $this->createPendingBooking($profile);

        $response = $this->actingAs($tutor)->put("/tutor/bookings/{$booking->id}/accept");

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'accepted',
        ]);
    }

    public function test_tutor_can_reject_pending_booking_via_put_request(): void
    {
        [$tutor, $profile] = $this->createValidatedTutor();
        $booking = $this->createPendingBooking($profile);

        $response = $this->actingAs($tutor)->put("/tutor/bookings/{$booking->id}/reject");

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'rejected',
        ]);
    }

    public function test_tutor_cannot_accept_another_tutors_booking_via_put_request(): void
    {
        [$tutor1, $profile1] = $this->createValidatedTutor();
        [$tutor2, $profile2] = $this->createValidatedTutor();

        $booking = $this->createPendingBooking($profile2);

        $response = $this->actingAs($tutor1)->put("/tutor/bookings/{$booking->id}/accept");

        $response->assertStatus(403);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'pending',
        ]);
    }
}
