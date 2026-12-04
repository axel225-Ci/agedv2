<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\TeacherProfile;
use App\Models\User;
use App\Notifications\TutorApprovedNotification;
use App\Notifications\TutorRejectedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_cleanly_with_empty_state_when_no_pending_tutors(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin Test',
            'email' => 'admin@aged.ci',
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee("Vue d'ensemble", false);
        $response->assertSee('Familles Inscrites');
        $response->assertSee('Répétiteurs Actifs');
        $response->assertSee('En attente');
        // Ensure fictitious hours count is absent
        $response->assertDontSee('142h');
        $response->assertDontSee('Heures de cours');
        // Ensure clean Empty State is displayed
        $response->assertSee('Aucune candidature en attente.');
        $response->assertSee('Tous les dossiers ont été traités.');
    }

    public function test_admin_dashboard_shows_real_submitted_pending_tutors(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $tutorUser = User::factory()->create([
            'name' => 'Kouakou Affoué',
            'email' => 'kouakou.affoue@test.ci',
            'role' => 'tutor',
        ]);

        $subject = Subject::create([
            'nom' => 'Physique-Chimie',
            'description' => 'Sciences physiques',
        ]);

        $teacherProfile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => false,
            'submitted_at' => now(),
            'commune' => 'Cocody',
            'niveaux' => ['Lycée'],
            'tarif' => 6000,
        ]);
        $teacherProfile->subjects()->attach($subject->id);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Kouakou Affoué');
        $response->assertSee('kouakou.affoue@test.ci');
        $response->assertSee('Physique-Chimie');
        $response->assertSee('Cocody');
        $response->assertDontSee('Aucune candidature en attente.');
    }

    public function test_admin_tutors_index_filters_and_clean_ui(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $tutorActiveUser = User::factory()->create([
            'name' => 'Kouadio Jean',
            'email' => 'jean@aged.ci',
            'role' => 'tutor',
        ]);
        $activeProfile = TeacherProfile::create([
            'user_id' => $tutorActiveUser->id,
            'validation' => true,
            'submitted_at' => now()->subDays(5),
            'commune' => 'Cocody',
            'tarif' => 5000,
        ]);

        $tutorPendingUser = User::factory()->create([
            'name' => 'Aya Sophie',
            'email' => 'sophie@aged.ci',
            'role' => 'tutor',
        ]);
        $pendingProfile = TeacherProfile::create([
            'user_id' => $tutorPendingUser->id,
            'validation' => false,
            'submitted_at' => now()->subDay(),
            'commune' => 'Yopougon',
            'tarif' => 4500,
        ]);

        // 1. Liste complète sans fausses données
        $response = $this->actingAs($admin)->get('/admin/tutors');
        $response->assertStatus(200);
        $response->assertSee('Kouadio Jean');
        $response->assertSee('Aya Sophie');
        $response->assertDontSee('ÉVALUATION');
        $response->assertDontSee('Évaluation');

        // 2. Filtre status=active
        $responseActive = $this->actingAs($admin)->get('/admin/tutors?status=active');
        $responseActive->assertStatus(200);
        $responseActive->assertSee('Kouadio Jean');
        $responseActive->assertDontSee('Aya Sophie');

        // 3. Filtre status=pending
        $responsePending = $this->actingAs($admin)->get('/admin/tutors?status=pending');
        $responsePending->assertStatus(200);
        $responsePending->assertSee('Aya Sophie');
        $responsePending->assertDontSee('Kouadio Jean');

        // 4. Filtre status=draft
        $responseDraft = $this->actingAs($admin)->get('/admin/tutors?status=draft');
        $responseDraft->assertStatus(200);

        // 5. Validation Rejection: status invalide
        $responseInvalidStatus = $this->actingAs($admin)->get('/admin/tutors?status=malicious_status');
        $responseInvalidStatus->assertSessionHasErrors(['status']);

        // 6. Validation Rejection: search > 255 caractères
        $responseLongSearch = $this->actingAs($admin)->get('/admin/tutors?search=' . str_repeat('a', 256));
        $responseLongSearch->assertSessionHasErrors(['search']);

        // 7. Recherche par nom
        $responseSearch = $this->actingAs($admin)->get('/admin/tutors?search=Sophie');
        $responseSearch->assertStatus(200);
        $responseSearch->assertSee('Aya Sophie');
        $responseSearch->assertDontSee('Kouadio Jean');

        // 8. Recherche par commune
        $responseCommune = $this->actingAs($admin)->get('/admin/tutors?search=Cocody');
        $responseCommune->assertStatus(200);
        $responseCommune->assertSee('Kouadio Jean');
        $responseCommune->assertDontSee('Aya Sophie');
    }

    public function test_admin_can_view_and_approve_tutor_dossier(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $tutorUser = User::factory()->create([
            'name' => 'Marc Nguessan',
            'email' => 'marc@aged.ci',
            'role' => 'tutor',
        ]);
        $profile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => false,
            'submitted_at' => now(),
            'commune' => 'Plateau',
            'tarif' => 7000,
        ]);

        // Affichage du dossier
        $responseShow = $this->actingAs($admin)->get("/admin/tutors/{$profile->id}");
        $responseShow->assertStatus(200);
        $responseShow->assertSee('Marc Nguessan');
        $responseShow->assertSee('Plateau');

        // Approbation du profil
        $responseApprove = $this->actingAs($admin)->post("/admin/tutors/{$profile->id}/approve");
        $responseApprove->assertRedirect(route('admin.dashboard'));
        $responseApprove->assertSessionHas('success');

        $this->assertTrue($profile->fresh()->validation);

        // Vérification de l'envoi de la notification au tuteur
        Notification::assertSentTo($tutorUser, TutorApprovedNotification::class);
    }

    public function test_admin_can_reject_tutor_dossier_and_unsubmit_to_draft(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => 'admin']);
        $tutorUser = User::factory()->create([
            'name' => 'Kone Bakary',
            'email' => 'bakary@aged.ci',
            'role' => 'tutor',
        ]);
        $profile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => false,
            'submitted_at' => now(),
            'commune' => 'Treichville',
            'tarif' => 50000,
        ]);

        // Rejet du dossier
        $responseReject = $this->actingAs($admin)->post("/admin/tutors/{$profile->id}/reject");
        $responseReject->assertRedirect(route('admin.tutors'));
        $responseReject->assertSessionHas('warning');

        $fresh = $profile->fresh();
        $this->assertFalse($fresh->validation);
        $this->assertNull($fresh->submitted_at);
        $this->assertNotNull($fresh); // Le tuteur n'a pas été supprimé

        // Vérification de l'envoi de la notification de rejet pour correction
        Notification::assertSentTo($tutorUser, TutorRejectedNotification::class);
    }

    public function test_admin_can_securely_access_kyc_documents(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'admin']);
        $tutorUser = User::factory()->create(['role' => 'tutor']);

        $cniFile = UploadedFile::fake()->create('cni.pdf', 100, 'application/pdf');
        $cniPath = Storage::disk('local')->putFile('tutors/documents', $cniFile);

        $diplomaFile = UploadedFile::fake()->create('diplome.png', 100, 'image/png');
        $diplomaPath = Storage::disk('local')->putFile('tutors/documents', $diplomaFile);

        $profile = TeacherProfile::create([
            'user_id' => $tutorUser->id,
            'validation' => false,
            'submitted_at' => now(),
            'id_card_path' => $cniPath,
            'diploma_path' => $diplomaPath,
        ]);

        // 1. Accès sécurisé par ID et type
        $responseCni = $this->actingAs($admin)->get("/admin/tutors/{$profile->id}/documents/id_card");
        $responseCni->assertStatus(200);

        $responseDiploma = $this->actingAs($admin)->get("/admin/tutors/{$profile->id}/documents/diploma");
        $responseDiploma->assertStatus(200);

        // 2. Accès sécurisé par type et nom de fichier
        $filename = basename($cniPath);
        $responseByFilename = $this->actingAs($admin)->get("/admin/tutors/documents/id_card/{$filename}");
        $responseByFilename->assertStatus(200);

        // 3. Document inexistant -> 404
        $responseMissing = $this->actingAs($admin)->get("/admin/tutors/{$profile->id}/documents/cv");
        $responseMissing->assertStatus(404);

        // 4. Type invalide -> 404
        $responseInvalid = $this->actingAs($admin)->get("/admin/tutors/{$profile->id}/documents/malicious_type");
        $responseInvalid->assertStatus(404);
    }

    public function test_non_admin_cannot_access_kyc_documents(): void
    {
        Storage::fake('local');

        $parent = User::factory()->create(['role' => 'parent']);
        $tutor = User::factory()->create(['role' => 'tutor']);

        $cniFile = UploadedFile::fake()->create('cni.pdf', 100, 'application/pdf');
        $cniPath = Storage::disk('local')->putFile('tutors/documents', $cniFile);

        $profile = TeacherProfile::create([
            'user_id' => $tutor->id,
            'validation' => false,
            'id_card_path' => $cniPath,
        ]);

        // 1. Un invité sans session est redirigé vers le login
        $responseGuest = $this->get("/admin/tutors/{$profile->id}/documents/id_card");
        $responseGuest->assertRedirect(route('login'));

        // 2. Un parent reçoit 403 Forbidden
        $responseParent = $this->actingAs($parent)->get("/admin/tutors/{$profile->id}/documents/id_card");
        $responseParent->assertStatus(403);

        // 3. Un tuteur reçoit 403 Forbidden
        $responseTutor = $this->actingAs($tutor)->get("/admin/tutors/{$profile->id}/documents/id_card");
        $responseTutor->assertStatus(403);
    }

    public function test_admin_payroll_renders_clean_empty_state_without_fake_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/payroll');

        $response->assertStatus(200);
        $response->assertSee('Comptabilité');
        $response->assertSee('Paie Mensuelle');
        $response->assertSee('0 <span class="text-xs font-semibold">FCFA</span>', false);
        $response->assertSee('Aucun décaissement en attente');
        $response->assertDontSee('108 heures');
        $response->assertDontSee('428 400');
    }

    public function test_admin_settings_renders_locked_readonly_state_with_monthly_tarifs(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/settings');

        $response->assertStatus(200);
        $response->assertSee('Paramètres du système');
        $response->assertSee('Enregistrer les modifications');
        $response->assertSee('Tarif Mensuel de base (FCFA)');
        $response->assertSee('Tarif Mensuel Minimum Garanti (FCFA)');
        $response->assertSee('Prélevé automatiquement sur chaque forfait mensuel payé');
        $response->assertDontSee('Tarif Horaire');
        $response->assertDontSee('chaque heure de cours dispensée');
    }

    public function test_admin_families_renders_clean_empty_state_without_fake_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get('/admin/families');

        $response->assertStatus(200);
        $response->assertSee('Familles');
        $response->assertSee('Forfaits Actifs');
        $response->assertSee('Aucune famille inscrite pour le moment.', false);
        $response->assertDontSee('Heures Totales');
        $response->assertDontSee('M. & Mme Kouamé', false);
    }
}
