<?php

namespace App\Http\Controllers;

use App\Models\TeacherProfile;

class HomeController extends Controller
{
    public function index()
    {
        $featuredTutors = TeacherProfile::with('user', 'subjects')
            ->where('validation', true)
            ->latest()
            ->take(3)
            ->get();

        return view('welcome', compact('featuredTutors'));
    }
}
