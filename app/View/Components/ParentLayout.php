<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class ParentLayout extends Component
{
    /**
     * Obtenir la vue qui représente le composant de mise en page Parent / Famille.
     */
    public function render(): View
    {
        return view('layouts.parent');
    }
}
