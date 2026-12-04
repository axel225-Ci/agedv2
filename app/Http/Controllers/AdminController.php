<?php

namespace App\Http\Controllers;

use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Afficher le tableau de bord de l'Espace Administrateur.
     */
    public function index(Request $request): View
    {
        $parentsCount = User::where('role', 'parent')->count();
        $activeTutorsCount = TeacherProfile::where('validation', true)->count();
        $pendingTutorsCount = TeacherProfile::where('validation', false)->whereNotNull('submitted_at')->count();

        // Récupération des dossiers tuteurs réels soumis et en attente de vérification
        $pendingTutors = TeacherProfile::with(['user', 'subjects'])
            ->whereNotNull('submitted_at')
            ->where('validation', false)
            ->latest('submitted_at')
            ->take(10)
            ->get();

        return view('dashboards.admin', compact('parentsCount', 'activeTutorsCount', 'pendingTutorsCount', 'pendingTutors'));
    }
}
