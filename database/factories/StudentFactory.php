<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'parent']),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'grade_level' => fake()->randomElement(['6ème', '5ème', '4ème', '3ème', 'Seconde', 'Première D', 'Terminale C']),
            'academic_difficulties' => fake()->sentence(),
        ];
    }
}
