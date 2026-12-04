<?php

namespace App\Http\Controllers;

use App\Http\Requests\WebhookPaymentRequest;
use App\Models\Payment;
use App\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    protected PaymentGatewayService $paymentGatewayService;

    public function __construct(PaymentGatewayService $paymentGatewayService)
    {
        $this->paymentGatewayService = $paymentGatewayService;
    }

    /**
     * Point d'entrée standard pour le webhook Genius Pay (100% Stateless & Réponse JSON).
     */
    public function handle(WebhookPaymentRequest $request): JsonResponse
    {
        return $this->handlePayment($request);
    }

    /**
     * Traite les notifications asynchrones (Webhooks) transmises par la passerelle Genius Pay.
     * Effectue une vérification active auprès de Genius Pay (anti-spoofing) pour valider le statut réel.
     */
    public function handlePayment(Request $request): JsonResponse
    {
        // Validation stricte des entrées du Webhook (OWASP & Herozion)
        $validated = $request instanceof WebhookPaymentRequest
            ? $request->validated()
            : $request->validate([
                'reference'            => ['nullable', 'string', 'max:255'],
                'transaction_id'       => ['nullable', 'string', 'max:255'],
                'payment_id'           => ['nullable', 'string', 'max:255'],
                'id'                   => ['nullable', 'string', 'max:255'],
                'purchaseReference'    => ['nullable', 'string', 'max:255'],
                'purchase_reference'   => ['nullable', 'string', 'max:255'],
                'data'                 => ['nullable', 'array'],
                'data.reference'       => ['nullable', 'string', 'max:255'],
                'data.transaction_id'  => ['nullable', 'string', 'max:255'],
                'signature'            => ['nullable', 'string', 'max:512'],
                'status'               => ['nullable', 'string', 'max:50'],
                'amount'               => ['nullable', 'numeric'],
            ]);

        // Extraction sécurisée de l'identifiant depuis les données validées
        $transactionId = $validated['reference']
            ?? $validated['transaction_id']
            ?? $validated['payment_id']
            ?? $validated['id']
            ?? $validated['purchaseReference']
            ?? $validated['purchase_reference']
            ?? ($validated['data']['reference'] ?? null)
            ?? ($validated['data']['transaction_id'] ?? null);

        if (empty($transactionId)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Identifiant de transaction manquant.',
            ], 400);
        }

        // Signature du Webhook Genius Pay (En-têtes HTTP prioritaires, puis payload validé)
        $signature = $request->header('X-GeniusPay-Signature')
            ?? $request->header('X-Payment-Signature')
            ?? ($validated['signature'] ?? null);
        $rawPayload = $request->getContent();

        // Validation de la signature cryptographique si fournie
        if ($signature && !$this->paymentGatewayService->verifyWebhookSignature($signature, $rawPayload)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Signature du webhook invalide.',
            ], 401);
        }

        // Vérification active auprès des serveurs de paiement Genius Pay
        $verification = $this->paymentGatewayService->verifyTransaction($transactionId, $signature, $rawPayload);

        if (!$verification['success']) {
            $httpCode = ($verification['status'] ?? '') === 'not_found' ? 404 : 400;
            return response()->json([
                'status' => 'error',
                'message' => $verification['message'] ?? 'Échec de vérification du webhook.',
            ], $httpCode);
        }

        // Recherche de la transaction locale correspondante
        $payment = Payment::where('transaction_id', $transactionId)
            ->orWhere('reference', $transactionId)
            ->first();

        if (!$payment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Paiement introuvable pour cette transaction.',
            ], 404);
        }

        // Protection contre le rejeu de webhook (Idempotence)
        if ($payment->status === 'completed' && ($payment->booking?->status === 'paid' || $payment->booking?->status === 'completed')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Webhook déjà traité avec succès (idempotent).',
                'transaction_id' => $transactionId,
                'verified_status' => 'completed',
                'booking_id' => $payment->booking_id,
                'booking_status' => $payment->booking->status ?? null,
            ], 200);
        }

        // Utilisation stricte du statut vérifié auprès des serveurs Genius Pay
        $verifiedStatus = $verification['status'] ?? 'pending';

        if ($verifiedStatus === 'completed') {
            $payment->update([
                'status' => 'completed',
                'statut' => 'valide',
            ]);

            if ($payment->booking) {
                $payment->booking->update(['status' => 'paid']);
            }
        } elseif ($verifiedStatus === 'failed') {
            $payment->update([
                'status' => 'failed',
                'statut' => 'echoue',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Webhook Genius Pay vérifié et traité avec succès.',
            'transaction_id' => $transactionId,
            'verified_status' => $verifiedStatus,
            'booking_id' => $payment->booking_id,
            'booking_status' => $payment->booking->status ?? null,
        ], 200);
    }
}
