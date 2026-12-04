<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ParentProfile;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'string', Rule::in(['parent', 'repetiteur', 'tutor'])],
        ]);

        $user = null;

        // Transaction PostgreSQL : Création de l'utilisateur ET de son profil métier
        DB::transaction(function () use ($validated, &$user) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            if ($user->role === 'parent') {
                ParentProfile::create([
                    'user_id' => $user->id,
                ]);
            } elseif ($user->role === 'repetiteur' || $user->role === 'tutor') {
                TeacherProfile::create([
                    'user_id' => $user->id,
                ]);
            }
        });

        event(new Registered($user));

        Auth::login($user);

        // Redirection selon le rôle choisi
        $redirectRoute = match ($user->role) {
            'admin' => route('admin.dashboard', absolute: false),
            'tutor', 'repetiteur' => route('tutor.dashboard', absolute: false),
            default => route('parent.dashboard', absolute: false),
        };

        return redirect()->intended($redirectRoute);
    }
}
