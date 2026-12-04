<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->role === 'admin') {
            return response()->json([
                'success' => true,
                'role' => $user->role,
                'stats' => [
                    'utilisateurs' => User::count(),
                    'repetiteurs_valides' => TeacherProfile::where('validation', true)->count(),
                    'en_attente' => TeacherProfile::where('validation', false)->count(),
                    'reservations' => Booking::count(),
                ],
                'recent_bookings' => Booking::with(['subject:id,nom'])->latest()->take(5)->get(),
            ]);
        }

        if ($user->role === 'repetiteur') {
            $profile = $user->teacherProfile()->with('subjects:id,nom')->first();
            $bookings = $profile
                ? Booking::with(['subject:id,nom'])->where('teacher_profile_id', $profile->id)->latest()->take(5)->get()
                : collect();

            return response()->json([
                'success' => true,
                'role' => $user->role,
                'stats' => [
                    'statut_profil' => $profile?->validation ? 'Validé' : 'En attente',
                    'tarif_fcfa' => (int) ($profile?->tarif ?? 0),
                    'demandes_recues' => $bookings->count(),
                    'commune' => $profile?->commune ?? 'Non renseignée',
                ],
                'profile' => $profile,
                'recent_bookings' => $bookings,
            ]);
        }

        // Parent par défaut
        $students = $user->students()->get(['id', 'user_id', 'first_name', 'last_name', 'grade_level']);
        $bookings = Booking::with(['subject:id,nom'])
            ->where(function ($q) use ($user) {
                $q->where('parent_id', $user->id)->orWhere('user_id', $user->id);
            })
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'role' => $user->role,
            'stats' => [
                'eleves' => $students->count(),
                'reservations' => $bookings->count(),
                'actives' => $bookings->where('status', 'active')->count(),
                'en_attente' => $bookings->where('status', 'pending')->count(),
            ],
            'students' => $students,
            'recent_bookings' => $bookings,
        ]);
    }
}
