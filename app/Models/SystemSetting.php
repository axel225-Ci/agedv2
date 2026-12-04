<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class SystemSetting extends Model
{
    use LogsActivity;

    /**
     * Les attributs assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'commission_rate',
        'currency',
        'base_price',
        'min_price',
        'support_email',
        'support_phone',
        'whatsapp_number',
        'notify_tutors_on_booking',
        'notify_parents_on_payment',
    ];

    /**
     * Conversion automatique des types (casts).
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'commission_rate' => 'integer',
            'base_price' => 'integer',
            'min_price' => 'integer',
            'notify_tutors_on_booking' => 'boolean',
            'notify_parents_on_payment' => 'boolean',
        ];
    }

    /**
     * Configuration du journal d'activité Spatie v5.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('settings');
    }

    /**
     * Récupérer l'instance unique des paramètres système (singleton, ligne ID 1).
     */
    public static function instance(): self
    {
        return static::firstOrCreate(['id' => 1]);
    }
}
