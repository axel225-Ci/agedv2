<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParentBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_parent_directory_or_booking_form(): void
    {
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);

        $this->get('/parent/directory')->assertRedirect('/login');
        $this->get("/parent/bookings/create/{$tutorProfile->id}")->assertRedirect('/login');
    }

    public function test_tutor_cannot_access_parent_directory_or_booking_form(): void
    {
        $tutor = User::factory()->create(['role' => 'tutor']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutor->id,
            'validation' => true,
        ]);

        $this->actingAs($tutor)->get('/parent/directory')->assertStatus(403);
        $this->actingAs($tutor)->get("/parent/bookings/create/{$tutorProfile->id}")->assertStatus(403);
    }

    public function test_parent_can_view_directory_with_only_validated_tutors(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $validTutor = User::factory()->create(['role' => 'tutor', 'name' => 'Professeur Validé']);
        $validProfile = TeacherProfile::create([
            'user_id' => $validTutor->id,
            'validation' => true,
            'commune' => 'Cocody',
            'tarif' => 65000,
        ]);

        $unvalidTutor = User::factory()->create(['role' => 'tutor', 'name' => 'Candidat En Attente']);
        $unvalidProfile = TeacherProfile::create([
            'user_id' => $unvalidTutor->id,
            'validation' => false,
            'commune' => 'Yopougon',
        ]);

        $response = $this->actingAs($parent)->get('/parent/directory');

        $response->assertStatus(200);
        $response->assertSee('Catalogue des Répétiteurs');
        $response->assertSee('Professeur Validé');
        $response->assertSee('Cocody');
        $response->assertSee('65 000 FCFA');
        $response->assertDontSee('Candidat En Attente');
    }

    public function test_parent_sees_warning_on_booking_form_when_having_zero_children(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $tutorUser = User::factory()->create(['role' => 'tutor', 'name' => 'Professeur Alpha']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
            'tarif' => 50000,
        ]);

        $response = $this->actingAs($parent)->get("/parent/bookings/create/{$tutorProfile->id}");

        $response->assertStatus(200);
        $response->assertSee('Professeur Alpha');
        $response->assertSeeText('Vous n\'avez pas encore enregistré d\'enfant sur votre compte.');
        $response->assertSee('Ajouter un enfant maintenant');
    }

    public function test_parent_cannot_book_without_a_child(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
            'tarif' => 50000,
        ]);

        $response = $this->actingAs($parent)->post("/parent/bookings/{$tutorProfile->id}", [
            'student_id' => '',
            'subject' => 'Mathématiques',
        ]);

        $response->assertSessionHasErrors('student_id');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_parent_cannot_book_with_another_parents_child(): void
    {
        $parent1 = User::factory()->create(['role' => 'parent']);
        $parent2 = User::factory()->create(['role' => 'parent']);

        $childOfParent2 = Student::create([
            'user_id' => $parent2->id,
            'first_name' => 'Junior',
            'last_name' => 'Konan',
            'grade_level' => '4ème',
        ]);

        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
            'tarif' => 50000,
        ]);

        $response = $this->actingAs($parent1)->post("/parent/bookings/{$tutorProfile->id}", [
            'student_id' => $childOfParent2->id,
            'subject' => 'Mathématiques',
        ]);

        $response->assertSessionHasErrors('student_id');
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_parent_can_book_tutor_with_their_own_child_successfully(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $child = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Amina',
            'last_name' => 'Diabaté',
            'grade_level' => 'Terminale D',
        ]);

        $tutorUser = User::factory()->create(['role' => 'tutor', 'name' => 'M. Bakayoko']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
            'tarif' => 60000,
        ]);

        $response = $this->actingAs($parent)->post("/parent/bookings/{$tutorProfile->id}", [
            'student_id' => $child->id,
            'subject' => 'Sciences Physiques',
            'schedule_details' => 'Samedis et dimanches de 14h à 16h.',
        ]);

        $response->assertRedirect(route('parent.dashboard'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'parent_id' => $parent->id,
            'student_id' => $child->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Sciences Physiques',
            'monthly_rate' => 60000,
            'status' => 'pending',
            'schedule_details' => 'Samedis et dimanches de 14h à 16h.',
        ]);
    }

    public function test_parent_cannot_book_unvalidated_tutor(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $child = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Amina',
            'last_name' => 'Diabaté',
            'grade_level' => 'Terminale D',
        ]);

        $unvalidTutor = User::factory()->create(['role' => 'tutor']);
        $unvalidProfile = TeacherProfile::create([
            'user_id' => $unvalidTutor->id,
            'validation' => false,
        ]);

        $this->actingAs($parent)
            ->get("/parent/bookings/create/{$unvalidProfile->id}")
            ->assertStatus(404);

        $this->actingAs($parent)
            ->get("/parent/tutors/{$unvalidProfile->id}/book")
            ->assertStatus(404);

        $this->actingAs($parent)
            ->post("/parent/bookings/{$unvalidProfile->id}", [
                'student_id' => $child->id,
                'subject' => 'Mathématiques',
            ])
            ->assertStatus(404);
    }

    public function test_parent_can_book_tutor_via_direct_tutors_book_route_with_message_and_preferences(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $child = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Kouamé',
            'last_name' => 'Yao',
            'grade_level' => '3ème',
        ]);

        $tutorUser = User::factory()->create(['role' => 'tutor', 'name' => 'Professeur Koffi']);
        $tutorProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
            'tarif' => 55000,
        ]);

        // GET /parent/tutors/{tutor}/book
        $getResponse = $this->actingAs($parent)->get("/parent/tutors/{$tutorProfile->id}/book");
        $getResponse->assertStatus(200);
        $getResponse->assertSee('Demande de cours avec Professeur Koffi');
        $getResponse->assertSee('55 000 FCFA');

        // POST /parent/tutors/{tutor}/book
        $postResponse = $this->actingAs($parent)->post("/parent/tutors/{$tutorProfile->id}/book", [
            'student_id' => $child->id,
            'subject' => 'Mathématiques',
            'message' => 'Préparation intensive pour le BEPC blanc.',
            'schedule_preferences' => 'Mercredi après-midi 14h-16h et Samedi 10h-12h',
        ]);

        $postResponse->assertRedirect(route('parent.dashboard'));
        $postResponse->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', [
            'user_id' => $parent->id,
            'parent_id' => $parent->id,
            'student_id' => $child->id,
            'teacher_profile_id' => $tutorProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => 55000,
            'status' => 'pending',
            'message' => 'Préparation intensive pour le BEPC blanc.',
            'schedule_preferences' => 'Mercredi après-midi 14h-16h et Samedi 10h-12h',
        ]);
    }
}
