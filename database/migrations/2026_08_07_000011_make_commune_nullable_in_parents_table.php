<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration pour rendre la colonne commune nullable dans la table parents.
     */
    public function up(): void
    {
        Schema::table('parents', function (Blueprint $table) {
            $table->string('commune')->nullable()->change();
        });
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::table('parents', function (Blueprint $table) {
            $table->string('commune')->nullable(false)->change();
        });
    }
};
