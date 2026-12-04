<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingRequestController extends Controller
{
    /**
     * Accepter une demande de cours (Passe pending → accepted).
     * Le tuteur ne peut agir que sur SES propres réservations.
     */
    public function accept(Request $request, Booking $booking): RedirectResponse
    {
        $teacherProfile = Auth::user()->teacherProfile;

        if (!$teacherProfile || $booking->teacher_profile_id !== $teacherProfile->id) {
            abort(403, 'Vous n\'êtes pas autorisé à agir sur cette demande.');
        }

        if (!$booking->isPending()) {
            return redirect()
                ->route('tutor.dashboard')
                ->with('status', 'Cette demande n\'est plus en attente d\'acceptation.');
        }

        $booking->update(['status' => 'accepted']);

        $studentName = $booking->student->first_name ?? 'l\'élève';

        return redirect()
            ->route('tutor.dashboard')
            ->with('status', 'Demande acceptée ! La famille de ' . $studentName . ' sera notifiée pour procéder au paiement sous séquestre.');
    }

    /**
     * Décliner une demande de cours (Passe pending → cancelled).
     * Le tuteur ne peut agir que sur SES propres réservations.
     */
    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        $teacherProfile = Auth::user()->teacherProfile;

        if (!$teacherProfile || $booking->teacher_profile_id !== $teacherProfile->id) {
            abort(403, 'Vous n\'êtes pas autorisé à agir sur cette demande.');
        }

        if (!$booking->isPending()) {
            return redirect()
                ->route('tutor.dashboard')
                ->with('status', 'Cette demande n\'est plus en attente.');
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()
            ->route('tutor.dashboard')
            ->with('status', 'Demande déclinée.');
    }
}
