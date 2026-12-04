<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord de l'espace Parent.
     */
    public function index(): View
    {
        return view('parent.dashboard');
    }
}
