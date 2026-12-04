<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la migration pour enrichir la table bookings.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->onDelete('cascade');
            }
            if (!Schema::hasColumn('bookings', 'message')) {
                $table->text('message')->nullable()->after('status');
            }
            if (!Schema::hasColumn('bookings', 'schedule_preferences')) {
                $table->text('schedule_preferences')->nullable()->after('message');
            }
        });

        // Rétro-remplissage de user_id à partir de parent_id pour les enregistrements existants
        if (Schema::hasColumn('bookings', 'parent_id') && Schema::hasColumn('bookings', 'user_id')) {
            DB::table('bookings')->whereNull('user_id')->whereNotNull('parent_id')->update([
                'user_id' => DB::raw('parent_id')
            ]);
        }
    }

    /**
     * Annuler la migration.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            if (Schema::hasColumn('bookings', 'schedule_preferences')) {
                $table->dropColumn('schedule_preferences');
            }
            if (Schema::hasColumn('bookings', 'message')) {
                $table->dropColumn('message');
            }
        });
    }
};
