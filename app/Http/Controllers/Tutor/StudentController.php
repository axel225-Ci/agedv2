<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Afficher la liste des élèves actifs assignés au tuteur (forfaits payés sous séquestre).
     * Levée de confidentialité : Les coordonnées complètes du parent sont affichées pour l'organisation des cours à domicile.
     */
    public function index(): View
    {
        $user = Auth::user();
        $teacherProfile = $user->teacherProfile;

        if (!$teacherProfile) {
            $bookings = collect();
        } else {
            $bookings = Booking::where('teacher_profile_id', $teacherProfile->id)
                ->whereIn('status', ['paid', 'active'])
                ->with(['student', 'parent.parentProfile'])
                ->latest()
                ->get();
        }

        return view('dashboards.tutor.students.index', compact('bookings'));
    }
}
