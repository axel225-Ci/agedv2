<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration pour créer la table teacher_profiles.
     */
    public function up(): void
    {
        Schema::create('teacher_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('bio')->nullable();
            $table->integer('experience')->default(0);
            $table->decimal('tarif', 10, 2)->default(0);
            $table->decimal('note', 3, 2)->default(0);
            $table->boolean('validation')->default(false);
            $table->string('commune')->nullable();
            $table->string('quartier')->nullable();
            $table->string('cv_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_profiles');
    }
};
