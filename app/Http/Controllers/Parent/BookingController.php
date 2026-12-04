<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Subject;
use App\Models\TeacherProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Afficher le catalogue des tuteurs validés pour les parents.
     * Supporte la recherche géolocalisée (mode "Uber") via lat/lng + Haversine.
     */
    public function directory(Request $request): View
    {
        // Validation stricte des entrées (OWASP)
        $validated = $request->validate([
            'search'  => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:100'],
            'commune' => ['nullable', 'string', 'max:100'],
            'lat'     => ['nullable', 'numeric', 'between:-90,90'],
            'lng'     => ['nullable', 'numeric', 'between:-180,180'],
        ]);

        $search   = $validated['search'] ?? null;
        $subject  = $validated['subject'] ?? null;
        $commune  = $validated['commune'] ?? null;
        $userLat  = isset($validated['lat']) ? (float) $validated['lat'] : null;
        $userLng  = isset($validated['lng']) ? (float) $validated['lng'] : null;
        $nearbyMode = !is_null($userLat) && !is_null($userLng);

        $query = TeacherProfile::with(['user', 'subjects'])
            ->where('validation', true);

        // Recherche géolocalisée (Haversine, rayon fixe 10 km)
        if ($nearbyMode) {
            $query->nearby($userLat, $userLng, 10);
        }

        // Recherche textuelle multi-critères (Nom, Commune, Matières)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%");
                })
                ->orWhere('commune', 'like', "%{$search}%")
                ->orWhereHas('subjects', function ($sq) use ($search) {
                    $sq->where('nom', 'like', "%{$search}%");
                });
            });
        }

        // Filtre par matière (cumulable avec nearby)
        if ($subject) {
            $query->whereHas('subjects', function ($sq) use ($subject) {
                $sq->where('nom', $subject);
            });
        }

        // Filtre par commune
        if ($commune) {
            $query->where('commune', $commune);
        }

        // En mode normal (sans géoloc), trier par date de création
        if (!$nearbyMode) {
            $query->latest();
        }

        $tutors = $query->get();
        $subjects = Subject::orderBy('nom')->get();

        return view('dashboards.parent.directory', compact(
            'tutors',
            'subjects',
            'nearbyMode',
            'userLat',
            'userLng'
        ));
    }

    /**
     * Afficher le formulaire de réservation pour un tuteur spécifique.
     */
    public function create(TeacherProfile $tutor): View
    {
        if (!$tutor->isValidated()) {
            abort(404, 'Ce profil tuteur n\'est pas actif ou validé.');
        }

        $tutor->load(['user', 'subjects']);
        $students = Auth::user()->students()->orderBy('first_name')->get();

        return view('dashboards.parent.bookings.create', compact('tutor', 'students'));
    }

    /**
     * Enregistrer une nouvelle demande de réservation / forfait sous séquestre.
     */
    public function store(Request $request, TeacherProfile $tutor): RedirectResponse
    {
        if (!$tutor->isValidated()) {
            abort(404, 'Ce profil tuteur n\'est pas actif ou validé.');
        }

        $validated = $request->validate([
            'student_id' => [
                'required',
                Rule::exists('students', 'id')->where('user_id', Auth::id()),
            ],
            'subject' => ['required', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:1000'],
            'schedule_preferences' => ['nullable', 'string', 'max:500'],
            'schedule_details' => ['nullable', 'string', 'max:500'],
        ], [
            'student_id.required' => 'Veuillez sélectionner l\'enfant pour lequel vous souhaitez réserver ce cours.',
            'student_id.exists' => 'L\'enfant sélectionné est invalide ou n\'appartient pas à votre compte.',
            'subject.required' => 'Veuillez sélectionner ou renseigner la matière souhaitée.',
            'message.max' => 'Le message ne doit pas dépasser 1000 caractères.',
            'schedule_preferences.max' => 'Les disponibilités ne doivent pas dépasser 500 caractères.',
            'schedule_details.max' => 'Les détails d\'horaires ne doivent pas dépasser 500 caractères.',
        ]);

        $schedule = $validated['schedule_preferences'] ?? $validated['schedule_details'] ?? null;

        Booking::create([
            'user_id' => Auth::id(),
            'parent_id' => Auth::id(),
            'student_id' => $validated['student_id'] ?? null,
            'teacher_profile_id' => $tutor->id,
            'subject' => $validated['subject'],
            'message' => $validated['message'] ?? null,
            'schedule_preferences' => $schedule,
            'schedule_details' => $schedule,
            'monthly_rate' => (int) ($tutor->tarif ?: 50000),
            'status' => 'pending',
        ]);

        return redirect()
            ->route('parent.dashboard')
            ->with('success', 'Votre demande de cours a bien été transmise à ' . ($tutor->user->name ?? 'ce tuteur') . '. Vous serez notifié(e) dès son acceptation.');
    }
}
