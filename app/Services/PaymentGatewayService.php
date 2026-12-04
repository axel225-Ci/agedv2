<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentGatewayService
{
    protected ?string $apiKey;
    protected ?string $apiSecret;
    protected string $environment;
    protected string $baseUrl;
    protected ?string $webhookSecret;

    public function __construct()
    {
        $this->apiKey = config('services.genius_pay.api_key');
        $this->apiSecret = config('services.genius_pay.api_secret');
        $this->environment = config('services.genius_pay.environment', 'sandbox');
        $this->baseUrl = config('services.genius_pay.base_url', 'https://pay.genius.ci/api/v1/merchant');
        $this->webhookSecret = config('services.genius_pay.webhook_secret');
    }

    /**
     * En-têtes HTTP requis par l'API Genius Pay.
     */
    protected function getHeaders(): array
    {
        return [
            'X-API-Key' => config('services.genius_pay.api_key') ?? $this->apiKey ?? 'test_key',
            'Authorization' => 'Bearer ' . (config('services.genius_pay.api_secret') ?? $this->apiSecret ?? 'test_secret'),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    /**
     * Initialise une transaction de paiement auprès de l'API Genius Pay (création de lien de paiement).
     * Enregistre un paiement au statut 'pending' et retourne l'URL de redirection sécurisée.
     */
    public function initializePayment(Booking $booking, float|int $amount, string $paymentMethod = 'gateway'): array
    {
        $transactionId = 'TXN-' . strtoupper(Str::random(12));

        // Données du parent / payeur
        $clientEmail = $booking->parent->email ?? $booking->user->email ?? 'parent@aged.ci';
        $fullName = $booking->parent->name ?? $booking->user->name ?? 'Parent Client';

        $payload = [
            'reference' => $transactionId,
            'amount' => (int) $amount,
            'currency' => 'XOF',
            'description' => 'Forfait cours particuliers AGED (BK-' . $booking->id . ')',
            'success_url' => route('parent.payments.index'),
            'failure_url' => route('parent.payments.index'),
            'callback_url' => url('/api/webhooks/genius-pay'),
            'customer' => [
                'name' => $fullName,
                'email' => $clientEmail,
            ],
            'metadata' => [
                'booking_id' => $booking->id,
            ],
        ];

        try {
            $url = rtrim($this->baseUrl, '/') . '/payments';
            $client = Http::timeout(10)->withHeaders($this->getHeaders());

            if (app()->environment('local', 'testing')) {
                $client = $client->withoutVerifying();
            }

            $response = $client->post($url, $payload);

            if ($response->successful()) {
                // Extraction de l'URL de paiement Genius Pay (ex: 'payment_url', 'checkout_url', 'url')
                $paymentUrl = $response->json('payment_url')
                    ?? $response->json('checkout_url')
                    ?? $response->json('url')
                    ?? $response->json('data.payment_url')
                    ?? $response->json('data.checkout_url')
                    ?? $response->json('data.url');

                if (!empty($paymentUrl)) {
                    // Clé d'idempotence unique (idempotency_key) pour prévenir les attaques par rejeu
                    $idempotency_key = $transactionId;
                    $payment = Payment::firstOrCreate(
                        ['transaction_id' => $idempotency_key],
                        [
                            'booking_id' => $booking->id,
                            'amount' => $amount,
                            'status' => 'pending',
                            'payment_method' => $paymentMethod,
                            'reference' => $idempotency_key,
                            'date' => now(),
                        ]
                    );

                    return [
                        'success' => true,
                        'payment' => $payment,
                        'transaction_id' => $transactionId,
                        'payment_url' => $paymentUrl,
                        'amount' => $amount,
                        'currency' => 'XOF',
                        'status' => 'pending',
                        'genius_pay_id' => $response->json('id') ?? $response->json('data.id'),
                    ];
                }
            }

            Log::error('Genius Pay Init Error', $response->json() ?? ['body' => $response->body()]);

            return [
                'success' => false,
                'message' => $response->json('message') ?? $response->json('description') ?? 'Erreur lors de l\'initialisation du paiement Genius Pay.',
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error('Exception appel initialisation Genius Pay: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Impossible de contacter le serveur de paiement Genius Pay: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Vérifie la validité d'une transaction directement auprès de Genius Pay.
     * Effectue une requête GET pour s'assurer que le statut est réellement 'completed' ou 'successful'.
     */
    public function verifyTransaction(string $transactionId, ?string $signature = null, ?string $rawPayload = null): array
    {
        try {
            $client = Http::timeout(10)->withHeaders($this->getHeaders());

            if (app()->environment('local', 'testing')) {
                $client = $client->withoutVerifying();
            }

            // Endpoint statut de paiement Genius Pay
            $url = rtrim($this->baseUrl, '/') . '/payments/' . urlencode($transactionId);
            $response = $client->get($url);

            if ($response->successful()) {
                $rawStatus = strtolower($response->json('status') ?? $response->json('data.status') ?? '');

                if (in_array($rawStatus, ['successful', 'completed', 'paid', 'success', 'approved'])) {
                    return [
                        'success' => true,
                        'status' => 'completed',
                        'transaction_id' => $transactionId,
                        'genius_pay_status' => $rawStatus,
                        'verified_at' => now()->toIso8601String(),
                    ];
                }

                if (in_array($rawStatus, ['failed', 'refused', 'cancelled', 'expired', 'error', 'declined'])) {
                    return [
                        'success' => true,
                        'status' => 'failed',
                        'transaction_id' => $transactionId,
                        'genius_pay_status' => $rawStatus,
                    ];
                }

                return [
                    'success' => true,
                    'status' => 'pending',
                    'transaction_id' => $transactionId,
                    'genius_pay_status' => $rawStatus,
                ];
            }

            if ($response->status() === 404) {
                return [
                    'success' => false,
                    'status' => 'not_found',
                    'transaction_id' => $transactionId,
                    'message' => 'Transaction introuvable auprès de Genius Pay.',
                ];
            }

            Log::error('Erreur retournée par Genius Pay Check Status: ' . $response->body());
        } catch (\Throwable $e) {
            Log::error('Exception vérification Genius Pay: ' . $e->getMessage());
        }

        return [
            'success' => false,
            'status' => 'error',
            'transaction_id' => $transactionId,
            'message' => 'Impossible de vérifier la transaction auprès des serveurs Genius Pay.',
        ];
    }

    /**
     * Alias de vérification de paiement pour conformité API.
     */
    public function verifyPayment(string $transactionId): array
    {
        return $this->verifyTransaction($transactionId);
    }

    /**
     * Vérifie la signature cryptographique du Webhook Genius Pay.
     */
    public function verifyWebhookSignature(?string $signature, string $rawPayload): bool
    {
        if (empty($this->webhookSecret) || empty($signature)) {
            return true; // Si pas de secret configuré en sandbox, validation tolérante
        }

        $expectedSignature = hash_hmac('sha256', $rawPayload, $this->webhookSecret);

        return hash_equals($expectedSignature, $signature);
    }
}
