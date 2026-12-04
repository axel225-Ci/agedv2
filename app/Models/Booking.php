<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Booking extends Model
{
    use HasFactory, LogsActivity;

    /**
     * Configuration du journal d'activité Spatie v5.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'monthly_rate', 'subject'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('booking');
    }

    /**
     * Nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'bookings';

    /**
     * Les attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'parent_id',
        'student_id',
        'teacher_profile_id',
        'subject',
        'monthly_rate',
        'status',
        'message',
        'schedule_preferences',
        'schedule_details',
    ];

    /**
     * Boot hook du modèle pour synchroniser automatiquement user_id et parent_id.
     */
    protected static function booted(): void
    {
        static::saving(function (Booking $booking) {
            if (!empty($booking->parent_id) && empty($booking->user_id)) {
                $booking->user_id = $booking->parent_id;
            } elseif (!empty($booking->user_id) && empty($booking->parent_id)) {
                $booking->parent_id = $booking->user_id;
            }
        });
    }

    /**
     * Conversion automatique des types (casts).
     *
     * @var array<string, string>
     */
    protected $casts = [
        'monthly_rate' => 'integer',
    ];

    /**
     * Relation : Une réservation appartient à un utilisateur / Parent (User).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relation : Une réservation appartient à un Parent (User) - alias parent.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    /**
     * Relation : Une réservation concerne un élève (Student).
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    /**
     * Relation : Une réservation concerne un répétiteur (TeacherProfile).
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(TeacherProfile::class, 'teacher_profile_id');
    }

    /**
     * Alias de la relation répétiteur.
     */
    public function teacherProfile(): BelongsTo
    {
        return $this->belongsTo(TeacherProfile::class, 'teacher_profile_id');
    }

    /**
     * Relation : Une réservation possède un paiement (Payment).
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'booking_id');
    }

    /**
     * Relation : Une réservation reçoit un avis (Review).
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class, 'booking_id');
    }

    /**
     * Relation : Une réservation peut avoir plusieurs réclamations (Claim).
     */
    public function claims(): HasMany
    {
        return $this->hasMany(Claim::class, 'booking_id');
    }

    /**
     * Vérifier si la réservation est en attente d'acceptation par le tuteur.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Vérifier si la réservation a été acceptée par le tuteur (prête pour le paiement sous séquestre).
     */
    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }

    /**
     * Vérifier si le paiement du forfait a été déposé sous séquestre (Escrow).
     */
    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    /**
     * Vérifier si le forfait est en cours de prestation active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Vérifier si le forfait mensuel est terminé.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Vérifier si la réservation a été annulée.
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}
