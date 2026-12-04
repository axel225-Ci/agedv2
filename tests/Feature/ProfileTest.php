<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed_for_parent_with_parent_layout(): void
    {
        $user = User::factory()->create([
            'role' => 'parent',
            'name' => 'Parent User',
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
        $response->assertSee('Photo de profil');
        $response->assertSee('Informations du profil');
        $response->assertSee('Modifier le mot de passe');
        $response->assertSee('Supprimer le compte');
        $response->assertSee('Espace Famille');
    }

    public function test_profile_page_is_displayed_for_admin_with_admin_layout(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'Admin User',
        ]);

        $response = $this
            ->actingAs($admin)
            ->get('/profile');

        $response->assertOk();
        $response->assertSee('Admin Portal');
        $response->assertSee('Mon Profil');
        $response->assertSee('Photo de profil');
    }

    public function test_profile_page_is_displayed_for_tutor_with_tutor_layout(): void
    {
        $tutor = User::factory()->create([
            'role' => 'tutor',
            'name' => 'Tuteur User',
        ]);

        $response = $this
            ->actingAs($tutor)
            ->get('/profile');

        $response->assertOk();
        $response->assertSee('Photo de profil');
        $response->assertSee('Mon Profil &amp; Paramètres', false);
    }

    public function test_user_can_upload_and_update_avatar(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $file = UploadedFile::fake()->create('avatar.jpg', 300, 'image/jpeg');

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $file,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertNotNull($user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);
    }

    public function test_user_uploading_new_avatar_replaces_old_avatar(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        // 1er upload
        $file1 = UploadedFile::fake()->create('avatar1.jpg', 300, 'image/jpeg');
        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $file1,
        ]);
        $oldPath = $user->fresh()->avatar_path;
        Storage::disk('public')->assertExists($oldPath);

        // 2ème upload
        $file2 = UploadedFile::fake()->create('avatar2.png', 400, 'image/png');
        $this->actingAs($user)->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $file2,
        ]);

        $newPath = $user->fresh()->avatar_path;
        $this->assertNotEquals($oldPath, $newPath);
        Storage::disk('public')->assertExists($newPath);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_avatar_must_be_an_image(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $file = UploadedFile::fake()->create('document.pdf', 300, 'application/pdf');

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'avatar' => $file,
            ]);

        $response->assertSessionHasErrors('avatar');
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }
}
