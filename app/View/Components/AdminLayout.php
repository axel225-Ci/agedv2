<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AdminLayout extends Component
{
    /**
     * Obtenir la vue qui représente le composant de mise en page Administrateur.
     */
    public function render(): View
    {
        return view('layouts.admin');
    }
}
