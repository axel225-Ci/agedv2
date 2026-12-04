<?php

namespace Database\Factories;

use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TeacherProfile>
 */
class TeacherProfileFactory extends Factory
{
    protected $model = TeacherProfile::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    /**
     * Centres GPS approximatifs des communes d'Abidjan.
     */
    private const COMMUNE_COORDS = [
        'Cocody'      => ['lat' => 5.3490, 'lng' => -3.9810],
        'Plateau'     => ['lat' => 5.3200, 'lng' => -4.0170],
        'Yopougon'    => ['lat' => 5.3380, 'lng' => -4.0730],
        'Marcory'     => ['lat' => 5.3030, 'lng' => -3.9920],
        'Riviera'     => ['lat' => 5.3660, 'lng' => -3.9600],
        'Abobo'       => ['lat' => 5.4180, 'lng' => -4.0200],
        'Koumassi'    => ['lat' => 5.2960, 'lng' => -3.9580],
        'Port-Bouët'  => ['lat' => 5.2560, 'lng' => -3.9260],
        'Treichville' => ['lat' => 5.3060, 'lng' => -4.0100],
        'Adjamé'      => ['lat' => 5.3560, 'lng' => -4.0280],
        'Attécoubé'   => ['lat' => 5.3380, 'lng' => -4.0420],
        'Bingerville' => ['lat' => 5.3570, 'lng' => -3.8870],
        'Songon'      => ['lat' => 5.3210, 'lng' => -4.1740],
    ];

    public function definition(): array
    {
        $commune = fake()->randomElement(array_keys(self::COMMUNE_COORDS));
        $coords = self::COMMUNE_COORDS[$commune];

        // Dispersion aléatoire de ±0.02° (~2 km) autour du centre de la commune
        $latitude = $coords['lat'] + fake()->randomFloat(6, -0.02, 0.02);
        $longitude = $coords['lng'] + fake()->randomFloat(6, -0.02, 0.02);

        return [
            'user_id' => User::factory()->state(['role' => 'tutor']),
            'bio' => fake()->paragraph(),
            'experience' => fake()->numberBetween(1, 10),
            'tarif' => fake()->randomElement([40000, 50000, 60000, 75000]),
            'validation' => true,
            'commune' => $commune,
            'latitude' => round($latitude, 8),
            'longitude' => round($longitude, 8),
            'niveaux' => ['Collège', 'Lycée'],
            'submitted_at' => now(),
        ];
    }
}
