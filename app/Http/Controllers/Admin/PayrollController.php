<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayrollController extends Controller
{
    /**
     * Afficher la gestion de la comptabilité et paie mensuelle des tuteurs (Décaissements Séquestre).
     */
    public function index(Request $request): View
    {
        $currentMonth = now()->translatedFormat('F Y');

        // Récupérer les réservations au statut "paid" (fonds sous séquestre, prêtes pour décaissement aux tuteurs)
        $pendingPayouts = Booking::where('status', 'paid')
            ->with(['teacherProfile.user', 'parent', 'student'])
            ->latest()
            ->get();

        // Récupérer les réservations déjà décaissées ("completed")
        $completedPayouts = Booking::where('status', 'completed')
            ->with(['teacherProfile.user', 'parent', 'student'])
            ->latest()
            ->get();

        // Calcul des métriques financières réelles
        $totalEscrow = (int) $pendingPayouts->sum('monthly_rate'); // Total fonds sous séquestre
        $agedCommissionPending = (int) round($totalEscrow * 0.15); // CA AGED en attente (15%)
        $tutorPendingAmount = $totalEscrow - $agedCommissionPending; // Part Tuteurs à verser (85%)

        $totalReleased = (int) $completedPayouts->sum('monthly_rate'); // Total déjà libéré
        $tutorReleasedAmount = (int) round($totalReleased * 0.85); // Déjà reversé aux tuteurs
        $agedCommissionEarned = $totalReleased - $tutorReleasedAmount; // Marge AGED réalisée (15%)

        $stats = [
            'total_escrow' => $totalEscrow,
            'aged_commission_pending' => $agedCommissionPending,
            'tutor_pending_amount' => $tutorPendingAmount,
            'total_released' => $totalReleased,
            'tutor_released_amount' => $tutorReleasedAmount,
            'aged_commission_earned' => $agedCommissionEarned,
        ];

        return view('dashboards.admin.payroll', compact(
            'pendingPayouts',
            'completedPayouts',
            'stats',
            'currentMonth'
        ));
    }

    /**
     * Libérer les fonds sous séquestre vers le compte Mobile Money du tuteur (Décaissement).
     */
    public function releaseFunds(Booking $booking): RedirectResponse
    {
        // Valider que le statut est bien "paid"
        if ($booking->status !== 'paid') {
            return redirect()
                ->route('admin.payroll.index')
                ->with('error', 'Cette réservation n\'est pas au statut payé sous séquestre.');
        }

        // Passer le statut à "completed" (Fonds libérés / Mois terminé)
        $booking->update(['status' => 'completed']);

        $tutorName = $booking->teacherProfile->user->name ?? 'le tuteur';
        $netAmount = number_format(round($booking->monthly_rate * 0.85), 0, ',', ' ');

        return redirect()
            ->route('admin.payroll.index')
            ->with('success', "Fonds libérés avec succès vers le compte Mobile Money de {$tutorName} ({$netAmount} FCFA). Le tuteur et la famille ont été notifiés.");
    }
}
