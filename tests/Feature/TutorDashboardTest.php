<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TutorDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        // Seed basic subjects
        Subject::firstOrCreate(['nom' => 'Mathématiques'], ['description' => 'Algèbre et géométrie']);
        Subject::firstOrCreate(['nom' => 'Physique-Chimie'], ['description' => 'Sciences physiques']);
        Subject::firstOrCreate(['nom' => 'Français'], ['description' => 'Lettres et grammaire']);
        Subject::firstOrCreate(['nom' => 'Anglais'], ['description' => 'Langue anglaise']);
        Subject::firstOrCreate(['nom' => 'Philosophie'], ['description' => 'Philosophie']);
        Subject::firstOrCreate(['nom' => 'SVT'], ['description' => 'Sciences naturelles']);
    }

    /**
     * TEST 1 : Un utilisateur non connecté ne peut pas accéder au dashboard tuteur.
     */
    public function test_guest_cannot_access_tutor_dashboard(): void
    {
        $response = $this->get('/tutor/dashboard');
        $response->assertRedirect('/login');
    }

    /**
     * TEST 2 : Un parent ne peut pas accéder au dashboard tuteur.
     */
    public function test_parent_cannot_access_tutor_dashboard(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);

        $response = $this->actingAs($parent)->get('/tutor/dashboard');
        $response->assertStatus(403);
    }

    /**
     * TEST 3 : Un tuteur dont le dossier n'est pas soumis voit le formulaire complet et les champs d'upload.
     */
    public function test_tutor_sees_submission_form_and_file_inputs_when_unsubmitted(): void
    {
        $tutor = User::factory()->create(['role' => 'tutor']);
        $profile = TeacherProfile::create([
            'user_id' => $tutor->id,
            'validation' => false,
            'tarif' => 5000,
            'commune' => 'Cocody',
            'niveaux' => ['Collège', 'Lycée'],
        ]);

        $response = $this->actingAs($tutor)->get('/tutor/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Espace Tuteur');
        $response->assertSee('Dépôt de Candidature et Pièces Justificatives');
        $response->assertSee('Documents Justificatifs');
        $response->assertSee('Pièce d\'Identité (CNI / Passeport)', false);
        $response->assertSee('Diplôme le plus élevé');
        $response->assertSee('Mathématiques');
        $response->assertSee('Cocody');
    }

    /**
     * TEST 4 : Un tuteur validé voit la bannière "Profil Validé" et les onglets déverrouillés.
     */
    public function test_validated_tutor_sees_validated_banner_and_unlocked_nav(): void
    {
        $tutor = User::factory()->create(['role' => 'tutor']);
        TeacherProfile::create([
            'user_id' => $tutor->id,
            'validation' => true,
            'tarif' => 7000,
            'commune' => 'Marcory',
        ]);

        $response = $this->actingAs($tutor)->get('/tutor/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Profil Validé et Actif');
        $response->assertSee('Profil Validé');
        $response->assertSee('Mes Élèves');
        $response->assertSee('Pointage des Cours');
        $response->assertSee('Rémunération');
    }

    /**
     * TEST 5 : Soumission du dossier tuteur avec upload de documents (CNI, Diplôme, Avatar, CV).
     */
    public function test_tutor_can_submit_profile_with_documents_successfully(): void
    {
        $tutor = User::factory()->create(['role' => 'tutor']);
        $math = Subject::firstOrCreate(['nom' => 'Mathématiques'], ['description' => 'Algèbre']);
        $physique = Subject::firstOrCreate(['nom' => 'Physique-Chimie'], ['description' => 'Sciences']);

        $avatarFile = UploadedFile::fake()->create('avatar.jpg', 200, 'image/jpeg');
        $idCardFile = UploadedFile::fake()->create('cni.pdf', 300, 'application/pdf');
        $diplomaFile = UploadedFile::fake()->create('diploma.pdf', 500, 'application/pdf');
        $cvFile = UploadedFile::fake()->create('cv.pdf', 400, 'application/pdf');

        $response = $this->actingAs($tutor)->post('/tutor/profile', [
            'subjects' => [$math->id, $physique->id],
            'niveaux' => ['Collège', 'Lycée'],
            'commune' => 'Cocody',
            'quartier' => 'Angré 8ème Tranche',
            'tarif' => 60000,
            'experience' => 4,
            'bio' => 'Professeur passionné avec 4 ans d\'expérience dans les lycées d\'Abidjan.',
            'avatar' => $avatarFile,
            'id_card' => $idCardFile,
            'diploma' => $diplomaFile,
            'cv' => $cvFile,
        ]);

        $response->assertRedirect(route('tutor.dashboard'));
        $response->assertSessionHas('status');

        $profile = TeacherProfile::where('user_id', $tutor->id)->first();
        $this->assertNotNull($profile);
        $this->assertEquals('Cocody', $profile->commune);
        $this->assertEquals(60000, (int)$profile->tarif);
        $this->assertNotNull($profile->submitted_at);
        $this->assertNotNull($profile->avatar_path);
        $this->assertNotNull($profile->id_card_path);
        $this->assertNotNull($profile->diploma_path);
        $this->assertNotNull($profile->cv_path);

        Storage::disk('public')->assertExists($profile->avatar_path);
        Storage::disk('local')->assertExists($profile->id_card_path);
        Storage::disk('local')->assertExists($profile->diploma_path);
        Storage::disk('local')->assertExists($profile->cv_path);
    }

    /**
     * TEST 6 : Quand le dossier est soumis et validation == false, la vue "Salle d'attente" est affichée.
     */
    public function test_submitted_tutor_sees_waiting_room_and_locked_form(): void
    {
        $tutor = User::factory()->create(['role' => 'tutor']);
        $profile = TeacherProfile::create([
            'user_id' => $tutor->id,
            'validation' => false,
            'submitted_at' => now(),
            'id_card_path' => 'tutors/documents/fake_cni.pdf',
            'diploma_path' => 'tutors/documents/fake_diploma.pdf',
            'commune' => 'Yopougon',
            'tarif' => 50000,
            'niveaux' => ['Collège'],
        ]);

        $response = $this->actingAs($tutor)->get('/tutor/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dossier de candidature en cours d\'examen', false);
        $response->assertSee('En attente de validation');
        $response->assertSee('Dossier Verrouillé');
        $response->assertSee('Récapitulatif de vos informations transmises');
        $response->assertDontSee('Soumettre mon dossier de candidature');
    }

    /**
     * TEST 7 : Un tuteur en salle d'attente ne peut pas renvoyer le formulaire pour écraser son dossier.
     */
    public function test_submitted_tutor_cannot_re_submit_profile(): void
    {
        $tutor = User::factory()->create(['role' => 'tutor']);
        $profile = TeacherProfile::create([
            'user_id' => $tutor->id,
            'validation' => false,
            'submitted_at' => now(),
            'id_card_path' => 'tutors/documents/fake_cni.pdf',
            'diploma_path' => 'tutors/documents/fake_diploma.pdf',
            'commune' => 'Yopougon',
            'tarif' => 50000,
        ]);

        $math = Subject::firstOrCreate(['nom' => 'Mathématiques'], ['description' => 'Algèbre']);

        $response = $this->actingAs($tutor)->post('/tutor/profile', [
            'subjects' => [$math->id],
            'niveaux' => ['Collège'],
            'commune' => 'Cocody',
            'tarif' => 80000,
        ]);

        $response->assertRedirect(route('tutor.dashboard'));
        $response->assertSessionHas('status');

        // Les données restent celles d'origine (Yopougon, 50000)
        $profile->refresh();
        $this->assertEquals('Yopougon', $profile->commune);
        $this->assertEquals(50000, (int)$profile->tarif);
    }

    /**
     * TEST 8 : Validation des pièces justificatives obligatoires lors de la première soumission.
     */
    public function test_missing_documents_trigger_validation_errors(): void
    {
        $tutor = User::factory()->create(['role' => 'tutor']);
        $math = Subject::firstOrCreate(['nom' => 'Mathématiques'], ['description' => 'Algèbre']);

        $response = $this->actingAs($tutor)->post('/tutor/profile', [
            'subjects' => [$math->id],
            'niveaux' => ['Lycée'],
            'commune' => 'Cocody',
            'tarif' => 50000,
            // id_card et diploma absents
        ]);

        $response->assertSessionHasErrors(['id_card', 'diploma']);
    }

    /**
     * TEST 9 : Validation des types de fichiers et limites de taille.
     */
    public function test_invalid_file_type_or_oversized_file_triggers_validation_error(): void
    {
        $tutor = User::factory()->create(['role' => 'tutor']);
        $math = Subject::firstOrCreate(['nom' => 'Mathématiques'], ['description' => 'Algèbre']);

        $invalidFile = UploadedFile::fake()->create('malicious.exe', 500, 'application/x-msdownload');
        $oversizedFile = UploadedFile::fake()->create('huge.pdf', 3000, 'application/pdf'); // > 2048 KB

        $response = $this->actingAs($tutor)->post('/tutor/profile', [
            'subjects' => [$math->id],
            'niveaux' => ['Lycée'],
            'commune' => 'Cocody',
            'tarif' => 50000,
            'id_card' => $invalidFile,
            'diploma' => $oversizedFile,
        ]);

        $response->assertSessionHasErrors(['id_card', 'diploma']);
    }

    /**
     * TEST 10 : Un parent ne peut pas soumettre le formulaire de profil tuteur.
     */
    public function test_parent_cannot_submit_tutor_profile(): void
    {
        $parent = User::factory()->create(['role' => 'parent']);
        $math = Subject::firstOrCreate(['nom' => 'Mathématiques'], ['description' => 'Algèbre']);

        $response = $this->actingAs($parent)->post('/tutor/profile', [
            'subjects' => [$math->id],
            'niveaux' => ['Lycée'],
            'commune' => 'Cocody',
            'tarif' => 50000,
        ]);

        $response->assertStatus(403);
    }
}
