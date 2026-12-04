<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PayrollController extends Controller
{
    /**
     * Afficher le tableau de bord financier et de rémunération du tuteur.
     * Calcul de la commission AGED (15%) et des revenus nets (85%) sous séquestre,
     * ainsi que l'historique des forfaits payés et transférés (statut "completed").
     */
    public function index(): View
    {
        $user = Auth::user();
        $teacherProfile = $user->teacherProfile;

        if (!$teacherProfile) {
            $bookings = collect();
            $completedBookings = collect();
            $grossRevenue = 0;
            $agedCommission = 0;
            $netRevenue = 0;
            $totalPaidOut = 0;
        } else {
            // Forfaits en cours sous séquestre (paid / active)
            $bookings = Booking::where('teacher_profile_id', $teacherProfile->id)
                ->whereIn('status', ['paid', 'active'])
                ->with(['student', 'parent'])
                ->latest()
                ->get();

            $grossRevenue = (int) $bookings->sum('monthly_rate');
            $agedCommission = (int) round($grossRevenue * 0.15);
            $netRevenue = $grossRevenue - $agedCommission;

            // Historique des forfaits payés et libérés (completed)
            $completedBookings = Booking::where('teacher_profile_id', $teacherProfile->id)
                ->where('status', 'completed')
                ->with(['student', 'parent'])
                ->latest()
                ->get();

            $totalCompletedGross = (int) $completedBookings->sum('monthly_rate');
            $totalPaidOut = (int) round($totalCompletedGross * 0.85);
        }

        return view('dashboards.tutor.payroll.index', compact(
            'bookings',
            'completedBookings',
            'grossRevenue',
            'agedCommission',
            'netRevenue',
            'totalPaidOut'
        ));
    }
}
