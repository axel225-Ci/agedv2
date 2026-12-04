<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Notifications\BookingAcceptedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Affiche la liste des demandes de réservation adressées au tuteur connecté.
     */
    public function index(): View
    {
        $teacherProfile = Auth::user()->teacherProfile;

        if (!$teacherProfile) {
            $bookings = collect();
        } else {
            $bookings = $teacherProfile->bookings()
                ->with(['user', 'parent', 'student'])
                ->latest()
                ->get();
        }

        return view('dashboards.tutor.bookings.index', compact('bookings'));
    }

    /**
     * Accepte une demande de cours (Passe de pending à accepted).
     * Protection stricte contre les failles IDOR : vérifie que la réservation appartient au tuteur connecté.
     */
    public function accept(Request $request, Booking $booking): RedirectResponse
    {
        $teacherProfile = Auth::user()->teacherProfile;

        if (!$teacherProfile || $booking->teacher_profile_id !== $teacherProfile->id) {
            abort(403, 'Vous n\'êtes pas autorisé à agir sur cette réservation.');
        }

        if (!$booking->isPending()) {
            return redirect()
                ->back(fallback: route('tutor.bookings.index'))
                ->with('status', 'Cette demande n\'est plus en attente d\'acceptation.');
        }

        $booking->update(['status' => 'accepted']);

        // Déclenchement de la notification vers le parent (Database + Email)
        $parentUser = $booking->user ?? $booking->parent;
        if ($parentUser) {
            $parentUser->notify(new BookingAcceptedNotification($booking));
        }

        $studentName = $booking->student->first_name ?? 'l\'élève';

        return redirect()
            ->back(fallback: route('tutor.bookings.index'))
            ->with('status', 'Demande de cours acceptée avec succès ! La famille de ' . $studentName . ' a été notifiée pour le paiement sous séquestre.')
            ->with('success', 'Demande de cours acceptée avec succès ! La famille de ' . $studentName . ' a été notifiée pour le paiement sous séquestre.');
    }

    /**
     * Refuse une demande de cours (Passe de pending à rejected).
     * Protection stricte contre les failles IDOR : vérifie que la réservation appartient au tuteur connecté.
     */
    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $teacherProfile = Auth::user()->teacherProfile;

        if (!$teacherProfile || $booking->teacher_profile_id !== $teacherProfile->id) {
            abort(403, 'Vous n\'êtes pas autorisé à agir sur cette réservation.');
        }

        if (!$booking->isPending()) {
            return redirect()
                ->back(fallback: route('tutor.bookings.index'))
                ->with('status', 'Cette demande n\'est plus en attente.');
        }

        $booking->update(['status' => 'rejected']);

        return redirect()
            ->back(fallback: route('tutor.bookings.index'))
            ->with('status', 'La demande de cours a été refusée.')
            ->with('success', 'La demande de cours a été refusée.');
    }
}
