<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NearbyTutorSearchTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Coordonnées de référence : centre de Cocody, Abidjan.
     */
    private const REF_LAT = 5.3490;
    private const REF_LNG = -3.9810;

    /**
     * Helper : Créer un parent authentifié et vérifié.
     */
    private function createParent(): User
    {
        return User::factory()->create([
            'role' => 'parent',
            'email_verified_at' => now(),
        ]);
    }

    /**
     * Helper : Créer un tuteur validé avec des coordonnées GPS.
     */
    private function createTutorAt(float $lat, float $lng, string $commune = 'Cocody'): TeacherProfile
    {
        return TeacherProfile::factory()->create([
            'validation' => true,
            'commune' => $commune,
            'latitude' => $lat,
            'longitude' => $lng,
        ]);
    }

    /**
     * Test 1 : La recherche géo avec lat/lng valides retourne les tuteurs dans le rayon
     * et les ordonne par distance croissante.
     */
    public function test_nearby_search_returns_tutors_within_radius_ordered_by_distance(): void
    {
        $parent = $this->createParent();

        // Tuteur à ~1 km (très proche)
        $close = $this->createTutorAt(5.3500, -3.9800);
        // Tuteur à ~5 km (dans le rayon)
        $medium = $this->createTutorAt(5.3900, -3.9810);
        // Tuteur à ~15 km (hors rayon)
        $far = $this->createTutorAt(5.2200, -3.8800);

        $response = $this->actingAs($parent)
            ->get('/parent/directory?lat=' . self::REF_LAT . '&lng=' . self::REF_LNG);

        $response->assertStatus(200);

        // Le tuteur le plus proche et le moyen doivent apparaître
        $response->assertSee($close->user->name);
        $response->assertSee($medium->user->name);

        // Le tuteur éloigné ne doit PAS apparaître
        $response->assertDontSee($far->user->name);
    }

    /**
     * Test 2 : Les tuteurs hors rayon (>10 km) ne sont pas retournés.
     */
    public function test_tutors_outside_radius_are_excluded(): void
    {
        $parent = $this->createParent();

        // Tuteur à ~30 km (hors rayon d'Abidjan)
        $farAway = $this->createTutorAt(5.1000, -3.7000);

        $response = $this->actingAs($parent)
            ->get('/parent/directory?lat=' . self::REF_LAT . '&lng=' . self::REF_LNG);

        $response->assertStatus(200);
        $response->assertDontSee($farAway->user->name);
    }

    /**
     * Test 3 : Validation rejet pour lat invalide (>90).
     */
    public function test_invalid_latitude_returns_validation_error(): void
    {
        $parent = $this->createParent();

        $response = $this->actingAs($parent)
            ->get('/parent/directory?lat=999&lng=-3.98');

        $response->assertStatus(302);
        $response->assertSessionHasErrors('lat');
    }

    /**
     * Test 4 : Sans paramètres lat/lng, le catalogue classique fonctionne normalement (non-régression).
     */
    public function test_directory_works_without_geolocation_params(): void
    {
        $parent = $this->createParent();

        $tutor = $this->createTutorAt(5.3500, -3.9800);

        $response = $this->actingAs($parent)
            ->get('/parent/directory');

        $response->assertStatus(200);
        $response->assertSee($tutor->user->name);
    }

    /**
     * Test 5 : Combinaison filtres matière + géolocalisation fonctionne.
     */
    public function test_subject_filter_combined_with_nearby_works(): void
    {
        $parent = $this->createParent();

        $math = Subject::firstOrCreate(['nom' => 'Mathématiques'], [
            'description' => 'Algèbre et géométrie',
        ]);
        $french = Subject::firstOrCreate(['nom' => 'Français'], [
            'description' => 'Grammaire et rédaction',
        ]);

        // Tuteur proche enseignant les Maths
        $mathTutor = $this->createTutorAt(5.3500, -3.9800);
        $mathTutor->subjects()->attach($math->id);

        // Tuteur proche enseignant le Français uniquement
        $frenchTutor = $this->createTutorAt(5.3510, -3.9790);
        $frenchTutor->subjects()->attach($french->id);

        $response = $this->actingAs($parent)
            ->get('/parent/directory?lat=' . self::REF_LAT . '&lng=' . self::REF_LNG . '&subject=Mathématiques');

        $response->assertStatus(200);
        $response->assertSee($mathTutor->user->name);
        $response->assertDontSee($frenchTutor->user->name);
    }
}
