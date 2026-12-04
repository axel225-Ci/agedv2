<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'reviews';

    /**
     * Les attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'note',
        'commentaire',
    ];

    /**
     * Conversion automatique des types (casts).
     *
     * @var array<string, string>
     */
    protected $casts = [
        'note' => 'integer',
    ];

    /**
     * Relation : Un avis appartient à une réservation (Booking).
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }
}
