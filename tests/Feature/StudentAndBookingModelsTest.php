<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAndBookingModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_model_creation_and_relations(): void
    {
        $parent = User::factory()->create(['role' => 'parent', 'name' => 'M. Koffi']);

        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Jean-Luc',
            'last_name' => 'Koffi',
            'grade_level' => 'Terminale C',
            'academic_difficulties' => 'Difficultés en géométrie dans l\'espace et probabilités',
        ]);

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'user_id' => $parent->id,
            'first_name' => 'Jean-Luc',
            'last_name' => 'Koffi',
            'grade_level' => 'Terminale C',
        ]);

        // Relation parent (User)
        $this->assertInstanceOf(User::class, $student->parent);
        $this->assertEquals($parent->id, $student->parent->id);

        // Relation inverse User -> students
        $this->assertCount(1, $parent->fresh()->students);
        $this->assertEquals('Jean-Luc Koffi', $student->full_name);
    }

    public function test_booking_model_creation_and_relations(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $teacherProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
            'submitted_at' => now(),
            'tarif' => 60000,
        ]);

        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Amina',
            'last_name' => 'Diallo',
            'grade_level' => '3ème',
            'academic_difficulties' => 'Remise à niveau en Mathématiques',
        ]);

        $booking = Booking::create([
            'user_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => 60000,
            'status' => 'pending',
            'message' => 'Besoin d\'un accompagnement personnalisé pour préparer le BEPC.',
            'schedule_preferences' => 'Mercredi après-midi et Samedi matin',
            'schedule_details' => 'Mercredi 14h-16h et Samedi 10h-12h',
        ]);

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'user_id' => $parent->id,
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Mathématiques',
            'monthly_rate' => 60000,
            'status' => 'pending',
            'message' => 'Besoin d\'un accompagnement personnalisé pour préparer le BEPC.',
            'schedule_preferences' => 'Mercredi après-midi et Samedi matin',
            'schedule_details' => 'Mercredi 14h-16h et Samedi 10h-12h',
        ]);

        // Relations directes
        $this->assertEquals($parent->id, $booking->user->id);
        $this->assertEquals($parent->id, $booking->parent->id);
        $this->assertEquals($student->id, $booking->student->id);
        $this->assertEquals($teacherProfile->id, $booking->teacher->id);
        $this->assertEquals($teacherProfile->id, $booking->teacherProfile->id);

        // Relations inverses
        $this->assertCount(1, $parent->fresh()->bookings);
        $this->assertCount(1, $parent->fresh()->parentBookings);
        $this->assertCount(1, $student->fresh()->bookings);
        $this->assertCount(1, $teacherProfile->fresh()->bookings);
    }

    public function test_booking_status_helpers(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $tutorUser = User::factory()->create(['role' => 'tutor']);
        $teacherProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
        ]);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Marc',
            'last_name' => 'Konan',
            'grade_level' => '1ère D',
        ]);

        $booking = Booking::create([
            'parent_id' => $parent->id,
            'student_id' => $student->id,
            'teacher_profile_id' => $teacherProfile->id,
            'subject' => 'Physique-Chimie',
            'monthly_rate' => 50000,
            'status' => 'pending',
        ]);

        $this->assertTrue($booking->isPending());
        $this->assertFalse($booking->isAccepted());

        $booking->update(['status' => 'accepted']);
        $this->assertTrue($booking->isAccepted());

        $booking->update(['status' => 'paid']);
        $this->assertTrue($booking->isPaid());

        $booking->update(['status' => 'active']);
        $this->assertTrue($booking->isActive());

        $booking->update(['status' => 'completed']);
        $this->assertTrue($booking->isCompleted());

        $booking->update(['status' => 'cancelled']);
        $this->assertTrue($booking->isCancelled());
    }

    public function test_cascade_delete_on_parent_and_student(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $student = Student::create([
            'user_id' => $parent->id,
            'first_name' => 'Élève',
            'last_name' => 'Test',
            'grade_level' => '6ème',
        ]);

        $this->assertDatabaseHas('students', ['id' => $student->id]);

        $parent->delete();

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
