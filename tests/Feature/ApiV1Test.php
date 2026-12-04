<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_returns_subjects_and_validated_tutors(): void
    {
        $subject = Subject::create(['nom' => 'Mathématiques', 'description' => 'Maths']);
        $tutorUser = User::factory()->create(['role' => 'repetiteur', 'name' => 'Prof Kouamé']);
        $profile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
            'commune' => 'Cocody',
            'tarif' => 65000,
            'experience' => 4,
            'niveaux' => ['Lycée'],
            'bio' => 'Professeur expérimenté.',
        ]);
        $profile->subjects()->attach($subject->id);

        $this->getJson('/api/v1/subjects')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonFragment(['nom' => 'Mathématiques']);

        $this->getJson('/api/v1/tutors?commune=Cocody')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('meta.total', 1)
            ->assertJsonFragment(['commune' => 'Cocody']);
    }

    public function test_user_can_register_login_access_dashboard_and_create_booking(): void
    {
        $registerRes = $this->postJson('/api/v1/auth/register', [
            'name' => 'Parent Test',
            'email' => 'parent-v2@aged.ci',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'parent',
        ]);

        $registerRes->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.role', 'parent');

        $token = $registerRes->json('token');

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'parent-v2@aged.ci');

        $this->withToken($token)
            ->getJson('/api/v1/dashboard')
            ->assertOk()
            ->assertJsonPath('role', 'parent');

        $tutorUser = User::factory()->create([
            'role' => 'repetiteur',
            'password' => Hash::make('password'),
        ]);
        $tutor = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => true,
            'commune' => 'Marcory',
            'tarif' => 50000,
            'experience' => 3,
            'niveaux' => ['Collège'],
        ]);

        $this->withToken($token)
            ->postJson('/api/v1/bookings', [
                'teacher_profile_id' => $tutor->id,
                'frequence' => '2 séances / semaine',
            ])
            ->assertCreated()
            ->assertJsonPath('success', true);
    }
}
