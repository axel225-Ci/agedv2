<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'payments';

    /**
     * Les attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'amount',
        'status',
        'payment_method',
        'transaction_id',
        'montant',
        'mode_paiement',
        'reference',
        'statut',
        'date',
    ];

    /**
     * Conversion automatique des types (casts).
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'montant' => 'decimal:2',
        'date' => 'datetime',
    ];

    /**
     * Synchronisation automatique des attributs bilingues pour rétrocompatibilité totale.
     */
    protected static function booted(): void
    {
        static::saving(function (Payment $payment) {
            // Synchronisation du montant
            if (isset($payment->amount) && empty($payment->montant)) {
                $payment->montant = $payment->amount;
            } elseif (isset($payment->montant) && empty($payment->amount)) {
                $payment->amount = $payment->montant;
            }

            // Synchronisation du statut
            if (!empty($payment->status) && empty($payment->statut)) {
                $payment->statut = match ($payment->status) {
                    'completed', 'paid', 'success' => 'valide',
                    'failed', 'cancelled' => 'echoue',
                    default => 'en_attente',
                };
            } elseif (!empty($payment->statut) && empty($payment->status)) {
                $payment->status = match ($payment->statut) {
                    'valide' => 'completed',
                    'echoue' => 'failed',
                    default => 'pending',
                };
            }

            // Synchronisation de la méthode de paiement
            if (!empty($payment->payment_method) && empty($payment->mode_paiement)) {
                $payment->mode_paiement = match ($payment->payment_method) {
                    'orange_money' => 'orange_money',
                    'mtn', 'mtn_money' => 'mtn_money',
                    default => 'wave',
                };
            } elseif (!empty($payment->mode_paiement) && empty($payment->payment_method)) {
                $payment->payment_method = $payment->mode_paiement;
            }

            // Synchronisation de l'identifiant de transaction
            if (!empty($payment->transaction_id) && empty($payment->reference)) {
                $payment->reference = $payment->transaction_id;
            } elseif (!empty($payment->reference) && empty($payment->transaction_id)) {
                $payment->transaction_id = $payment->reference;
            }

            // Date par défaut
            if (empty($payment->date)) {
                $payment->date = now();
            }
            if (empty($payment->reference) && empty($payment->transaction_id)) {
                $uniqueId = 'TXN-' . strtoupper(Str::random(12));
                $payment->transaction_id = $uniqueId;
                $payment->reference = $uniqueId;
            }
        });
    }

    /**
     * Relation : Un paiement appartient à une réservation (Booking).
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
