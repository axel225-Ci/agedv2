<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Student;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parent_id' => User::factory()->state(['role' => 'parent']),
            'student_id' => Student::factory(),
            'teacher_profile_id' => TeacherProfile::factory(),
            'subject' => fake()->randomElement(['Mathématiques', 'Physique-Chimie', 'Français', 'Anglais', 'SVT']),
            'monthly_rate' => fake()->randomElement([40000, 50000, 60000, 75000]),
            'status' => 'pending',
            'schedule_details' => 'Mercredi 14h-16h et Samedi 10h-12h',
        ];
    }
}
