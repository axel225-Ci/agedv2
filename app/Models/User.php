<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\Models\Concerns\HasActivity;
use Spatie\Activitylog\Support\LogOptions;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, HasActivity;

    /**
     * Configuration du journal d'activité Spatie v5.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'role'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('user');
    }

    /**
     * Les attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'google_id',
        'avatar_path',
        'password',
        'role',
    ];

    /**
     * Les attributs qui doivent être masqués pour la sérialisation.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Conversion automatique des types (casts).
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Obtenir l'URL publique de la photo de profil (Avatar).
     */
    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatar_path ? Storage::url($this->avatar_path) : null;
    }

    /**
     * Relation : Un utilisateur a un profil parent (ParentProfile).
     */
    public function parentProfile(): HasOne
    {
        return $this->hasOne(ParentProfile::class);
    }

    /**
     * Relation : Un utilisateur a un profil répétiteur (TeacherProfile).
     */
    public function teacherProfile(): HasOne
    {
        return $this->hasOne(TeacherProfile::class);
    }

    /**
     * Relation : Un parent (User) a plusieurs élèves / enfants (Student).
     */
    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'user_id');
    }

    /**
     * Relation : Un utilisateur (Parent) a plusieurs réservations (Booking).
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'user_id');
    }

    /**
     * Relation : Un parent (User) a plusieurs réservations / forfaits (Booking) - alias parentBookings.
     */
    public function parentBookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'parent_id');
    }

    /**
     * Vérifier si l'utilisateur est un parent.
     */
    public function isParent(): bool
    {
        return $this->role === 'parent';
    }

    /**
     * Vérifier si l'utilisateur est un répétiteur / tuteur.
     */
    public function isTeacher(): bool
    {
        return $this->role === 'repetiteur' || $this->role === 'tutor';
    }

    /**
     * Vérifier si l'utilisateur est un tuteur.
     */
    public function isTutor(): bool
    {
        return $this->role === 'tutor' || $this->role === 'repetiteur';
    }

    /**
     * Vérifier si l'utilisateur est un administrateur.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Obtenir la route du tableau de bord correspondant au rôle.
     */
    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => route('admin.dashboard'),
            'tutor', 'repetiteur' => route('tutor.dashboard'),
            default => route('parent.dashboard'),
        };
    }
}
