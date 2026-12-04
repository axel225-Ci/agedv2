<?php

namespace App\Http\Controllers\Repetiteur;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord de l'espace Répétiteur.
     */
    public function index(): View
    {
        return view('repetiteur.dashboard');
    }
}
