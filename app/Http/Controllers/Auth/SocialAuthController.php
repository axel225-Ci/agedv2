<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ParentProfile;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class SocialAuthController extends Controller
{
    /**
     * Redirige l'utilisateur vers la page d'authentification Google.
     */
    public function redirect(): RedirectResponse
    {
        session(['oauth_intended_role' => request('role', 'parent')]);

        return Socialite::driver('google')->redirect();
    }

    /**
     * Gère le retour d'authentification Google (Callback).
     */
    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            Log::error('Erreur lors de la connexion Google OAuth: ' . $e->getMessage());

            return redirect()->route('login')->withErrors([
                'email' => 'Impossible de se connecter avec Google. Veuillez réessayer ou utiliser votre email.',
            ]);
        }

        // Recherche d'un utilisateur existant avec ce google_id ou cette adresse email
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            // Associer google_id si non renseigné
            if (! $user->google_id) {
                $user->update([
                    'google_id' => $googleUser->getId(),
                ]);
            }
        } else {
            // Récupérer le rôle depuis la session (défaut : 'parent')
            $intendedRole = session('oauth_intended_role', 'parent');
            $role = in_array($intendedRole, ['tuteur', 'tutor', 'repetiteur'], true) ? 'tutor' : 'parent';

            // Création d'un nouvel utilisateur et de son profil associé
            DB::transaction(function () use ($googleUser, $role, &$user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?? $googleUser->getNickname() ?? 'Utilisateur Google',
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => bcrypt(Str::random(32)),
                    'role' => $role,
                    'email_verified_at' => now(),
                ]);

                if ($role === 'tutor') {
                    TeacherProfile::create([
                        'user_id' => $user->id,
                    ]);
                } else {
                    ParentProfile::create([
                        'user_id' => $user->id,
                    ]);
                }
            });

            // Nettoyage de la variable de session
            session()->forget('oauth_intended_role');
        }

        Auth::login($user, true);

        return redirect()->intended($user->dashboardRoute());
    }
}
