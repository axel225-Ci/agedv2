<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ParentProfile extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'parents';

    /**
     * Les attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'adresse',
        'commune',
        'quartier',
    ];

    /**
     * Relation : Un profil parent appartient à un compte utilisateur (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : Un parent possède plusieurs élèves (Student).
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'parent_id');
    }

    /**
     * Relation : Un parent effectue plusieurs réservations (Booking).
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'parent_id');
    }

    /**
     * Relation : Un parent peut soumettre plusieurs réclamations (Claim).
     */
    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class, 'parent_id');
    }
}
