<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        $redirectRoute = match ($request->user()->role) {
            'admin' => route('admin.dashboard', absolute: false),
            'tutor', 'repetiteur' => route('tutor.dashboard', absolute: false),
            default => route('parent.dashboard', absolute: false),
        };

        return $request->user()->hasVerifiedEmail()
                    ? redirect()->intended($redirectRoute)
                    : view('auth.verify-email');
    }
}
