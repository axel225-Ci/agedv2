<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration pour créer la table bookings.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('teacher_profile_id')->constrained('teacher_profiles')->onDelete('cascade');
            $table->string('subject');
            $table->integer('monthly_rate'); // Tarif mensuel convenu en FCFA
            $table->string('status')->default('pending'); // 'pending', 'accepted', 'paid', 'active', 'completed', 'cancelled'
            $table->string('schedule_details')->nullable(); // ex: "Mercredi 14h-16h et Samedi 10h-12h"
            $table->timestamps();
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
