<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class TeacherProfile extends Model
{
    use HasFactory, LogsActivity;

    /**
     * Configuration du journal d'activité Spatie v5.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['validation', 'commune', 'tarif', 'niveaux'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('tutor');
    }

    /**
     * Nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'teacher_profiles';

    /**
     * Les attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'bio',
        'experience',
        'tarif',
        'note',
        'validation',
        'commune',
        'quartier',
        'latitude',
        'longitude',
        'niveaux',
        'avatar_path',
        'id_card_path',
        'diploma_path',
        'cv_path',
        'submitted_at',
    ];

    /**
     * Conversion automatique des types (casts).
     *
     * @var array<string, string>
     */
    protected $casts = [
        'experience' => 'integer',
        'tarif' => 'decimal:2',
        'note' => 'decimal:2',
        'validation' => 'boolean',
        'niveaux' => 'array',
        'submitted_at' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Scope Eloquent : Filtre les tuteurs dans un rayon kilométrique
     * autour d'un point GPS donné.
     *
     * Sur PostgreSQL : utilise l'extension native `earthdistance` (earth_box + earth_distance)
     * pour des performances indexées optimales et une charge CPU minimale.
     * Sur SQLite (tests) : utilise un fallback trigonométrique Haversine.
     *
     * @param  Builder  $query
     * @param  float    $lat       Latitude du point de référence
     * @param  float    $lng       Longitude du point de référence
     * @param  float    $radiusKm  Rayon de recherche en kilomètres (défaut : 10)
     * @return Builder
     */
    public function scopeNearby(Builder $query, float $lat, float $lng, float $radiusKm = 10): Builder
    {
        $driver = $query->getConnection()->getDriverName();

        if ($driver === 'pgsql') {
            $radiusInMeters = (float) $radiusKm * 1000;

            return $query
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->selectRaw('*, (earth_distance(ll_to_earth(?, ?), ll_to_earth(latitude, longitude)) / 1000) AS distance_km', [$lat, $lng])
                ->whereRaw('earth_box(ll_to_earth(?, ?), ?) @> ll_to_earth(latitude, longitude)', [$lat, $lng, $radiusInMeters])
                ->whereRaw('earth_distance(ll_to_earth(?, ?), ll_to_earth(latitude, longitude)) <= ?', [$lat, $lng, $radiusInMeters])
                ->orderByRaw('earth_distance(ll_to_earth(?, ?), ll_to_earth(latitude, longitude)) ASC', [$lat, $lng]);
        }

        // Fallback SQLite pour les tests unitaires et d'intégration
        $haversine = "(
            6371 * acos(
                cos(radians({$lat})) * cos(radians(latitude))
                * cos(radians(longitude) - radians({$lng}))
                + sin(radians({$lat})) * sin(radians(latitude))
            )
        )";

        $radius = (float) $radiusKm;

        return $query
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->selectRaw("*, {$haversine} AS distance_km")
            ->whereRaw("{$haversine} <= {$radius}")
            ->orderByRaw("{$haversine} ASC");
    }

    /**
     * Vérifie si le profil possède des coordonnées de géolocalisation.
     */
    public function hasGeolocation(): bool
    {
        return !is_null($this->latitude) && !is_null($this->longitude);
    }

    /**
     * Vérifie si le dossier du tuteur a été soumis pour examen.
     */
    public function isSubmitted(): bool
    {
        return !is_null($this->submitted_at) || (!empty($this->id_card_path) && !empty($this->diploma_path));
    }

    /**
     * Vérifie si le profil est validé par l'administration.
     */
    public function isValidated(): bool
    {
        return (bool) $this->validation;
    }

    /**
     * Relation : Un profil répétiteur appartient à un utilisateur (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation : Un répétiteur enseigne plusieurs matières (Subject).
     */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'subject_teacher_profile');
    }

    /**
     * Relation : Un répétiteur a plusieurs créneaux de disponibilité (Availability).
     */
    public function availabilities(): HasMany
    {
        return $this->hasMany(Availability::class, 'teacher_profile_id');
    }

    /**
     * Relation : Un répétiteur reçoit plusieurs réservations (Booking).
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'teacher_profile_id');
    }
}
