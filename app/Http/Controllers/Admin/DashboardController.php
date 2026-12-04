<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Afficher le tableau de bord de l'espace Administration.
     */
    public function index(): View
    {
        return view('admin.dashboard');
    }
}
