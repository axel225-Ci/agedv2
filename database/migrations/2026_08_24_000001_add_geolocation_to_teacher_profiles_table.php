<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajouter les colonnes de géolocalisation (latitude, longitude) à la table teacher_profiles.
     * Précision : latitude (10,8) couvre ±90° ; longitude (11,8) couvre ±180°.
     */
    public function up(): void
    {
        Schema::table('teacher_profiles', function (Blueprint $table) {
            $table->decimal('latitude', 10, 8)->nullable()->after('quartier');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
        });
    }

    /**
     * Annuler la migration en supprimant les colonnes de géolocalisation.
     */
    public function down(): void
    {
        Schema::table('teacher_profiles', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude']);
        });
    }
};
