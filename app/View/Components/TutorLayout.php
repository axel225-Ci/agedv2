<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class TutorLayout extends Component
{
    /**
     * Obtenir la vue qui représente le composant de mise en page Tuteur.
     */
    public function render(): View
    {
        return view('layouts.tutor');
    }
}
