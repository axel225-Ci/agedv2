<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use App\Notifications\BookingAcceptedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class BookingNotificationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Helper : crée un tuteur et un parent avec un élève et une réservation pending.
     */
    private function createSetup(): array
    {
        $tutorUser = User::factory()->create(['role' => 'tutor', 'name' => 'Professeur Kouamé']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
            'tarif' => 45000,
            'commune' => 'Cocody',
        ]);

        $parent = User::factory()->create(['role' => 'parent', 'name' => 'Mme Yao', 'email' => 'parent.yao@test.ci']);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Aya',
            'last_name' => 'Yao',
            'grade_level' => '3ème',
        ]);

        $booking = Booking::create([
            'user_id' => $parent->id,
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => 45000,
            'status' => 'pending',
            'schedule_preferences' => 'Mercredi 14h-16h',
        ]);

        return [$tutorUser, $tutorProfile, $parent, $student, $booking];
    }

    public function test_accepting_booking_triggers_booking_accepted_notification(): void
    {
        Notification::fake();

        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $response = $this->actingAs($tutorUser)->put("/tutor/bookings/{$booking->id}/accept");

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'accepted',
        ]);

        // Vérification de l'envoi de la notification au parent
        Notification::assertSentTo(
            [$parent],
            BookingAcceptedNotification::class,
            function ($notification) use ($booking) {
                return $notification->booking->id === $booking->id;
            }
        );
    }

    public function test_booking_accepted_notification_stores_in_database_correctly(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        // Envoi réel de la notification
        $parent->notify(new BookingAcceptedNotification($booking));

        $this->assertCount(1, $parent->fresh()->unreadNotifications);

        $notif = $parent->fresh()->unreadNotifications->first();
        $this->assertEquals($booking->id, $notif->data['booking_id']);
        $this->assertEquals('Professeur Kouamé', $notif->data['tutor_name']);
        $this->assertEquals(45000, $notif->data['monthly_rate']);
        $this->assertEquals('Mathématiques', $notif->data['subject']);
        $this->assertEquals('Aya', $notif->data['student_name']);
    }

    public function test_parent_sees_notification_bell_and_badge_in_layout(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $parent->notify(new BookingAcceptedNotification($booking));

        $response = $this->actingAs($parent)->get('/parent/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Notifications');
        $response->assertSee('Demande de cours acceptée !');
        $response->assertSee('Professeur Kouamé');
        $response->assertSee('Payer sous séquestre');
    }

    public function test_parent_can_mark_single_notification_as_read(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $parent->notify(new BookingAcceptedNotification($booking));
        $notif = $parent->fresh()->unreadNotifications->first();

        $this->assertEquals(1, $parent->fresh()->unreadNotifications()->count());

        $response = $this->actingAs($parent)->post("/notifications/{$notif->id}/read");

        $response->assertRedirect();
        $this->assertEquals(0, $parent->fresh()->unreadNotifications()->count());
        $this->assertEquals(1, $parent->fresh()->readNotifications()->count());
    }

    public function test_parent_can_mark_all_notifications_as_read(): void
    {
        [$tutorUser, $tutorProfile, $parent, $student, $booking] = $this->createSetup();

        $parent->notify(new BookingAcceptedNotification($booking));
        $parent->notify(new BookingAcceptedNotification($booking));

        $this->assertEquals(2, $parent->fresh()->unreadNotifications()->count());

        $response = $this->actingAs($parent)->post('/notifications/read-all');

        $response->assertRedirect();
        $this->assertEquals(0, $parent->fresh()->unreadNotifications()->count());
    }

    public function test_parent_cannot_mark_another_users_notification(): void
    {
        [$tutorUser, $tutorProfile, $parent1, $student, $booking] = $this->createSetup();
        $parent2 = User::factory()->create(['role' => 'parent']);

        $parent1->notify(new BookingAcceptedNotification($booking));
        $notif = $parent1->fresh()->unreadNotifications->first();

        $response = $this->actingAs($parent2)->post("/notifications/{$notif->id}/read");

        $response->assertStatus(404);
        $this->assertEquals(1, $parent1->fresh()->unreadNotifications()->count());
    }
}
