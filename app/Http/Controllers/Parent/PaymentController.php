<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\PaymentGatewayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    protected PaymentGatewayService $paymentGatewayService;

    public function __construct(PaymentGatewayService $paymentGatewayService)
    {
        $this->paymentGatewayService = $paymentGatewayService;
    }

    /**
     * Afficher l'historique des paiements et réservations éligibles du parent.
     */
    public function index(): View
    {
        $userId = Auth::id();

        $bookings = Booking::where(function ($query) use ($userId) {
                $query->where('user_id', $userId)
                      ->orWhere('parent_id', $userId);
            })
            ->with(['student', 'teacher.user', 'teacherProfile.user', 'payment'])
            ->whereIn('status', ['accepted', 'paid', 'active', 'completed'])
            ->latest()
            ->get();

        return view('dashboards.parent.payments.index', compact('bookings'));
    }

    /**
     * Afficher la page de checkout / facture récapitulative pour une réservation acceptée.
     * Protection stricte contre les failles IDOR.
     */
    public function checkout(Booking $booking): View|RedirectResponse
    {
        // Vérifier que la réservation appartient bien au parent connecté
        if ($booking->parent_id !== Auth::id() && $booking->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette réservation.');
        }

        // Vérifier que la réservation est au statut "accepted" (prête pour le paiement)
        if ($booking->status !== 'accepted') {
            return redirect()
                ->route('parent.payments.index')
                ->with('error', 'Cette réservation n\'est pas en attente de paiement.');
        }

        $booking->load(['student', 'teacher.user', 'teacherProfile.user']);

        return view('dashboards.parent.payments.checkout', compact('booking'));
    }

    /**
     * Initialise la transaction auprès de la passerelle agrégateur et redirige vers l'URL de paiement.
     */
    public function process(Request $request, Booking $booking): RedirectResponse
    {
        // Vérifier la propriété (anti-IDOR)
        if ($booking->parent_id !== Auth::id() && $booking->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à accéder à cette réservation.');
        }

        // Vérifier si la réservation a déjà été payée (protection anti-rejeu & double-clic)
        if ($booking->status === 'paid' || $booking->status === 'completed') {
            return redirect()
                ->route('parent.payments.index')
                ->with('info', 'Cette réservation a déjà été payée.');
        }

        // Vérifier que le booking est au statut "accepted"
        if ($booking->status !== 'accepted') {
            return redirect()
                ->route('parent.payments.index')
                ->with('error', 'Cette réservation n\'est pas éligible au paiement.');
        }

        $amount = $booking->monthly_rate ?: 50000;

        // Initialisation de la transaction auprès du service de paiement
        $result = $this->paymentGatewayService->initializePayment($booking, $amount);

        if (!$result['success'] || empty($result['payment_url'])) {
            return redirect()
                ->route('parent.payments.checkout', $booking->id)
                ->with('error', $result['message'] ?? 'Impossible d\'initialiser le paiement sécurisé auprès de la passerelle.');
        }

        return redirect()->away($result['payment_url']);
    }

    /**
     * Simule un paiement réussi sous séquestre (Mode Sandbox).
     * Crée l'enregistrement de manière idempotente dans payments, passe la réservation à "paid", et redirige vers le dashboard parent.
     */
    public function processSandbox(Request $request, Booking $booking): RedirectResponse
    {
        // Vérifier la propriété (anti-IDOR)
        if ($booking->parent_id !== Auth::id() && $booking->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à effectuer ce paiement.');
        }

        // Vérifier si la réservation a déjà été payée (protection double-clic)
        if ($booking->status === 'paid' || $booking->status === 'completed') {
            return redirect()
                ->route('parent.dashboard')
                ->with('info', 'Ce paiement a déjà été validé.');
        }

        // Vérifier le statut éligible
        if ($booking->status !== 'accepted') {
            return redirect()
                ->route('parent.payments.index')
                ->with('error', 'Cette réservation n\'est pas en attente de paiement.');
        }

        $amount = $booking->monthly_rate ?: 50000;
        // Clé d'idempotence unique (idempotency_key) déterministe basée sur l'identifiant de réservation
        $idempotency_key = 'TXN-SANDBOX-BK-' . $booking->id;

        // Enregistrement idempotent dans la table payments (protection idempotency anti-rejeu)
        $payment = Payment::firstOrCreate(
            ['transaction_id' => $idempotency_key],
            [
                'booking_id' => $booking->id,
                'amount' => $amount,
                'status' => 'completed',
                'payment_method' => 'sandbox',
                'reference' => $idempotency_key,
                'statut' => 'valide',
                'date' => now(),
            ]
        );

        // Passer le statut de la réservation à 'paid'
        $booking->update(['status' => 'paid']);

        $tutorName = $booking->teacherProfile->user->name ?? $booking->teacher->user->name ?? 'votre tuteur';
        $studentName = $booking->student->first_name ?? 'votre enfant';

        return redirect()
            ->route('parent.dashboard')
            ->with('success', 'Paiement sous séquestre de ' . number_format($amount, 0, ',', ' ') . ' FCFA validé avec succès (Sandbox) ! ' . $tutorName . ' a été prévenu et les cours pour ' . $studentName . ' peuvent débuter.');
    }
}
